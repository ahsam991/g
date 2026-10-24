<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in &middot; {{ settings('company.name', config('app.name')) }}</title>
    <x-favicon />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Source+Sans+3:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-canvas font-sans text-ink antialiased">
<div class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
    <main class="grid w-full max-w-[1080px] grid-cols-1 overflow-hidden rounded-3xl border border-teal/25 bg-white shadow-[0_24px_60px_rgba(15,76,74,0.12)] md:grid-cols-2 md:min-h-[640px]">

        <section class="flex flex-col p-6 sm:p-10 md:px-14 md:py-12">
            <a href="{{ url('/') }}" class="inline-flex self-start">
                <img src="{{ asset('images/logo.png') }}" alt="{{ settings('company.name', config('app.name')) }}" class="h-12 w-auto" width="800" height="186">
            </a>

            <div class="my-auto w-full max-w-sm pt-10">
                <h1 class="text-4xl font-bold tracking-tight text-[#241A4F]">Welcome back!</h1>
                <p class="mt-2 text-base text-[#241A4F]">Please sign in to your account.</p>

                <x-auth-session-status class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-800" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="mt-8" novalidate>
                    @csrf

                    <div class="relative">
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" maxlength="255" placeholder=" "
                               class="peer block h-14 w-full rounded-2xl border-[1.5px] border-[#D6D1C7] bg-white px-4 pt-4 text-base text-ink focus:border-teal focus:outline-none focus:ring-4 focus:ring-teal/15 @error('email') border-danger @enderror">
                        <label for="email" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-base text-muted transition-all peer-focus:top-3 peer-focus:translate-y-0 peer-focus:text-xs peer-[:not(:placeholder-shown)]:top-3 peer-[:not(:placeholder-shown)]:translate-y-0 peer-[:not(:placeholder-shown)]:text-xs">Email address</label>
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                    </div>

                    <div class="relative mt-4">
                        <input id="password" type="password" name="password" required autocomplete="current-password" maxlength="1024" placeholder=" "
                               class="peer block h-14 w-full rounded-2xl border-[1.5px] border-[#D6D1C7] bg-white px-4 pt-4 text-base text-ink focus:border-teal focus:outline-none focus:ring-4 focus:ring-teal/15 @error('password') border-danger @enderror">
                        <label for="password" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-base text-muted transition-all peer-focus:top-3 peer-focus:translate-y-0 peer-focus:text-xs peer-[:not(:placeholder-shown)]:top-3 peer-[:not(:placeholder-shown)]:translate-y-0 peer-[:not(:placeholder-shown)]:text-xs">Password</label>
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                    </div>

                    <div class="mt-4 flex items-center justify-between gap-4 text-sm">
                        <label for="remember_me" class="inline-flex min-h-[44px] cursor-pointer items-center gap-2">
                            <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 rounded border-line text-teal focus:ring-teal/30">
                            <span class="font-medium text-ink">Keep me signed in</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="inline-flex min-h-[44px] items-center font-semibold text-[#B42318] underline underline-offset-4 hover:text-[#8A1C12]">Forgot password?</a>
                        @endif
                    </div>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <button type="submit" class="h-14 flex-1 rounded-2xl bg-teal text-base font-semibold text-white shadow-lg shadow-teal/25 transition hover:bg-teal-deep focus:outline-none focus-visible:ring-4 focus-visible:ring-teal/30">
                            Login
                        </button>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex h-14 flex-1 items-center justify-center rounded-2xl border-[1.5px] border-teal bg-white text-base font-semibold text-teal transition hover:bg-teal hover:text-white focus:outline-none focus-visible:ring-4 focus-visible:ring-teal/30">
                                Create account
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <p class="mt-10 text-sm text-muted">By signing in you agree to our terms and our data policy.</p>
        </section>

        <aside class="relative hidden overflow-hidden bg-gradient-to-br from-teal-deep via-teal to-[#2D8A6E] md:block" aria-hidden="true">
            @if (file_exists(public_path('images/login-graduate.png')))
                {{-- Side image: a transparent PNG of a graduate, standing on the teal panel. --}}
                <img src="{{ asset('images/login-graduate.png') }}" alt="" width="430" height="762"
                     class="absolute bottom-0 left-1/2 h-[80%] w-auto max-w-none -translate-x-1/2 object-contain drop-shadow-2xl">
            @else
            <svg class="absolute inset-0 h-full w-full" viewBox="0 0 600 720" preserveAspectRatio="xMidYMid slice" focusable="false">
                <g fill="none" stroke="#ffffff" stroke-opacity="0.18" stroke-width="2">
                    <circle cx="300" cy="330" r="150"/>
                    <circle cx="300" cy="330" r="210"/>
                    <circle cx="300" cy="330" r="270"/>
                </g>
                <g fill="#ffffff" fill-opacity="0.1">
                    <path d="M120 180 C 60 300, 80 460, 180 560 C 200 420, 190 300, 120 180 Z"/>
                    <path d="M480 150 C 560 280, 540 440, 430 560 C 410 420, 420 290, 480 150 Z"/>
                    <path d="M260 520 C 230 610, 300 680, 360 690 C 350 620, 330 560, 260 520 Z"/>
                </g>
                <circle cx="300" cy="330" r="92" fill="#FFC233" fill-opacity="0.92"/>
                <path d="M282 292 L330 330 L282 368 Z" fill="#17605E"/>
            </svg>
            @endif
            <span class="absolute {{ file_exists(public_path('images/login-graduate.png')) ? 'top-8' : 'bottom-8' }} left-8 right-8 font-display text-2xl leading-snug text-white [text-shadow:0_2px_12px_rgba(15,76,74,0.6)]">Study abroad, with a counsellor who stays with you.</span>
        </aside>
    </main>
</div>
</body>
</html>
