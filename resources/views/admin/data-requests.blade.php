<x-layouts.crm title="Data requests">
    <x-page-header title="Data requests" subtitle="Students' requests to erase their personal data (UK GDPR). Reply within one month." />

    @if($requests->isEmpty())
        <x-empty-state title="No data requests" description="Requests that students make from their portal appear here." />
    @else
        <div class="apple-card overflow-hidden">
            <ul class="divide-y divide-slate-100">
                @foreach($requests as $item)
                    <li class="grid gap-3 p-4 lg:grid-cols-[1fr_auto] lg:items-start">
                        <div class="min-w-0 text-sm">
                            <p class="font-semibold text-slate-900">{{ $item->candidate->uid }} · {{ $item->candidate->first_name }} {{ $item->candidate->last_name }}</p>
                            <p class="text-xs text-slate-600">Erasure request · {{ $item->created_at->format('j M Y') }}</p>
                            @if($item->reason)<p class="mt-1 break-words text-xs text-slate-700">“{{ $item->reason }}”</p>@endif
                            @if($item->response)<p class="mt-1 break-words text-xs text-slate-600">Response: {{ $item->response }}</p>@endif
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-status-badge :status="$item->status" :tone="['pending' => 'warning', 'completed' => 'success', 'rejected' => 'danger'][$item->status] ?? null" />
                            @if($item->status === 'pending')
                                <a href="{{ route('candidates.gdpr-export', $item->candidate) }}" class="inline-flex min-h-[44px] items-center rounded-xl border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-700 hover:bg-slate-50">Export first</a>
                                <form method="POST" action="{{ route('admin.data-requests.approve', $item) }}" x-data x-on:submit.prevent="confirm('Erase this student\'s personal data and files? This cannot be undone.') && $el.submit()">@csrf
                                    <button type="submit" class="min-h-[44px] rounded-xl bg-red-700 px-3 text-xs font-semibold text-white">Erase data</button>
                                </form>
                                <form method="POST" action="{{ route('admin.data-requests.reject', $item) }}" class="flex items-center gap-2">@csrf
                                    <label class="sr-only" for="response-{{ $item->id }}">Reason for rejecting</label>
                                    <input id="response-{{ $item->id }}" name="response" required maxlength="1000" placeholder="Reason, e.g. visa in progress" class="w-48 rounded-lg border border-slate-200 px-2 py-2 text-xs">
                                    <button type="submit" class="min-h-[44px] px-2 text-xs font-semibold text-slate-700 hover:underline">Reject</button>
                                </form>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="mt-4">{{ $requests->links() }}</div>
    @endif
</x-layouts.crm>
