@php
    $control = 'mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20';
    $unlinked = $documents->whereNotIn('id', $candidate->englishTests->pluck('candidate_document_id')->filter());
    $label = fn (string $type) => $type === 'MOI' ? 'MOI (Medium of Instruction letter)' : $type;
@endphp
<section id="english-tests" class="apple-card p-6"
         x-data="{ open: @js($errors->englishTest->any()), test: @js((string) old('type')), scores: @js(App\Models\EnglishTest::TYPES) }">
    <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
        <h3 class="apple-subheading text-base font-bold text-slate-900">English Language Tests
            <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600 tabular-nums">{{ $candidate->englishTests->count() }}</span>
        </h3>
        @can('manageExtras', $candidate)
            <button type="button" @click="open = ! open" :aria-expanded="open.toString()" x-text="open ? 'Close' : '+ Add English test'" class="apple-press text-xs font-semibold text-blue hover:text-blue-bright">+ Add English test</button>
        @endcan
    </div>

    @can('manageExtras', $candidate)
    <form method="POST" action="{{ route('candidates.english-tests.store', $candidate) }}" x-show="open" x-cloak class="mb-5 grid gap-3 rounded-xl border border-slate-200 bg-slate-50/70 p-4 sm:grid-cols-2">
        @csrf
        <label class="text-xs font-semibold text-slate-700">Test *
            <select name="type" required x-model="test" class="{{ $control }}">
                <option value="">Select...</option>
                @foreach(array_keys(App\Models\EnglishTest::TYPES) as $type)
                    <option value="{{ $type }}">{{ $label($type) }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-xs font-semibold text-slate-700" x-show="test !== 'MOI'">Overall score *
            <input name="overall" type="number" step="0.01" min="0" value="{{ old('overall') }}" class="{{ $control }}"
                   :max="scores[test] ?? 999" :required="test !== 'MOI'" :disabled="test === 'MOI'">
        </label>
        <label class="text-xs font-semibold text-slate-700">Test date
            <input name="test_date" type="date" value="{{ old('test_date') }}" class="{{ $control }}" onclick="this.showPicker?.()"
                   min="{{ now()->subYears(20)->addDay()->toDateString() }}" max="{{ now()->toDateString() }}">
        </label>
        <label class="text-xs font-semibold text-slate-700">Certificate number
            <input name="certificate_number" value="{{ old('certificate_number') }}" maxlength="80" class="{{ $control }}">
        </label>
        @include('candidates.partials.certificate-field')
        <x-input-error :messages="$errors->englishTest->all()" class="sm:col-span-2" />
        <div class="sm:col-span-2"><x-primary-button>Save English test</x-primary-button></div>
    </form>
    @endcan

    @if($candidate->englishTests->isEmpty() && $unlinked->isEmpty())
        <p class="py-4 text-center text-xs font-medium text-slate-400">No English tests recorded on this profile.</p>
    @endif

    <ul class="divide-y divide-slate-100 text-xs">
        @foreach($candidate->englishTests as $test)
            <li class="flex items-start justify-between gap-4 py-3">
                <div class="min-w-0">
                    <p class="font-semibold text-slate-800">{{ $label($test->type) }}</p>
                    <p class="mt-0.5 text-[11px] text-slate-500">{{ $test->test_date?->format('d M Y') ?? 'Date not recorded' }}{{ $test->certificate_number ? ' · No. '.$test->certificate_number : '' }}</p>
                    @if($test->document)
                        <a href="{{ route('admin.documents.preview', $test->document) }}" target="_blank" class="text-[11px] font-semibold text-blue hover:underline">View certificate</a>
                    @endif
                </div>
                <div class="shrink-0 text-right">
                    @if($test->overall !== null)
                        <span class="apple-heading text-xl font-bold text-blue tabular-nums">{{ (float) $test->overall }}</span>
                        <span class="block text-[11px] font-bold uppercase text-slate-400">Overall</span>
                    @endif
                    @can('manageExtras', $candidate)
                        <form method="POST" action="{{ route('candidates.english-tests.destroy', [$candidate, $test]) }}" x-data x-on:submit.prevent="confirm('Remove this English test?') && $el.submit()">
                            @csrf @method('DELETE')
                            <button type="submit" class="mt-1 text-xs font-semibold text-red-700 hover:underline">Remove</button>
                        </form>
                    @endcan
                </div>
            </li>
        @endforeach
        @include('candidates.partials.unlinked-certificates', ['documents' => $unlinked, 'noun' => 'test'])
    </ul>
</section>
