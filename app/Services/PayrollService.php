<?php

namespace App\Services;

use App\Models\Commission;
use App\Models\Role;
use App\Models\SalaryLog;
use App\Models\User;
use App\Support\Money;
use Carbon\CarbonImmutable;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Builds monthly salary logs: base salary plus approved commissions not yet paid, minus deductions.
 *
 * Payroll is in one currency. Commission in any other currency stays unpaid here, and is picked up by
 * the report that shows it, rather than being added to pounds without a conversion rate.
 * Only commission approved by the end of the payroll month is included.
 */
class PayrollService
{
    public const PAY_CURRENCY = 'GBP';

    /** @return Collection<int, SalaryLog> logs created for the period (existing ones are left as they are) */
    public function generate(string $period): Collection
    {
        $monthEnd = CarbonImmutable::createFromFormat('Y-m', $period)->endOfMonth();
        $created = collect();

        User::whereHas('role', fn ($q) => $q->where('slug', Role::CONSULTANT))
            ->get()
            ->each(function (User $user) use ($period, $monthEnd, $created) {
                if (SalaryLog::where('user_id', $user->id)->where('period', $period)->exists()) {
                    return;
                }

                $payable = $this->payableCommissions($user, $monthEnd);
                if ($user->base_salary === null && $payable->isEmpty()) {
                    return;
                }

                try {
                    // A savepoint: if another request creates this period at the same moment, only this step rolls back.
                    $created->push(DB::transaction(function () use ($user, $period, $payable) {
                        $log = SalaryLog::create([
                            'user_id' => $user->id,
                            'period' => $period,
                            'base_salary' => Money::fromMinor(Money::toMinor($user->base_salary ?? 0)),
                            'currency' => self::PAY_CURRENCY,
                            'status' => 'pending',
                        ]);

                        Commission::whereIn('id', $payable->pluck('id'))->update(['salary_log_id' => $log->id]);
                        $this->recalculate($log);

                        return $log;
                    }));
                } catch (UniqueConstraintViolationException) {
                    // Created by someone else a moment ago. Leave that log as it is.
                }
            });

        return $created->values();
    }

    public function updateDeductions(SalaryLog $log, float|string $deductions, ?string $notes): void
    {
        $this->guardPending($log);

        $deductionsMinor = Money::toMinor($deductions);
        if ($deductionsMinor < 0) {
            throw new InvalidArgumentException('Deductions cannot be negative.');
        }

        $grossMinor = Money::toMinor($log->base_salary ?? 0) + Money::toMinor($this->commissionTotal($log));
        if ($deductionsMinor > $grossMinor) {
            throw new InvalidArgumentException('Deductions cannot be more than the salary and commission for this month ('.Money::fromMinor($grossMinor).').');
        }

        $log->fill(['deductions' => Money::fromMinor($deductionsMinor), 'notes' => $notes]);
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

    /** Approved, unpaid, pay-currency commission for this consultant, approved on or before the month's end. */
    private function payableCommissions(User $user, CarbonImmutable $monthEnd): Collection
    {
        return Commission::where('consultant_id', $user->id)
            ->where('status', 'approved')
            ->whereNull('salary_log_id')
            ->where('currency', self::PAY_CURRENCY)
            ->where('approved_at', '<=', $monthEnd)
            ->get(['id', 'amount']);
    }

    private function commissionTotal(SalaryLog $log): string
    {
        $minor = $log->commissions()->pluck('amount')
            ->reduce(fn (int $carry, $amount) => $carry + Money::toMinor($amount), 0);

        return Money::fromMinor($minor);
    }

    private function recalculate(SalaryLog $log): void
    {
        $commission = $this->commissionTotal($log);
        $net = Money::toMinor($log->base_salary ?? 0) + Money::toMinor($commission) - Money::toMinor($log->deductions ?? 0);

        $log->fill([
            'commission_total' => $commission,
            'net' => Money::fromMinor($net),
        ])->save();
    }

    private function guardPending(SalaryLog $log): void
    {
        if ($log->isPaid()) {
            throw new InvalidArgumentException('This salary log is already paid and can no longer be changed.');
        }
    }
}
