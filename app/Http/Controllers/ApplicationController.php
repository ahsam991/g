<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationNote;
use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\Course;
use App\Models\Task;
use App\Models\University;
use App\Services\ApplicationStateMachine;
use App\Services\Uid;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function __construct(private ApplicationStateMachine $machine, private Uid $uid) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Application::class);

        $user = $request->user();

        $query = Application::with(['candidate', 'university', 'consultant'])
            ->visibleTo($user)
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('search')) {
            $s = $request->input('search');
            $query->where(function ($q) use ($s) {
                $q->where('uid', 'like', "%{$s}%")
                    ->orWhereHas('candidate', fn ($c) => $c->where('first_name', 'like', "%{$s}%")
                        ->orWhere('last_name', 'like', "%{$s}%")
                        ->orWhere('uid', 'like', "%{$s}%"));
            });
        }

        if ($request->input('view') === 'board') {
            // The board shows the 300 most recent applications, each with the moves this user may make.
            $cards = $query->limit(300)->get()->map(fn (Application $application) => [
                'application' => $application,
                'allowed' => $this->machine->getAllowed($application, $user),
            ]);

            return view('applications.board', [
                'stages' => collect(Application::STAGES)->map(fn ($statuses) => $cards->filter(fn ($card) => in_array($card['application']->status, $statuses, true))->values()),
                'total' => $cards->count(),
            ]);
        }

        $applications = $query->paginate(20)->withQueryString();

        return view('applications.index', [
            'applications' => $applications,
            'statuses' => Application::STATUS_LABELS,
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Application::class);

        $candidate = $request->filled('candidate')
            ? Candidate::visibleTo($request->user())->findOrFail($request->input('candidate'))
            : null;

        $candidates = Candidate::visibleTo($request->user())
            ->orderBy('first_name')
            ->get(['id', 'first_name', 'last_name', 'uid']);

        $universities = University::where('active', true)->orderBy('name')->get(['id', 'name']);
        $courses = Course::active()->orderBy('name')->get(['id', 'name', 'university_id']);

        return view('applications.create', compact('candidate', 'candidates', 'universities', 'courses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Application::class);

        $data = $request->validate([
            'candidate_id' => ['required', 'integer', 'exists:candidates,id'],
            'university_id' => ['required', 'exists:universities,id'],
            'course_id' => [
                'nullable',
                Rule::exists('courses', 'id')->where('university_id', $request->input('university_id')),
            ],
            'intake_month' => ['nullable', 'string', 'max:20'],
            'intake_year' => ['nullable', 'integer', 'min:2020', 'max:2035'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        // Scoped lookup: a consultant can only open an application for a student assigned to them.
        // An out-of-scope id gets a 404, the same as an id that does not exist.
        Candidate::visibleTo($request->user())->findOrFail($data['candidate_id']);

        $data['uid'] = $this->uid->next('APP');
        $data['assigned_to'] = $request->user()->isConsultant()
            ? $request->user()->id
            : null;

        $application = Application::create($data);

        $application->statusHistory()->create([
            'changed_by' => $request->user()->id,
            'from_status' => null,
            'to_status' => 'draft',
        ]);

        return redirect()->route('applications.show', $application)
            ->with('status', 'Application created.');
    }

    public function show(Application $application): View
    {
        $this->authorize('view', $application);

        $application->load([
            'candidate',
            'university',
            'course.requiredDocuments',
            'commissions.consultant:id,name',
            'consultant',
            'statusHistory.changedBy',
            'notes.author',
            'tasks.assignee',
        ]);

        $allowed = $this->machine->getAllowed($application, auth()->user());

        $uploaded = CandidateDocument::where('candidate_id', $application->candidate_id)->get()->keyBy('document_type_id');
        $checklist = ($application->course?->requiredDocuments ?? collect())->map(fn ($type) => [
            'name' => $type->name,
            'status' => $uploaded->get($type->id)?->status ?? 'missing',
        ]);

        return view('applications.show', compact('application', 'allowed', 'checklist'));
    }

    public function transition(Request $request, Application $application): RedirectResponse
    {
        $this->authorize('transition', $application);

        $request->validate([
            'to_status' => ['required', 'string', 'in:'.implode(',', Application::STATUSES)],
            'reason' => ['nullable', 'string', 'max:2000'],
        ]);

        try {
            $this->machine->transition(
                $application,
                $request->input('to_status'),
                $request->user(),
                $request->input('reason'),
            );
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['to_status' => $e->getMessage()])->withInput();
        }

        return back()->with('status', 'Status updated.');
    }

    public function addNote(Request $request, Application $application): RedirectResponse
    {
        $this->authorize('update', $application);

        $request->validate([
            'body' => ['required', 'string', 'max:5000'],
            'internal' => ['boolean'],
        ]);

        ApplicationNote::create([
            'application_id' => $application->id,
            'created_by' => $request->user()->id,
            'body' => $request->input('body'),
            'internal' => $request->boolean('internal', true),
        ]);

        return back()->with('status', 'Note added.');
    }

    public function addTask(Request $request, Application $application): RedirectResponse
    {
        $this->authorize('update', $application);

        $request->validate([
            'title' => ['required', 'string', 'max:300'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_at' => ['nullable', 'date'],
        ]);

        Task::create([
            'application_id' => $application->id,
            'candidate_id' => $application->candidate_id,
            'assigned_to' => $request->user()->id,
            'created_by' => $request->user()->id,
            'title' => $request->input('title'),
            'priority' => $request->input('priority'),
            'due_at' => $request->input('due_at'),
        ]);

        return back()->with('status', 'Task added.');
    }

    public function completeTask(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task->application);

        $task->update(['completed_at' => now()]);

        return back()->with('status', 'Task completed.');
    }
}
