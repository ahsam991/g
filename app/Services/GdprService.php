<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\CandidateAttachment;
use App\Models\CandidateDocument;
use App\Models\DocumentVersion;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use ZipArchive;

/**
 * UK GDPR tools: a student's data as a ZIP (record as JSON plus their documents), and erasure by anonymisation.
 * Erasure keeps invoices, payments and commission so financial records stay valid, but removes personal details and files.
 */
class GdprService
{
    /** @return string absolute path to a temporary ZIP file; the caller deletes it after sending */
    public function exportZip(Candidate $candidate): string
    {
        $candidate->load(['addresses', 'emergencyContacts', 'qualifications', 'englishTests', 'sponsors', 'applications',
            'appointments', 'documents.documentType', 'messages' => fn ($q) => $q->where('is_internal', false)]);

        $consents = DB::table('gdpr_consents')->where('candidate_id', $candidate->id)->get();
        $invoices = DB::table('invoices')->where('candidate_id', $candidate->id)->get(['number', 'issue_date', 'currency', 'total', 'paid_total', 'status']);

        $data = [
            'exported_at' => now()->toIso8601String(),
            'student' => collect($candidate->getAttributes())->except(['notes'])->all(),
            'addresses' => $candidate->addresses->toArray(),
            'emergency_contacts' => $candidate->emergencyContacts->toArray(),
            'qualifications' => $candidate->qualifications->toArray(),
            'english_tests' => $candidate->englishTests->toArray(),
            'sponsors' => $candidate->sponsors->toArray(),
            'applications' => $candidate->applications->map->only(['uid', 'status', 'intake_month', 'intake_year', 'submitted_at', 'decision_at'])->all(),
            'appointments' => $candidate->appointments->map->only(['starts_at', 'ends_at', 'status', 'mode'])->all(),
            'messages' => $candidate->messages->map->only(['body', 'created_at'])->all(),
            'documents' => $candidate->documents->map(fn ($d) => ['type' => $d->documentType?->name, 'file' => $d->file_name, 'status' => $d->status])->all(),
            'consents' => $consents->toArray(),
            'invoices' => $invoices->toArray(),
        ];

        $path = tempnam(sys_get_temp_dir(), 'gdpr').'.zip';
        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Could not create the export file.');
        }
        $zip->addFromString('my-data.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        foreach ($candidate->documents as $document) {
            if (Storage::disk('private')->exists($document->file_path)) {
                $zip->addFromString('documents/'.basename($document->file_name), Storage::disk('private')->get($document->file_path));
            }
        }
        $zip->close();

        return $path;
    }

    public function anonymise(Candidate $candidate, User $actor): void
    {
        DB::transaction(function () use ($candidate) {
            $files = collect()
                ->merge(CandidateDocument::where('candidate_id', $candidate->id)->pluck('file_path'))
                ->merge(DocumentVersion::whereIn('candidate_document_id', CandidateDocument::where('candidate_id', $candidate->id)->select('id'))->pluck('file_path'))
                ->merge(CandidateAttachment::where('candidate_id', $candidate->id)->pluck('stored_path'));

            foreach (['addresses', 'emergencyContacts', 'qualifications', 'englishTests', 'sponsors', 'customFields', 'attachments', 'documents'] as $relation) {
                $candidate->{$relation}()->delete();
            }
            $candidate->messages()->update(['body' => '[removed at the student\'s request]']);

            $candidate->forceFill([
                'first_name' => 'Erased',
                'last_name' => 'Student',
                'email' => 'erased-'.$candidate->id.'@invalid.local',
                'phone' => null, 'alt_phone' => null, 'date_of_birth' => null, 'gender' => null, 'nationality' => null,
                'country_of_residence' => null, 'passport_number' => null, 'passport_expiry' => null, 'marital_status' => null,
                'uk_postcode' => null, 'settlement_status' => null, 'share_code' => null, 'notes' => null,
                'archived_at' => now(),
            ])->save();

            if ($candidate->portal_user_id) {
                User::whereKey($candidate->portal_user_id)->update([
                    'name' => 'Erased Student', 'email' => 'erased-user-'.$candidate->portal_user_id.'@invalid.local',
                    'phone' => null, 'status' => 'suspended', 'password' => bcrypt(bin2hex(random_bytes(16))),
                ]);
            }

            DB::afterCommit(fn () => $files->filter()->each(fn ($path) => Storage::disk('private')->delete($path)));
        });
    }
}
