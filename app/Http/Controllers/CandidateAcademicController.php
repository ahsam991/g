<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\DocumentType;
use App\Models\EnglishTest;
use App\Models\Qualification;
use App\Services\ProfileCompleteness;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Qualifications and English tests on a student record, each with an optional link to the uploaded certificate. */
class CandidateAcademicController extends Controller
{
    public function __construct(private readonly ProfileCompleteness $completeness) {}

    public function storeQualification(Request $request, Candidate $candidate): RedirectResponse
    {
        $this->authorize('manageExtras', $candidate);

        $candidate->qualifications()->create($request->validateWithBag('qualification', [
            'level' => ['required', Rule::in(Candidate::ACADEMIC_LEVELS)],
            'institution' => ['required', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'grade' => ['nullable', 'string', 'max:40'],
            'end_year' => ['nullable', 'integer', 'min:1950', 'max:'.(now()->year + 8)],
            'candidate_document_id' => ['nullable', $this->ownDocument($candidate, DocumentType::ACADEMIC)],
        ]));

        return $this->done($candidate, 'qualifications', 'Qualification added.');
    }

    public function destroyQualification(Candidate $candidate, Qualification $qualification): RedirectResponse
    {
        $this->authorize('manageExtras', $candidate);
        abort_unless($qualification->candidate_id === $candidate->id, 404);

        $qualification->delete();

        return $this->done($candidate, 'qualifications', 'Qualification removed.');
    }

    public function storeEnglishTest(Request $request, Candidate $candidate): RedirectResponse
    {
        $this->authorize('manageExtras', $candidate);

        $maxScore = EnglishTest::TYPES[$request->string('type')->toString()] ?? null;

        $candidate->englishTests()->create($request->validateWithBag('englishTest', [
            'type' => ['required', Rule::in(array_keys(EnglishTest::TYPES))],
            'test_date' => ['nullable', 'date_format:Y-m-d', 'after:-20 years', 'before_or_equal:today'],
            // A Medium of Instruction letter has no score.
            'overall' => $maxScore === null ? ['exclude'] : ['required', 'numeric', 'min:0', "max:{$maxScore}"],
            'certificate_number' => ['nullable', 'string', 'max:80'],
            'candidate_document_id' => ['nullable', $this->ownDocument($candidate, DocumentType::ENGLISH)],
        ], [
            'overall.max' => "The highest score for this test is {$maxScore}.",
            'test_date.*' => 'Enter a real test date, not in the future.',
        ]));

        return $this->done($candidate, 'english-tests', 'English test added.');
    }

    public function destroyEnglishTest(Candidate $candidate, EnglishTest $englishTest): RedirectResponse
    {
        $this->authorize('manageExtras', $candidate);
        abort_unless($englishTest->candidate_id === $candidate->id, 404);

        $englishTest->delete();

        return $this->done($candidate, 'english-tests', 'English test removed.');
    }

    /** The certificate must belong to this student and be of the right kind. */
    private function ownDocument(Candidate $candidate, array $slugs)
    {
        return Rule::exists('candidate_documents', 'id')
            ->where('candidate_id', $candidate->id)
            ->whereIn('document_type_id', DocumentType::whereIn('slug', $slugs)->pluck('id')->all());
    }

    private function done(Candidate $candidate, string $section, string $message): RedirectResponse
    {
        $this->completeness->refresh($candidate);

        return redirect()->to(route('candidates.show', $candidate)."#{$section}")->with('status', $message);
    }
}
