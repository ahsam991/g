<?php

namespace App\Services;

use App\Models\Commission;
use App\Models\Role;
use App\Models\SalaryLog;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/** Builds monthly salary logs: base salary plus approved commissions not yet paid, minus deductions. */
class PayrollService
{
    /** @return Collection<int, SalaryLog> logs created for the period (existing ones are left as they are) */
    public function generate(string $period): Collection
    {
        $consultants = User::whereHas('role', fn ($q) => $q->where('slug', Role::CONSULTANT))
            ->where(fn ($q) => $q->whereNotNull('base_salary')->orWhereHas('commissionLines', fn ($c) => $c->where('status', 'approved')->whereNull('salary_log_id')))
            ->get();

        return DB::transaction(fn () => $consultants
            ->reject(fn (User $user) => SalaryLog::where('user_id', $user->id)->where('period', $period)->exists())
            ->map(function (User $user) use ($period) {
                $log = SalaryLog::create([
                    'user_id' => $user->id,
                    'period' => $period,
                    'base_salary' => (float) $user->base_salary,
                    'status' => 'pending',
                ]);
                Commission::where('consultant_id', $user->id)->where('status', 'approved')->whereNull('salary_log_id')
                    ->update(['salary_log_id' => $log->id]);
                $this->recalculate($log);

                return $log;
            })
            ->values());
    }

    public function updateDeductions(SalaryLog $log, float $deductions, ?string $notes): void
    {
        $this->guardPending($log);
        $log->fill(['deductions' => $deductions, 'notes' => $notes]);
        $this->recalculate($log);
    }

    public function markPaid(SalaryLog $log): void
    {
        $this->guardPending($log);

        DB::transaction(function () use ($log) {
            $log->update(['status' => 'paid', 'paid_at' => now()]);
            $log->commissions()->update(['status' => 'paid', 'paid_at' => now()]);
        });
    }

    private function recalculate(SalaryLog $log): void
    {
        $commission = (float) $log->commissions()->sum('amount');
        $log->fill([
            'commission_total' => $commission,
            'net' => round((float) $log->base_salary + $commission - (float) $log->deductions, 2),
        ])->save();
    }

    private function guardPending(SalaryLog $log): void
    {
        if ($log->isPaid()) {
            throw new InvalidArgumentException('This salary log is already paid and can no longer be changed.');
        }
    }
}
