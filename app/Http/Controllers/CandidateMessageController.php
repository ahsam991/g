<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Models\Candidate;
use App\Services\MessagingService;
use Illuminate\Http\RedirectResponse;

class CandidateMessageController extends Controller
{
    public function store(StoreMessageRequest $request, Candidate $candidate, MessagingService $messaging): RedirectResponse
    {
        $messaging->send(
            $candidate,
            $request->user(),
            $request->validated('body'),
            $request->boolean('is_internal'),
            $request->validated('application_id'),
        );

        return redirect()->to(route('candidates.show', $candidate).'#messages')
            ->with('status', $request->boolean('is_internal') ? 'Internal note saved.' : 'Message sent.');
    }
}
