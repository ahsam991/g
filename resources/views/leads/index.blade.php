<x-layouts.crm title="Leads">
    <x-page-header title="Leads" :subtitle="$leads->total().' '.Str::plural('lead', $leads->total()).' currently in pipeline'">
        <x-slot:actions>
            @can('create', App\Models\Lead::class)
                <x-primary-button :href="route('leads.create')">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    <span>New Lead</span>
                </x-primary-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    {{-- Filters Card --}}
    <form method="GET" class="apple-card mb-6 p-4">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <div class="relative min-w-0 lg:col-span-2">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, email, phone..."
                       class="w-full rounded-xl border border-slate-200/80 bg-white/90 pl-10 pr-4 py-2 text-xs font-medium text-slate-800 placeholder-slate-400 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
            </div>

            <select name="status" class="rounded-xl border border-slate-200/80 bg-white/90 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                @foreach(App\Models\Lead::STATUSES as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>

            <select name="source" class="rounded-xl border border-slate-200/80 bg-white/90 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20" onchange="this.form.submit()">
                <option value="">All Sources</option>
                @foreach($sources as $src)
                    <option value="{{ $src->id }}" @selected(request('source') == $src->id)>{{ $src->name }}</option>
                @endforeach
            </select>

            @if(auth()->user()->isAdmin())
                <select name="consultant" class="rounded-xl border border-slate-200/80 bg-white/90 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20" onchange="this.form.submit()">
                    <option value="">All Consultants</option>
                    @foreach($consultants as $c)
                        <option value="{{ $c->id }}" @selected(request('consultant') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            @else
                <div class="flex items-center gap-2">
                    <button type="submit" class="apple-press w-full rounded-xl bg-gradient-to-b from-[#0B1F3A] to-[#061325] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:from-[#0E2A4F] hover:to-[#0B1F3A]">Filter</button>
                    @if(request()->hasAny(['search', 'status', 'source', 'consultant']))
                        <a href="{{ route('leads.index') }}" class="apple-press rounded-xl px-2.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-800">Clear</a>
                    @endif
                </div>
            @endif
        </div>

        @if(auth()->user()->isAdmin() && request()->hasAny(['search', 'status', 'source', 'consultant']))
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-500">Active filters applied</span>
                <a href="{{ route('leads.index') }}" class="apple-press font-semibold text-blue hover:underline">Clear all filters</a>
            </div>
        @endif
    </form>

    {{-- Leads Table --}}
    <div class="apple-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200/60 select-none">
                    <tr>
                        <th class="px-4 py-3.5">Reference</th>
                        <th class="px-4 py-3.5">Candidate Name</th>
                        <th class="px-4 py-3.5">Contact Email</th>
                        <th class="px-4 py-3.5">Source</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5">Consultant</th>
                        <th class="px-4 py-3.5">Created</th>
                        <th class="px-4 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white/50">
                    @forelse($leads as $lead)
                        <tr class="group hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 py-3.5">
                                <a href="{{ route('leads.show', $lead) }}" class="font-mono text-xs font-semibold text-blue hover:underline">
                                    {{ $lead->uid }}
                                </a>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-slate-900 group-hover:text-blue transition-colors">{{ $lead->fullName() }}</span>
                                    @if($lead->is_duplicate)
                                        <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-bold text-amber-800 ring-1 ring-amber-300">Duplicate</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-slate-600 font-medium">{{ $lead->email }}</td>
                            <td class="px-4 py-3.5">
                                <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-700">
                                    {{ $lead->source?->name ?? 'Direct' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <x-status-badge :status="$lead->status" />
                            </td>
                            <td class="px-4 py-3.5">
                                @if($lead->consultant)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium text-slate-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                        {{ $lead->consultant->name }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400 italic">Unassigned</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-slate-500 font-medium">{{ $lead->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-3.5 text-right">
                                <a href="{{ route('leads.show', $lead) }}" class="apple-press inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-xs font-semibold text-blue hover:bg-blue/10 transition-colors">
                                    <span>View</span>
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-0">
                                <x-empty-state title="No leads found matching your criteria" message="Try searching for a different name, or clear the status and source filters." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($leads->hasPages())
            <div class="border-t border-slate-100 bg-slate-50/50 px-4 py-3">
                {{ $leads->withQueryString()->links() }}
            </div>
        @endif
    </div>
</x-layouts.crm>
