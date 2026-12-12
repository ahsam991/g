<x-layouts.crm title="Students">
    <x-page-header title="Students" :subtitle="$candidates->total().' '.Str::plural('student', $candidates->total())">
        <x-slot:actions>
            @can('import', App\Models\Candidate::class)
                <x-secondary-button :href="route('candidates.export', request()->query())">
                    <svg class="h-3.5 w-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                    <span>Export</span>
                </x-secondary-button>
                @if(auth()->user()->isAdmin())
                    <x-secondary-button :href="route('candidates.export', array_merge(request()->query(), ['unmask_passport' => 1]))"
                                        onclick="return confirm('This export includes full passport numbers and is logged. Continue?')">
                        <span>Export with full passports</span>
                    </x-secondary-button>
                @endif
                <x-secondary-button :href="route('candidates.import')">
                    <svg class="h-3.5 w-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/></svg>
                    <span>Import</span>
                </x-secondary-button>
            @endcan
            @can('create', App\Models\Candidate::class)
                <x-primary-button :href="route('candidates.create')">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    <span>Add Student</span>
                </x-primary-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    {{-- The bulk form sits after the table: forms cannot nest, and the table has its own filter form. --}}
    <div x-data="{ selected: [] }">

        <x-data-table :rows="$candidates" placeholder="Search reference, student name, email, phone or passport...">
            <x-slot:filters>
                <select name="student_type" class="rounded-xl border border-slate-200/80 bg-white/90 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                    <option value="">All Student Types</option>
                    @foreach(App\Models\Candidate::STUDENT_TYPES as $value => $label)
                        <option value="{{ $value }}" @selected(request('student_type') === $value)>{{ $label }}</option>
                    @endforeach
                </select>

                <select name="status" class="rounded-xl border border-slate-200/80 bg-white/90 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                    <option value="">All Statuses</option>
                    @foreach(['new', 'in_progress', 'applied', 'enrolled', 'lost'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ Str::headline($status) }}</option>
                    @endforeach
                </select>

                @can('assign', App\Models\Candidate::class)
                    <select name="assigned_to" class="rounded-xl border border-slate-200/80 bg-white/90 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                        <option value="">All Consultants</option>
                        @foreach($consultants as $consultant)
                            <option value="{{ $consultant->id }}" @selected(request('assigned_to') == $consultant->id)>{{ $consultant->name }}</option>
                        @endforeach
                    </select>
                @endcan

                <label class="apple-press flex items-center gap-2 rounded-xl border border-slate-200/80 bg-white/90 px-3 py-2 text-xs font-medium text-slate-600 shadow-sm cursor-pointer hover:bg-white">
                    <input type="checkbox" name="archived" value="1" @checked(request()->boolean('archived'))
                           class="rounded border-slate-300 text-blue focus:ring-blue/30 h-3.5 w-3.5" />
                    <span>Archived</span>
                </label>
            </x-slot:filters>

            <x-slot:head>
                <th class="w-10 px-4 py-3.5">
                    <span class="sr-only">Select</span>
                </th>
                <th class="px-4 py-3.5">Student</th>
                <th class="px-4 py-3.5">Destination & Intake</th>
                <th class="px-4 py-3.5">Consultant</th>
                <th class="px-4 py-3.5">Completeness</th>
                <th class="px-4 py-3.5">Status</th>
                <th class="px-4 py-3.5 text-right">Actions</th>
            </x-slot:head>

            <x-slot:body>
                @forelse($candidates as $candidate)
                    <tr class="group hover:bg-slate-50/70 transition-colors">
                        <td class="px-4 py-3.5">
                            <input type="checkbox" name="ids[]" value="{{ $candidate->id }}" form="candidates-bulk" x-model="selected"
                                   class="rounded border-slate-300 text-blue focus:ring-blue/30 h-3.5 w-3.5 cursor-pointer" />
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="grid h-8 w-8 shrink-0 place-items-center rounded-xl bg-blue/10 text-xs font-bold text-blue ring-1 ring-blue/20">
                                    {{ Str::upper(Str::substr($candidate->first_name, 0, 1)) }}{{ Str::upper(Str::substr($candidate->last_name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('candidates.show', $candidate) }}" class="font-semibold text-slate-900 group-hover:text-blue transition-colors">
                                        {{ $candidate->full_name }}
                                    </a>
                                    <div class="flex items-center gap-2 mt-0.5">
                                        <span class="font-mono text-[11px] text-slate-500 font-medium">{{ $candidate->uid }}</span>
                                        <span class="text-slate-300">&bull;</span>
                                        <span class="truncate text-[11px] text-slate-500">{{ $candidate->email }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <p class="font-medium text-slate-800">{{ $candidate->preferred_destination ?? '—' }}</p>
                            <p class="text-[11px] text-slate-500">{{ $candidate->preferred_intake ?? 'Flexible' }}</p>
                        </td>
                        <td class="px-4 py-3.5">
                            @if($candidate->consultant)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium text-slate-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                    {{ $candidate->consultant->name }}
                                </span>
                            @else
                                <span class="text-xs text-slate-400 italic">Unassigned</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="h-1.5 w-16 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full transition-all duration-300 {{ $candidate->completion_percent >= 80 ? 'bg-emerald-500' : ($candidate->completion_percent >= 50 ? 'bg-amber-500' : 'bg-blue') }}"
                                         style="width: {{ $candidate->completion_percent }}%"></div>
                                </div>
                                <span class="text-[11px] font-semibold text-slate-600 tabular-nums">{{ $candidate->completion_percent }}%</span>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <x-status-badge :status="$candidate->status" />
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <a href="{{ route('candidates.show', $candidate) }}" class="apple-press inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-xs font-semibold text-blue hover:bg-blue/10 transition-colors">
                                <span>View</span>
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-0">
                            <x-empty-state title="No students match the selected filters"
                                           message="Try widening your search keywords, clearing status filters, or create a student record." />
                        </td>
                    </tr>
                @endforelse
            </x-slot:body>
        </x-data-table>

        {{-- Apple-Style Floating Bulk Action Dock --}}
        <form id="candidates-bulk" method="POST" action="{{ route('candidates.bulk') }}" x-show="selected.length" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 scale-95"
             class="fixed bottom-6 inset-x-0 mx-auto w-fit z-40 flex items-center gap-3 rounded-2xl border border-slate-200/90 bg-white/95 px-5 py-3 shadow-2xl backdrop-blur-2xl ring-1 ring-black/5">
            @csrf
            <span class="rounded-full bg-blue/10 px-2.5 py-1 text-xs font-bold text-blue tabular-nums" x-text="selected.length + ' selected'"></span>

            @can('assign', App\Models\Candidate::class)
                <div class="flex items-center gap-2">
                    <select name="assigned_to" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 shadow-sm">
                        <option value="">Select consultant...</option>
                        @foreach($consultants as $consultant)
                            <option value="{{ $consultant->id }}">{{ $consultant->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" name="action" value="assign" class="apple-press rounded-xl bg-blue px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-blue-bright">Assign</button>
                </div>
                <div class="h-4 w-px bg-slate-200"></div>
            @endcan

            <button type="submit" name="action" value="archive" class="apple-press rounded-xl border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">Archive</button>
            <button type="submit" name="action" value="restore" class="apple-press rounded-xl border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">Restore</button>
        </form>
    </div>
</x-layouts.crm>
