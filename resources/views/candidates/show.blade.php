<x-layouts.crm :title="$candidate->full_name">
    <x-page-header :title="$candidate->full_name" :subtitle="$candidate->uid.' · added '.$candidate->created_at->format('d M Y')">
        <x-slot:actions>
            @can('documents.view')
                <a href="{{ route('admin.documents.candidate', $candidate) }}"
                   class="rounded-xl bg-navy px-4 py-2 text-sm font-medium text-white">Documents</a>
            @endcan
            @can('update', $candidate)
                <a href="{{ route('candidates.edit', $candidate) }}"
                   class="rounded-xl bg-ink px-4 py-2 text-sm font-medium text-white">Edit</a>
            @endcan
            @can('archive', $candidate)
                <form method="POST" action="{{ route($candidate->isArchived() ? 'candidates.restore' : 'candidates.archive', $candidate) }}">
                    @csrf
                    <button class="rounded-xl border border-line px-4 py-2 text-sm">
                        {{ $candidate->isArchived() ? 'Restore' : 'Archive' }}
                    </button>
                </form>
            @endcan
        </x-slot:actions>
    </x-page-header>

    @if($candidate->isArchived())
        <div class="mb-4 rounded-xl border border-warning/30 bg-warning/10 px-4 py-3 text-sm">
            This student is archived. Nothing new can be added until they are restored.
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <section class="rounded-xl border border-line bg-white p-6 shadow-glass">
                <h3 class="font-display text-xl text-navy">Personal</h3>

                <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach([
                        'Email' => $candidate->email,
                        'Phone' => $candidate->phone,
                        'Date of birth' => $candidate->date_of_birth?->format('d M Y'),
                        'Nationality' => $candidate->nationality,
                        'Passport' => $candidate->passport_number,
                        'Passport expiry' => $candidate->passport_expiry?->format('d M Y'),
                    ] as $label => $value)
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-muted">{{ $label }}</dt>
                            <dd class="mt-0.5">{{ $value ?: '—' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>

            <section class="rounded-xl border border-line bg-white p-6 shadow-glass">
                <h3 class="font-display text-xl text-navy">Study plan</h3>

                <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach([
                        'Destination' => $candidate->preferred_destination,
                        'Level' => $candidate->preferred_level,
                        'Subject' => $candidate->preferred_subject,
                        'Intake' => $candidate->preferred_intake,
                        'Budget' => $candidate->budget_per_year ? $candidate->budget_currency.' '.number_format((float) $candidate->budget_per_year) : null,
                        'Source' => $candidate->source,
                    ] as $label => $value)
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-muted">{{ $label }}</dt>
                            <dd class="mt-0.5">{{ $value ?: '—' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>

            <section class="rounded-xl border border-line bg-white p-6 shadow-glass">
                <h3 class="font-display text-xl text-navy">Qualifications</h3>

                @if($candidate->qualifications->isEmpty())
                    <p class="mt-3 text-sm text-muted">None recorded yet.</p>
                @else
                    <ul class="mt-4 divide-y divide-line">
                        @foreach($candidate->qualifications as $qualification)
                            <li class="py-3">
                                <p class="font-medium">{{ $qualification->level }} · {{ $qualification->subject }}</p>
                                <p class="text-sm text-muted">
                                    {{ $qualification->institution }}
                                    @if($qualification->end_year) · {{ $qualification->end_year }} @endif
                                    @if($qualification->grade) · {{ $qualification->grade }} @endif
                                </p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="rounded-xl border border-line bg-white p-6 shadow-glass">
                <h3 class="font-display text-xl text-navy">English tests</h3>

                @if($candidate->englishTests->isEmpty())
                    <p class="mt-3 text-sm text-muted">None recorded yet.</p>
                @else
                    <ul class="mt-4 divide-y divide-line">
                        @foreach($candidate->englishTests as $test)
                            <li class="flex items-center justify-between py-3">
                                <div>
                                    <p class="font-medium">{{ $test->type }}</p>
                                    <p class="text-sm text-muted">{{ $test->test_date?->format('d M Y') }}</p>
                                </div>
                                <p class="font-display text-2xl text-navy">{{ $test->overall }}</p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>

        <aside class="space-y-6">
            <section class="rounded-xl border border-line bg-white p-6 shadow-glass">
                <h3 class="font-display text-xl text-navy">Profile completeness</h3>

                <p class="mt-2 font-display text-4xl text-orange">{{ $candidate->completion_percent }}%</p>

                <ul class="mt-4 space-y-2 text-sm">
                    @foreach($breakdown as $section => $points)
                        <li class="flex items-center justify-between">
                            <span class="capitalize text-muted">{{ $section }}</span>
                            <span>{{ round($points) }} / {{ App\Models\Candidate::COMPLETION_WEIGHTS[$section] }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="rounded-xl border border-line bg-white p-6 shadow-glass">
                <h3 class="font-display text-xl text-navy">Ownership</h3>

                <dl class="mt-4 space-y-3 text-sm">
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-muted">Consultant</dt>
                        <dd>{{ $candidate->consultant?->name ?? 'Unassigned' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-muted">Office</dt>
                        <dd>{{ $candidate->branch?->name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-muted">Portal access</dt>
                        <dd>
                            @if($candidate->hasPortalAccess())
                                <span class="inline-flex items-center gap-1 text-success">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                                    Active
                                </span>
                            @else
                                <span class="text-muted">Not set up</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </section>

            {{-- Portal credential management (admin only) --}}
            @if(auth()->user()->isAdmin())
            <section x-data="{ open: false }" class="rounded-xl border border-line bg-white p-6 shadow-glass">
                <div class="flex items-center justify-between">
                    <h3 class="font-display text-base text-navy">Portal Account</h3>
                    <button @click="open = !open" class="text-xs font-medium text-blue hover:underline">
                        {{ $candidate->hasPortalAccess() ? 'Reset Password' : 'Grant Access' }}
                    </button>
                </div>

                @if($candidate->hasPortalAccess())
                    <p class="mt-2 text-xs text-muted">Student can log in to the portal.</p>
                    <div x-show="open" x-cloak class="mt-4 space-y-3 rounded-xl border border-amber-200 bg-amber-50 p-4">
                        <p class="text-xs font-medium text-amber-800">Reset portal password — student must change it on next login.</p>
                        <form method="POST" action="{{ route('candidates.portal-password', $candidate) }}" class="space-y-3">
                            @csrf
                            <div>
                                <x-input-label for="portal_new_password" value="New Password" />
                                <x-text-input id="portal_new_password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" required />
                                <p class="mt-1 text-xs text-muted">Min. 8 chars, mixed case + number.</p>
                            </div>
                            <x-primary-button>Reset Password</x-primary-button>
                        </form>
                    </div>
                @else
                    <p class="mt-2 text-xs text-muted">Create a portal login for this student.</p>
                    <div x-show="open" x-cloak class="mt-4 space-y-3 rounded-xl border border-blue/20 bg-blue-sky/30 p-4">
                        <form method="POST" action="{{ route('candidates.portal-access', $candidate) }}" class="space-y-3">
                            @csrf
                            <div>
                                <x-input-label for="portal_email" value="Portal Email" />
                                <x-text-input id="portal_email" name="email" type="email" class="mt-1 block w-full"
                                              :value="old('email', $candidate->email)" required />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="portal_password" value="Initial Password" />
                                <x-text-input id="portal_password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" required />
                                <p class="mt-1 text-xs text-muted">Min. 8 chars, mixed case + number.</p>
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>
                            <x-primary-button>Create Portal Account</x-primary-button>
                        </form>
                    </div>
                @endif
            </section>
            @endif

            {{-- Quick link to applications --}}
            <section class="rounded-xl border border-line bg-blue-sky/30 p-5">
                <h3 class="mb-3 font-display text-sm font-semibold text-blue uppercase tracking-wider">Applications</h3>
                @can('create', App\Models\Application::class)
                <a href="{{ route('applications.create', ['candidate' => $candidate->id]) }}"
                   class="flex items-center gap-2 text-sm font-medium text-blue hover:underline">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    New Application
                </a>
                @endcan
                @can('viewAny', App\Models\Application::class)
                <a href="{{ route('applications.index', ['search' => $candidate->uid]) }}"
                   class="mt-2 flex items-center gap-2 text-sm font-medium text-navy hover:text-blue">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>
                    View Applications
                </a>
                @endcan
            </section>

            @if($candidate->notes)
                <section class="rounded-xl border border-line bg-white p-6 shadow-glass">
                    <h3 class="font-display text-xl text-navy">Notes</h3>
                    <p class="mt-3 whitespace-pre-line text-sm">{{ $candidate->notes }}</p>
                </section>
            @endif
        </aside>
    </div>
</x-layouts.crm>
