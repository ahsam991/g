<?php

namespace App\Services;

use App\Models\Application;
use App\Models\ApplicationNote;
use App\Models\AuditLog;
use App\Models\Candidate;
use App\Models\CandidateAddress;
use App\Models\CandidateAttachment;
use App\Models\CandidateCustomField;
use App\Models\CandidateDocument;
use App\Models\ContactLog;
use App\Models\CounsellingSession;
use App\Models\DocumentAccessLog;
use App\Models\DocumentRequest;
use App\Models\DocumentVersion;
use App\Models\EmergencyContact;
use App\Models\EnglishTest;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\LoginHistory;
use App\Models\Message;
use App\Models\Qualification;
use App\Models\Sponsor;
use App\Models\StudentGuardian;
use App\Models\Task;
use App\Models\User;
use App\Models\WebsiteEnquiry;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use ZipArchive;

/**
 * UK GDPR tools: a student's data as a ZIP (record as JSON plus their documents), and erasure.
 *
 * Erasure deletes personal detail rows and their files, blanks free text, anonymises the
 * student and any linked lead and enquiry, and strips personal values from audit rows while
 * keeping the audit trail itself. Invoices, payments and commission are kept (statutory
 * accounting records). Consent records are kept as evidence of what was agreed.
 */
class GdprService
{
    public const REMOVED = '[removed at the student\'s request]';

    /** @return string absolute path to a temporary ZIP file; the caller deletes it after sending */
    public function exportZip(Candidate $candidate, ?User $actor = null): string
    {
        $candidate->load(['addresses', 'emergencyContacts', 'qualifications', 'englishTests', 'sponsors', 'applications',
            'appointments', 'documents.documentType', 'messages' => fn ($q) => $q->where('is_internal', false)]);

        $consents = DB::table('gdpr_consents')->where('candidate_id', $candidate->id)
            ->get(['consent_type', 'given', 'policy_version', 'given_at']);
        $invoices = DB::table('invoices')->where('candidate_id', $candidate->id)
            ->get(['number', 'issue_date', 'currency', 'total', 'paid_total', 'status']);

        $data = [
            'exported_at' => now()->toIso8601String(),
            // toArray() applies the casts, so passport_number is decrypted here. The ciphertext and the lookup hash are never written.
            'student' => collect($candidate->toArray())->except(['notes', 'passport_hash', 'assigned_to', 'branch_id'])->all(),
            'addresses' => $candidate->addresses->toArray(),
            'emergency_contacts' => $candidate->emergencyContacts->toArray(),
            'qualifications' => $candidate->qualifications->toArray(),
            'english_tests' => $candidate->englishTests->toArray(),
            'sponsors' => $candidate->sponsors->toArray(),
            'applications' => $candidate->applications->map->only(['uid', 'status', 'intake_month', 'intake_year', 'submitted_at', 'decision_at'])->all(),
            'appointments' => $candidate->appointments->map->only(['starts_at', 'ends_at', 'status', 'mode'])->all(),
            'messages' => $candidate->messages->map->only(['body', 'created_at'])->all(),
            'documents' => $candidate->documents->map(fn ($d) => ['type' => $d->documentType?->name, 'file' => $d->file_name, 'status' => $d->status])->all(),
            'consents' => $consents->map(fn ($c) => (array) $c)->all(),
            'invoices' => $invoices->map(fn ($i) => (array) $i)->all(),
        ];

        $path = $this->tempPath();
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

        app(AuditTrail::class)->record('gdpr.exported', $candidate, ['by' => $actor?->id]);

        return $path;
    }

