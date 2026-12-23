@props(['title' => 'My portal'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} &middot; {{ settings('company.name', config('app.name')) }}</title>
    <x-favicon />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Source+Sans+3:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-canvas font-sans text-ink antialiased">
    <header class="border-b border-line bg-white">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <a href="{{ route('portal.dashboard') }}" class="inline-flex items-center">
                <img src="{{ asset('images/logo.png') }}" alt="{{ settings('company.name', config('app.name')) }}" class="h-9 w-auto" width="800" height="186">
            </a>
            <div class="flex items-center gap-2">
                <x-notification-bell />
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="min-h-[44px] rounded-xl border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-700 hover:bg-slate-50">Sign out</button>
                </form>
            </div>
        </div>
        <nav class="mx-auto flex max-w-5xl gap-1 overflow-x-auto px-4" aria-label="Portal">
            @foreach(['portal.dashboard' => 'Overview', 'portal.messages' => 'Messages', 'portal.appointments' => 'Appointments', 'portal.invoices' => 'Invoices', 'portal.privacy' => 'Privacy', 'profile.edit' => 'My account'] as $route => $label)
                <a href="{{ route($route) }}" @if(request()->routeIs($route)) aria-current="page" @endif
                   class="inline-flex min-h-[44px] items-center whitespace-nowrap border-b-2 px-3 text-sm font-semibold {{ request()->routeIs($route) ? 'border-gold text-ink' : 'border-transparent text-slate-600 hover:text-ink' }}">{{ $label }}</a>
            @endforeach
        </nav>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-8">
        @if(session('status'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-900" role="status">{{ session('status') }}</div>
        @endif
        {{ $slot }}
    </main>
</body>
</html>
