<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\CandidateDocument;
use App\Models\DocumentType;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** The student's own overview: applications, documents, appointments and messages. */
class PortalDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $candidate = $request->user()->candidate;
        abort_if($candidate === null, 404, 'Your account is not linked to a student record yet. Please contact your consultant.');

        $candidate->load(['consultant:id,name,email', 'applications.university:id,name', 'applications.course:id,name']);
        $uploaded = CandidateDocument::where('candidate_id', $candidate->id)->get()->keyBy('document_type_id');
        $documents = DocumentType::active()->orderBy('sort_order')->get()
            ->filter(fn ($type) => $type->appliesTo($candidate->student_type))
            ->map(fn ($type) => ['name' => $type->name, 'required' => $type->is_required, 'status' => $uploaded->get($type->id)?->status ?? 'missing']);

        return view('portal.dashboard', [
            'candidate' => $candidate,
            'documents' => $documents,
            'appointments' => $candidate->appointments()->upcoming()->with('consultant:id,name')->limit(3)->get(),
            'unreadMessages' => $candidate->messages()->visibleToStudent()->whereNull('read_by_student_at')->count(),
        ]);
    }
}
