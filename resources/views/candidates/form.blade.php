<x-layouts.crm :title="$candidate->exists ? 'Edit student' : 'Add student'">
    <div class="mb-4">
        <a href="{{ $candidate->exists ? route('candidates.show', $candidate) : route('candidates.index') }}" class="apple-press inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            <span>Back to {{ $candidate->exists ? 'Student Record' : 'Student List' }}</span>
        </a>
    </div>

    <x-page-header :title="$candidate->exists ? 'Edit: '.$candidate->full_name : 'Register New Student'"
                   subtitle="Name and email are required. You can fill in the rest later." />

    @if(session('duplicates'))
        <div class="mb-6 rounded-2xl border border-amber-300 bg-amber-50/80 p-5 shadow-sm backdrop-blur-sm">
            <div class="flex items-start gap-3">
                <div class="grid h-6 w-6 place-items-center rounded-full bg-amber-500 text-white shrink-0 mt-0.5">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008Z"/></svg>
                </div>
                <div>
                    <p class="font-bold text-amber-900 text-xs">Duplicate Candidate Matches Flagged</p>
                    <ul class="mt-2 space-y-1 text-xs text-amber-800">
                        @foreach(session('duplicates') as $match)
                            <li>
                                <a href="{{ route('candidates.show', $match['candidate']) }}" target="_blank" class="font-semibold underline hover:text-amber-950">
                                    {{ $match['candidate']->full_name }} ({{ $match['candidate']->uid }})
                                </a>
                                <span class="text-amber-700/80">&mdash; {{ $match['reason'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-2 text-[11px] font-medium text-amber-800">Clicking save again will proceed with registration despite the duplicate flag.</p>
                </div>
            </div>
        </div>
    @endif

    <form method="POST"
          action="{{ $candidate->exists ? route('candidates.update', $candidate) : route('candidates.store') }}"
          class="space-y-6 max-w-4xl">
        @csrf
        @if($candidate->exists) @method('PUT') @endif
        @if(session('duplicates')) <input type="hidden" name="confirm_duplicate" value="1"> @endif

        {{-- Personal Details --}}
        <div class="apple-card p-6" x-data="{ studentType: @js(old('student_type', $candidate->student_type)) }">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-3 mb-5">
                <span class="grid h-6 w-6 place-items-center rounded-lg bg-blue/10 text-xs font-bold text-blue">1</span>
                <h3 class="apple-subheading text-base font-bold text-slate-900">Personal & Identity Information</h3>
            </div>

            <fieldset class="mb-6">
                <legend class="text-xs font-semibold text-slate-700">Student type</legend>
                <div class="mt-2 flex flex-wrap gap-3">
                    @foreach(App\Models\Candidate::STUDENT_TYPES as $value => $label)
                        <label class="inline-flex min-h-[44px] cursor-pointer items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 has-[:checked]:border-blue has-[:checked]:bg-blue/5">
                            <input type="radio" name="student_type" value="{{ $value }}" x-model="studentType" class="text-blue focus:ring-blue/30">
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
                <p class="mt-2 text-xs text-slate-500">Home students live in the UK with a British, EU settled or pre-settled passport, or ILR.</p>
                <x-input-error :messages="$errors->get('student_type')" class="mt-1" />
            </fieldset>

            {{-- Same limits as CandidateRequest. They also stop the browser accepting a year longer than four digits. --}}
            @php($dateLimits = [
                'date_of_birth' => [now()->subYears(100)->addDay()->toDateString(), now()->subYears(10)->subDay()->toDateString()],
                'passport_expiry' => [now()->addDay()->toDateString(), now()->addYears(15)->subDay()->toDateString()],
            ])
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach([
                    'first_name' => ['First name', 'text', true],
                    'last_name' => ['Last name', 'text', true],
                    'email' => ['Email address', 'email', true],
                    'phone' => ['Primary phone', 'text', false],
                    'alt_phone' => ['Alternative phone', 'text', false],
                    'date_of_birth' => ['Date of birth', 'date', false],
                    'nationality' => ['Nationality', 'text', false],
                    'country_of_residence' => ['Country of residence', 'text', false],
                    'passport_number' => ['Passport number', 'text', false],
                    'passport_expiry' => ['Passport expiry', 'date', false],
                ] as $field => [$label, $type, $required])
                    <div @if(in_array($field, ['country_of_residence', 'passport_number', 'passport_expiry'])) x-show="studentType !== 'home'" x-cloak @endif>
                        <x-input-label :for="$field" :value="$label . ($required ? ' *' : '')" class="text-xs font-semibold text-slate-700" />
                        <x-text-input :id="$field" :name="$field" :type="$type" class="mt-1.5 block w-full text-xs font-medium"
                                      :value="old($field, $type === 'date' ? $candidate->{$field}?->format('Y-m-d') : $candidate->{$field})"
                                      :required="$required"
                                      :min="$dateLimits[$field][0] ?? null" :max="$dateLimits[$field][1] ?? null"
                                      :onclick="$type === 'date' ? 'this.showPicker?.()' : null"
                                      x-bind:disabled="{{ $field === 'passport_expiry' ? 'studentType === \'home\'' : 'false' }}" />
                        <x-input-error :messages="$errors->get($field)" class="mt-1" />
                    </div>
                @endforeach

                <div>
                    <x-input-label for="gender" value="Gender" class="text-xs font-semibold text-slate-700" />
                    <select id="gender" name="gender" class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                        <option value="">Not stated</option>
                        @foreach(['male' => 'Male', 'female' => 'Female', 'other' => 'Other', 'prefer_not_to_say' => 'Prefer not to say'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('gender', $candidate->gender) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Home students: UK residence details --}}
            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3" x-show="studentType === 'home'" x-cloak>
                <div>
                    <x-input-label for="uk_postcode" value="UK postcode" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="uk_postcode" name="uk_postcode" type="text" class="mt-1.5 block w-full text-xs font-medium"
                                  :value="old('uk_postcode', $candidate->uk_postcode)" />
                    <x-input-error :messages="$errors->get('uk_postcode')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="settlement_status" value="Settlement status" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="settlement_status" name="settlement_status" type="text" class="mt-1.5 block w-full text-xs font-medium"
                                  :value="old('settlement_status', $candidate->settlement_status)" placeholder="British, settled, pre-settled or ILR" />
                    <x-input-error :messages="$errors->get('settlement_status')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="share_code" value="Share code" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="share_code" name="share_code" type="text" class="mt-1.5 block w-full text-xs font-medium"
                                  :value="old('share_code', $candidate->share_code)" />
                    <x-input-error :messages="$errors->get('share_code')" class="mt-1" />
                </div>
            </div>
        </div>

        {{-- Study Plan --}}
        <div class="apple-card p-6">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-3 mb-5">
                <span class="grid h-6 w-6 place-items-center rounded-lg bg-blue/10 text-xs font-bold text-blue">2</span>
                <h3 class="apple-subheading text-base font-bold text-slate-900">Academic Intent & Budget</h3>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach([
                    'preferred_destination' => 'Target Destination',
                    'preferred_subject' => 'Major Subject',
                ] as $field => $label)
                    <div>
                        <x-input-label :for="$field" :value="$label" class="text-xs font-semibold text-slate-700" />
                        <x-text-input :id="$field" :name="$field" class="mt-1.5 block w-full text-xs font-medium"
                                      :value="old($field, $candidate->{$field})" />
                    </div>
                @endforeach

                @foreach([
                    'preferred_level' => ['Academic Level', App\Models\Candidate::ACADEMIC_LEVELS],
                    'preferred_intake' => ['Preferred Intake', App\Models\Candidate::intakeOptions()],
                ] as $field => [$label, $options])
                    @php($saved = $candidate->{$field})
                    <div>
                        <x-input-label :for="$field" :value="$label" class="text-xs font-semibold text-slate-700" />
                        <select id="{{ $field }}" name="{{ $field }}" class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                            <option value="">Select...</option>
                            @if($saved && ! in_array($saved, $options, true))
                                <option value="{{ $saved }}" @selected(old($field, $saved) === $saved)>{{ $saved }} (old value, not in the list)</option>
                            @endif
                            @foreach($options as $option)
                                <option value="{{ $option }}" @selected(old($field, $saved) === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get($field)" class="mt-1" />
                    </div>
                @endforeach

                <div>
                    <x-input-label for="budget_per_year" value="Annual Tuition Budget" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="budget_per_year" name="budget_per_year" type="number" step="0.01"
                                  class="mt-1.5 block w-full text-xs font-medium" :value="old('budget_per_year', $candidate->budget_per_year)" />
                </div>

                <div>
                    <x-input-label for="budget_currency" value="Budget Currency" class="text-xs font-semibold text-slate-700" />
                    <select id="budget_currency" name="budget_currency" class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                        <option value="">Not set</option>
                        @foreach(settings('finance.currencies', ['GBP']) as $currency)
                            <option value="{{ $currency }}" @selected(old('budget_currency', $candidate->budget_currency) === $currency)>{{ $currency }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Assignment & Status --}}
        <div class="apple-card p-6">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-3 mb-5">
                <span class="grid h-6 w-6 place-items-center rounded-lg bg-blue/10 text-xs font-bold text-blue">3</span>
                <h3 class="apple-subheading text-base font-bold text-slate-900">Ownership & Counseling Notes</h3>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @can('assign', App\Models\Candidate::class)
                    <div>
                        <x-input-label for="assigned_to" value="Assigned Consultant" class="text-xs font-semibold text-slate-700" />
                        <select id="assigned_to" name="assigned_to" class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                            <option value="">Unassigned</option>
                            @foreach($consultants as $consultant)
                                <option value="{{ $consultant->id }}" @selected(old('assigned_to', $candidate->assigned_to) == $consultant->id)>{{ $consultant->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endcan

                <div>
                    <x-input-label for="branch_id" value="Branch Office" class="text-xs font-semibold text-slate-700" />
                    <select id="branch_id" name="branch_id" class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                        <option value="">No office set</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(old('branch_id', $candidate->branch_id) == $branch->id)>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-slate-500">The office that handles this student. {{ $candidate->exists ? '' : 'Starts as your own office.' }}</p>
                </div>

                <div>
                    <x-input-label for="status" value="Student Status" class="text-xs font-semibold text-slate-700" />
                    <select id="status" name="status" class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                        @foreach(['new', 'in_progress', 'applied', 'enrolled', 'lost'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $candidate->status ?? 'new') === $status)>{{ Str::headline($status) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="source" value="Acquisition Channel" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="source" name="source" class="mt-1.5 block w-full text-xs font-medium" :value="old('source', $candidate->source)" />
                </div>
            </div>

            <div class="mt-5">
                <x-input-label for="notes" value="Case Notes" class="text-xs font-semibold text-slate-700" />
                <textarea id="notes" name="notes" rows="3"
                          class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 p-3 text-xs font-medium text-slate-800 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20"
                          placeholder="Counseling background, prerequisites, or special circumstances...">{{ old('notes', $candidate->notes) }}</textarea>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <x-primary-button>{{ $candidate->exists ? 'Save Student Details' : 'Create Student Record' }}</x-primary-button>
            <x-secondary-button :href="$candidate->exists ? route('candidates.show', $candidate) : route('candidates.index')">Cancel</x-secondary-button>
        </div>
    </form>
</x-layouts.crm>
