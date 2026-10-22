<x-layouts.crm title="Dashboard">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">
                <span>{{ now()->format('l, d F Y') }}</span>
                <span>&bull;</span>
                <span class="text-blue">{{ auth()->user()->branch?->name ?? 'Headquarters' }}</span>
            </div>
            <h1 class="apple-heading text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                Welcome back, {{ Str::before(auth()->user()->name, ' ') }}
            </h1>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 font-medium">
                Here is an overview of candidates, applications, and pipeline activity today.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            @can('create', App\Models\Lead::class)
            <x-secondary-button :href="route('leads.create')">
                <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                <span>New Lead</span>
            </x-secondary-button>
            @endcan

            @can('create', App\Models\Candidate::class)
            <x-primary-button :href="route('candidates.create')">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM4 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 10.374 21c-2.331 0-4.512-.645-6.374-1.766Z"/></svg>
                <span>Add Student</span>
            </x-primary-button>
            @endcan
        </div>
    </div>

    {{-- Main Stat Cards Grid --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Total Students" :value="$studentCount" tone="blue">
            <x-slot:icon>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card label="Open Leads" :value="$leadCount" tone="orange">
            <x-slot:icon>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM4 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 10.374 21c-2.331 0-4.512-.645-6.374-1.766Z"/></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card label="Active Applications" :value="$activeApplicationCount" tone="warning">
            <x-slot:icon>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card label="New Enquiries" :value="$enquiryCount" tone="success">
            <x-slot:icon>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.076-4.076a1.526 1.526 0 0 1 1.037-.443 48.282 48.282 0 0 0 5.68-.494c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z"/></svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    {{-- Secondary Metrics & Quick Navigation --}}
    <div class="mt-4 grid gap-4 sm:grid-cols-3">
        <div class="apple-card p-5">
            <div class="flex items-center justify-between">
                <span class="apple-caption text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Applications</span>
                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600">All Time</span>
            </div>
            <p class="apple-heading mt-2 text-2xl font-bold tracking-tight text-slate-900 tabular-nums">{{ $applicationCount }}</p>
        </div>

        <div class="apple-card p-5">
            <div class="flex items-center justify-between">
                <span class="apple-caption text-[11px] font-bold text-slate-500 uppercase tracking-wider">Partner Universities</span>
                <a href="{{ route('admin.universities.index') }}" class="text-[11px] font-semibold text-blue hover:underline">View catalogue</a>
            </div>
            <p class="apple-heading mt-2 text-2xl font-bold tracking-tight text-slate-900 tabular-nums">{{ $universityCount }}</p>
        </div>

        <div class="apple-card p-5 bg-gradient-to-br from-blue/5 via-white/80 to-blue/10 border-blue/20">
            <span class="apple-caption text-[11px] font-bold text-blue uppercase tracking-wider">Quick Actions</span>
            <div class="mt-2.5 flex items-center gap-2">
                @can('leads.manage')
                <a href="{{ route('leads.create') }}" class="apple-press inline-flex items-center gap-1.5 rounded-xl bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm border border-slate-200/80 hover:bg-slate-50">
                    <svg class="h-3.5 w-3.5 text-blue" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    <span>Lead</span>
                </a>
                @endcan

                @can('create', App\Models\Application::class)
                <a href="{{ route('applications.create') }}" class="apple-press inline-flex items-center gap-1.5 rounded-xl bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm border border-slate-200/80 hover:bg-slate-50">
                    <svg class="h-3.5 w-3.5 text-blue" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    <span>Application</span>
                </a>
                @endcan

                <a href="{{ route('candidates.index') }}" class="apple-press inline-flex items-center gap-1.5 rounded-xl bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm border border-slate-200/80 hover:bg-slate-50">
                    <span>Directory</span>
                </a>
            </div>
        </div>
    </div>

    {{-- 3-Column Recent Activity Hub --}}
    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        {{-- Recent Leads --}}
        <div class="apple-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/60 px-5 py-4">
                <div class="flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                    <h3 class="apple-subheading text-sm font-bold text-slate-900">Recent Leads</h3>
                </div>
                @can('leads.view')
                    <a href="{{ route('leads.index') }}" class="apple-press text-xs font-semibold text-blue hover:text-blue-bright">View all &rarr;</a>
                @endcan
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentLeads as $lead)
                    <div class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50/60 transition-colors">
                        <div class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-amber-50 text-xs font-bold text-amber-800 ring-1 ring-amber-200/70">
                            {{ Str::upper(Str::substr($lead->first_name, 0, 1)) }}{{ Str::upper(Str::substr($lead->last_name, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-xs font-semibold text-slate-800">{{ $lead->first_name }} {{ $lead->last_name }}</p>
                            <p class="text-[11px] text-slate-500">{{ $lead->source?->name ?? 'Direct' }} &middot; {{ $lead->created_at->diffForHumans() }}</p>
                        </div>
                        <x-status-badge :status="$lead->status" />
                    </div>
                @empty
                    <div class="px-5 py-10 text-center">
                        <p class="text-xs font-medium text-slate-400">No recent leads recorded.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Students --}}
        <div class="apple-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/60 px-5 py-4">
                <div class="flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-blue"></span>
                    <h3 class="apple-subheading text-sm font-bold text-slate-900">Recent Students</h3>
                </div>
                @can('candidates.view')
                    <a href="{{ route('candidates.index') }}" class="apple-press text-xs font-semibold text-blue hover:text-blue-bright">View all &rarr;</a>
                @endcan
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentStudents as $student)
                    <a href="{{ route('candidates.show', $student) }}" class="group flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50/60 transition-colors">
                        <div class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-blue/10 text-xs font-bold text-blue ring-1 ring-blue/20">
                            {{ Str::upper(Str::substr($student->first_name, 0, 1)) }}{{ Str::upper(Str::substr($student->last_name, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-xs font-semibold text-slate-800 group-hover:text-blue transition-colors">{{ $student->first_name }} {{ $student->last_name }}</p>
                            <p class="text-[11px] font-mono text-slate-500">{{ $student->uid }} &middot; {{ $student->created_at->diffForHumans() }}</p>
                        </div>
                        <x-status-badge :status="$student->status" />
                    </a>
                @empty
                    <div class="px-5 py-10 text-center">
                        <p class="text-xs font-medium text-slate-400">No students recorded yet.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Applications --}}
        <div class="apple-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/60 px-5 py-4">
                <div class="flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    <h3 class="apple-subheading text-sm font-bold text-slate-900">Recent Applications</h3>
                </div>
                @can('applications.view')
                    <a href="{{ route('applications.index') }}" class="apple-press text-xs font-semibold text-blue hover:text-blue-bright">View all &rarr;</a>
                @endcan
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentApplications as $app)
                    <a href="{{ route('applications.show', $app) }}" class="group flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50/60 transition-colors">
                        <div class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-slate-100 font-mono text-xs font-bold text-slate-700 ring-1 ring-slate-200">
                            APP
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-xs font-semibold text-slate-800 group-hover:text-blue transition-colors">{{ $app->candidate->first_name }} {{ $app->candidate->last_name }}</p>
                            <p class="truncate text-[11px] text-slate-500">{{ $app->university?->name ?? '—' }} &middot; {{ $app->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $app->status_color }} ring-1 ring-black/5">{{ $app->status_label }}</span>
                    </a>
                @empty
                    <div class="px-5 py-10 text-center">
                        <p class="text-xs font-medium text-slate-400">No applications created yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.crm>
