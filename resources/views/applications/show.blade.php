<x-layouts.crm :title="'Application '.$application->uid">
    <div class="mb-4">
        <a href="{{ route('applications.index') }}" class="apple-press inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            <span>Back to Applications</span>
        </a>
    </div>

    {{-- Hero Card --}}
    <div class="apple-card mb-6 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="grid h-14 w-14 place-items-center rounded-2xl bg-gradient-to-tr from-navy to-slate-800 font-mono text-base font-bold text-white shadow-md ring-2 ring-white">
                    APP
                </div>
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h1 class="apple-heading text-2xl font-bold tracking-tight text-slate-900">{{ $application->uid }}</h1>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $application->status_color }} ring-1 ring-black/5">
                            <span class="h-1.5 w-1.5 rounded-full bg-current opacity-80"></span>
                            <span>{{ $application->status_label }}</span>
                        </span>
                    </div>
                    <div class="mt-1 flex items-center gap-2 text-xs text-slate-500 font-medium">
                        <a href="{{ route('candidates.show', $application->candidate) }}" class="font-semibold text-blue hover:underline">
                            {{ $application->candidate->first_name }} {{ $application->candidate->last_name }}
                        </a>
                        <span>&bull;</span>
                        <span>{{ $application->university?->name ?? 'Partner University' }}</span>
                        <span>&bull;</span>
                        <span>Created {{ $application->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <x-secondary-button :href="route('candidates.show', $application->candidate)">
                    <svg class="h-3.5 w-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
                    <span>View Student Profile</span>
                </x-secondary-button>
            </div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Main Left Column --}}
        <div class="space-y-6 lg:col-span-2">
            {{-- Stage Advancement Pipeline --}}
            <section class="apple-card p-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <h3 class="apple-subheading text-base font-bold text-slate-900">Application Stage & Progression</h3>
                    @if($application->submitted_at)
                        <span class="apple-caption text-[11px] text-slate-400">Submitted {{ $application->submitted_at->format('d M Y') }}</span>
                    @endif
                </div>

                @can('transition', $application)
                @if(!$application->isTerminal() && count($allowed) > 0)
                    <div>
                        <p class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2.5">Available Stage Actions</p>
                        <x-input-error :messages="array_merge($errors->get('to_status'), $errors->get('reason'))" class="mb-2.5" />
                        <div class="flex flex-wrap gap-2">
                            @foreach($allowed as $nextStatus)
                            <div x-data="{ open: false }">
                                @if(in_array($nextStatus, ['rejected','withdrawn','visa_refused']))
                                    <button type="button" @click="open = true"
                                            class="apple-press inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition-colors">
                                        <span>Move to {{ App\Models\Application::STATUS_LABELS[$nextStatus] }}</span>
                                    </button>

                                    {{-- Apple-Style Rejection Sheet Modal --}}
                                    <div x-show="open" x-cloak
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0"
                                         x-transition:enter-end="opacity-100"
                                         x-transition:leave="transition ease-in duration-150"
                                         x-transition:leave-start="opacity-100"
                                         x-transition:leave-end="opacity-0"
                                         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
                                        <div @click.outside="open = false"
                                             x-transition:enter="transition ease-out duration-200"
                                             x-transition:enter-start="opacity-0 scale-95"
                                             x-transition:enter-end="opacity-100 scale-100"
                                             class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl">
                                            <h3 class="apple-heading text-lg font-bold text-slate-900">Confirm Status: {{ App\Models\Application::STATUS_LABELS[$nextStatus] }}</h3>
                                            <p class="mt-1 text-xs text-slate-500 font-medium">Please record a specific reason or note for this pipeline update.</p>
                                            
                                            <form method="POST" action="{{ route('applications.transition', $application) }}" class="mt-4 space-y-3">
                                                @csrf
                                                <input type="hidden" name="to_status" value="{{ $nextStatus }}">
                                                <textarea name="reason" rows="3" required
                                                          class="block w-full rounded-xl border border-slate-200 bg-white p-3 text-xs font-medium text-slate-800 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20"
                                                          placeholder="State reason clearly (e.g. visa refused due to insufficient documentation)..."></textarea>
                                                <div class="flex items-center justify-end gap-2 pt-2">
                                                    <button type="button" @click="open = false" class="apple-press rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Cancel</button>
                                                    <button type="submit" class="apple-press rounded-xl bg-gradient-to-b from-rose-600 to-rose-700 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:from-rose-500 hover:to-rose-600">Confirm & Record</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('applications.transition', $application) }}">
                                        @csrf
                                        <input type="hidden" name="to_status" value="{{ $nextStatus }}">
                                        <button type="submit"
                                                class="apple-press inline-flex items-center gap-1.5 rounded-xl border border-blue/20 bg-blue-sky px-3.5 py-2 text-xs font-semibold text-blue hover:bg-blue/15 transition-colors">
                                            <svg class="h-3.5 w-3.5 text-blue" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                                            <span>Advance to {{ App\Models\Application::STATUS_LABELS[$nextStatus] }}</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="rounded-xl bg-slate-50/80 p-3.5 text-xs font-medium text-slate-600">
                        This application is in terminal or resting state: <strong>{{ $application->status_label }}</strong>.
                    </div>
                @endif
                @endcan
            </section>

            {{-- Segmented Tabs: Timeline / Notes / Tasks --}}
            @can('finance.manage')
            @if(in_array($application->status, ['enrolled', 'closed'], true) || $application->commissions->isNotEmpty())
            <section class="apple-card p-6" aria-labelledby="commission-heading">
                <h3 id="commission-heading" class="apple-subheading mb-3 text-base font-bold text-slate-900">Commission</h3>
                @foreach($application->commissions as $commission)
                    <p class="text-sm text-slate-800">{{ $commission->consultant->name }}: <strong>{{ $commission->currency }} {{ number_format($commission->amount, 2) }}</strong>
                        <span class="text-slate-600">({{ rtrim(rtrim(number_format($commission->rate_percent, 2), '0'), '.') }}% of {{ number_format($commission->university_commission, 2) }})</span>
                        <x-status-badge :status="$commission->status" /></p>
                @endforeach
                @if($application->commissions->isEmpty())
                    <form method="POST" action="{{ route('applications.commission.store', $application) }}" class="flex flex-wrap items-end gap-3">
                        @csrf
                        <label class="text-xs font-semibold text-slate-700">University commission
                            <input name="university_commission" type="number" step="0.01" min="0.01" required class="mt-1 block w-40 rounded-lg border border-slate-200 px-3 py-2 text-sm">
                        </label>
                        <label class="text-xs font-semibold text-slate-700">Currency
                            <select name="currency" class="mt-1 block rounded-lg border border-slate-200 px-3 py-2 text-sm">
                                @foreach(['GBP', 'USD', 'EUR', 'BDT'] as $currency)<option>{{ $currency }}</option>@endforeach
                            </select>
                        </label>
                        <button type="submit" class="min-h-[44px] rounded-xl bg-blue px-4 text-xs font-semibold text-white">Record commission</button>
                        <x-input-error :messages="$errors->get('university_commission')" class="w-full" />
                    </form>
                @endif
            </section>
            @endif
            @endcan

            @if($checklist->isNotEmpty())
            <section class="apple-card p-6" aria-labelledby="checklist-heading">
                <div class="mb-3 flex items-center justify-between">
                    <h3 id="checklist-heading" class="apple-subheading text-base font-bold text-slate-900">Required documents</h3>
                    <span class="text-xs font-semibold text-slate-600">{{ $checklist->where('status', 'verified')->count() }} of {{ $checklist->count() }} verified</span>
                </div>
                <ul class="divide-y divide-slate-100">
                    @foreach($checklist as $item)
                        <li class="flex items-center justify-between gap-3 py-2.5 text-sm">
                            <span class="text-slate-800">{{ $item['name'] }}</span>
                            <span @class([
                                'rounded-full px-2.5 py-0.5 text-xs font-semibold',
                                'bg-emerald-50 text-emerald-800' => $item['status'] === 'verified',
                                'bg-amber-50 text-amber-800' => $item['status'] === 'pending',
                                'bg-red-50 text-red-800' => $item['status'] === 'rejected',
                                'bg-slate-100 text-slate-700' => $item['status'] === 'missing',
                            ])>{{ ucfirst($item['status']) }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
            @endif

            <div x-data="{ tab: 'timeline' }" class="apple-card overflow-hidden">
                <div class="flex border-b border-slate-100 bg-slate-50/60 p-1.5 gap-1.5">
                    <button @click="tab = 'timeline'"
                            :class="tab === 'timeline' ? 'bg-white shadow-sm text-slate-900 font-bold' : 'text-slate-500 hover:text-slate-800 font-medium'"
                            class="apple-press flex-1 rounded-xl py-2 text-xs transition-all">
                        Timeline & Milestones
                    </button>
                    <button @click="tab = 'notes'"
                            :class="tab === 'notes' ? 'bg-white shadow-sm text-slate-900 font-bold' : 'text-slate-500 hover:text-slate-800 font-medium'"
                            class="apple-press flex-1 rounded-xl py-2 text-xs transition-all">
                        Notes ({{ $application->getRelation('notes')->count() }})
                    </button>
                    <button @click="tab = 'tasks'"
                            :class="tab === 'tasks' ? 'bg-white shadow-sm text-slate-900 font-bold' : 'text-slate-500 hover:text-slate-800 font-medium'"
                            class="apple-press flex-1 rounded-xl py-2 text-xs transition-all">
                        Tasks & Checklist ({{ count($application->tasks) }})
                    </button>
                </div>

                {{-- Tab 1: Timeline --}}
                <div x-show="tab === 'timeline'" class="p-6">
                    @if($application->statusHistory->isEmpty())
                        <p class="py-8 text-center text-xs font-medium text-slate-400">No milestone history logged yet.</p>
                    @else
                        <ol class="relative border-l border-slate-200 pl-6 space-y-6">
                            @foreach($application->statusHistory->sortByDesc('created_at') as $entry)
                            <li class="relative">
                                <div class="absolute -left-7 mt-1.5 h-3 w-3 rounded-full border-2 border-white bg-blue shadow-sm ring-1 ring-blue/20"></div>
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            @if($entry->from_status)
                                                <span class="text-xs text-slate-400 font-medium">{{ App\Models\Application::STATUS_LABELS[$entry->from_status] ?? $entry->from_status }}</span>
                                                <svg class="h-3 w-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                                            @endif
                                            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ App\Models\Application::STATUS_COLORS[$entry->to_status] ?? 'bg-slate-100 text-slate-800' }}">
                                                {{ App\Models\Application::STATUS_LABELS[$entry->to_status] ?? $entry->to_status }}
                                            </span>
                                        </div>
                                        @if($entry->reason)
                                            <p class="mt-2 rounded-xl bg-slate-50 p-3 text-xs font-medium text-slate-700 border border-slate-100">{{ $entry->reason }}</p>
                                        @endif
                                        <p class="mt-1 text-[11px] text-slate-400 font-medium">Recorded by {{ $entry->changedBy?->name ?? 'System' }}</p>
                                    </div>
                                    <span class="shrink-0 text-[11px] text-slate-400 font-mono">{{ $entry->created_at->format('d M Y H:i') }}</span>
                                </div>
                            </li>
                            @endforeach
                        </ol>
                    @endif
                </div>

                {{-- Tab 2: Notes --}}
                <div x-show="tab === 'notes'" class="p-6 space-y-4">
                    @can('update', $application)
                    <form method="POST" action="{{ route('applications.notes.store', $application) }}" class="space-y-3 rounded-xl border border-slate-200/80 bg-slate-50/60 p-4">
                        @csrf
                        <textarea name="body" rows="3" required
                                  class="block w-full rounded-xl border border-slate-200 bg-white p-3 text-xs font-medium text-slate-800 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20"
                                  placeholder="Type an internal case note or update…"></textarea>
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2 text-xs font-medium text-slate-600 cursor-pointer">
                                <input type="checkbox" name="internal" value="1" checked class="rounded border-slate-300 text-blue focus:ring-blue/30 h-3.5 w-3.5">
                                <span>Internal only (not visible to candidate)</span>
                            </label>
                            <button type="submit" class="apple-press rounded-xl bg-[#8B6508] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[#B8860B]">Save Note</button>
                        </div>
                    </form>
                    @endcan

                    <div class="space-y-3">
                        {{-- getRelation: applications also has a plain `notes` text column, which the property would return instead. --}}
                        @forelse($application->getRelation('notes')->sortByDesc('created_at') as $note)
                            <div class="rounded-xl border border-slate-200/80 p-4 {{ $note->internal ? 'bg-amber-50/40 border-amber-200/60' : 'bg-white' }}">
                                <div class="flex items-center justify-between gap-3 mb-2">
                                    <div class="flex items-center gap-2">
                                        <div class="grid h-6 w-6 place-items-center rounded-lg bg-navy text-[11px] font-bold text-white">
                                            {{ mb_substr($note->author?->name ?? '?', 0, 1) }}
                                        </div>
                                        <span class="text-xs font-semibold text-slate-800">{{ $note->author?->name ?? 'System' }}</span>
                                        @if($note->internal)
                                            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-bold text-amber-800">Internal</span>
                                        @endif
                                    </div>
                                    <span class="text-[11px] text-slate-400 font-mono">{{ $note->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-xs font-medium text-slate-700 leading-relaxed">{{ $note->body }}</p>
                            </div>
                        @empty
                            <p class="py-8 text-center text-xs font-medium text-slate-400">No notes written for this application yet.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Tab 3: Tasks --}}
                <div x-show="tab === 'tasks'" class="p-6 space-y-4">
                    @can('update', $application)
                    <form method="POST" action="{{ route('applications.tasks.store', $application) }}" class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-4 space-y-3">
                        @csrf
                        <div class="grid gap-3 sm:grid-cols-3">
                            <div class="sm:col-span-2">
                                <input type="text" name="title" placeholder="Action item / task title..." required
                                       class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-800 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                            </div>
                            <div>
                                <select name="priority" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                                    <option value="low">Low Priority</option>
                                    <option value="medium" selected>Medium Priority</option>
                                    <option value="high">High Priority</option>
                                </select>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <input type="date" name="due_at" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-700 shadow-sm">
                            <button type="submit" class="apple-press rounded-xl bg-[#8B6508] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[#B8860B]">Add Task</button>
                        </div>
                    </form>
                    @endcan

                    <div class="space-y-2.5">
                        @forelse($application->tasks->sortBy('completed_at') as $task)
                            <div class="flex items-center gap-3 rounded-xl border border-slate-200/80 p-3.5 {{ $task->completed_at ? 'bg-slate-50/50 opacity-60' : 'bg-white' }} {{ $task->isOverdue() && !$task->completed_at ? 'border-rose-300 bg-rose-50/30' : '' }}">
                                @if(!$task->completed_at)
                                <form method="POST" action="{{ route('tasks.complete', $task) }}" class="shrink-0">
                                    @csrf
                                    <button type="submit" class="apple-press h-5 w-5 rounded-lg border-2 border-slate-300 hover:border-emerald-500 hover:bg-emerald-50 transition-colors" title="Mark complete"></button>
                                </form>
                                @else
                                    <div class="grid h-5 w-5 place-items-center rounded-lg bg-emerald-500 text-white shrink-0">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold text-slate-800 {{ $task->completed_at ? 'line-through text-slate-400' : '' }}">{{ $task->title }}</p>
                                    <div class="mt-0.5 flex items-center gap-2 text-[11px] text-slate-400">
                                        <span class="font-semibold {{ $task->priority === 'high' ? 'text-rose-600' : ($task->priority === 'medium' ? 'text-amber-600' : 'text-slate-500') }}">{{ ucfirst($task->priority) }} Priority</span>
                                        @if($task->due_at)
                                            <span>&bull;</span>
                                            <span class="{{ $task->isOverdue() && !$task->completed_at ? 'text-rose-600 font-bold' : '' }}">Due {{ $task->due_at->format('d M Y') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="py-8 text-center text-xs font-medium text-slate-400">No tasks created yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar 1-column Details --}}
        <div class="space-y-6">
            <section class="apple-card p-6">
                <h3 class="apple-subheading text-base font-bold text-slate-900 border-b border-slate-100 pb-3 mb-4">Application Details</h3>
                <dl class="space-y-3 text-xs">
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Application Reference</dt>
                        <dd class="mt-0.5 font-mono font-bold text-slate-900">{{ $application->uid }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Target University</dt>
                        <dd class="mt-0.5 font-semibold text-slate-800">{{ $application->university?->name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Intake Period</dt>
                        <dd class="mt-0.5 font-semibold text-slate-800">{{ $application->intake_month ?: '' }} {{ $application->intake_year ?: 'Flexible' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Assigned Consultant</dt>
                        <dd class="mt-0.5 font-semibold text-slate-800">{{ $application->consultant?->name ?? 'Unassigned' }}</dd>
                    </div>
                    <div>
                        <dt class="apple-caption text-[11px] font-bold text-slate-400 uppercase tracking-wider">Creation Date</dt>
                        <dd class="mt-0.5 font-semibold text-slate-800">{{ $application->created_at->format('d M Y H:i') }}</dd>
                    </div>
                </dl>
            </section>

            {{-- Candidate Card --}}
            <section class="apple-card p-5 bg-gradient-to-br from-blue/5 via-white/80 to-blue/10 border-blue/20">
                <p class="apple-caption text-[11px] font-bold text-blue uppercase tracking-wider mb-2.5">Candidate</p>
                <a href="{{ route('candidates.show', $application->candidate) }}" class="group flex items-center gap-3">
                    <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-blue text-xs font-bold text-white shadow-sm">
                        {{ mb_substr($application->candidate->first_name, 0, 1) }}{{ mb_substr($application->candidate->last_name, 0, 1) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-bold text-slate-900 group-hover:text-blue transition-colors">{{ $application->candidate->first_name }} {{ $application->candidate->last_name }}</p>
                        <p class="font-mono text-[11px] text-slate-500">{{ $application->candidate->uid }}</p>
                    </div>
                    <svg class="h-4 w-4 text-slate-400 group-hover:text-blue transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                </a>
            </section>
        </div>
    </div>
</x-layouts.crm>
