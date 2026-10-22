@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-xs font-semibold text-slate-700 tracking-normal']) }}>
    {{ $value ?? $slot }}
</label>
