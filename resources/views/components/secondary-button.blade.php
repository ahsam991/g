@props(['href' => null])

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'apple-press inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200/90 bg-white/90 min-h-[44px] px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm backdrop-blur-sm hover:bg-white hover:border-slate-300 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-300/50 disabled:opacity-50 transition-all']) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => 'apple-press inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200/90 bg-white/90 min-h-[44px] px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm backdrop-blur-sm hover:bg-white hover:border-slate-300 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-300/50 disabled:opacity-50 transition-all']) }}>
        {{ $slot }}
    </button>
@endif