    /** Erases the student's personal data. Runs in one transaction; files are removed only after it commits. */
    public function anonymise(Candidate $candidate, User $actor): void
    {
        DB::transaction(function () use ($candidate, $actor) {
            $id = $candidate->id;
            $portalUser = $candidate->portal_user_id ? User::find($candidate->portal_user_id) : null;
            $oldEmail = $candidate->email;

            $applicationIds = Application::where('candidate_id', $id)->pluck('id');
            $documentIds = CandidateDocument::where('candidate_id', $id)->pluck('id');
            $leadIds = Lead::where('candidate_id', $id)->pluck('id');

            $files = collect()
                ->merge(CandidateDocument::whereIn('id', $documentIds)->pluck('file_path'))
                ->merge(DocumentVersion::whereIn('candidate_document_id', $documentIds)->pluck('file_path'))
                ->merge(CandidateAttachment::where('candidate_id', $id)->pluck('stored_path'));

            // Detail rows and their documents: removed outright.
            DocumentAccessLog::whereIn('candidate_document_id', $documentIds)->update(['ip' => null, 'user_agent' => null]);
            DocumentVersion::whereIn('candidate_document_id', $documentIds)->delete();
            CandidateDocument::whereIn('id', $documentIds)->delete();
            foreach ([CandidateAddress::class, EmergencyContact::class, Qualification::class, EnglishTest::class,
                Sponsor::class, CandidateCustomField::class, CandidateAttachment::class, StudentGuardian::class,
                ContactLog::class, CounsellingSession::class, DocumentRequest::class] as $model) {
                $model::where('candidate_id', $id)->delete();
            }

            // Free text that can identify or describe the student: blanked.
            Message::where('candidate_id', $id)->update(['body' => self::REMOVED]);
            ApplicationNote::whereIn('application_id', $applicationIds)->update(['body' => self::REMOVED]);
            Application::whereIn('id', $applicationIds)->update(['notes' => null]);
            DB::table('application_status_history')->whereIn('application_id', $applicationIds)->update(['reason' => null]);
            DB::table('appointments')->where('candidate_id', $id)->update(['notes' => null]);
            Task::where('candidate_id', $id)->orWhereIn('application_id', $applicationIds)
                ->update(['title' => 'Removed', 'description' => null]);

            // Linked lead and the website enquiry it came from.
            if ($leadIds->isNotEmpty()) {
                Lead::whereIn('id', $leadIds)->update([
                    'first_name' => 'Erased', 'last_name' => 'Student',
                    'email' => 'erased-lead-'.$id.'@invalid.local', 'phone' => null, 'notes' => null,
                ]);
                LeadActivity::whereIn('lead_id', $leadIds)->update(['description' => self::REMOVED, 'meta' => null]);
                WebsiteEnquiry::whereIn('lead_id', $leadIds)->update([
                    'name' => 'Erased', 'email' => 'erased-enquiry-'.$id.'@invalid.local',
                    'phone' => null, 'message' => null, 'ip_address' => null,
                ]);
            }

            // The student record itself.
            $candidate->forceFill([
                'first_name' => 'Erased',
                'last_name' => 'Student',
                'email' => 'erased-'.$id.'@invalid.local',
                'phone' => null, 'alt_phone' => null, 'date_of_birth' => null, 'gender' => null, 'nationality' => null,
                'country_of_residence' => null, 'passport_number' => null, 'passport_expiry' => null, 'marital_status' => null,
                'uk_postcode' => null, 'settlement_status' => null, 'share_code' => null, 'notes' => null,
                'archived_at' => now(),
            ])->save();

            // The student's sign-in: disabled, scrubbed, and every session and notification removed.
            if ($portalUser) {
                if ($portalUser->avatar_path) {
                    $files->push($portalUser->avatar_path);
                }
                DB::table('sessions')->where('user_id', $portalUser->id)->delete();
                LoginHistory::where('user_id', $portalUser->id)->delete();
                DB::table('notifications')->where('notifiable_type', User::class)->where('notifiable_id', $portalUser->id)->delete();
                DB::table('password_reset_tokens')->where('email', $oldEmail)->delete();

                $portalUser->forceFill([
                    'name' => 'Erased Student',
                    'email' => 'erased-user-'.$portalUser->id.'@invalid.local',
                    'phone' => null, 'avatar_path' => null, 'status' => 'suspended',
                    'password' => bcrypt(bin2hex(random_bytes(16))),
                    'remember_token' => null, 'two_factor_secret' => null, 'two_factor_recovery_codes' => null,
                ])->save();
            }

            // Runs last, so the audit rows written by the saves above are scrubbed too.
            $this->scrubAuditValues(Candidate::class, [$id]);
            $this->scrubAuditValues(CandidateDocument::class, $documentIds);
            $this->scrubAuditValues(DocumentVersion::class, DocumentVersion::whereIn('candidate_document_id', $documentIds)->pluck('id'));
            $this->scrubAuditValues(Message::class, Message::where('candidate_id', $id)->pluck('id'));
            $this->scrubAuditValues(Lead::class, $leadIds);
            $this->scrubAuditValues(WebsiteEnquiry::class, WebsiteEnquiry::whereIn('lead_id', $leadIds)->pluck('id'));
            if ($portalUser) {
                $this->scrubAuditValues(User::class, [$portalUser->id]);
            }

            app(AuditTrail::class)->record('gdpr.erased', $candidate, [
                'by' => $actor->id,
                'applications' => $applicationIds->count(),
                'documents' => $documentIds->count(),
            ]);

            DB::afterCommit(fn () => $files->filter()->each(fn ($path) => Storage::disk('private')->delete($path)));
        });
    }

    /**
     * Nulls before/after on audit rows for the given model ids. The rows themselves stay, so the
     * history of who did what remains, without the personal values.
     *
     * @param  class-string  $modelClass
     * @param  iterable<int>  $ids
     */
    private function scrubAuditValues(string $modelClass, iterable $ids): void
    {
        $ids = collect($ids)->values();
        if ($ids->isEmpty()) {
            return;
        }

        AuditLog::where('auditable_type', (new $modelClass)->getMorphClass())
            ->whereIn('auditable_id', $ids)
            ->update(['before' => null, 'after' => null]);
    }

    /** A private, unguessable temp path. Not under the public web root and not in the shared system temp directory. */
    private function tempPath(): string
    {
        $dir = storage_path('app/private/gdpr-tmp');
        if (! is_dir($dir)) {
            mkdir($dir, 0700, true);
        }

        return $dir.DIRECTORY_SEPARATOR.bin2hex(random_bytes(16)).'.zip';
    }
}
