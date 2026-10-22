<x-layouts.crm :title="$lead->fullName()">
    <div class="mb-4">
        <a href="{{ route('leads.index') }}" class="apple-press inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            <span>Back to Leads</span>
        </a>
    </div>

    {{-- Hero Card --}}
    <div class="apple-card mb-6 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="grid h-14 w-14 place-items-center rounded-2xl bg-gradient-to-tr from-amber-500 to-amber-400 text-lg font-bold text-white shadow-md ring-2 ring-white">
                    {{ Str::upper(Str::substr($lead->first_name, 0, 1)) }}{{ Str::upper(Str::substr($lead->last_name, 0, 1)) }}
                </div>
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h1 class="apple-heading text-2xl font-bold tracking-tight text-slate-900">{{ $lead->fullName() }}</h1>
                        <x-status-badge :status="$lead->status" />
                        @if($lead->is_duplicate)
                            <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-800 ring-1 ring-amber-300">Possible Duplicate</span>
                        @endif
                    </div>
                    <div class="mt-1 flex items-center gap-2 text-xs text-slate-500 font-medium">
                        <span class="font-mono bg-slate-100 px-2 py-0.5 rounded-md text-slate-700 font-semibold">{{ $lead->uid }}</span>
                        <span>&bull;</span>
                        <span>{{ $lead->email }}</span>
                        <span>&bull;</span>
                        <span>{{ $lead->phone ?? 'No phone' }}</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @can('update', $lead)
                    <x-secondary-button :href="route('leads.edit', $lead)">
                        <svg class="h-3.5 w-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125"/></svg>
                        <span>Edit Lead</span>
                    </x-secondary-button>
                @endcan

                @can('convert', $lead)
                    @if(!$lead->candidate)
                        <form method="POST" action="{{ route('leads.convert', $lead) }}" onsubmit="return confirm('Convert this lead to a formal student? This action cannot be reversed.')">
                            @csrf
                            <x-primary-button>
                                <svg class="h-3.5 w-3.5 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                <span>Convert to Student</span>
                            </x-primary-button>
                        </form>
                    @endif
                @endcan
            </div>
        </div>
    </div>

    @if($lead->candidate)
        <div class="mb-6 rounded-2xl border border-emerald-200/80 bg-emerald-50/80 p-4 text-xs font-medium text-emerald-800 shadow-sm backdrop-blur-sm">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                    <span>This lead was successfully converted to student profile <strong>{{ $lead->candidate->uid }}</strong>.</span>
                </div>
                <a href="{{ route('candidates.show', $lead->candidate) }}" class="apple-press font-semibold text-emerald-900 underline">Open Student Record &rarr;</a>
            </div>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Main 2-column info --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Lead Preferences & Details --}}
            <section class="apple-card p-6">
                <h3 class="apple-subheading text-base font-bold text-slate-900 border-b border-slate-100 pb-3 mb-4">Lead Information</h3>

                <dl class="grid gap-4 sm:grid-cols-2 text-xs">
                    <div>
                        <dt class="apple-caption text-[10px] font-bold text-slate-400 uppercase tracking-wider">Phone</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $lead->phone ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[10px] font-bold text-slate-400 uppercase tracking-wider">Country of Residence</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $lead->country ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[10px] font-bold text-slate-400 uppercase tracking-wider">Target Destination</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $lead->preferred_destination ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[10px] font-bold text-slate-400 uppercase tracking-wider">Study Level</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $lead->preferred_level ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[10px] font-bold text-slate-400 uppercase tracking-wider">Subject Area</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $lead->preferred_subject ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[10px] font-bold text-slate-400 uppercase tracking-wider">Acquisition Source</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $lead->source?->name ?: 'Direct enquiry' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[10px] font-bold text-slate-400 uppercase tracking-wider">Assigned Consultant</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $lead->consultant?->name ?: 'Unassigned' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[10px] font-bold text-slate-400 uppercase tracking-wider">Branch Office</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $lead->branch?->name ?: 'Headquarters' }}</dd>
                    </div>
                </dl>

                @if($lead->notes)
                    <div class="mt-6 rounded-xl bg-slate-50/80 p-4 border border-slate-100">
                        <p class="apple-caption text-[10px] font-bold text-slate-400 uppercase tracking-wider">Inquiry Notes</p>
                        <p class="mt-1.5 whitespace-pre-line text-xs font-medium text-slate-700 leading-relaxed">{{ $lead->notes }}</p>
                    </div>
                @endif
            </section>

            {{-- Activity Feed --}}
            <section class="apple-card p-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <h3 class="apple-subheading text-base font-bold text-slate-900">Activity & Engagement</h3>
                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600 tabular-nums">{{ $activities->count() }} entries</span>
                </div>

                @can('update', $lead)
                    <form method="POST" action="{{ route('leads.activity', $lead) }}" class="mb-6 rounded-xl border border-slate-200/80 bg-slate-50/60 p-3.5 space-y-3 sm:space-y-0 sm:flex sm:items-center sm:gap-2.5">
                        @csrf
                        <select name="type" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                            <option value="note">Note</option>
                            <option value="call">Phone Call</option>
                            <option value="email">Email</option>
                        </select>
                        <input type="text" name="description" required placeholder="Log communication or note..." class="flex-1 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-800 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                        <button type="submit" class="apple-press rounded-xl bg-gradient-to-b from-[#0B1F3A] to-[#061325] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:from-[#0E2A4F] hover:to-[#0B1F3A]">Post</button>
                    </form>
                @endcan

                <ol class="space-y-4">
                    @forelse($activities as $activity)
                        <li class="flex items-start gap-3 text-xs">
                            <div class="grid h-8 w-8 shrink-0 place-items-center rounded-xl shadow-sm ring-1 ring-black/5
                                {{ $activity->type === 'conversion' ? 'bg-emerald-50 text-emerald-600' : ($activity->type === 'status_change' ? 'bg-amber-50 text-amber-600' : ($activity->type === 'call' ? 'bg-blue/10 text-blue' : 'bg-slate-100 text-slate-600')) }}">
                                @if($activity->type === 'conversion')
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                @elseif($activity->type === 'call')
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>
                                @elseif($activity->type === 'email')
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                                @else
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-slate-800 leading-relaxed">{{ $activity->description }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $activity->user?->name ?? 'System' }} &middot; {{ $activity->created_at->diffForHumans() }}</p>
                            </div>
                        </li>
                    @empty
                        <li class="py-4 text-center text-xs font-medium text-slate-400">No activity logged yet.</li>
                    @endforelse
                </ol>
            </section>
        </div>

        {{-- Sidebar 1-column actions --}}
        <div class="space-y-6">
            @if(auth()->user()->isAdmin())
                <form method="POST" action="{{ route('leads.assign', $lead) }}" class="apple-card p-5">
                    @csrf
                    <h4 class="apple-subheading text-xs font-bold text-slate-900 mb-2">Assign Consultant</h4>
                    <select name="assigned_to" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                        @foreach(\App\Models\User::whereHas('role', fn($q) => $q->where('slug', 'consultant'))->where('status', 'active')->orderBy('name')->get() as $c)
                            <option value="{{ $c->id }}" @selected($lead->assigned_to === $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="apple-press mt-3 w-full rounded-xl bg-gradient-to-b from-[#0B1F3A] to-[#061325] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:from-[#0E2A4F] hover:to-[#0B1F3A]">Update Assignment</button>
                </form>
            @endif

            <section class="apple-card p-5">
                <h4 class="apple-subheading text-xs font-bold text-slate-900 mb-3">Milestone Dates</h4>
                <dl class="space-y-2.5 text-xs">
                    <div class="flex items-center justify-between">
                        <dt class="text-slate-500 font-medium">Record Created</dt>
                        <dd class="font-semibold text-slate-800">{{ $lead->created_at->format('d M Y H:i') }}</dd>
                    </div>
                    @if($lead->contacted_at)
                        <div class="flex items-center justify-between">
                            <dt class="text-slate-500 font-medium">First Contact</dt>
                            <dd class="font-semibold text-slate-800">{{ $lead->contacted_at->format('d M Y H:i') }}</dd>
                        </div>
                    @endif
                    @if($lead->converted_at)
                        <div class="flex items-center justify-between">
                            <dt class="text-slate-500 font-medium">Converted Date</dt>
                            <dd class="font-semibold text-emerald-600">{{ $lead->converted_at->format('d M Y H:i') }}</dd>
                        </div>
                    @endif
                </dl>
            </section>
        </div>
    </div>
</x-layouts.crm>
