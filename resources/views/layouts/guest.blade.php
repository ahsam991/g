<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in &middot; {{ settings('company.name', config('app.name')) }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans antialiased text-slate-900 flex flex-col justify-center py-12 px-4 sm:px-6 lg:px-8"
      style="background: radial-gradient(900px 600px at 50% 15%, rgba(18, 100, 216, 0.25) 0%, transparent 70%), radial-gradient(800px 400px at 80% 80%, rgba(244, 181, 68, 0.08) 0%, transparent 60%), #0B1F3A;">
    
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        {{-- Brand Logo --}}
        <a href="/" class="group inline-flex items-center gap-3 apple-press mb-6">
            <div class="grid h-12 w-12 place-items-center rounded-2xl bg-gradient-to-tr from-white/20 to-white/5 border border-white/20 shadow-inner">
                <img src="{{ asset('images/logo-sm.png') }}" alt="GCE" class="h-8 w-auto brightness-0 invert" width="32" height="32">
            </div>
            <div class="text-left leading-tight">
                <span class="font-display text-lg font-bold tracking-tight text-white group-hover:text-gold transition-colors">Global <span class="text-[#F4B544]">Consultancy</span></span>
                <span class="block text-[10px] tracking-widest text-white/50 uppercase font-semibold">Education CRM Workspace</span>
            </div>
        </a>
    </div>

    {{-- Apple Glass Login Card --}}
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <div class="rounded-3xl border border-white/20 bg-white/95 p-8 sm:p-10 shadow-2xl backdrop-blur-2xl ring-1 ring-black/5">
            {{ $slot }}
        </div>

        <p class="mt-8 text-center text-xs text-white/40 font-medium">
            &copy; {{ date('Y') }} {{ settings('company.name', 'Global Consultancy Education') }}. All rights reserved.
        </p>
    </div>
</body>
</html>
