<?php

namespace App\Http\Controllers;

use App\Http\Requests\CandidateRequest;
use App\Models\Branch;
use App\Models\Candidate;
use App\Models\DocumentType;
use App\Models\Role;
use App\Models\User;
use App\Services\CandidateAssigner;
use App\Services\DuplicateFinder;
use App\Services\ProfileCompleteness;
use App\Services\Uid;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class CandidateController extends Controller
{
    public function __construct(
        private readonly Uid $uid,
        private readonly DuplicateFinder $duplicates,
        private readonly ProfileCompleteness $completeness,
        private readonly CandidateAssigner $assigner,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Candidate::class);

        $candidates = Candidate::query()
            ->visibleTo($request->user())
            ->with(['consultant:id,name', 'branch:id,name'])
            ->search($request->input('q'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('student_type'), fn ($q) => $q->where('student_type', $request->string('student_type')))
            ->when($request->filled('destination'), fn ($q) => $q->where('preferred_destination', $request->string('destination')))
            ->when($request->filled('assigned_to'), fn ($q) => $q->where('assigned_to', $request->integer('assigned_to')))
            ->when($request->boolean('archived'), fn ($q) => $q->archived(), fn ($q) => $q->active())
            ->latest('id')
            ->paginate(settings('crm.per_page', 20));

        return view('candidates.index', [
            'candidates' => $candidates,
            'consultants' => $this->consultants(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Candidate::class);

        return view('candidates.form', [
            // New students start in the office shown at the top of the page.
            'candidate' => new Candidate(['branch_id' => auth()->user()->branch_id]),
            'consultants' => $this->consultants(),
            'branches' => Branch::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(CandidateRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($blocked = $this->passportTaken($data, null)) {
            return $blocked;
        }

        // Warn once, then let a confirmed submission through.
        $duplicates = $this->duplicates->for($data);

        if ($duplicates->isNotEmpty() && ! $request->boolean('confirm_duplicate')) {
            return back()
                ->withInput()
                ->with('duplicates', $duplicates)
                ->withErrors(['email' => 'This looks like an existing student. Review the matches below, then save again to confirm.']);
        }

        $data['uid'] = $this->uid->next('candidate');

        // A consultant always owns what they create. Ownership is applied by the
        // assigner rather than on the insert, so the history row gets written.
        $consultantId = $data['assigned_to'] ?? ($request->user()->isConsultant() ? $request->user()->id : null);
        unset($data['assigned_to']);

        $candidate = Candidate::create($data);

        if ($consultantId) {
            $this->assigner->assign($candidate, User::find($consultantId), $request->user());
        }

        $this->completeness->refresh($candidate);

        return redirect()->route('candidates.show', $candidate)
            ->with('status', "{$candidate->full_name} added as {$candidate->uid}.");
    }

    public function show(Request $request, Candidate $candidate): View
    {
        $this->authorize('view', $candidate);

        $candidate->load([
            'consultant:id,name',
            'branch:id,name',
            'addresses',
            'emergencyContacts',
            'qualifications.document:id,file_name',
            'englishTests.document:id,file_name',
            'documents.documentType:id,name,slug',
            'sponsors',
            'counsellingSessions.user:id,name',
            'customFields.creator:id,name',
            'attachments.uploader:id,name',
            'messages.sender:id,name,role_id',
            'guardians',
            'contactLogs' => fn ($q) => $q->with('author:id,name')->limit(30),
            'applications:id,uid,candidate_id',
        ]);

        // Staff opening the thread have now seen the student's messages.
        if (! $request->user()->isStudent()) {
            $candidate->messages()->whereNull('read_by_staff_at')->update(['read_by_staff_at' => now()]);
        }

        // Keeps the headline figure equal to the breakdown printed below it.
        $this->completeness->refresh($candidate);

        return view('candidates.show', [
            'candidate' => $candidate,
            'academicDocuments' => $candidate->documents->whereIn('documentType.slug', DocumentType::ACADEMIC),
            'englishDocuments' => $candidate->documents->whereIn('documentType.slug', DocumentType::ENGLISH),
            'breakdown' => $this->completeness->breakdown($candidate),
        ]);
    }

    public function edit(Candidate $candidate): View
    {
        $this->authorize('update', $candidate);

        return view('candidates.form', [
            'candidate' => $candidate,
            'consultants' => $this->consultants(),
            'branches' => Branch::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(CandidateRequest $request, Candidate $candidate): RedirectResponse
    {
        $data = $request->validated();

        if ($blocked = $this->passportTaken($data, $candidate)) {
            return $blocked;
        }

        // Same duplicate check as create, ignoring this student's own record.
        $duplicates = $this->duplicates->for($data, $candidate->id);

        if ($duplicates->isNotEmpty() && ! $request->boolean('confirm_duplicate')) {
            return back()
                ->withInput()
                ->with('duplicates', $duplicates)
                ->withErrors(['email' => 'These details match another student. Review the matches, then save again to confirm.']);
        }

        // Reassignment goes through the service so history is written.
        $newConsultant = $data['assigned_to'] ?? null;
        unset($data['assigned_to']);

        $candidate->update($data);

        if ($request->user()->can('assign', Candidate::class) && $newConsultant !== $candidate->assigned_to) {
            $this->assigner->assign($candidate, $newConsultant ? User::find($newConsultant) : null, $request->user());
        }

        $this->completeness->refresh($candidate);

        return redirect()->route('candidates.show', $candidate)->with('status', 'Student updated.');
    }

    /** Archives rather than deletes, keeping references intact. */
    public function archive(Request $request, Candidate $candidate): RedirectResponse
    {
        $this->authorize('archive', $candidate);

        $candidate->update(['archived_at' => now()]);

        return redirect()->route('candidates.index')->with('status', "{$candidate->full_name} archived.");
    }

    public function restore(Request $request, Candidate $candidate): RedirectResponse
    {
        $this->authorize('archive', $candidate);

        $candidate->update(['archived_at' => null]);

        return redirect()->route('candidates.show', $candidate)->with('status', 'Student restored.');
    }

    /** Grant / reset portal access for this student. Admin only. */
    public function grantPortalAccess(Request $request, Candidate $candidate): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::min(8)->mixedCase()->numbers()],
        ]);

        $studentRole = Role::where('slug', Role::STUDENT)->firstOrFail();

        $user = User::create([
            'name' => $candidate->first_name.' '.$candidate->last_name,
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'role_id' => $studentRole->id,
            'candidate_id' => $candidate->id,
            'status' => 'active',
            'must_change_password' => true,
            'email_verified_at' => now(),
        ]);

        $candidate->update(['portal_user_id' => $user->id]);

        return back()->with('status', "Portal account created for {$candidate->first_name}. Login: {$user->email}");
    }

    /** Reset portal password for an existing student account. Admin only. */
    public function resetPortalPassword(Request $request, Candidate $candidate): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $request->validate([
            'password' => ['required', Password::min(8)->mixedCase()->numbers()],
        ]);

        $user = User::where('candidate_id', $candidate->id)->firstOrFail();
        $user->update([
            'password' => Hash::make($request->input('password')),
            'must_change_password' => true,
        ]);

        return back()->with('status', 'Portal password reset. The student must change it on next login.');
    }

    /** A passport belongs to one student, so a clash is a hard stop, not a warning. */
    private function passportTaken(array $data, ?Candidate $self): ?RedirectResponse
    {
        $number = $data['passport_number'] ?? null;
        if (! $number) {
            return null;
        }

        $taken = Candidate::withTrashed()
            ->where('passport_hash', Candidate::passportHash($number))
            ->when($self, fn ($q) => $q->whereKeyNot($self->id))
            ->exists();

        return $taken
            ? back()->withInput()->withErrors(['passport_number' => 'Another student already has this passport number.'])
            : null;
    }

    /** @return Collection<int, User> */
    private function consultants()
    {
        return User::query()
            ->whereRelation('role', 'slug', Role::CONSULTANT)
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);
    }
}
