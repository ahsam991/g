<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Commission rate and base salary per consultant. Only admins can change them. */
class ConsultantPayController extends Controller
{
    public function index(): View
    {
        $this->authorize('finance.manage');

        $consultants = User::whereHas('role', fn ($q) => $q->where('slug', Role::CONSULTANT))->orderBy('name')->get();

        return view('finance.consultants', compact('consultants'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorize('finance.manage');
        abort_unless($user->isConsultant(), 404);

        $data = $request->validate([
            'commission_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'base_salary' => ['nullable', 'numeric', 'min:0', 'max:999999'],
        ]);
        $user->update($data);

        return back()->with('status', "Pay terms for {$user->name} saved. New rates apply to future commissions only.");
    }
}
