<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** A consultant's own commissions and payslips. Nobody else's figures are ever shown. */
class EarningsController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->can('finance.view.own'), 403);

        return view('finance.earnings', [
            'commissions' => $user->commissionLines()->with('application:id,uid')->latest('id')->limit(50)->get(),
            'logs' => $user->salaryLogs()->limit(24)->get(),
            'totals' => [
                'pending' => (float) $user->commissionLines()->where('status', 'pending')->sum('amount'),
                'approved' => (float) $user->commissionLines()->where('status', 'approved')->sum('amount'),
                'paid' => (float) $user->commissionLines()->where('status', 'paid')->sum('amount'),
            ],
        ]);
    }
}
