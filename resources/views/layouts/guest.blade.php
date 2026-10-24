<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in &middot; {{ settings('company.name', config('app.name')) }}</title>
    <x-favicon />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Source+Sans+3:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans antialiased text-slate-900 flex flex-col justify-center py-12 px-4 sm:px-6 lg:px-8"
      style="background: #FAFAF8;">
    
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        {{-- Brand Logo --}}
        <a href="/" class="group inline-flex items-center gap-3 apple-press mb-6">
            <div class="grid h-12 w-12 place-items-center rounded-2xl bg-gradient-to-tr from-white/20 to-white/5 border border-line shadow-inner">
                <img src="{{ asset('images/logo-mark.png') }}" alt="" class="h-9 w-9" width="36" height="36">
            </div>
            <div class="text-left leading-tight">
                <span class="font-display text-lg font-bold tracking-tight text-ink group-hover:text-gold transition-colors">Global <span class="text-[#8B6508]">Consultancy</span></span>
                <span class="block text-[11px] tracking-widest text-muted uppercase font-semibold">Education CRM</span>
            </div>
        </a>
    </div>

    {{-- Apple Glass Login Card --}}
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <div class="rounded-3xl border border-line bg-white/95 p-8 sm:p-10 shadow-2xl backdrop-blur-2xl ring-1 ring-black/5">
            {{ $slot }}
        </div>

        <p class="mt-8 text-center text-xs text-muted font-medium">
            &copy; {{ date('Y') }} {{ settings('company.name', 'Global Consultancy Education') }}. All rights reserved.
        </p>
    </div>
</body>
</html>
