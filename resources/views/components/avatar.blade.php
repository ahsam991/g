@props(['user', 'size' => 'h-7 w-7'])
@if($user->avatar_path)
    <img src="{{ route('avatars.show', $user) }}?v={{ $user->updated_at?->timestamp }}" alt="" class="{{ $size }} shrink-0 rounded-lg object-cover" width="56" height="56">
@else
    <span {{ $attributes->merge(['class' => $size.' grid shrink-0 place-items-center rounded-lg bg-gradient-to-tr from-navy to-slate-800 text-xs font-bold text-white']) }} aria-hidden="true">{{ Str::upper(Str::substr($user->name, 0, 1)) }}</span>
@endif
