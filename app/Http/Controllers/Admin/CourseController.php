<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Models\Course;
use App\Models\DocumentType;
use App\Models\Intake;
use App\Models\StudyLevel;
use App\Models\Subject;
use App\Models\University;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CourseController extends Controller
{
    use AuthorizesRequests;

    public function create(): View
    {
        $this->authorize('create', Course::class);

        return $this->form(new Course);
    }

    public function store(CourseRequest $request): RedirectResponse
    {
        $this->authorize('create', Course::class);

        $course = Course::create($request->safe()->except(['intakes', 'deadlines', 'required_documents']));
        $this->syncIntakes($course, $request);
        $course->requiredDocuments()->sync($request->input('required_documents', []));

        return redirect()->route('admin.catalogue.index')->with('status', 'Course created.');
    }

    public function edit(Course $course): View
    {
        $this->authorize('update', $course);

        return $this->form($course->load(['intakes', 'requiredDocuments']));
    }

    public function update(CourseRequest $request, Course $course): RedirectResponse
    {
        $this->authorize('update', $course);

        $course->update($request->safe()->except(['intakes', 'deadlines', 'required_documents']));
        $this->syncIntakes($course, $request);
        $course->requiredDocuments()->sync($request->input('required_documents', []));

        return redirect()->route('admin.catalogue.index')->with('status', 'Course updated.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $this->authorize('delete', $course);

        $course->delete();

        return redirect()->route('admin.catalogue.index')->with('status', 'Course deleted.');
    }

    private function form(Course $course): View
    {
        return view('admin.courses.form', [
            'course' => $course,
            'universities' => University::orderBy('name')->get(['id', 'name']),
            'studyLevels' => StudyLevel::active()->get(['id', 'name']),
            'subjects' => Subject::active()->get(['id', 'name']),
            'intakes' => Intake::active()->get(['id', 'name']),
            'documentTypes' => DocumentType::active()->orderBy('sort_order')->get(['id', 'name']),
        ]);
    }

    private function syncIntakes(Course $course, CourseRequest $request): void
    {
        $deadlines = $request->input('deadlines', []);

        $course->intakes()->sync(collect($request->input('intakes', []))
            ->mapWithKeys(fn ($id) => [$id => ['application_deadline' => $deadlines[$id] ?? null]])
            ->all());
    }
}
