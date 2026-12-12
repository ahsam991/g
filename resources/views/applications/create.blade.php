<x-layouts.crm title="New Application">
    <div class="mb-4">
        <a href="{{ route('applications.index') }}" class="apple-press inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            <span>Back to Applications</span>
        </a>
    </div>

    <x-page-header title="Initiate University Application" subtitle="Start an application for a student." />

    <form method="POST" action="{{ route('applications.store') }}" class="apple-card max-w-2xl p-6 sm:p-8 space-y-6">
        @csrf

        <div class="space-y-5">
            <div>
                <x-input-label for="candidate_id" value="Select Candidate *" class="text-xs font-semibold text-slate-700" />
                <select id="candidate_id" name="candidate_id" class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 px-3.5 py-2.5 text-xs font-medium text-slate-800 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20" required>
                    <option value="">Choose registered student…</option>
                    @foreach($candidates as $c)
                        <option value="{{ $c->id }}" {{ (old('candidate_id', $candidate?->id)) == $c->id ? 'selected' : '' }}>
                            {{ $c->first_name }} {{ $c->last_name }} ({{ $c->uid }})
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('candidate_id')" class="mt-1.5" />
            </div>

            <div>
                <x-input-label for="university_id" value="Target Institution *" class="text-xs font-semibold text-slate-700" />
                <select id="university_id" name="university_id" class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 px-3.5 py-2.5 text-xs font-medium text-slate-800 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20" required>
                    <option value="">Select partner university…</option>
                    @foreach($universities as $u)
                        <option value="{{ $u->id }}" {{ old('university_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('university_id')" class="mt-1.5" />
            </div>

            <div>
                <x-input-label for="course_id" value="Course (optional)" class="text-xs font-semibold text-slate-700" />
                <select id="course_id" name="course_id" class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 px-3.5 py-2.5 text-xs font-medium text-slate-800 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                    <option value="">No specific course yet</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" data-university="{{ $course->university_id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>{{ $course->name }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-[11px] text-slate-500">Shows the course's required documents on the application.</p>
                <x-input-error :messages="$errors->get('course_id')" class="mt-1.5" />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="intake_month" value="Target Intake Month" class="text-xs font-semibold text-slate-700" />
                    <select id="intake_month" name="intake_month" class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 px-3.5 py-2.5 text-xs font-medium text-slate-800 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                        <option value="">Select month…</option>
                        @foreach(['January','February','March','April','May','June','July','August','September','October','November','December'] as $month)
                            <option {{ old('intake_month') === $month ? 'selected' : '' }}>{{ $month }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="intake_year" value="Target Year" class="text-xs font-semibold text-slate-700" />
                    <select id="intake_year" name="intake_year" class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 px-3.5 py-2.5 text-xs font-medium text-slate-800 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                        <option value="">Select year…</option>
                        @foreach(range(date('Y'), date('Y') + 3) as $yr)
                            <option {{ old('intake_year') == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <x-input-label for="notes" value="Case / Application Notes" class="text-xs font-semibold text-slate-700" />
                <textarea id="notes" name="notes" rows="3"
                          class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 p-3 text-xs font-medium text-slate-800 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20"
                          placeholder="Initial course choice, condition notes, or deadline information…">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="flex items-center gap-3 pt-3 border-t border-slate-100">
            <x-primary-button>Create Application</x-primary-button>
            <x-secondary-button :href="route('applications.index')">Cancel</x-secondary-button>
        </div>
    </form>
</x-layouts.crm>
