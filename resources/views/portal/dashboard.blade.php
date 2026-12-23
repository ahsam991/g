<x-layouts.portal title="Overview">
    <p class="text-xs font-semibold uppercase tracking-widest text-gold">{{ $candidate->uid }}</p>
    <h1 class="mt-1 text-3xl">Welcome, {{ $candidate->first_name }}</h1>
    <p class="mt-1 text-sm text-slate-600">
        @if($candidate->consultant)
            Your consultant is <strong>{{ $candidate->consultant->name }}</strong>.
        @else
            A consultant will be assigned to you soon.
        @endif
    </p>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="apple-card p-6" aria-labelledby="apps-heading">
            <h2 id="apps-heading" class="text-xl">Your applications</h2>
            <ul class="mt-3 divide-y divide-slate-100">
                @forelse($candidate->applications as $application)
                    <li class="flex flex-wrap items-center justify-between gap-2 py-3 text-sm">
                        <span class="min-w-0 break-words">
                            <span class="block font-semibold text-slate-900">{{ $application->university?->name }}</span>
                            <span class="text-slate-600">{{ $application->course?->name ?? 'Course to be confirmed' }}</span>
                        </span>
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ App\Models\Application::STATUS_COLORS[$application->status] ?? 'bg-slate-100 text-slate-800' }}">{{ App\Models\Application::STATUS_LABELS[$application->status] ?? $application->status }}</span>
                    </li>
                @empty
                    <li class="py-3 text-sm text-slate-600">No applications yet. Your consultant will start them with you.</li>
                @endforelse
            </ul>
        </section>

        <section class="apple-card p-6" aria-labelledby="next-heading">
            <h2 id="next-heading" class="text-xl">Coming up</h2>
            <ul class="mt-3 divide-y divide-slate-100">
                @forelse($appointments as $appointment)
                    <li class="py-3 text-sm">
                        <span class="block font-semibold text-slate-900">{{ $appointment->starts_at->copy()->setTimezone(config('app.display_timezone'))->format('l j F, H:i') }} (UK time)</span>
                        <span class="text-slate-600">With {{ $appointment->consultant->name }}</span>
                    </li>
                @empty
                    <li class="py-3 text-sm text-slate-600">No appointments booked.</li>
                @endforelse
            </ul>
            <div class="mt-4 flex flex-wrap gap-3">
                <a href="{{ route('portal.appointments') }}" class="inline-flex min-h-[44px] items-center rounded-xl bg-[#8B6508] px-4 text-sm font-semibold text-white hover:bg-[#B8860B]">Book an appointment</a>
                <a href="{{ route('portal.messages') }}" class="inline-flex min-h-[44px] items-center rounded-xl border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-800 hover:bg-slate-50">
                    Messages @if($unreadMessages)<span class="ml-2 rounded-full bg-red-700 px-2 text-xs text-white">{{ $unreadMessages }} new</span>@endif
                </a>
            </div>
        </section>

        <section class="apple-card p-6 lg:col-span-2" aria-labelledby="docs-heading">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <h2 id="docs-heading" class="text-xl">Your documents</h2>
                <span class="text-sm text-slate-600">{{ $documents->where('status', 'verified')->count() }} of {{ $documents->count() }} verified</span>
            </div>
            <ul class="mt-3 grid gap-x-6 sm:grid-cols-2">
                @foreach($documents as $doc)
                    <li class="flex items-center justify-between gap-3 border-b border-slate-100 py-2.5 text-sm">
                        <span class="text-slate-800">{{ $doc['name'] }}@if($doc['required'])<span class="text-slate-500"> (required)</span>@endif</span>
                        <span @class([
                            'rounded-full px-2.5 py-0.5 text-xs font-semibold',
                            'bg-emerald-50 text-emerald-800' => $doc['status'] === 'verified',
                            'bg-amber-50 text-amber-800' => $doc['status'] === 'pending',
                            'bg-red-50 text-red-800' => $doc['status'] === 'rejected',
                            'bg-slate-100 text-slate-700' => $doc['status'] === 'missing',
                        ])>{{ ucfirst($doc['status']) }}</span>
                    </li>
                @endforeach
            </ul>
            <p class="mt-3 text-xs text-slate-600">Send documents to your consultant through Messages, or bring them to your appointment. Online upload is coming to the portal.</p>
        </section>
    </div>
</x-layouts.portal>
