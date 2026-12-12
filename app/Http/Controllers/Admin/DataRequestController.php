<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\DataRequest;
use App\Services\GdprService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Admin-only GDPR tools: deletion requests and student data exports. */
class DataRequestController extends Controller
{
    public function index(): View
    {
        $this->authorize('gdpr.manage');

        $requests = DataRequest::with('candidate:id,uid,first_name,last_name')->latest('id')->paginate(20);

        return view('admin.data-requests', compact('requests'));
    }

    public function approve(Request $request, DataRequest $dataRequest, GdprService $gdpr): RedirectResponse
    {
        $this->authorize('gdpr.manage');
        abort_unless($dataRequest->status === 'pending', 422);

        $gdpr->anonymise($dataRequest->candidate, $request->user());
        $dataRequest->update(['status' => 'completed', 'handled_by' => $request->user()->id, 'handled_at' => now(), 'response' => 'Personal data erased. Financial records kept in anonymised form.']);

        return back()->with('status', 'The student\'s personal data has been erased.');
    }

    public function reject(Request $request, DataRequest $dataRequest): RedirectResponse
    {
        $this->authorize('gdpr.manage');
        abort_unless($dataRequest->status === 'pending', 422);
        $data = $request->validate(['response' => ['required', 'string', 'max:1000']]);

        $dataRequest->update(['status' => 'rejected', 'handled_by' => $request->user()->id, 'handled_at' => now(), 'response' => $data['response']]);

        return back()->with('status', 'Request rejected and the reason recorded.');
    }

    public function export(Request $request, Candidate $candidate, GdprService $gdpr): BinaryFileResponse
    {
        $this->authorize('gdpr.manage');

        return response()->download($gdpr->exportZip($candidate, $request->user()), 'student-data-'.$candidate->uid.'.zip')->deleteFileAfterSend();
    }
}
