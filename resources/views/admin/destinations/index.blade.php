<x-layouts.crm title="Destinations">
    <x-page-header title="Study Destinations" subtitle="Countries and regions promoted to prospective candidates across the website and CRM.">
        <x-slot:actions>
            <x-primary-button :href="route('admin.destinations.create')">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                <span>Add Destination</span>
            </x-primary-button>
        </x-slot:actions>
    </x-page-header>

    @if($destinations->isEmpty())
        <x-empty-state title="No study destinations configured" description="Add countries like United Kingdom, Canada, Australia to your offerings." />
    @else
        <div class="apple-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                    <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200/60 select-none">
                        <tr>
                            <th class="w-16 px-4 py-3.5">Flag</th>
                            <th class="px-4 py-3.5">Destination Country</th>
                            <th class="px-4 py-3.5">Affiliated Universities</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-4 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white/50">
                        @foreach($destinations as $dest)
                            <tr class="group hover:bg-slate-50/70 transition-colors">
                                <td class="px-4 py-3.5 text-2xl select-none">{{ $dest->flag }}</td>
                                <td class="px-4 py-3.5 font-semibold text-slate-900 group-hover:text-blue transition-colors">{{ $dest->name }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700 tabular-nums">
                                        {{ $dest->universities_count }} {{ Str::plural('partner', $dest->universities_count) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <x-status-badge :status="$dest->active ? 'active' : 'inactive'" />
                                        @if($dest->featured)
                                            <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-[10px] font-bold text-amber-800 ring-1 ring-amber-300">
                                                Featured
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.destinations.edit', $dest) }}" class="apple-press inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-xs font-semibold text-blue hover:bg-blue/10 transition-colors">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.destinations.destroy', $dest) }}" onsubmit="return confirm('Delete this destination and associated university entries?')">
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
        </div>
    @endif
</x-layouts.crm>
