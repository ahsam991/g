@php
    $control = 'mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20';
    $unlinked = $documents->whereNotIn('id', $candidate->qualifications->pluck('candidate_document_id')->filter());
@endphp
<section id="qualifications" class="apple-card p-6" x-data="{ open: @js($errors->qualification->any()) }">
    <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
        <h3 class="apple-subheading text-base font-bold text-slate-900">Academic Qualifications
            <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600 tabular-nums">{{ $candidate->qualifications->count() }}</span>
        </h3>
        @can('manageExtras', $candidate)
            <button type="button" @click="open = ! open" :aria-expanded="open.toString()" x-text="open ? 'Close' : '+ Add qualification'" class="apple-press text-xs font-semibold text-blue hover:text-blue-bright">+ Add qualification</button>
        @endcan
    </div>

    @can('manageExtras', $candidate)
    <form method="POST" action="{{ route('candidates.qualifications.store', $candidate) }}" x-show="open" x-cloak class="mb-5 grid gap-3 rounded-xl border border-slate-200 bg-slate-50/70 p-4 sm:grid-cols-2">
        @csrf
        <label class="text-xs font-semibold text-slate-700">Level *
            <select name="level" required class="{{ $control }}">
                <option value="">Select...</option>
                @foreach(App\Models\Candidate::ACADEMIC_LEVELS as $level)
                    <option value="{{ $level }}" @selected(old('level') === $level)>{{ $level }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-xs font-semibold text-slate-700">Institution or board *
            <input name="institution" value="{{ old('institution') }}" required maxlength="255" class="{{ $control }}">
        </label>
        <label class="text-xs font-semibold text-slate-700">Subject or group
            <input name="subject" value="{{ old('subject') }}" maxlength="255" class="{{ $control }}">
        </label>
        <label class="text-xs font-semibold text-slate-700">Grade or GPA
            <input name="grade" value="{{ old('grade') }}" maxlength="40" class="{{ $control }}">
        </label>
        <label class="text-xs font-semibold text-slate-700">Year completed
            <input name="end_year" type="number" value="{{ old('end_year') }}" min="1950" max="{{ now()->year + 8 }}" class="{{ $control }}">
        </label>
        @include('candidates.partials.certificate-field')
        <x-input-error :messages="$errors->qualification->all()" class="sm:col-span-2" />
        <div class="sm:col-span-2"><x-primary-button>Save qualification</x-primary-button></div>
    </form>
    @endcan

    @if($candidate->qualifications->isEmpty() && $unlinked->isEmpty())
        <p class="py-4 text-center text-xs font-medium text-slate-400">No qualifications recorded on this profile.</p>
    @endif

    <ul class="divide-y divide-slate-100 text-xs">
        @foreach($candidate->qualifications as $qualification)
            <li class="flex items-start justify-between gap-4 py-3">
                <div class="min-w-0">
                    <p class="font-semibold text-slate-800">{{ $qualification->level }}{{ $qualification->subject ? ' in '.$qualification->subject : '' }}</p>
                    <p class="mt-0.5 text-[11px] text-slate-500">{{ $qualification->institution }}</p>
                    @if($qualification->document)
                        <a href="{{ route('admin.documents.preview', $qualification->document) }}" target="_blank" class="text-[11px] font-semibold text-blue hover:underline">View certificate</a>
                    @endif
                </div>
                <div class="shrink-0 text-right">
                    @if($qualification->grade)
                        <span class="inline-block rounded-md bg-blue/10 px-2 py-0.5 text-[11px] font-bold text-blue">{{ $qualification->grade }}</span>
                    @endif
                    @if($qualification->end_year)
                        <p class="mt-0.5 text-[11px] text-slate-400">Completed {{ $qualification->end_year }}</p>
                    @endif
                    @can('manageExtras', $candidate)
                        <form method="POST" action="{{ route('candidates.qualifications.destroy', [$candidate, $qualification]) }}" x-data x-on:submit.prevent="confirm('Remove this qualification?') && $el.submit()">
                            @csrf @method('DELETE')
                            <button type="submit" class="mt-1 text-xs font-semibold text-red-700 hover:underline">Remove</button>
                        </form>
                    @endcan
                </div>
            </li>
        @endforeach
        @include('candidates.partials.unlinked-certificates', ['documents' => $unlinked, 'noun' => 'qualification'])
    </ul>
</section>
