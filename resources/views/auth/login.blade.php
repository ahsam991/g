<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="apple-heading text-xl font-bold tracking-tight text-slate-900">Sign in to CRM Workspace</h2>
        <p class="mt-1 text-xs text-slate-500 font-medium">Enter authorized credentials to continue</p>
    </div>

    <x-auth-session-status class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Email Address" class="text-xs font-semibold text-slate-700" />
            <x-text-input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                          class="mt-1.5 block w-full text-xs font-medium" placeholder="name@globalconsultancy.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="password" value="Account Password" class="text-xs font-semibold text-slate-700" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password"
                          class="mt-1.5 block w-full text-xs font-medium" placeholder="••••••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="flex items-center justify-between text-xs pt-1">
            <label for="remember_me" class="apple-press inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-blue focus:ring-blue/30 h-4 w-4">
                <span class="text-slate-600 font-medium">Keep me signed in</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="font-semibold text-blue hover:underline">Forgot password?</a>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit" class="apple-press w-full rounded-xl bg-gradient-to-b from-[#0B1F3A] to-[#061325] px-6 py-2.5 text-xs font-semibold text-white shadow-sm border border-navy hover:from-[#0E2A4F] hover:to-[#0B1F3A] focus:outline-none focus:ring-2 focus:ring-blue/30 transition-all">
                Sign in
            </button>
        </div>
    </form>
</x-guest-layout>
