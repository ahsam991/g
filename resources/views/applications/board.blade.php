<x-layouts.crm title="Application board">
    <x-page-header title="Application board" :subtitle="$total.' '.Str::plural('application', $total).' by stage. Drag a card to a stage, or use Change status on the card.'">
        <x-slot:actions>
            <a href="{{ route('applications.index') }}" class="inline-flex min-h-[44px] items-center rounded-xl border border-slate-200 bg-white px-4 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">List view</a>
        </x-slot:actions>
    </x-page-header>

    <x-input-error :messages="array_merge($errors->get('to_status'), $errors->get('reason'))" class="mb-4" />

    {{-- Desktop: stages side by side, drag and drop. Phone: stages stack, each card keeps its Change status menu. --}}
    <div class="grid gap-4 lg:grid-cols-6"
         x-data="{
            dragging: null,
            hint: '',
            reasonNeeded: ['rejected', 'withdrawn', 'visa_refused'],
            submitMove(form, to) {
                // Statuses that end an application need a written reason, asked for before the form is sent.
                if (this.reasonNeeded.includes(to)) {
                    const reason = window.prompt('Reason for this change (required):', '');
                    if (! reason || ! reason.trim()) {
                        form.querySelector('select').value = '';
                        this.hint = 'A reason is needed to make that change, so nothing was changed.';
                        return;
                    }
                    form.querySelector('[name=reason]').value = reason.trim();
                }
                form.submit();
            },
            drop(stage, statuses) {
                if (! this.dragging) return;
                const moves = this.dragging.allowed.filter(s => statuses.includes(s));
                if (moves.length === 1) {
                    const form = document.getElementById('move-' + this.dragging.id);
                    form.querySelector('select').value = moves[0];
                    this.submitMove(form, moves[0]);
                } else if (moves.length > 1) {
                    this.hint = 'Several statuses fit ' + stage + '. Pick the exact one with Change status on the card.';
                    document.getElementById('move-' + this.dragging.id)?.querySelector('select')?.focus();
                } else {
                    this.hint = 'This application cannot move to ' + stage + ' from its current status.';
                }
                this.dragging = null;
            }
         }">
        <p x-show="hint" x-text="hint" x-cloak class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-2 text-sm text-amber-900 lg:col-span-6" role="status"></p>

        @foreach($stages as $stage => $cards)
            <section class="flex min-w-0 flex-col rounded-2xl border border-slate-200 bg-slate-50/70"
                     aria-labelledby="stage-{{ Str::slug($stage) }}"
                     @dragover.prevent @drop.prevent="drop(@js($stage), @js(App\Models\Application::STAGES[$stage]))">
                <h2 id="stage-{{ Str::slug($stage) }}" class="flex items-center justify-between px-3 py-3 text-sm font-semibold text-slate-900">
                    {{ $stage }} <span class="rounded-full bg-white px-2 text-xs text-slate-600 ring-1 ring-slate-200">{{ $cards->count() }}</span>
                </h2>
                <ul class="flex-1 space-y-2 px-2 pb-3">
                    @forelse($cards as $card)
                        @php($application = $card['application'])
                        <li class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm"
                            @if($card['allowed']) draggable="true" @dragstart="dragging = { id: {{ $application->id }}, allowed: @js($card['allowed']) }; hint = ''" @dragend="dragging = null" @endif>
                            <a href="{{ route('applications.show', $application) }}" class="block text-sm font-semibold text-slate-900 hover:text-blue">{{ $application->candidate?->first_name }} {{ $application->candidate?->last_name }}</a>
                            <p class="break-words text-xs text-slate-600">{{ $application->university?->name }}</p>
                            <p class="mt-1.5"><span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ App\Models\Application::STATUS_COLORS[$application->status] ?? 'bg-slate-100 text-slate-800' }}">{{ App\Models\Application::STATUS_LABELS[$application->status] ?? $application->status }}</span></p>
                            @if($card['allowed'])
                                <form id="move-{{ $application->id }}" method="POST" action="{{ route('applications.transition', $application) }}" class="mt-2">
                                    @csrf
                                    <label for="status-{{ $application->id }}" class="sr-only">Change status for {{ $application->uid }}</label>
                                    <input type="hidden" name="reason" value="">
                                    <select id="status-{{ $application->id }}" name="to_status" @change="if ($el.value) submitMove($el.form, $el.value)" class="block w-full rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs text-slate-700">
                                        <option value="">Change status…</option>
                                        @foreach($card['allowed'] as $next)
                                            <option value="{{ $next }}">{{ App\Models\Application::STATUS_LABELS[$next] ?? $next }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            @endif
                        </li>
                    @empty
                        <li class="rounded-xl border border-dashed border-slate-300 px-3 py-4 text-center text-xs text-slate-600">Nothing here</li>
                    @endforelse
                </ul>
            </section>
        @endforeach
    </div>
</x-layouts.crm>
