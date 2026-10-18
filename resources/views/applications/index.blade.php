<x-layouts.crm title="Applications">
    <x-page-header title="Applications" description="Track and manage student applications.">
        @can('create', App\Models\Application::class)
        <a href="{{ route('applications.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-blue px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-bright">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            New Application
        </a>
        @endcan
    </x-page-header>

    @if(session('status'))
        <div class="mb-4 rounded-xl border border-success/20 bg-success/5 px-4 py-3 text-sm text-success">{{ session('status') }}</div>
    @endif

    {{-- Filters --}}
    <form class="mb-6 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search UID, name..."
               class="rounded-xl border border-line bg-white/70 px-4 py-2 text-sm shadow-sm backdrop-blur-sm focus:border-blue focus:ring-blue">
        <select name="status" class="rounded-xl border border-line bg-white/70 px-4 py-2 text-sm shadow-sm backdrop-blur-sm" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            @foreach($statuses as $slug => $label)
                <option value="{{ $slug }}" {{ request('status') === $slug ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl bg-navy px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-navy/90">Filter</button>
        @if(request()->anyFilled(['search','status']))
            <a href="{{ route('applications.index') }}" class="rounded-xl border border-line px-4 py-2 text-sm text-muted hover:bg-canvas">Clear</a>
        @endif
    </form>

    @if($applications->isEmpty())
        <x-empty-state title="No applications yet" description="Create the first application from a student's profile." />
    @else
        <div class="overflow-hidden rounded-2xl border border-line bg-white/80 shadow-sm backdrop-blur-sm">
            <table class="min-w-full divide-y divide-line text-sm">
                <thead class="bg-canvas/80">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-muted">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-muted">Student</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-muted">University</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-muted">Intake</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-muted">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-muted">Consultant</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-muted">Created</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-muted">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach($applications as $app)
                        <tr class="transition-colors hover:bg-blue-sky/20">
                            <td class="px-4 py-3 font-mono text-xs text-muted">{{ $app->uid }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('candidates.show', $app->candidate) }}" class="font-medium text-navy hover:text-blue">
                                    {{ $app->candidate->first_name }} {{ $app->candidate->last_name }}
                                </a>
                                <div class="text-xs text-muted">{{ $app->candidate->uid }}</div>
                            </td>
                            <td class="px-4 py-3 text-ink">{{ $app->university?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-muted">
                                @if($app->intake_month || $app->intake_year)
                                    {{ $app->intake_month }} {{ $app->intake_year }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $app->status_color }}">
                                    {{ $app->status_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-muted">{{ $app->consultant?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-muted">{{ $app->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('applications.show', $app) }}" class="rounded-lg px-3 py-1.5 text-xs font-medium text-blue hover:bg-blue-sky transition">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $applications->links() }}</div>
    @endif
</x-layouts.crm>
