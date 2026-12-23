@props(['title' => 'Nothing here yet', 'message' => null, 'description' => null])

@php
    $desc = $message ?? $description;
@endphp

<div class="apple-card border-dashed border-slate-300/80 bg-white/60 px-6 py-14 text-center backdrop-blur-sm">
    <div class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-400 shadow-inner">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/>
        </svg>
    </div>

    <h3 class="apple-heading mt-4 text-base font-bold text-slate-800">{{ $title }}</h3>

    @if($desc)
        <p class="mx-auto mt-1.5 max-w-sm text-xs font-medium text-slate-500">{{ $desc }}</p>
    @endif

    @if(isset($action))
        <div class="mt-5 flex justify-center">{{ $action }}</div>
    @endif
</div>
