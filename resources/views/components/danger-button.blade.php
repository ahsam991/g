@props(['href' => null])

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'apple-press inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-b from-rose-600 to-rose-700 px-4 py-2.5 text-xs font-semibold text-white shadow-sm border border-rose-700/80 hover:from-rose-500 hover:to-rose-600 focus:outline-none focus:ring-2 focus:ring-rose-400/40 disabled:opacity-50 transition-all']) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['type' => 'submit', 'class' => 'apple-press inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-b from-rose-600 to-rose-700 px-4 py-2.5 text-xs font-semibold text-white shadow-sm border border-rose-700/80 hover:from-rose-500 hover:to-rose-600 focus:outline-none focus:ring-2 focus:ring-rose-400/40 disabled:opacity-50 transition-all']) }}>
        {{ $slot }}
    </button>
@endif
