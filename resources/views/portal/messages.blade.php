<x-layouts.portal title="Messages">
    <h1 class="text-3xl">Messages</h1>
    <p class="mt-1 text-sm text-slate-600">{{ $candidate->consultant ? 'Your conversation with '.$candidate->consultant->name.'.' : 'Your conversation with the Global Consultancy team.' }}</p>

    <ol class="mt-6 space-y-3">
        @forelse($messages as $message)
            @php($mine = $message->sender_id === auth()->id())
            <li class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[85%] rounded-2xl px-4 py-3 {{ $mine ? 'bg-teal text-white' : 'border border-slate-200 bg-white text-slate-900' }}">
                    <p class="text-xs font-semibold {{ $mine ? 'text-white/90' : 'text-slate-600' }}">{{ $mine ? 'You' : ($message->sender?->name ?? 'Global Consultancy') }} · {{ $message->created_at->setTimezone(config('app.display_timezone'))->format('j M, H:i') }}</p>
                    <p class="mt-1 whitespace-pre-line break-words text-sm">{{ $message->body }}</p>
                </div>
            </li>
        @empty
            <li class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-600">No messages yet. Write to your consultant below.</li>
        @endforelse
    </ol>

    <form method="POST" action="{{ route('portal.messages.store') }}" class="apple-card mt-6 grid gap-3 p-5">
        @csrf
        <label for="body" class="text-sm font-semibold text-slate-800">Write a message</label>
        <textarea id="body" name="body" rows="4" required maxlength="5000" class="block w-full rounded-xl border border-slate-200 px-3 py-2 text-base focus:border-teal focus:ring-2 focus:ring-teal/20">{{ old('body') }}</textarea>
        <x-input-error :messages="$errors->get('body')" />
        <div><button type="submit" class="min-h-[44px] rounded-xl bg-teal px-5 text-sm font-semibold text-white hover:bg-teal-deep">Send message</button></div>
    </form>
</x-layouts.portal>
