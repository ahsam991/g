@props(['status', 'tone' => null])

@php
    $value = strtolower((string) $status);

    $tone ??= match (true) {
        str_contains($value, 'reject'), str_contains($value, 'refus'),
        str_contains($value, 'expired'), str_contains($value, 'overdue'),
        str_contains($value, 'withdraw'), str_contains($value, 'lost'),
        str_contains($value, 'clawed'), str_contains($value, 'cancel') => 'danger',

        str_contains($value, 'pending'), str_contains($value, 'await'),
        str_contains($value, 'review'), str_contains($value, 'draft'),
        str_contains($value, 'required'), str_contains($value, 'new') => 'warning',

        str_contains($value, 'verified'), str_contains($value, 'approved'),
        str_contains($value, 'paid'), str_contains($value, 'enrolled'),
        str_contains($value, 'issued'), str_contains($value, 'complete'),
        str_contains($value, 'active'), str_contains($value, 'qualified') => 'success',

        str_contains($value, 'contacted'), str_contains($value, 'in_progress'),
        str_contains($value, 'applied'), str_contains($value, 'unconditional'),
        str_contains($value, 'booked') => 'info',

        default => 'neutral',
    };

    $badges = [
        'success' => [
            'class' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20',
            'dot' => 'bg-emerald-500 shadow-[0_0_6px_rgba(16,185,129,0.6)]',
        ],
        'warning' => [
            'class' => 'bg-amber-50 text-amber-800 ring-1 ring-amber-600/20',
            'dot' => 'bg-amber-500 shadow-[0_0_6px_rgba(245,158,11,0.6)]',
        ],
        'danger' => [
            'class' => 'bg-rose-50 text-rose-700 ring-1 ring-rose-600/20',
            'dot' => 'bg-rose-500 shadow-[0_0_6px_rgba(244,63,94,0.6)]',
        ],
        'info' => [
            'class' => 'bg-blue-50 text-blue ring-1 ring-blue/20',
            'dot' => 'bg-blue shadow-[0_0_6px_rgba(18,100,216,0.6)]',
        ],
        'neutral' => [
            'class' => 'bg-slate-100 text-slate-700 ring-1 ring-slate-300/40',
            'dot' => 'bg-slate-400',
        ],
    ];

    $cfg = $badges[$tone] ?? $badges['neutral'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold tracking-normal backdrop-blur-sm '.$cfg['class']]) }}>
    <span class="h-1.5 w-1.5 rounded-full shrink-0 {{ $cfg['dot'] }}"></span>
    <span>{{ Str::headline(str_replace('_', ' ', (string) $status)) }}</span>
</span>
