@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border border-slate-200/90 bg-white/95 text-slate-800 placeholder-slate-400 rounded-xl shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20 transition-all text-xs font-medium disabled:bg-slate-100 disabled:opacity-60']) }}>
