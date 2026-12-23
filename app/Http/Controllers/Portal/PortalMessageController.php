<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMessageRequest;
use App\Services\MessagingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalMessageController extends Controller
{
    public function index(Request $request): View
    {
        $candidate = $request->user()->candidate;
        abort_if($candidate === null, 404);

        $candidate->messages()->visibleToStudent()->whereNull('read_by_student_at')->update(['read_by_student_at' => now()]);

        return view('portal.messages', [
            'candidate' => $candidate->load('consultant:id,name'),
            'messages' => $candidate->messages()->visibleToStudent()->with('sender:id,name,role_id')->get(),
        ]);
    }

    public function store(StoreMessageRequest $request, MessagingService $messaging): RedirectResponse
    {
        $messaging->send($request->user()->candidate, $request->user(), $request->validated('body'));

        return redirect()->route('portal.messages')->with('status', 'Message sent to your consultant.');
    }
}
