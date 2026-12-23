@props(['title', 'subtitle' => null, 'description' => null, 'breadcrumb' => null])

@php
    $subtitleText = $subtitle ?? $description;
@endphp

<div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        @if($breadcrumb)
            <div class="mb-1.5 flex items-center gap-1.5 text-xs text-slate-500 font-medium">
                {{ $breadcrumb }}
            </div>
        @endif

        <h2 class="apple-heading text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">{{ $title }}</h2>
        
        @if($subtitleText)
            <p class="mt-1 text-xs sm:text-sm text-slate-500 font-medium">{{ $subtitleText }}</p>
        @endif
    </div>

    @if(isset($actions))
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">{{ $actions }}</div>
    @elseif($slot->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">{{ $slot }}</div>
    @endif
</div>
