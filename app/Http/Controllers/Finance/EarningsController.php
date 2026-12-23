<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Services\PayrollService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** A consultant's own commissions and payslips. Nobody else's figures are ever shown. */
class EarningsController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->can('finance.view.own'), 403);

        // Totals are for the pay currency only. Other currencies are listed separately, never added in.
        $payCurrency = PayrollService::PAY_CURRENCY;
        $totalFor = fn (string $status) => (float) $user->commissionLines()
            ->where('status', $status)->where('currency', $payCurrency)->sum('amount');

        return view('finance.earnings', [
            'commissions' => $user->commissionLines()->with('application:id,uid')->latest('id')->limit(50)->get(),
            'logs' => $user->salaryLogs()->limit(24)->get(),
            'totals' => [
                'pending' => $totalFor('pending'),
                'approved' => $totalFor('approved'),
                'paid' => $totalFor('paid'),
            ],
            'payCurrency' => $payCurrency,
            'otherCurrencies' => $user->commissionLines()
                ->where('currency', '!=', $payCurrency)
                ->selectRaw('currency, status, SUM(amount) as total')
                ->groupBy('currency', 'status')
                ->get(),
        ]);
    }
}
