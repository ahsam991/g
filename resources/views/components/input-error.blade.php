@props(['messages'])

{{-- Wildcard lookups such as $errors->get('files.*') return one array per field, so flatten before printing. --}}
@php($lines = collect($messages)->flatten()->filter()->unique())

@if ($lines->isNotEmpty())
    <ul {{ $attributes->merge(['class' => 'text-sm text-red-600 space-y-1']) }}>
        @foreach ($lines as $line)
            <li>{{ $line }}</li>
        @endforeach
    </ul>
@endif
