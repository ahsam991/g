<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Destination;
use App\Models\Intake;
use App\Models\StudyLevel;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogueController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Course::class);

        $courses = Course::with(['university.destination:id,name', 'studyLevel:id,name', 'subject:id,name', 'intakes:id,name'])
            ->inCountry($request->integer('country') ?: null)
            ->atLevel($request->integer('level') ?: null)
            ->withIntake($request->integer('intake') ?: null)
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.catalogue.index', [
            'courses' => $courses,
            'countries' => Destination::active()->get(['id', 'name']),
            'levels' => StudyLevel::active()->get(['id', 'name']),
            'intakes' => Intake::active()->get(['id', 'name']),
        ]);
    }

    public function deadlines(): View
    {
        $this->authorize('viewAny', Course::class);

        $from = now()->startOfDay();
        $to = now()->addDays(60)->endOfDay();

        $courses = Course::with(['university:id,name', 'studyLevel:id,name'])
            ->withDeadlinesBetween($from, $to)
            ->get()
            ->flatMap(fn (Course $course) => $course->intakes->map(fn ($intake) => (object) [
                'course' => $course,
                'intake' => $intake->name,
                'deadline' => $intake->pivot->application_deadline,
            ]))
            ->sortBy('deadline')
            ->values();

        return view('admin.catalogue.deadlines', compact('courses', 'from', 'to'));
    }
}
