<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Candidate;
use App\Models\Course;
use App\Models\Destination;
use App\Models\Service;
use App\Models\StudyLevel;
use App\Models\Subject;
use App\Models\Testimonial;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $testimonials = Testimonial::active()->get();
        $destinations = Destination::active()->get();

        // Real figures only. Each is a query, not a number typed into the page.
        $stats = [
            'students' => Candidate::active()->count(),
            'universities' => University::active()->count(),
            'destinations' => Destination::active()->count(),
            'success_rate' => $this->successRate(),
        ];

        return view('public.home', compact('testimonials', 'destinations', 'stats'));
    }

    public function about(): View
    {
        return view('public.about');
    }

    public function destinations(): View
    {
        return view('public.destinations', ['destinations' => Destination::active()->get()]);
    }

    /** The course finder. Filters are real catalogue rows, so every result can be enquired about. */
    public function courses(Request $request): View
    {
        $filters = $request->validate([
            'subject' => ['nullable', 'integer', 'exists:subjects,id'],
            'level' => ['nullable', 'integer', 'exists:study_levels,id'],
            'country' => ['nullable', 'integer', 'exists:destinations,id'],
        ]);

        $courseMatches = fn ($query) => $query->active()
            ->when($filters['subject'] ?? null, fn ($q, $id) => $q->where('subject_id', $id))
            ->when($filters['level'] ?? null, fn ($q, $id) => $q->where('study_level_id', $id));

        $universities = University::active()
            ->when($filters['country'] ?? null, fn ($q, $id) => $q->where('destination_id', $id))
            ->whereHas('courses', $courseMatches)
            ->with([
                'destination:id,name',
                'courses' => fn ($q) => $courseMatches($q)->with('subject:id,name')->orderBy('name'),
            ])
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('public.courses', [
            'universities' => $universities,
            'filters' => $filters,
            'subjects' => Subject::orderBy('name')->get(['id', 'name']),
            'levels' => StudyLevel::orderBy('name')->get(['id', 'name']),
            'destinations' => Destination::active()->get(['id', 'name']),
        ]);
    }

    public function services(): View
    {
        return view('public.services', ['services' => Service::active()->get()]);
    }

    /** Share of applications that reached enrolment. Null until there are applications to measure. */
    private function successRate(): ?int
    {
        $total = Application::count();

        return $total === 0 ? null : (int) round(Application::whereIn('status', ['enrolled'])->count() / $total * 100);
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    public function privacy(): View
    {
        return view('public.legal', [
            'title' => 'Privacy Policy',
            'body' => view('public.legal-privacy')->render(),
        ]);
    }

    public function terms(): View
    {
        return view('public.legal', [
            'title' => 'Terms of Service',
            'body' => view('public.legal-terms')->render(),
        ]);
    }
}
