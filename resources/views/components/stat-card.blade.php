@props(['label', 'value', 'trend' => null, 'href' => null, 'tone' => 'navy', 'icon' => null])

@php
    $toneConfigs = [
        'navy' => [
            'iconBg' => 'bg-slate-100 text-slate-700',
            'valColor' => 'text-slate-900',
            'border' => 'border-slate-200/80',
        ],
        'blue' => [
            'iconBg' => 'bg-blue/10 text-blue',
            'valColor' => 'text-blue',
            'border' => 'border-blue/20',
        ],
        'orange' => [
            'iconBg' => 'bg-amber-100 text-amber-700',
            'valColor' => 'text-amber-600',
            'border' => 'border-amber-200/80',
        ],
        'success' => [
            'iconBg' => 'bg-emerald-100 text-emerald-700',
            'valColor' => 'text-emerald-600',
            'border' => 'border-emerald-200/80',
        ],
        'warning' => [
            'iconBg' => 'bg-amber-100 text-amber-700',
            'valColor' => 'text-amber-600',
            'border' => 'border-amber-200/80',
        ],
        'danger' => [
            'iconBg' => 'bg-rose-100 text-rose-700',
            'valColor' => 'text-rose-600',
            'border' => 'border-rose-200/80',
        ],
    ];

    $cfg = $toneConfigs[$tone] ?? $toneConfigs['navy'];
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if($href) href="{{ $href }}" @endif
    class="apple-card apple-card-hover block p-5 relative overflow-hidden group {{ $href ? 'cursor-pointer apple-press' : '' }}">
    <div class="flex items-center justify-between gap-3">
        <span class="apple-caption text-[11px] font-bold text-slate-500 uppercase tracking-wider">{{ $label }}</span>
        @if(isset($icon))
            <div class="grid h-8 w-8 place-items-center rounded-xl {{ $cfg['iconBg'] }} shadow-sm group-hover:scale-105 transition-transform duration-200">
                {{ $icon }}
            </div>
        @endif
    </div>

    <div class="mt-2.5 flex items-baseline justify-between gap-2">
        <p class="apple-heading text-3xl font-bold tracking-tight {{ $cfg['valColor'] }} tabular-nums">{{ $value }}</p>
        
        @if($trend !== null)
            <div class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $trend >= 0 ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/70' : 'bg-rose-50 text-rose-700 ring-1 ring-rose-200/70' }}">
                <svg class="h-3 w-3 {{ $trend < 0 ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18"/></svg>
                <span>{{ $trend >= 0 ? '+' : '' }}{{ $trend }}%</span>
            </div>
        @endif
    </div>
</{{ $tag }}>
