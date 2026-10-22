@props(['rows', 'searchable' => true, 'placeholder' => 'Search records...'])

<div class="apple-card overflow-hidden">
    @if($searchable)
        <form method="GET" class="flex flex-wrap items-center gap-3 border-b border-slate-200/70 bg-white/60 p-4 backdrop-blur-sm">
            <div class="relative min-w-0 flex-1">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                </div>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder }}"
                       class="w-full rounded-xl border border-slate-200/80 bg-white/90 pl-10 pr-4 py-2 text-xs font-medium text-slate-800 placeholder-slate-400 shadow-sm transition-all focus:border-blue focus:bg-white focus:ring-2 focus:ring-blue/20" />
            </div>

            @if(isset($filters))
                <div class="flex flex-wrap items-center gap-2">
                    {{ $filters }}
                </div>
            @endif

            <button type="submit" class="apple-press inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-b from-[#0B1F3A] to-[#061325] px-4 py-2 text-xs font-semibold text-white shadow-sm border border-navy hover:from-[#0E2A4F] hover:to-[#0B1F3A] focus:outline-none focus:ring-2 focus:ring-blue/30 transition-all">
                <span>Filter</span>
            </button>

            @if(request()->hasAny(['q', 'status', 'assigned_to', 'role', 'search', 'type', 'archived']))
                <a href="{{ url()->current() }}" class="apple-press inline-flex items-center gap-1 rounded-xl px-2.5 py-1.5 text-xs font-medium text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-colors">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span>Reset</span>
                </a>
            @endif
        </form>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
            <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200/60 select-none">
                <tr>{{ $head }}</tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white/50">
                {{ $body }}
            </tbody>
        </table>
    </div>

    @if(isset($rows) && method_exists($rows, 'hasPages') && $rows->hasPages())
        <div class="border-t border-slate-100 bg-slate-50/50 px-4 py-3">
            {{ $rows->withQueryString()->links() }}
        </div>
    @endif
</div>
