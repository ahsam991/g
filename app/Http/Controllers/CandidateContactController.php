<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactLogRequest;
use App\Http\Requests\GuardianRequest;
use App\Models\Candidate;
use App\Models\StudentGuardian;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;

/** Contact log entries and guardians on a student record. Staff only, scoped to the student's consultant. */
class CandidateContactController extends Controller
{
    public function storeLog(ContactLogRequest $request, Candidate $candidate): RedirectResponse
    {
        $data = $request->validated();
        $candidate->contactLogs()->create([
            ...$data,
            'occurred_at' => Carbon::parse($data['occurred_at'], config('app.display_timezone'))->setTimezone('UTC'),
            'logged_by' => $request->user()->id,
        ]);

        return redirect()->to(route('candidates.show', $candidate).'#contact-log')->with('status', 'Contact logged.');
    }

    public function storeGuardian(GuardianRequest $request, Candidate $candidate): RedirectResponse
    {
        $data = $request->validated();
        $candidate->guardians()->create([...$data, 'consent_at' => $data['may_contact'] ? now() : null]);

        return redirect()->to(route('candidates.show', $candidate).'#guardians')->with('status', 'Guardian added.');
    }

    public function destroyGuardian(Candidate $candidate, StudentGuardian $guardian): RedirectResponse
    {
        $this->authorize('manageExtras', $candidate);
        abort_unless($guardian->candidate_id === $candidate->id, 404);

        $guardian->delete();

        return redirect()->to(route('candidates.show', $candidate).'#guardians')->with('status', 'Guardian removed.');
    }
}
