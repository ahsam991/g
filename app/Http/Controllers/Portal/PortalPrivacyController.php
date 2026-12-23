<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\DataRequest;
use App\Services\GdprService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PortalPrivacyController extends Controller
{
    public function index(Request $request): View
    {
        $candidate = $request->user()->candidate;
        abort_if($candidate === null, 404);

        return view('portal.privacy', [
            'requests' => DataRequest::where('candidate_id', $candidate->id)->latest('id')->get(),
        ]);
    }

    public function download(Request $request, GdprService $gdpr): BinaryFileResponse
    {
        $candidate = $request->user()->candidate;
        abort_if($candidate === null, 404);

        return response()->download($gdpr->exportZip($candidate, $request->user()), 'my-data-'.$candidate->uid.'.zip')->deleteFileAfterSend();
    }

    public function requestErasure(Request $request): RedirectResponse
    {
        $candidate = $request->user()->candidate;
        abort_if($candidate === null, 404);
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:1000']]);

        if (DataRequest::where('candidate_id', $candidate->id)->where('status', 'pending')->exists()) {
            return back()->with('status', 'You already have a deletion request waiting. We will reply soon.');
        }

        DataRequest::create(['candidate_id' => $candidate->id, 'type' => 'erasure', 'reason' => $data['reason'] ?? null, 'requested_by' => $request->user()->id]);

        return back()->with('status', 'Your deletion request has been sent. We will reply within one month.');
    }
}
