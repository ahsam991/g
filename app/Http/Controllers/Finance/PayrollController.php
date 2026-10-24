<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\SalaryLog;
use App\Services\PayrollService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\Response;

class PayrollController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('finance.manage');

        $logs = SalaryLog::with('consultant:id,name')->orderByDesc('period')->orderBy('user_id')->paginate(20);

        return view('finance.payroll', compact('logs'));
    }

    public function generate(Request $request, PayrollService $payroll): RedirectResponse
    {
        $this->authorize('finance.manage');
        $data = $request->validate(['period' => ['required', 'date_format:Y-m']]);

        $created = $payroll->generate($data['period']);

        return back()->with('status', $created->isEmpty()
            ? 'Nothing new to add for '.$data['period'].'. Logs already exist, or no consultant has a salary or approved commission.'
            : $created->count().' salary log(s) created for '.$data['period'].'.');
    }

    public function update(Request $request, SalaryLog $salaryLog, PayrollService $payroll): RedirectResponse
    {
        $this->authorize('finance.manage');
        $data = $request->validate([
            'deductions' => ['required', 'numeric', 'min:0', 'max:999999'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $payroll->updateDeductions($salaryLog, (float) $data['deductions'], $data['notes'] ?? null);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['deductions' => $e->getMessage()]);
        }

        return back()->with('status', 'Salary log updated.');
    }

    public function markPaid(SalaryLog $salaryLog, PayrollService $payroll): RedirectResponse
    {
        $this->authorize('finance.manage');

        try {
            $payroll->markPaid($salaryLog);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['deductions' => $e->getMessage()]);
        }

        return back()->with('status', 'Marked as paid. Its commissions are now paid too.');
    }

    /** The admin, or the consultant the payslip belongs to. */
    public function payslip(Request $request, SalaryLog $salaryLog): Response
    {
        abort_unless($request->user()->can('finance.manage') || $salaryLog->user_id === $request->user()->id, 403);

        $salaryLog->load(['consultant', 'commissions.application:id,uid']);

        return Pdf::loadView('finance.payslip', ['log' => $salaryLog])->download('payslip-'.$salaryLog->period.'.pdf');
    }
}
