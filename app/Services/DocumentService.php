<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\DocumentAccessLog;
use App\Models\DocumentRequest;
use App\Models\DocumentType;
use App\Models\DocumentVersion;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentService
{
    public function __construct(private readonly ProfileCompleteness $completeness) {}

    /** Adds a new document, or a new version of $replace when one is given. */
    public function upload(
        Candidate $candidate,
        int $documentTypeId,
        UploadedFile $file,
        int $userId,
        ?string $expiryDate = null,
        ?string $subtype = null,
        ?CandidateDocument $replace = null,
    ): CandidateDocument {
        $uuid = Str::uuid()->toString();
        $type = DocumentType::findOrFail($documentTypeId);
        $existing = $replace;
        $version = $existing ? $existing->version + 1 : 1;

        // {STUDENT_ID}_{field}_v{version}_{YYYYMMDD-HHMMSS}.{ext}. The client's own filename is never used on disk.
        $extension = $this->safeExtension($file);
        $fileName = sprintf('%s_%s_v%d_%s.%s', $candidate->uid, $type->fieldName(), $version, now()->format('Ymd-His'), $extension);
        $folder = "candidates/{$candidate->uid}/{$type->fieldName()}";

        // Files sent together share a timestamp, so number the later ones instead of overwriting the first.
        for ($n = 2, $base = $fileName; Storage::disk('private')->exists("{$folder}/{$fileName}"); $n++) {
            $fileName = pathinfo($base, PATHINFO_FILENAME)."_{$n}.{$extension}";
        }
        $storagePath = "{$folder}/{$fileName}";

        Storage::disk('private')->putFileAs(dirname($storagePath), $file, basename($storagePath));

        if ($existing) {
            DocumentVersion::create([
                'candidate_document_id' => $existing->id,
                'file_path' => $existing->file_path,
                'file_name' => $existing->file_name,
                'file_size' => $existing->file_size,
                'version' => $existing->version,
                'created_by' => $userId,
            ]);

            $existing->update([
                'uuid' => $uuid,
                'subtype' => $subtype,
                'file_name' => $fileName,
                'original_name' => $this->originalName($file),
                'file_path' => $storagePath,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'status' => 'pending',
                'rejection_reason' => null,
                'expiry_date' => $expiryDate,
                'verified_by' => null,
                'verified_at' => null,
                'version' => $version,
            ]);

            $this->fulfillRequest($candidate->id, $documentTypeId);
            $this->completeness->refresh($candidate);

            return $existing->fresh();
        }

        $doc = CandidateDocument::create([
            'uuid' => $uuid,
            'candidate_id' => $candidate->id,
            'document_type_id' => $documentTypeId,
            'subtype' => $subtype,
            'file_name' => $fileName,
            'original_name' => $this->originalName($file),
            'file_path' => $storagePath,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'status' => 'pending',
            'expiry_date' => $expiryDate,
            'created_by' => $userId,
            'version' => 1,
        ]);

        $this->fulfillRequest($candidate->id, $documentTypeId);

        return $doc;
    }

    public function verify(CandidateDocument $document, int $userId): void
    {
        $document->update([
            'status' => 'verified',
            'verified_by' => $userId,
            'verified_at' => now(),
            'rejection_reason' => null,
        ]);
        $this->completeness->refresh($document->candidate);
    }

    public function reject(CandidateDocument $document, string $reason, int $userId): void
    {
        $document->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
            'verified_by' => $userId,
            'verified_at' => now(),
        ]);
        $this->completeness->refresh($document->candidate);
    }

    public function reverseRejection(CandidateDocument $document): void
    {
        $document->update([
            'status' => 'pending',
            'rejection_reason' => null,
            'verified_by' => null,
            'verified_at' => null,
        ]);
    }

    /** Removes the document, its earlier versions and their files. The audit log keeps a record of the deletion. */
    public function delete(CandidateDocument $document): void
    {
        $paths = $document->versions()->pluck('file_path')->push($document->file_path)->all();
        $candidate = $document->candidate;

        $document->delete();
        Storage::disk('private')->delete($paths);

        $this->completeness->refresh($candidate);
    }

    public function logAccess(CandidateDocument $document, int $userId, string $action, ?string $ip, ?string $userAgent): void
    {
        DocumentAccessLog::create([
            'candidate_document_id' => $document->id,
            'user_id' => $userId,
            'action' => $action,
            'ip' => $ip,
            'user_agent' => Str::limit($userAgent, 255),
        ]);
    }

    private function safeExtension(UploadedFile $file): string
    {
        $extension = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $file->getClientOriginalExtension()));

        return $extension === 'jpeg' ? 'jpg' : ($extension ?: 'bin');
    }

    private function originalName(UploadedFile $file): string
    {
        return Str::limit(basename($file->getClientOriginalName()), 250, '');
    }

    private function fulfillRequest(int $candidateId, int $documentTypeId): void
    {
        DocumentRequest::where('candidate_id', $candidateId)
            ->where('document_type_id', $documentTypeId)
            ->where('status', 'pending')
            ->update(['status' => 'uploaded']);
    }
}
