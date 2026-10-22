@props(['href' => null])

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'apple-press inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-b from-[#0B1F3A] to-[#061325] px-4 py-2.5 text-xs font-semibold text-white shadow-sm border border-navy/90 hover:from-[#0E2A4F] hover:to-[#0B1F3A] focus:outline-none focus:ring-2 focus:ring-blue/30 disabled:opacity-50 transition-all']) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['type' => 'submit', 'class' => 'apple-press inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-b from-[#0B1F3A] to-[#061325] px-4 py-2.5 text-xs font-semibold text-white shadow-sm border border-navy/90 hover:from-[#0E2A4F] hover:to-[#0B1F3A] focus:outline-none focus:ring-2 focus:ring-blue/30 disabled:opacity-50 transition-all']) }}>
        {{ $slot }}
    </button>
@endif
