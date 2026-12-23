<?php

namespace App\Http\Controllers;

use App\Http\Requests\DocumentUploadRequest;
use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\DocumentRequest;
use App\Models\DocumentType;
use App\Models\DocumentVersion;
use App\Services\DocumentService;
use App\Services\WordText;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function __construct(private DocumentService $service) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', CandidateDocument::class);

        $query = CandidateDocument::with(['candidate', 'documentType', 'creator', 'verifier'])
            ->latest();

        $user = $request->user();
        if ($user->isConsultant()) {
            $query->whereHas('candidate', fn ($q) => $q->where('assigned_to', $user->id));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('type')) {
            $query->where('document_type_id', $request->input('type'));
        }
        if ($request->filled('candidate')) {
            $query->where('candidate_id', $request->input('candidate'));
        }
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('file_name', 'like', "%{$search}%")
                    ->orWhereHas('candidate', fn ($c) => $c->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('uid', 'like', "%{$search}%"));
            });
        }

        $documents = $query->paginate(20)->withQueryString();
        $types = DocumentType::active()->orderBy('sort_order')->get();
        $statuses = ['pending', 'under_review', 'verified', 'rejected', 'expired'];

        return view('admin.documents.index', compact('documents', 'types', 'statuses'));
    }

    public function upload(Candidate $candidate): View
    {
        $this->authorize('upload', [CandidateDocument::class, $candidate]);

        $types = DocumentType::active()->orderBy('sort_order')->get()
            ->filter(fn (DocumentType $type) => $type->appliesTo($candidate->student_type));

        // ?replace=ID uploads a new version of one document. Anything else adds a document.
        $replacing = request()->filled('replace')
            ? CandidateDocument::where('candidate_id', $candidate->id)->with('documentType')->findOrFail(request()->integer('replace'))
            : null;

        return view('admin.documents.upload', compact('candidate', 'types', 'replacing'));
    }

    public function store(DocumentUploadRequest $request, Candidate $candidate): RedirectResponse
    {
        $replace = $request->validated('replace') ? CandidateDocument::findOrFail($request->validated('replace')) : null;
        $uploaded = 0;
        foreach ($request->file('files') as $file) {
            $this->service->upload(
                $candidate,
                $request->input('document_type_id'),
                $file,
                $request->user()->id,
                $request->validated('expiry_date'),
                $request->validated('subtype'),
                $replace,
            );
            $uploaded++;
        }

        return redirect()->route('admin.documents.candidate', $candidate)
            ->with('status', $replace ? 'New version uploaded.' : "{$uploaded} document(s) uploaded.");
    }

    public function candidateDocuments(Candidate $candidate): View
    {
        $this->authorize('upload', [CandidateDocument::class, $candidate]);

        $documents = CandidateDocument::where('candidate_id', $candidate->id)
            ->with(['documentType', 'verifier', 'creator'])
            ->orderBy('document_type_id')
            ->get()
            // The delete policy reads the student from each document.
            ->each->setRelation('candidate', $candidate);

        // Fields asked of this type of student, plus any other field that already holds a file.
        $types = DocumentType::orderBy('sort_order')->get()->filter(fn (DocumentType $type) => ($type->active && $type->appliesTo($candidate->student_type))
            || $documents->contains('document_type_id', $type->id));
        $requests = DocumentRequest::where('candidate_id', $candidate->id)
            ->pending()
            ->with('documentType')
            ->get();

        $requiredTypes = $types->filter(fn (DocumentType $type) => $type->active && $type->is_required && $type->appliesTo($candidate->student_type))->pluck('id');
        $verifiedTypeIds = $documents->where('status', 'verified')->pluck('document_type_id')->unique();

        $progress = $requiredTypes->count() > 0
            ? round($verifiedTypeIds->intersect($requiredTypes)->count() / $requiredTypes->count() * 100)
            : 0;

        return view('admin.documents.candidate', compact(
            'candidate', 'documents', 'types', 'requests', 'progress',
            'requiredTypes', 'verifiedTypeIds',
        ));
    }

    public function download(CandidateDocument $document): StreamedResponse
    {
        $this->authorize('download', $document);

        $this->service->logAccess(
            $document,
            auth()->id(),
            'download',
            request()->ip(),
            request()->userAgent(),
        );

        return Storage::disk('private')->download(
            $document->file_path,
            $document->file_name,
        );
    }

    public function preview(CandidateDocument $document, WordText $wordText): Response|View
    {
        $this->authorize('view', $document);

        $this->service->logAccess(
            $document,
            auth()->id(),
            'view',
            request()->ip(),
            request()->userAgent(),
        );

        $disk = Storage::disk('private');
        if (! $disk->exists($document->file_path)) {
            abort(404);
        }

        // Browsers show PDFs and images. The type comes from the server-made file name, not from the stored
        // MIME value, which can be "application/octet-stream" for a valid PDF.
        $inline = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'][$document->extension()] ?? null;

        if ($inline) {
            return response($disk->get($document->file_path))
                ->header('Content-Type', $inline)
                ->header('X-Content-Type-Options', 'nosniff')
                ->header('Cache-Control', 'private, no-store')
                ->header('Content-Disposition', 'inline; filename="'.$document->file_name.'"');
        }

        return view('admin.documents.preview', [
            'document' => $document,
            'paragraphs' => $document->extension() === 'docx' ? $wordText->paragraphs($disk->path($document->file_path)) : null,
        ]);
    }

    public function destroy(CandidateDocument $document): RedirectResponse
    {
        $this->authorize('delete', $document);

        $this->service->delete($document);

        return back()->with('status', 'Document deleted.');
    }

    public function downloadVersion(CandidateDocument $document, DocumentVersion $version): StreamedResponse
    {
        $this->authorize('download', $document);
        abort_unless($version->candidate_document_id === $document->id, 404);

        $this->service->logAccess($document, auth()->id(), 'download', request()->ip(), request()->userAgent());

        return Storage::disk('private')->download($version->file_path, $version->file_name);
    }

    public function verify(CandidateDocument $document): RedirectResponse
    {
        $this->authorize('verify', $document);

        $this->service->verify($document, auth()->id());

        return back()->with('status', 'Document verified.');
    }

    public function reject(Request $request, CandidateDocument $document): RedirectResponse
    {
        $this->authorize('reject', $document);

        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        $this->service->reject($document, $request->input('rejection_reason'), auth()->id());

        return back()->with('status', 'Document rejected.');
    }

    public function reverseRejection(CandidateDocument $document): RedirectResponse
    {
        $this->authorize('reverseRejection', $document);

        $this->service->reverseRejection($document);

        return back()->with('status', 'Rejection reversed. Document is now pending.');
    }

    public function requestDocument(Request $request, Candidate $candidate): RedirectResponse
    {
        $this->authorize('request', CandidateDocument::class);
        $this->authorize('upload', [CandidateDocument::class, $candidate]);

        $request->validate([
            'document_type_id' => ['required', 'exists:document_types,id'],
            'message' => ['nullable', 'string', 'max:1000'],
            'due_date' => ['nullable', 'date_format:Y-m-d', 'after:today', 'before:+5 years'],
        ]);

        DocumentRequest::create([
            'candidate_id' => $candidate->id,
            'document_type_id' => $request->input('document_type_id'),
            'requested_by' => auth()->id(),
            'message' => $request->input('message'),
            'due_date' => $request->input('due_date'),
        ]);

        return back()->with('status', 'Document requested from student.');
    }

    public function accessLog(CandidateDocument $document): View
    {
        $this->authorize('view', $document);

        $logs = $document->accessLogs()
            ->with('user')
            ->latest('created_at')
            ->paginate(20);

        return view('admin.documents.access-log', compact('document', 'logs'));
    }

    public function versions(CandidateDocument $document): View
    {
        $this->authorize('view', $document);

        $versions = $document->versions()
            ->with('creator')
            ->orderByDesc('version')
            ->get();

        return view('admin.documents.versions', compact('document', 'versions'));
    }
}
