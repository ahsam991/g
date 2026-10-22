<x-layouts.public title="Study Destinations" description="Study in the UK, USA, Canada, Australia, Japan, Europe and more.">
    <section class="bg-canvas pt-24 pb-12 sm:pt-32 sm:pb-16">
        <div class="mx-auto max-w-4xl px-5 text-center sm:px-8">
            <span class="mb-2 inline-block rounded-full border border-blue/20 bg-blue-sky px-3 py-1 text-xs font-semibold text-blue">Study Destinations</span>
            <h1 class="font-display text-3xl font-bold text-navy sm:text-4xl md:text-5xl">Where Will You <span class="text-blue">Study?</span></h1>
            <p class="mt-4 text-base text-muted sm:text-lg">15+ destinations, each with trusted partner universities and proven visa routes.</p>
        </div>
    </section>
    <section class="mx-auto max-w-7xl px-5 pb-16 sm:px-8 sm:pb-20">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([
                ['United Kingdom', '🇬🇧', 'Russell Group universities, 2-year post-study work visa, world-ranked degrees.', 'from-blue/10 to-indigo-100'],
                ['USA', '🇺🇸', 'Ivy League and state universities, OPT work options, scholarships available.', 'from-red-50 to-blue-50'],
                ['Canada', '🇨🇦', 'Affordable tuition, work while you study, a clear path to residency.', 'from-red-50 to-white'],
                ['Australia', '🇦🇺', 'Globally recognised degrees, generous post-study work rights.', 'from-yellow-50 to-green-50'],
                ['Japan', '🇯🇵', 'Cutting-edge technology, unique culture, growing English-taught programmes.', 'from-red-50 to-pink-50'],
                ['Europe', '🇪🇺', 'Low or no tuition in many countries, English-taught programmes.', 'from-blue-50 to-indigo-50'],
            ] as $i => $dest)
                <div class="reveal group overflow-hidden rounded-2xl border border-line bg-white shadow-card transition-all duration-300 hover:-translate-y-1 hover:shadow-card-hover">
                    <div class="flex h-40 items-center justify-center bg-gradient-to-br {{ $dest[3] }}">
                        <span class="text-7xl transition-transform duration-300 group-hover:scale-110">{!! $dest[1] !!}</span>
                    </div>
                    <div class="p-5 sm:p-6">
                        <h3 class="font-display text-xl font-bold text-navy group-hover:text-blue transition-colors">{{ $dest[0] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-muted">{{ $dest[2] }}</p>
                        <a href="{{ route('contact') }}" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-blue hover:underline">
                            Ask about {{ $dest[0] }}
                            <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.public>
