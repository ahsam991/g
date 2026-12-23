@props(['active' => false])

<a {{ $attributes->merge([
    'class' => 'group flex items-center gap-3 rounded-xl px-3 py-2 text-xs transition-all duration-150 apple-press '
        . ($active 
            ? 'bg-[#FBF6EA] text-ink font-semibold shadow-sm ring-1 ring-line border-l-2 border-[#B8860B]' 
            : 'text-muted hover:text-ink hover:bg-canvas font-medium'),
]) }} @if($active) aria-current="page" @endif>
    @if(isset($icon))
        <span class="{{ $active ? 'text-[#8B6508]' : 'text-muted group-hover:text-muted' }} transition-colors">
            {{ $icon }}
        </span>
    @endif
    <span class="truncate">{{ $slot }}</span>
</a>
