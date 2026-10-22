<x-layouts.crm title="Partner Universities">
    <x-page-header title="Partner Universities" subtitle="Global higher education partners and institutional catalogues.">
        <x-slot:actions>
            <x-primary-button :href="route('admin.universities.create')">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                <span>Add University</span>
            </x-primary-button>
        </x-slot:actions>
    </x-page-header>

    <form method="GET" class="apple-card mb-6 p-4">
        <div class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-0 flex-1">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search universities by name or city..."
                       class="w-full rounded-xl border border-slate-200/80 bg-white/90 pl-10 pr-4 py-2 text-xs font-medium text-slate-800 placeholder-slate-400 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
            </div>

            <select name="destination" class="rounded-xl border border-slate-200/80 bg-white/90 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20" onchange="this.form.submit()">
                <option value="">All Destinations</option>
                @foreach($destinations as $dest)
                    <option value="{{ $dest->id }}" {{ request('destination') == $dest->id ? 'selected' : '' }}>{{ $dest->name }}</option>
                @endforeach
            </select>

            <button type="submit" class="apple-press rounded-xl bg-gradient-to-b from-[#0B1F3A] to-[#061325] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:from-[#0E2A4F] hover:to-[#0B1F3A]">Filter</button>
            @if(request()->anyFilled(['search','destination']))
                <a href="{{ route('admin.universities.index') }}" class="apple-press rounded-xl px-2.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-800">Clear</a>
            @endif
        </div>
    </form>

    @if($universities->isEmpty())
        <x-empty-state title="No universities found" description="Add partner universities to your institution catalogue." />
    @else
        <div class="apple-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                    <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200/60 select-none">
                        <tr>
                            <th class="px-4 py-3.5">University</th>
                            <th class="px-4 py-3.5">Destination Country</th>
                            <th class="px-4 py-3.5">Campus City</th>
                            <th class="px-4 py-3.5">Listed Programs</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-4 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white/50">
                        @foreach($universities as $uni)
                            <tr class="group hover:bg-slate-50/70 transition-colors">
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-3">
                                        @if($uni->logo)
                                            <img src="{{ asset('storage/' . $uni->logo) }}" alt="" class="h-8 w-8 rounded-xl object-contain border border-slate-200/80 p-0.5 bg-white shadow-sm">
                                        @else
                                            <div class="grid h-8 w-8 place-items-center rounded-xl bg-blue/10 text-xs font-bold text-blue ring-1 ring-blue/20">
                                                {{ Str::substr($uni->name, 0, 2) }}
                                            </div>
                                        @endif
                                        <span class="font-semibold text-slate-900 group-hover:text-blue transition-colors">{{ $uni->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 font-medium text-slate-700">{{ $uni->destination->name }}</td>
                                <td class="px-4 py-3.5 text-slate-500 font-medium">{{ $uni->city ?? '—' }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="font-mono font-semibold text-slate-700">{{ $uni->courses_count }}</span>
                                    <span class="text-slate-400">courses</span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        @if($uni->partner)
                                            <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2.5 py-0.5 text-[10px] font-semibold text-blue ring-1 ring-blue/20">
                                                <span>Official Partner</span>
                                            </span>
                                        @endif
                                        <x-status-badge :status="$uni->active ? 'active' : 'inactive'" />
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.universities.edit', $uni) }}" class="apple-press inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-xs font-semibold text-blue hover:bg-blue/10 transition-colors">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.universities.destroy', $uni) }}" onsubmit="return confirm('Delete this university?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="apple-press inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($universities->hasPages())
                <div class="border-t border-slate-100 bg-slate-50/50 px-4 py-3">
                    {{ $universities->withQueryString()->links() }}
                </div>
            @endif
        </div>
    @endif
</x-layouts.crm>
