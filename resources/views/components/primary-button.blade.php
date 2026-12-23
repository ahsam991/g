@props(['href' => null])

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'apple-press inline-flex items-center justify-center gap-2 rounded-xl bg-[#8B6508] min-h-[44px] px-4 py-2.5 text-sm font-semibold text-white shadow-sm border border-[#8B6508] hover:bg-[#B8860B] focus:outline-none focus:ring-2 focus:ring-blue/30 disabled:opacity-50 transition-all']) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['type' => 'submit', 'class' => 'apple-press inline-flex items-center justify-center gap-2 rounded-xl bg-[#8B6508] min-h-[44px] px-4 py-2.5 text-sm font-semibold text-white shadow-sm border border-[#8B6508] hover:bg-[#B8860B] focus:outline-none focus:ring-2 focus:ring-blue/30 disabled:opacity-50 transition-all']) }}>
        {{ $slot }}
    </button>
@endif
