<x-layouts.crm title="Book appointment">
    <x-page-header title="Book appointment" subtitle="Enter the time in UK time. The student gets an email with a calendar invite if they have portal access." />

    <form method="POST" action="{{ route('appointments.store') }}" class="apple-card mx-auto max-w-2xl space-y-5 p-6">
        @csrf
        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-input-label for="candidate_id" value="Student *" class="text-xs font-semibold text-slate-700" />
                <select id="candidate_id" name="candidate_id" required class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                    <option value="">Select a student</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" @selected(old('candidate_id', $selectedStudent) == $student->id)>{{ $student->uid }} · {{ $student->first_name }} {{ $student->last_name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('candidate_id')" class="mt-1" />
            </div>
            <div class="sm:col-span-2">
                <x-input-label for="consultant_id" value="Consultant *" class="text-xs font-semibold text-slate-700" />
                <select id="consultant_id" name="consultant_id" required class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                    @foreach($consultants as $consultant)
                        <option value="{{ $consultant->id }}" @selected(old('consultant_id', auth()->id()) == $consultant->id)>{{ $consultant->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="date" value="Date *" class="text-xs font-semibold text-slate-700" />
                <x-text-input id="date" name="date" type="date" :min="now(config('app.display_timezone'))->toDateString()" class="mt-1.5 block w-full text-sm" :value="old('date')" required />
                <x-input-error :messages="$errors->get('date')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="time" value="Time (UK) *" class="text-xs font-semibold text-slate-700" />
                <x-text-input id="time" name="time" type="time" step="900" class="mt-1.5 block w-full text-sm" :value="old('time')" required />
                <x-input-error :messages="$errors->get('time')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="duration" value="Length *" class="text-xs font-semibold text-slate-700" />
                <select id="duration" name="duration" class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                    @foreach([15, 30, 45, 60, 90] as $minutes)
                        <option value="{{ $minutes }}" @selected(old('duration', 30) == $minutes)>{{ $minutes }} minutes</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="mode" value="How *" class="text-xs font-semibold text-slate-700" />
                <select id="mode" name="mode" class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                    @foreach(App\Models\Appointment::MODES as $value => $label)
                        <option value="{{ $value }}" @selected(old('mode') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <x-input-label for="notes" value="Notes" class="text-xs font-semibold text-slate-700" />
                <textarea id="notes" name="notes" rows="3" maxlength="2000" class="mt-1.5 block w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">{{ old('notes') }}</textarea>
            </div>
        </div>
        <div class="flex justify-end gap-3">
            <a href="{{ route('appointments.index') }}" class="inline-flex min-h-[44px] items-center text-sm font-semibold text-slate-600 hover:text-slate-900">Cancel</a>
            <x-primary-button>Book appointment</x-primary-button>
        </div>
    </form>
</x-layouts.crm>
