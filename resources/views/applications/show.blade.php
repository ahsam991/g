<x-layouts.crm :title="'Application '.$application->uid">
    <x-page-header :title="'Application '.$application->uid"
                   :subtitle="$application->candidate->first_name.' '.$application->candidate->last_name.' · '.$application->status_label">
        <a href="{{ route('applications.index') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-line px-3 py-2 text-sm text-muted hover:bg-canvas transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            All Applications
        </a>
    </x-page-header>

    @if(session('status'))
        <div class="mb-4 rounded-xl border border-success/20 bg-success/5 px-4 py-3 text-sm text-success">{{ session('status') }}</div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Left: main content --}}
        <div class="space-y-6 lg:col-span-2">
            {{-- Status pipeline --}}
            <div class="overflow-hidden rounded-2xl border border-line bg-white/80 backdrop-blur-sm">
                <div class="border-b border-line bg-canvas/50 px-5 py-4">
                    <h2 class="font-display text-base font-semibold text-navy">Application Status</h2>
                </div>
                <div class="p-5">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="rounded-full px-4 py-1.5 text-sm font-semibold {{ $application->status_color }}">
                            {{ $application->status_label }}
                        </span>
                        @if($application->submitted_at)
                            <span class="text-xs text-muted">Submitted {{ $application->submitted_at->format('d M Y') }}</span>
                        @endif
                    </div>

                    @can('transition', $application)
                    @if(!$application->isTerminal() && count($allowed) > 0)
                    <div class="mt-4 border-t border-line pt-4">
                        <p class="mb-2 text-xs font-medium text-muted uppercase tracking-wider">Move to Next Stage</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($allowed as $nextStatus)
                            <form method="POST" action="{{ route('applications.transition', $application) }}"
                                  @if(in_array($nextStatus, ['rejected','withdrawn','visa_refused'])) x-data="{open:false}" @endif>
                                @csrf
                                <input type="hidden" name="to_status" value="{{ $nextStatus }}">
                                @if(in_array($nextStatus, ['rejected','withdrawn','visa_refused']))
                                    <button type="button" @click="open=true"
                                            class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-100 transition">
                                        {{ App\Models\Application::STATUS_LABELS[$nextStatus] }}
                                    </button>
                                    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-navy/40 backdrop-blur-sm">
                                        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                                            <h3 class="font-display text-lg font-semibold text-navy">Confirm: {{ App\Models\Application::STATUS_LABELS[$nextStatus] }}</h3>
                                            <p class="mt-1 text-sm text-muted">A reason is required.</p>
                                            <textarea name="reason" rows="3" required
                                                      class="mt-3 block w-full rounded-xl border-line text-sm focus:border-blue focus:ring-blue"
                                                      placeholder="Enter reason…"></textarea>
                                            <div class="mt-4 flex gap-2">
                                                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">Confirm</button>
                                                <button type="button" @click="open=false" class="rounded-lg border border-line px-4 py-2 text-sm text-muted hover:bg-canvas">Cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <button type="submit"
                                            class="rounded-lg border border-blue/20 bg-blue-sky px-3 py-1.5 text-xs font-medium text-blue hover:bg-blue/10 transition">
                                        {{ App\Models\Application::STATUS_LABELS[$nextStatus] }}
                                    </button>
                                @endif
                            </form>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    @endcan
                </div>
            </div>

            {{-- Tabs: Timeline / Notes / Tasks --}}
            <div x-data="{ tab: 'timeline' }" class="overflow-hidden rounded-2xl border border-line bg-white/80 backdrop-blur-sm">
                <div class="flex border-b border-line">
                    @foreach(['timeline' => 'Timeline', 'notes' => 'Notes ('.count($application->notes).')', 'tasks' => 'Tasks ('.count($application->tasks).')'] as $key => $label)
                        <button @click="tab='{{ $key }}'"
                                :class="tab === '{{ $key }}' ? 'border-b-2 border-blue text-blue' : 'text-muted hover:text-ink'"
                                class="px-5 py-3 text-sm font-medium transition-colors">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                {{-- Timeline --}}
                <div x-show="tab === 'timeline'" class="p-5">
                    @if($application->statusHistory->isEmpty())
                        <p class="py-8 text-center text-sm text-muted">No history yet.</p>
                    @else
                        <ol class="relative border-l border-line pl-6 space-y-5">
                            @foreach($application->statusHistory->sortByDesc('created_at') as $entry)
                            <li class="relative">
                                <div class="absolute -left-6 mt-1.5 h-3 w-3 rounded-full border-2 border-white bg-blue shadow-sm"></div>
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-medium text-ink">
                                            @if($entry->from_status)
                                                <span class="text-muted">{{ App\Models\Application::STATUS_LABELS[$entry->from_status] ?? $entry->from_status }}</span>
                                                <svg class="inline h-3 w-3 text-muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                                            @endif
                                            <span class="{{ App\Models\Application::STATUS_COLORS[$entry->to_status] ?? '' }} rounded-full px-2 py-0.5 text-xs font-medium">{{ App\Models\Application::STATUS_LABELS[$entry->to_status] ?? $entry->to_status }}</span>
                                        </p>
                                        @if($entry->reason)
                                            <p class="mt-1 rounded-lg bg-canvas p-2 text-xs text-ink">{{ $entry->reason }}</p>
                                        @endif
                                        <p class="mt-1 text-xs text-muted">By {{ $entry->changedBy?->name ?? 'System' }}</p>
                                    </div>
                                    <span class="shrink-0 text-xs text-muted">{{ $entry->created_at->format('d M Y H:i') }}</span>
                                </div>
                            </li>
                            @endforeach
                        </ol>
                    @endif
                </div>

                {{-- Notes --}}
                <div x-show="tab === 'notes'" class="p-5 space-y-4">
                    @can('update', $application)
                    <form method="POST" action="{{ route('applications.notes.store', $application) }}" class="space-y-3">
                        @csrf
                        <textarea name="body" rows="3" required
                                  class="block w-full rounded-xl border-line text-sm focus:border-blue focus:ring-blue"
                                  placeholder="Add a note…"></textarea>
                        <div class="flex items-center gap-3">
                            <label class="flex items-center gap-2 text-xs text-muted">
                                <input type="checkbox" name="internal" value="1" checked class="rounded border-line text-blue focus:ring-blue">
                                Internal only (not visible to student)
                            </label>
                            <button type="submit" class="rounded-lg bg-blue px-4 py-1.5 text-xs font-semibold text-white hover:bg-blue-bright transition ml-auto">Add Note</button>
                        </div>
                    </form>
                    @endcan

                    @forelse($application->notes->sortByDesc('created_at') as $note)
                        <div class="rounded-xl border border-line p-4 {{ $note->internal ? 'bg-amber-50/50' : 'bg-white' }}">
                            <div class="flex items-center justify-between gap-3 mb-2">
                                <div class="flex items-center gap-2">
                                    <div class="grid h-7 w-7 place-items-center rounded-full bg-navy text-xs font-bold text-white">
                                        {{ mb_substr($note->author?->name ?? '?', 0, 1) }}
                                    </div>
                                    <span class="text-sm font-medium text-ink">{{ $note->author?->name ?? 'System' }}</span>
                                    @if($note->internal)
                                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs text-amber-700">Internal</span>
                                    @endif
                                </div>
                                <span class="text-xs text-muted">{{ $note->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-ink leading-relaxed">{{ $note->body }}</p>
                        </div>
                    @empty
                        <p class="py-8 text-center text-sm text-muted">No notes yet.</p>
                    @endforelse
                </div>

                {{-- Tasks --}}
                <div x-show="tab === 'tasks'" class="p-5 space-y-4">
                    @can('update', $application)
                    <form method="POST" action="{{ route('applications.tasks.store', $application) }}" class="grid gap-3 rounded-xl bg-canvas/50 p-4 sm:grid-cols-3">
                        @csrf
                        <div class="sm:col-span-2">
                            <x-text-input name="title" placeholder="Task title…" required class="w-full" />
                        </div>
                        <div class="flex gap-2">
                            <select name="priority" class="flex-1 rounded-xl border-line text-sm focus:border-blue focus:ring-blue">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                            <button type="submit" class="rounded-xl bg-blue px-4 text-sm font-semibold text-white hover:bg-blue-bright transition">Add</button>
                        </div>
                        <div>
                            <input type="date" name="due_at" class="w-full rounded-xl border-line text-sm focus:border-blue focus:ring-blue">
                        </div>
                    </form>
                    @endcan

                    @forelse($application->tasks->sortBy('completed_at') as $task)
                        <div class="flex items-start gap-3 rounded-xl border border-line p-4 {{ $task->completed_at ? 'opacity-60' : '' }} {{ $task->isOverdue() ? 'border-red-200 bg-red-50/30' : 'bg-white' }}">
                            @if(!$task->completed_at)
                            <form method="POST" action="{{ route('tasks.complete', $task) }}" class="mt-0.5">
                                @csrf
                                <button type="submit" class="h-5 w-5 rounded border-2 border-line hover:border-blue transition" title="Complete task"></button>
                            </form>
                            @else
                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-success" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            @endif
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-ink {{ $task->completed_at ? 'line-through' : '' }}">{{ $task->title }}</p>
                                <div class="mt-1 flex items-center gap-2 text-xs text-muted">
                                    <span @class([
                                        'rounded-full px-2 py-0.5 font-medium',
                                        'bg-red-100 text-red-700' => $task->priority === 'high',
                                        'bg-yellow-100 text-yellow-700' => $task->priority === 'medium',
                                        'bg-gray-100 text-gray-600' => $task->priority === 'low',
                                    ])>{{ ucfirst($task->priority) }}</span>
                                    @if($task->due_at)
                                        <span class="{{ $task->isOverdue() ? 'text-red-600 font-medium' : '' }}">
                                            Due {{ $task->due_at->format('d M Y') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="py-8 text-center text-sm text-muted">No tasks. Add one above.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right sidebar --}}
        <div class="space-y-5">
            {{-- Details card --}}
            <div class="rounded-2xl border border-line bg-white/80 p-5 shadow-sm backdrop-blur-sm">
                <h3 class="mb-4 font-display text-sm font-semibold uppercase tracking-wider text-muted">Details</h3>
                <dl class="space-y-3 text-sm">
                    <div>
                        <dt class="text-xs text-muted">Application ID</dt>
                        <dd class="font-mono font-medium text-ink">{{ $application->uid }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted">Student</dt>
                        <dd><a href="{{ route('candidates.show', $application->candidate) }}" class="font-medium text-blue hover:underline">{{ $application->candidate->first_name }} {{ $application->candidate->last_name }}</a></dd>
                    </div>
                    @if($application->university)
                    <div>
                        <dt class="text-xs text-muted">University</dt>
                        <dd class="text-ink">{{ $application->university->name }}</dd>
                    </div>
                    @endif
                    @if($application->intake_month || $application->intake_year)
                    <div>
                        <dt class="text-xs text-muted">Intake</dt>
                        <dd class="text-ink">{{ $application->intake_month }} {{ $application->intake_year }}</dd>
                    </div>
                    @endif
                    <div>
                        <dt class="text-xs text-muted">Consultant</dt>
                        <dd class="text-ink">{{ $application->consultant?->name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted">Created</dt>
                        <dd class="text-ink">{{ $application->created_at->format('d M Y') }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Student link --}}
            <div class="rounded-2xl border border-line bg-blue-sky/40 p-4">
                <p class="text-xs font-semibold text-blue uppercase tracking-wider mb-2">Student Profile</p>
                <a href="{{ route('candidates.show', $application->candidate) }}"
                   class="flex items-center gap-3 group">
                    <div class="grid h-10 w-10 place-items-center rounded-full bg-blue text-sm font-bold text-white">
                        {{ mb_substr($application->candidate->first_name, 0, 1) }}{{ mb_substr($application->candidate->last_name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-medium text-navy group-hover:text-blue transition">{{ $application->candidate->first_name }} {{ $application->candidate->last_name }}</p>
                        <p class="text-xs text-muted">{{ $application->candidate->uid }}</p>
                    </div>
                    <svg class="ml-auto h-4 w-4 text-muted group-hover:text-blue transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</x-layouts.crm>
