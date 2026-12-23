<x-layouts.portal title="Privacy">
    <h1 class="text-3xl">Your data</h1>
    <p class="mt-1 max-w-2xl text-sm text-slate-600">Under UK GDPR you can download a copy of your data at any time, and ask us to delete it.</p>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="apple-card p-6" aria-labelledby="download-heading">
            <h2 id="download-heading" class="text-xl">Download my data</h2>
            <p class="mt-2 text-sm text-slate-600">A ZIP file with your details, applications, messages and the documents on your record.</p>
            <a href="{{ route('portal.privacy.download') }}" class="mt-4 inline-flex min-h-[44px] items-center rounded-xl bg-teal px-5 text-sm font-semibold text-white hover:bg-teal-deep">Download ZIP</a>
        </section>

        <section class="apple-card p-6" aria-labelledby="erase-heading">
            <h2 id="erase-heading" class="text-xl">Ask us to delete my data</h2>
            <p class="mt-2 text-sm text-slate-600">We remove your personal details and files. Invoices are kept in anonymised form because the law requires us to keep financial records.</p>
            <form method="POST" action="{{ route('portal.privacy.erasure') }}" class="mt-4 grid gap-3" x-data x-on:submit.prevent="confirm('Send a request to delete your data?') && $el.submit()">
                @csrf
                <label for="reason" class="text-sm font-semibold text-slate-800">Reason (optional)</label>
                <textarea id="reason" name="reason" rows="3" maxlength="1000" class="block w-full rounded-xl border border-slate-200 px-3 py-2 text-base"></textarea>
                <div><button type="submit" class="min-h-[44px] rounded-xl border border-red-700 px-5 text-sm font-semibold text-red-800 hover:bg-red-50">Send deletion request</button></div>
            </form>
        </section>
    </div>

    @if($requests->isNotEmpty())
        <section class="mt-8" aria-labelledby="history-heading">
            <h2 id="history-heading" class="text-xl">Your requests</h2>
            <ul class="mt-3 space-y-2 text-sm">
                @foreach($requests as $item)
                    <li class="apple-card p-4">
                        <span class="font-semibold text-slate-900">{{ $item->created_at->format('j M Y') }} · {{ ucfirst($item->status) }}</span>
                        @if($item->response)<span class="block text-slate-600">{{ $item->response }}</span>@endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</x-layouts.portal>
