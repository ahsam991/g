<header x-data="{ open: false, scrolled: false }"
        @scroll.window="scrolled = window.scrollY > 20"
        class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
        :class="scrolled ? 'liquid-glass shadow-lg' : 'bg-transparent'">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5 sm:px-8 sm:py-6" aria-label="Main">
        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-2xl tracking-tight sm:text-3xl" style="font-family: 'Instrument Serif', serif">
            <span class="text-white">Global</span>
            <span class="text-orange">Consultancy</span>
        </a>

        {{-- Desktop nav --}}
        <div class="hidden items-center gap-8 md:flex">
            @foreach(['home' => 'Home', 'about' => 'About', 'destinations' => 'Destinations', 'courses' => 'Courses', 'services' => 'Services', 'contact' => 'Contact'] as $route => $label)
                <a href="{{ route($route) }}"
                   class="text-sm transition-colors {{ request()->routeIs($route) ? 'text-white' : 'text-white/60 hover:text-white' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- CTA --}}
        <div class="hidden items-center gap-3 md:flex">
            <a href="{{ route('login') }}" class="text-sm text-white/60 transition-colors hover:text-white">Sign in</a>
            <a href="{{ route('contact') }}"
               class="liquid-glass rounded-full px-6 py-2.5 text-sm text-white transition-transform hover:scale-[1.03]">
                Begin Journey
            </a>
        </div>

        {{-- Mobile toggle --}}
        <button @click="open = !open" class="md:hidden" aria-label="Menu">
            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path x-show="!open" d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round"/>
                <path x-show="open" x-cloak d="M6 18L18 6M6 6l12 12" stroke-linecap="round"/>
            </svg>
        </button>
    </nav>

    {{-- Mobile menu --}}
    <div x-show="open" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1"
         @click.outside="open = false" class="liquid-glass border-t border-white/10 md:hidden">
        <div class="space-y-1 px-6 py-4">
            @foreach(['home' => 'Home', 'about' => 'About', 'destinations' => 'Destinations', 'courses' => 'Courses', 'services' => 'Services', 'contact' => 'Contact'] as $route => $label)
                <a href="{{ route($route) }}" class="block rounded-lg px-3 py-3 text-base font-medium {{ request()->routeIs($route) ? 'text-white' : 'text-white/70 hover:text-white' }}">{{ $label }}</a>
            @endforeach
            <a href="{{ route('contact') }}" class="mt-3 block rounded-full liquid-glass px-5 py-3 text-center text-base font-semibold text-white">Begin Journey</a>
        </div>
    </div>
</header>
