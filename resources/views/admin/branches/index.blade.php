<x-layouts.crm title="Branch Offices">
    <x-page-header title="Branch Offices" subtitle="Global offices and centres managing candidate counseling.">
        <x-slot:actions>
            <x-primary-button :href="route('admin.branches.create')">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                <span>Add Office</span>
            </x-primary-button>
        </x-slot:actions>
    </x-page-header>

    <x-data-table :rows="$branches" :searchable="false">
        <x-slot:head>
            <th class="px-4 py-3.5">Office Centre</th>
            <th class="px-4 py-3.5">City & Country</th>
            <th class="px-4 py-3.5">Phone Contact</th>
            <th class="px-4 py-3.5">Staff Count</th>
            <th class="px-4 py-3.5">Status</th>
            <th class="px-4 py-3.5 text-right">Actions</th>
        </x-slot:head>

        <x-slot:body>
            @foreach($branches as $branch)
                <tr class="group hover:bg-slate-50/70 transition-colors">
                    <td class="px-4 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="grid h-8 w-8 shrink-0 place-items-center rounded-xl bg-blue/10 text-xs font-bold text-blue ring-1 ring-blue/20">
                                {{ Str::upper(Str::substr($branch->code, 0, 2)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-900 group-hover:text-blue transition-colors">{{ $branch->name }}</p>
                                <p class="font-mono text-[11px] text-slate-400 font-semibold">{{ $branch->code }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3.5">
                        <p class="font-semibold text-slate-800">{{ $branch->city }}</p>
                        <p class="text-[11px] text-slate-400 font-medium">{{ $branch->country }}</p>
                    </td>
                    <td class="px-4 py-3.5 text-slate-600 font-mono text-xs">{{ $branch->phone ?: '—' }}</td>
                    <td class="px-4 py-3.5">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700 tabular-nums">
                            {{ $branch->users_count }} {{ Str::plural('staff', $branch->users_count) }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5">
                        <x-status-badge :status="$branch->is_active ? 'active' : 'inactive'" />
                    </td>
                    <td class="px-4 py-3.5 text-right">
                        <a href="{{ route('admin.branches.edit', $branch) }}" class="apple-press inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-xs font-semibold text-blue hover:bg-blue/10 transition-colors">
                            <span>Edit</span>
                        </a>
                    </td>
                </tr>
            @endforeach
        </x-slot:body>
    </x-data-table>
</x-layouts.crm>
