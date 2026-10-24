<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Candidate;
use App\Models\Lead;
use App\Models\University;
use App\Models\WebsiteEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View|RedirectResponse
    {
        $user = auth()->user();

        // Students have their own portal; the staff dashboard is not for them.
        if ($user->isStudent()) {
            return redirect()->route('portal.dashboard');
        }

        $studentCount = Candidate::visibleTo($user)->count();
        $leadCount = Lead::visibleTo($user)->whereNull('converted_at')->count();
        $enquiryCount = WebsiteEnquiry::where('status', 'new')->count();
        $universityCount = University::where('active', true)->count();

        $applicationCount = Application::visibleTo($user)->count();
        $activeApplicationCount = Application::visibleTo($user)
            ->whereNotIn('status', Application::TERMINAL)
            ->count();

        $recentLeads = Lead::visibleTo($user)
            ->with('source')
            ->latest()
            ->take(5)
            ->get();

        $recentStudents = Candidate::visibleTo($user)
            ->latest()
            ->take(5)
            ->get();

        $recentApplications = Application::visibleTo($user)
            ->with(['candidate', 'university'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'studentCount',
            'leadCount',
            'enquiryCount',
            'universityCount',
            'applicationCount',
            'activeApplicationCount',
            'recentLeads',
            'recentStudents',
            'recentApplications',
        ));
    }
}
