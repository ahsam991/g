<x-layouts.crm title="New Application">
    <x-page-header title="New Application" subtitle="Start tracking a student's university application." />

    <form method="POST" action="{{ route('applications.store') }}" class="max-w-2xl space-y-5 rounded-2xl border border-line bg-white/80 p-6 shadow-sm backdrop-blur-sm">
        @csrf

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-input-label for="candidate_id" value="Student" />
                <select id="candidate_id" name="candidate_id" class="mt-1 block w-full rounded-xl border-line focus:border-blue focus:ring-blue" required>
                    <option value="">Select student…</option>
                    @foreach($candidates as $c)
                        <option value="{{ $c->id }}" {{ (old('candidate_id', $candidate?->id)) == $c->id ? 'selected' : '' }}>
                            {{ $c->first_name }} {{ $c->last_name }} ({{ $c->uid }})
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('candidate_id')" class="mt-2" />
            </div>

            <div class="sm:col-span-2">
                <x-input-label for="university_id" value="University" />
                <select id="university_id" name="university_id" class="mt-1 block w-full rounded-xl border-line focus:border-blue focus:ring-blue" required>
                    <option value="">Select university…</option>
                    @foreach($universities as $u)
                        <option value="{{ $u->id }}" {{ old('university_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('university_id')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="intake_month" value="Intake Month" />
                <select id="intake_month" name="intake_month" class="mt-1 block w-full rounded-xl border-line">
                    <option value="">Select…</option>
                    @foreach(['January','February','March','April','May','June','July','August','September','October','November','December'] as $month)
                        <option {{ old('intake_month') === $month ? 'selected' : '' }}>{{ $month }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <x-input-label for="intake_year" value="Intake Year" />
                <select id="intake_year" name="intake_year" class="mt-1 block w-full rounded-xl border-line">
                    <option value="">Select…</option>
                    @foreach(range(date('Y'), date('Y') + 3) as $yr)
                        <option {{ old('intake_year') == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <x-input-label for="notes" value="Initial Notes (optional)" />
                <textarea id="notes" name="notes" rows="3"
                          class="mt-1 block w-full rounded-xl border-line focus:border-blue focus:ring-blue"
                          placeholder="Any relevant context…">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="flex items-center gap-3 border-t border-line pt-4">
            <x-primary-button>Create Application</x-primary-button>
            <a href="{{ route('applications.index') }}" class="text-sm text-muted underline">Cancel</a>
        </div>
    </form>
</x-layouts.crm>
