<x-layouts.crm title="Applications">
    <x-page-header title="Applications" :subtitle="$applications->total().' '.Str::plural('application', $applications->total())">
        <x-slot:actions>
            <a href="{{ route('applications.index', ['view' => 'board']) }}" class="inline-flex min-h-[44px] items-center rounded-xl border border-slate-200 bg-white px-4 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">Board view</a>
            @can('create', App\Models\Application::class)
            <x-primary-button :href="route('applications.create')">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                <span>New Application</span>
            </x-primary-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    {{-- Filters Card --}}
    <form method="GET" class="apple-card mb-6 p-4">
        <div class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-0 flex-1">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search application UID, student name, university..."
                       class="w-full rounded-xl border border-slate-200/80 bg-white/90 pl-10 pr-4 py-2 text-xs font-medium text-slate-800 placeholder-slate-400 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
            </div>

            <select name="status" class="rounded-xl border border-slate-200/80 bg-white/90 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20" onchange="this.form.submit()">
                <option value="">All Pipeline Stages</option>
                @foreach($statuses as $slug => $label)
                    <option value="{{ $slug }}" {{ request('status') === $slug ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>

            <button type="submit" class="apple-press rounded-xl bg-[#8B6508] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[#B8860B]">Filter</button>

            @if(request()->anyFilled(['search','status']))
                <a href="{{ route('applications.index') }}" class="apple-press rounded-xl px-2.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-800">Clear</a>
            @endif
        </div>
    </form>

    @if($applications->isEmpty())
        <x-empty-state title="No applications recorded yet" description="Initiate a university application from a candidate profile or create one directly." />
    @else
        <div class="apple-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                    <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200/60 select-none">
                        <tr>
                            <th class="px-4 py-3.5">Application UID</th>
                            <th class="px-4 py-3.5">Candidate</th>
                            <th class="px-4 py-3.5">Partner University</th>
                            <th class="px-4 py-3.5">Target Intake</th>
                            <th class="px-4 py-3.5">Stage</th>
                            <th class="px-4 py-3.5">Consultant</th>
                            <th class="px-4 py-3.5">Date Created</th>
                            <th class="px-4 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white/50">
                        @foreach($applications as $app)
                            <tr class="group hover:bg-slate-50/70 transition-colors">
                                <td class="px-4 py-3.5">
                                    <a href="{{ route('applications.show', $app) }}" class="font-mono text-xs font-semibold text-blue hover:underline">
                                        {{ $app->uid }}
                                    </a>
                                </td>
                                <td class="px-4 py-3.5">
                                    <a href="{{ route('candidates.show', $app->candidate) }}" class="font-semibold text-slate-900 group-hover:text-blue transition-colors">
                                        {{ $app->candidate->first_name }} {{ $app->candidate->last_name }}
                                    </a>
                                    <div class="font-mono text-[11px] text-slate-400 mt-0.5">{{ $app->candidate->uid }}</div>
                                </td>
                                <td class="px-4 py-3.5 font-medium text-slate-800">{{ $app->university?->name ?? '—' }}</td>
                                <td class="px-4 py-3.5 text-slate-600 font-medium">
                                    @if($app->intake_month || $app->intake_year)
                                        {{ $app->intake_month }} {{ $app->intake_year }}
                                    @else
                                        <span class="text-slate-400 italic">Flexible</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $app->status_color }} ring-1 ring-black/5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70"></span>
                                        <span>{{ $app->status_label }}</span>
                                    </span>
                                </td>
                                <td class="px-4 py-3.5">
                                    @if($app->consultant)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium text-slate-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                            {{ $app->consultant->name }}
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400 italic">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-slate-500 font-medium">{{ $app->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-3.5 text-right">
                                    <a href="{{ route('applications.show', $app) }}" class="apple-press inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-xs font-semibold text-blue hover:bg-blue/10 transition-colors">
                                        <span>Manage</span>
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($applications->hasPages())
                <div class="border-t border-slate-100 bg-slate-50/50 px-4 py-3">
                    {{ $applications->withQueryString()->links() }}
                </div>
            @endif
        </div>
    @endif
</x-layouts.crm>
