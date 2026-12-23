<?php

namespace App\Http\Controllers;

use App\Http\Requests\CandidateAttachmentRequest;
use App\Http\Requests\CandidateFieldRequest;
use App\Models\Candidate;
use App\Models\CandidateAttachment;
use App\Models\CandidateCustomField;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Staff-added extra fields and files on a student record. Every action checks the student's ownership. */
class CandidateExtrasController extends Controller
{
    public function storeField(CandidateFieldRequest $request, Candidate $candidate): RedirectResponse
    {
        $candidate->customFields()->create([
            ...$request->safe()->only(['label', 'value']),
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('candidates.show', $candidate)->with('status', 'Field added.');
    }

    public function destroyField(Request $request, Candidate $candidate, CandidateCustomField $field): RedirectResponse
    {
        $this->authorize('manageExtras', $candidate);
        abort_unless($field->candidate_id === $candidate->id, 404);

        $field->delete();

        return redirect()->route('candidates.show', $candidate)->with('status', 'Field removed.');
    }

    public function storeAttachment(CandidateAttachmentRequest $request, Candidate $candidate): RedirectResponse
    {
        $file = $request->file('file');
        $extension = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $file->getClientOriginalExtension())) ?: 'bin';
        $storedPath = "candidates/{$candidate->uid}/attachments/".Str::random(40).'.'.substr($extension, 0, 10);

        Storage::disk('private')->putFileAs(dirname($storedPath), $file, basename($storedPath));

        $candidate->attachments()->create([
            'label' => $request->input('label'),
            'original_name' => Str::limit(basename($file->getClientOriginalName()), 250, ''),
            'stored_path' => $storedPath,
            'mime' => (string) $file->getMimeType(),
            'size_bytes' => $file->getSize(),
            'uploaded_by' => $request->user()->id,
        ]);

        return redirect()->route('candidates.show', $candidate)->with('status', 'File uploaded.');
    }

    public function downloadAttachment(Request $request, Candidate $candidate, CandidateAttachment $attachment): StreamedResponse
    {
        $this->authorize('viewExtras', $candidate);
        abort_unless($attachment->candidate_id === $candidate->id, 404);

        return Storage::disk('private')->download($attachment->stored_path, $attachment->original_name, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function destroyAttachment(Request $request, Candidate $candidate, CandidateAttachment $attachment): RedirectResponse
    {
        $this->authorize('manageExtras', $candidate);
        abort_unless($attachment->candidate_id === $candidate->id, 404);

        Storage::disk('private')->delete($attachment->stored_path);
        $attachment->delete();

        return redirect()->route('candidates.show', $candidate)->with('status', 'File removed.');
    }
}
