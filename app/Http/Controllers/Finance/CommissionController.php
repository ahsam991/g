<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Commission;
use App\Services\CommissionCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class CommissionController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $seesAll = $user->can('finance.view.all') || $user->can('finance.manage');
        abort_unless($seesAll || $user->can('finance.view.own'), 403);

        $commissions = Commission::with(['consultant:id,name', 'application:id,uid,candidate_id', 'application.candidate:id,first_name,last_name'])
            ->when(! $seesAll, fn ($q) => $q->where('consultant_id', $user->id))
            ->when(in_array($request->input('status'), Commission::STATUSES, true), fn ($q) => $q->where('status', $request->input('status')))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('finance.commissions', compact('commissions', 'seesAll'));
    }

    public function store(Request $request, Application $application, CommissionCalculator $calculator): RedirectResponse
    {
        $this->authorize('finance.manage');
        $data = $request->validate([
            'university_commission' => ['required', 'numeric', 'min:0.01', 'max:999999'],
            'currency' => ['required', 'in:GBP,BDT,USD,EUR'],
        ]);

        try {
            $calculator->recordForEnrolment($application->load('candidate'), (float) $data['university_commission'], $data['currency']);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['university_commission' => $e->getMessage()]);
        }

        return back()->with('status', 'Commission recorded.');
    }

    public function approve(Request $request, Commission $commission): RedirectResponse
    {
        $this->authorize('finance.manage');
        abort_unless($commission->status === 'pending', 422, 'Only pending commission can be approved.');

        $commission->update(['status' => 'approved', 'approved_by' => $request->user()->id, 'approved_at' => now()]);

        return back()->with('status', 'Commission approved. It will be added to the next payroll run.');
    }
}
