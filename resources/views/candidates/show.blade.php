<x-layouts.crm :title="$candidate->full_name">
    {{-- Header Banner Card --}}
    <div class="apple-card mb-6 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="grid h-14 w-14 place-items-center rounded-2xl bg-gradient-to-tr from-blue to-blue-bright text-lg font-bold text-white shadow-md ring-2 ring-white">
                    {{ Str::upper(Str::substr($candidate->first_name, 0, 1)) }}{{ Str::upper(Str::substr($candidate->last_name, 0, 1)) }}
                </div>
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h1 class="apple-heading text-2xl font-bold tracking-tight text-slate-900">{{ $candidate->full_name }}</h1>
                        <x-status-badge :status="$candidate->status" />
                        @if($candidate->isArchived())
                            <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-800 ring-1 ring-amber-300">Archived</span>
                        @endif
                    </div>
                    <div class="mt-1 flex items-center gap-2 text-xs text-slate-500 font-medium">
                        <span class="font-mono bg-slate-100 px-2 py-0.5 rounded-md text-slate-700 font-semibold">{{ $candidate->uid }}</span>
                        <span>&bull;</span>
                        <span>Registered {{ $candidate->created_at->format('d M Y') }}</span>
                        <span>&bull;</span>
                        <span>{{ $candidate->preferred_destination ?? 'No destination set' }}</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @can('documents.view')
                    <x-secondary-button :href="route('admin.documents.candidate', $candidate)">
                        <svg class="h-3.5 w-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75"/></svg>
                        <span>Documents</span>
                    </x-secondary-button>
                @endcan

                @can('update', $candidate)
                    <x-secondary-button :href="route('candidates.edit', $candidate)">
                        <svg class="h-3.5 w-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125"/></svg>
                        <span>Edit</span>
                    </x-secondary-button>
                @endcan

                @can('archive', $candidate)
                    <form method="POST" action="{{ route($candidate->isArchived() ? 'candidates.restore' : 'candidates.archive', $candidate) }}">
                        @csrf
                        <button type="submit" class="apple-press inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white/90 px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition-all">
                            {{ $candidate->isArchived() ? 'Restore Student' : 'Archive' }}
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </div>

    @if($candidate->isArchived())
        <div class="mb-6 rounded-2xl border border-amber-200/80 bg-amber-50/80 p-4 text-xs font-medium text-amber-900 shadow-sm backdrop-blur-sm">
            <div class="flex items-center gap-2">
                <svg class="h-4 w-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
                <span>This student record is currently archived. New applications or document changes are locked until restored.</span>
            </div>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Primary 2-column content --}}
        <div class="space-y-6 lg:col-span-2">
            {{-- Personal Details --}}
            <section class="apple-card p-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <h3 class="apple-subheading text-base font-bold text-slate-900">Personal & Identification</h3>
                    <span class="apple-caption text-[11px] text-slate-400">Verified identity</span>
                </div>

                <dl class="grid gap-4 sm:grid-cols-2 text-xs">
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Email Address</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $candidate->email ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Phone Number</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $candidate->phone ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Date of Birth</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $candidate->date_of_birth?->format('d M Y') ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Nationality</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $candidate->nationality ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Student type</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ \App\Models\Candidate::STUDENT_TYPES[$candidate->student_type] ?? 'Not set' }}</dd>
                    </div>
                    @if($candidate->student_type === 'home')
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">UK postcode</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $candidate->uk_postcode ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Settlement status</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $candidate->settlement_status ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Share code</dt>
                        <dd class="mt-1 font-mono font-semibold text-slate-800">{{ $candidate->share_code ?: '—' }}</dd>
                    </div>
                    @endif
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Passport Number</dt>
                        <dd class="mt-1 font-mono font-semibold text-slate-800">{{ $candidate->maskedPassport() ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Passport Expiry</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $candidate->passport_expiry?->format('d M Y') ?: '—' }}</dd>
                    </div>
                </dl>
            </section>

            {{-- Study Plan --}}
            <section class="apple-card p-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <h3 class="apple-subheading text-base font-bold text-slate-900">Academic Intent & Preferences</h3>
                    <span class="apple-caption text-[11px] text-slate-400">Study plan</span>
                </div>

                <dl class="grid gap-4 sm:grid-cols-2 text-xs">
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Target Destination</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $candidate->preferred_destination ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Target Level</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $candidate->preferred_level ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Target Subject</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $candidate->preferred_subject ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Preferred Intake</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $candidate->preferred_intake ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Annual Budget</dt>
                        <dd class="mt-1 font-semibold text-slate-800">
                            {{ $candidate->budget_per_year ? $candidate->budget_currency.' '.number_format((float) $candidate->budget_per_year) : '—' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Lead Source</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $candidate->source ?: 'Direct' }}</dd>
                    </div>
                </dl>
            </section>

            {{-- Qualifications --}}
            <section class="apple-card p-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <h3 class="apple-subheading text-base font-bold text-slate-900">Academic Qualifications</h3>
                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600 tabular-nums">{{ $candidate->qualifications->count() }}</span>
                </div>

                @if($candidate->qualifications->isEmpty())
                    <p class="py-4 text-center text-xs font-medium text-slate-400">No prior qualifications recorded on this profile.</p>
                @else
                    <ul class="divide-y divide-slate-100 text-xs">
                        @foreach($candidate->qualifications as $qualification)
                            <li class="py-3 flex items-start justify-between gap-4">
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $qualification->level }} in {{ $qualification->subject }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $qualification->institution }}</p>
                                </div>
                                <div class="text-right shrink-0">
                                    @if($qualification->grade)
                                        <span class="inline-block rounded-md bg-blue/10 px-2 py-0.5 text-[11px] font-bold text-blue">{{ $qualification->grade }}</span>
                                    @endif
                                    @if($qualification->end_year)
                                        <p class="text-[11px] text-slate-400 mt-0.5">Graduated {{ $qualification->end_year }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            {{-- English Tests --}}
            <section class="apple-card p-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <h3 class="apple-subheading text-base font-bold text-slate-900">English Language Tests</h3>
                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600 tabular-nums">{{ $candidate->englishTests->count() }}</span>
                </div>

                @if($candidate->englishTests->isEmpty())
                    <p class="py-4 text-center text-xs font-medium text-slate-400">No English test certificates submitted yet.</p>
                @else
                    <ul class="divide-y divide-slate-100 text-xs">
                        @foreach($candidate->englishTests as $test)
                            <li class="flex items-center justify-between py-3">
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $test->type }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $test->test_date?->format('d M Y') ?? 'Date not recorded' }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="apple-heading text-xl font-bold text-blue tabular-nums">{{ $test->overall }}</span>
                                    <span class="block text-[11px] uppercase font-bold text-slate-400">Overall</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>

        {{-- Sidebar 1-column content --}}
        <aside class="space-y-6">
            {{-- Profile Completeness --}}
            <section class="apple-card p-6">
                <div class="flex items-center justify-between">
                    <h3 class="apple-subheading text-sm font-bold text-slate-900">Profile Health</h3>
                    <span class="apple-heading text-2xl font-bold {{ $candidate->completion_percent >= 80 ? 'text-emerald-600' : 'text-blue' }} tabular-nums">
                        {{ $candidate->completion_percent }}%
                    </span>
                </div>

                <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full transition-all duration-500 {{ $candidate->completion_percent >= 80 ? 'bg-emerald-500' : 'bg-blue' }}"
                         style="width: {{ $candidate->completion_percent }}%"></div>
                </div>

                <ul class="mt-4 space-y-2 text-xs">
                    @foreach($breakdown as $section => $points)
                        <li class="flex items-center justify-between py-1 border-b border-slate-50 last:border-0">
                            <span class="capitalize text-slate-600 font-medium">{{ $section }}</span>
                            <span class="font-semibold text-slate-800 tabular-nums">
                                {{ round($points) }} <span class="text-slate-400">/ {{ App\Models\Candidate::COMPLETION_WEIGHTS[$section] }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </section>

            {{-- Ownership & Office --}}
            <section class="apple-card p-6">
                <h3 class="apple-subheading text-sm font-bold text-slate-900 mb-3">Ownership & Office</h3>
                <dl class="space-y-3 text-xs">
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Assigned Consultant</dt>
                        <dd class="mt-0.5 font-semibold text-slate-800">{{ $candidate->consultant?->name ?? 'Unassigned' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Branch Office</dt>
                        <dd class="mt-0.5 font-semibold text-slate-800">{{ $candidate->branch?->name ?? 'Headquarters' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Student Portal Access</dt>
                        <dd class="mt-1">
                            @if($candidate->hasPortalAccess())
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 ring-1 ring-emerald-600/20">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Active Account
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-600">
                                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                    Not Configured
                                </span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </section>

            {{-- Portal Credential Management (Admin Only) --}}
            @if(auth()->user()->isAdmin())
            <section x-data="{ open: false }" class="apple-card p-6">
                <div class="flex items-center justify-between">
                    <h3 class="apple-subheading text-sm font-bold text-slate-900">Portal Security</h3>
                    <button @click="open = !open" class="text-xs font-semibold text-blue hover:text-blue-bright apple-press">
                        {{ $candidate->hasPortalAccess() ? 'Reset Password' : 'Grant Access' }}
                    </button>
                </div>

                @if($candidate->hasPortalAccess())
                    <p class="mt-1 text-xs text-slate-500 font-medium">Candidate has an active login credential.</p>
                    <div x-show="open" x-cloak class="mt-4 space-y-3 rounded-xl border border-amber-200/80 bg-amber-50/60 p-4">
                        <p class="text-xs font-semibold text-amber-900">Assign a new temporary password:</p>
                        <form method="POST" action="{{ route('candidates.portal-password', $candidate) }}" class="space-y-3">
                            @csrf
                            <div>
                                <x-input-label for="portal_new_password" value="New Password" />
                                <x-text-input id="portal_new_password" name="password" type="password" class="mt-1 block w-full text-xs" autocomplete="new-password" required />
                                <p class="mt-1 text-[11px] text-slate-500">Min. 8 characters with mixed case & number.</p>
                            </div>
                            <x-primary-button>Update Password</x-primary-button>
                        </form>
                    </div>
                @else
                    <p class="mt-1 text-xs text-slate-500 font-medium">Create a dedicated candidate portal login.</p>
                    <div x-show="open" x-cloak class="mt-4 space-y-3 rounded-xl border border-blue/20 bg-blue-sky/30 p-4">
                        <form method="POST" action="{{ route('candidates.portal-access', $candidate) }}" class="space-y-3">
                            @csrf
                            <div>
                                <x-input-label for="portal_email" value="Portal Email" />
                                <x-text-input id="portal_email" name="email" type="email" class="mt-1 block w-full text-xs"
                                              :value="old('email', $candidate->email)" required />
                                <x-input-error :messages="$errors->get('email')" class="mt-1" />
                            </div>
                            <div>
                                <x-input-label for="portal_password" value="Initial Password" />
                                <x-text-input id="portal_password" name="password" type="password" class="mt-1 block w-full text-xs" autocomplete="new-password" required />
                                <p class="mt-1 text-[11px] text-slate-500">Min. 8 characters with mixed case & number.</p>
                                <x-input-error :messages="$errors->get('password')" class="mt-1" />
                            </div>
                            <x-primary-button>Generate Login</x-primary-button>
                        </form>
                    </div>
                @endif
            </section>
            @endif

            {{-- Quick Applications Link --}}
            <section class="apple-card p-5 bg-gradient-to-br from-blue/5 via-white/80 to-blue/10 border-blue/20">
                <div class="flex items-center justify-between mb-2">
                    <span class="apple-caption text-[11px] font-bold text-blue uppercase tracking-wider">Applications</span>
                    <a href="{{ route('applications.index', ['search' => $candidate->uid]) }}" class="text-xs font-semibold text-blue hover:underline">View all</a>
                </div>
                @can('create', App\Models\Application::class)
                <a href="{{ route('applications.create', ['candidate' => $candidate->id]) }}"
                   class="apple-press mt-2 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-blue-bright">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    <span>Create New Application</span>
                </a>
                @endcan
            </section>

            @if($candidate->notes)
                <section class="apple-card p-6">
                    <h3 class="apple-subheading text-sm font-bold text-slate-900 mb-2">Internal Notes</h3>
                    <p class="whitespace-pre-line text-xs font-medium text-slate-600 leading-relaxed">{{ $candidate->notes }}</p>
                </section>
            @endif
        </aside>
    @can('gdpr.manage')
    <div class="mt-6 flex justify-end">
        <a href="{{ route('candidates.gdpr-export', $candidate) }}" class="inline-flex min-h-[44px] items-center rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">Download student data (GDPR ZIP)</a>
    </div>
    @endcan

    @can('message', $candidate)
    <section id="messages" class="apple-card mt-6 p-6" aria-labelledby="messages-heading">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <h3 id="messages-heading" class="apple-subheading text-base font-bold text-slate-900">Messages</h3>
            <span class="text-xs text-slate-600">{{ $candidate->portal_user_id ? 'The student sees non-internal messages in their portal.' : 'This student has no portal access yet, so only staff see this thread.' }}</span>
        </div>

        <ol class="mb-5 max-h-[28rem] space-y-3 overflow-y-auto">
            @forelse($candidate->messages as $message)
                @php($fromStudent = $message->sender?->isStudent())
                <li class="rounded-xl border p-3 {{ $message->is_internal ? 'border-amber-200 bg-amber-50/70' : ($fromStudent ? 'border-slate-200 bg-white' : 'border-slate-100 bg-slate-50') }}">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="font-semibold text-slate-900">{{ $message->sender?->name ?? 'Deleted user' }}</span>
                        @if($fromStudent)<span class="rounded-full bg-blue/10 px-2 py-0.5 font-semibold text-blue">Student</span>@endif
                        @if($message->is_internal)<span class="rounded-full bg-amber-100 px-2 py-0.5 font-semibold text-amber-900">Internal note</span>@endif
                        <span class="text-slate-600">{{ $message->created_at->setTimezone(config('app.display_timezone'))->format('j M Y, H:i') }}</span>
                    </div>
                    <p class="mt-1.5 whitespace-pre-line break-words text-sm text-slate-800">{{ $message->body }}</p>
                </li>
            @empty
                <li class="text-sm text-slate-600">No messages yet.</li>
            @endforelse
        </ol>

        <form method="POST" action="{{ route('candidates.messages.store', $candidate) }}" class="grid gap-3">
            @csrf
            <label for="message_body" class="text-xs font-semibold text-slate-700">New message</label>
            <textarea id="message_body" name="body" rows="3" required maxlength="5000" class="block w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-blue focus:ring-2 focus:ring-blue/20">{{ old('body') }}</textarea>
            <x-input-error :messages="$errors->get('body')" />
            <div class="flex flex-wrap items-center gap-4">
                @if($candidate->applications->isNotEmpty())
                    <label class="text-xs font-semibold text-slate-700">About
                        <select name="application_id" class="ml-1 rounded-lg border border-slate-200 px-2 py-1.5 text-xs">
                            <option value="">General</option>
                            @foreach($candidate->applications as $application)
                                <option value="{{ $application->id }}">{{ $application->uid }}</option>
                            @endforeach
                        </select>
                    </label>
                @endif
                <label class="inline-flex min-h-[44px] items-center gap-2 text-xs font-semibold text-slate-700">
                    <input type="checkbox" name="is_internal" value="1" class="rounded text-blue"> Internal note (staff only)
                </label>
                <button type="submit" class="apple-press ml-auto min-h-[44px] rounded-xl bg-blue px-4 py-2 text-xs font-semibold text-white">Send</button>
            </div>
        </form>
    </section>
    @endcan

    @can('viewExtras', $candidate)
    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        {{-- Additional information --}}
        <section class="apple-card p-6" aria-labelledby="extra-fields-heading">
            <h3 id="extra-fields-heading" class="apple-subheading mb-4 text-base font-bold text-slate-900">Additional Information</h3>

            @can('manageExtras', $candidate)
            <form method="POST" action="{{ route('candidates.fields.store', $candidate) }}" class="mb-5 grid gap-3 sm:grid-cols-2">
                @csrf
                <div>
                    <x-input-label for="field_label" value="Field name *" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="field_label" name="label" type="text" class="mt-1.5 block w-full text-xs" required maxlength="120" />
                    <x-input-error :messages="$errors->get('label')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="field_value" value="Value" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="field_value" name="value" type="text" class="mt-1.5 block w-full text-xs" maxlength="2000" />
                    <x-input-error :messages="$errors->get('value')" class="mt-1" />
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="apple-press min-h-[44px] rounded-xl bg-blue px-4 py-2 text-xs font-semibold text-white">Add field</button>
                </div>
            </form>
            @endcan

            @forelse($candidate->customFields as $field)
                <div class="flex items-start justify-between gap-3 border-t border-slate-100 py-3">
                    <div class="min-w-0">
                        <p class="break-words text-xs font-semibold text-slate-800">{{ $field->label }}</p>
                        <p class="whitespace-pre-line break-words text-xs text-slate-600">{{ $field->value ?: '—' }}</p>
                        <p class="mt-1 text-[11px] text-slate-400">Added by {{ $field->creator?->name ?? 'Unknown' }} on {{ $field->created_at->format('d M Y') }}</p>
                    </div>
                    @can('manageExtras', $candidate)
                    <form method="POST" action="{{ route('candidates.fields.destroy', [$candidate, $field]) }}" x-data x-on:submit.prevent="confirm('Remove this field?') && $el.submit()">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="min-h-[44px] px-2 text-xs font-semibold text-red-700 hover:underline">Remove</button>
                    </form>
                    @endcan
                </div>
            @empty
                <p class="text-xs text-slate-500">No additional information yet.</p>
            @endforelse
        </section>

        {{-- Attachments: any file type except the blocked list --}}
        <section class="apple-card p-6" aria-labelledby="attachments-heading">
            <h3 id="attachments-heading" class="apple-subheading mb-4 text-base font-bold text-slate-900">Attachments</h3>

            @can('manageExtras', $candidate)
            <form method="POST" action="{{ route('candidates.attachments.store', $candidate) }}" enctype="multipart/form-data" class="mb-5 grid gap-3">
                @csrf
                <div>
                    <x-input-label for="attachment_file" value="File * (up to 20 MB)" class="text-xs font-semibold text-slate-700" />
                    <input id="attachment_file" name="file" type="file" required
                           class="mt-1.5 block w-full text-xs text-slate-700 file:mr-3 file:min-h-[44px] file:rounded-xl file:border-0 file:bg-blue/10 file:px-4 file:font-semibold file:text-blue">
                    <x-input-error :messages="$errors->get('file')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="attachment_label" value="Label (optional)" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="attachment_label" name="label" type="text" class="mt-1.5 block w-full text-xs" maxlength="120" placeholder="e.g. Offer letter" />
                    <x-input-error :messages="$errors->get('label')" class="mt-1" />
                </div>
                <div>
                    <button type="submit" class="apple-press min-h-[44px] rounded-xl bg-blue px-4 py-2 text-xs font-semibold text-white">Upload file</button>
                </div>
            </form>
            @endcan

            @forelse($candidate->attachments as $attachment)
                <div class="flex flex-col gap-2 border-t border-slate-100 py-3 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <a href="{{ route('candidates.attachments.download', [$candidate, $attachment]) }}" class="break-words text-xs font-semibold text-blue hover:underline">{{ $attachment->label ?: $attachment->original_name }}</a>
                        @if($attachment->label)<p class="break-words text-[11px] text-slate-500">{{ $attachment->original_name }}</p>@endif
                        <p class="text-[11px] text-slate-400">{{ number_format($attachment->size_bytes / 1024, 0) }} KB · {{ $attachment->uploader?->name ?? 'Unknown' }} · {{ $attachment->created_at->format('d M Y') }}</p>
                    </div>
                    @can('manageExtras', $candidate)
                    <form method="POST" action="{{ route('candidates.attachments.destroy', [$candidate, $attachment]) }}" x-data x-on:submit.prevent="confirm('Delete this file? This cannot be undone.') && $el.submit()">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="min-h-[44px] px-2 text-xs font-semibold text-red-700 hover:underline">Delete</button>
                    </form>
                    @endcan
                </div>
            @empty
                <p class="text-xs text-slate-500">No files attached yet.</p>
            @endforelse
        </section>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        {{-- Contact log: every call, chat, email or visit --}}
        <section id="contact-log" class="apple-card p-6" aria-labelledby="contact-log-heading">
            <h3 id="contact-log-heading" class="apple-subheading mb-4 text-base font-bold text-slate-900">Contact log</h3>
            @can('manageExtras', $candidate)
            <form method="POST" action="{{ route('candidates.contact-log.store', $candidate) }}" class="mb-5 grid gap-3 sm:grid-cols-3">
                @csrf
                <label class="text-xs font-semibold text-slate-700">Channel
                    <select name="channel" class="mt-1 block w-full rounded-lg border border-slate-200 px-2 py-2">
                        @foreach(App\Models\ContactLog::CHANNELS as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
                    </select>
                </label>
                <label class="text-xs font-semibold text-slate-700">Direction
                    <select name="direction" class="mt-1 block w-full rounded-lg border border-slate-200 px-2 py-2">
                        <option value="out">We contacted them</option>
                        <option value="in">They contacted us</option>
                    </select>
                </label>
                <label class="text-xs font-semibold text-slate-700">When (UK time)
                    <input name="occurred_at" type="datetime-local" required value="{{ now(config('app.display_timezone'))->format('Y-m-d\TH:i') }}" class="mt-1 block w-full rounded-lg border border-slate-200 px-2 py-2">
                </label>
                <label class="text-xs font-semibold text-slate-700 sm:col-span-3">Summary
                    <textarea name="summary" rows="2" required maxlength="1000" class="mt-1 block w-full rounded-lg border border-slate-200 px-3 py-2">{{ old('summary') }}</textarea>
                </label>
                <x-input-error :messages="array_merge($errors->get('summary'), $errors->get('occurred_at'))" class="sm:col-span-3" />
                <div class="sm:col-span-3"><button type="submit" class="apple-press min-h-[44px] rounded-xl bg-blue px-4 text-sm font-semibold text-white">Log contact</button></div>
            </form>
            @endcan
            <ol class="divide-y divide-slate-100">
                @forelse($candidate->contactLogs as $log)
                    <li class="py-2.5 text-sm">
                        <p class="text-xs text-slate-600">{{ $log->occurred_at->copy()->setTimezone(config('app.display_timezone'))->format('j M Y, H:i') }} · {{ App\Models\ContactLog::CHANNELS[$log->channel] ?? $log->channel }} · {{ $log->direction === 'in' ? 'Incoming' : 'Outgoing' }} · {{ $log->author?->name ?? 'Unknown' }}</p>
                        <p class="mt-0.5 whitespace-pre-line break-words text-slate-800">{{ $log->summary }}</p>
                    </li>
                @empty
                    <li class="py-2.5 text-sm text-slate-600">No contact logged yet.</li>
                @endforelse
            </ol>
        </section>

        {{-- Guardians and sponsors --}}
        <section id="guardians" class="apple-card p-6" aria-labelledby="guardians-heading">
            <h3 id="guardians-heading" class="apple-subheading mb-4 text-base font-bold text-slate-900">Guardians and sponsors</h3>
            <ul class="divide-y divide-slate-100">
                @forelse($candidate->guardians as $guardian)
                    <li class="flex items-start justify-between gap-3 py-2.5 text-sm">
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-900">{{ $guardian->full_name }} <span class="font-normal text-slate-600">· {{ App\Models\StudentGuardian::RELATIONSHIPS[$guardian->relationship] ?? $guardian->relationship }}</span></p>
                            <p class="break-words text-xs text-slate-600">{{ collect([$guardian->phone, $guardian->email, $guardian->preferred_language])->filter()->join(' · ') ?: 'No contact details' }}</p>
                            <p class="text-xs text-slate-600">{{ $guardian->is_payer ? 'Pays fees' : 'Does not pay' }} · {{ $guardian->may_contact ? 'Agreed to be contacted' : 'Do not contact' }}</p>
                        </div>
                        @can('manageExtras', $candidate)
                        <form method="POST" action="{{ route('candidates.guardians.destroy', [$candidate, $guardian]) }}" x-data x-on:submit.prevent="confirm('Remove this person?') && $el.submit()">
                            @csrf @method('DELETE')
                            <button type="submit" class="min-h-[44px] px-2 text-xs font-semibold text-red-700 hover:underline">Remove</button>
                        </form>
                        @endcan
                    </li>
                @empty
                    <li class="py-2.5 text-sm text-slate-600">No guardians or sponsors added.</li>
                @endforelse
            </ul>
            @can('manageExtras', $candidate)
            <form method="POST" action="{{ route('candidates.guardians.store', $candidate) }}" class="mt-4 grid gap-3 sm:grid-cols-2">
                @csrf
                <label class="text-xs font-semibold text-slate-700">Full name *
                    <input name="full_name" required maxlength="150" class="mt-1 block w-full rounded-lg border border-slate-200 px-3 py-2">
                </label>
                <label class="text-xs font-semibold text-slate-700">Relationship *
                    <select name="relationship" class="mt-1 block w-full rounded-lg border border-slate-200 px-2 py-2">
                        @foreach(App\Models\StudentGuardian::RELATIONSHIPS as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
                    </select>
                </label>
                <label class="text-xs font-semibold text-slate-700">Phone<input name="phone" maxlength="30" class="mt-1 block w-full rounded-lg border border-slate-200 px-3 py-2"></label>
                <label class="text-xs font-semibold text-slate-700">Email<input name="email" type="email" maxlength="190" class="mt-1 block w-full rounded-lg border border-slate-200 px-3 py-2"></label>
                <label class="inline-flex min-h-[44px] items-center gap-2 text-xs font-semibold text-slate-700"><input type="checkbox" name="is_payer" value="1" class="rounded text-blue"> Pays fees</label>
                <label class="inline-flex min-h-[44px] items-center gap-2 text-xs font-semibold text-slate-700"><input type="checkbox" name="may_contact" value="1" class="rounded text-blue"> Agreed to be contacted</label>
                <x-input-error :messages="array_merge($errors->get('full_name'), $errors->get('email'))" class="sm:col-span-2" />
                <div class="sm:col-span-2"><button type="submit" class="apple-press min-h-[44px] rounded-xl bg-blue px-4 text-sm font-semibold text-white">Add person</button></div>
            </form>
            @endcan
        </section>
    </div>
    @endcan
    </div>
</x-layouts.crm>
