@props(['active' => false])

<a {{ $attributes->merge([
    'class' => 'group flex items-center gap-3 rounded-xl px-3 py-2 text-xs transition-all duration-150 apple-press '
        . ($active 
            ? 'bg-gradient-to-r from-white/15 to-white/10 text-white font-semibold shadow-sm ring-1 ring-white/15 border-l-2 border-[#F4B544]' 
            : 'text-white/70 hover:text-white hover:bg-white/[0.08] font-medium'),
]) }} @if($active) aria-current="page" @endif>
    @if(isset($icon))
        <span class="{{ $active ? 'text-[#F4B544]' : 'text-white/50 group-hover:text-white/90' }} transition-colors">
            {{ $icon }}
        </span>
    @endif
    <span class="truncate">{{ $slot }}</span>
</a>
