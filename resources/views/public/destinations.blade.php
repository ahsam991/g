<x-layouts.public title="Study Destinations" description="Study in the UK, USA, Canada, Australia, Japan, Europe and more.">
    <section class="bg-canvas pt-24 pb-12 sm:pt-32 sm:pb-16">
        <div class="mx-auto max-w-4xl px-5 text-center sm:px-8">
            <span class="mb-2 inline-block rounded-full border border-blue/20 bg-blue-sky px-3 py-1 text-xs font-semibold text-blue">Study Destinations</span>
            <h1 class="font-display text-3xl font-bold text-navy sm:text-4xl md:text-5xl">Where Will You <span class="text-blue">Study?</span></h1>
            <p class="mt-4 text-base text-muted sm:text-lg">Trusted partner universities and proven visa routes across every destination we cover.</p>
        </div>
    </section>
    <section class="mx-auto max-w-7xl px-5 pb-16 sm:px-8 sm:pb-20">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($destinations as $dest)
                <div class="reveal group overflow-hidden rounded-2xl border border-line bg-white shadow-card transition-all duration-300 hover:-translate-y-1 hover:shadow-card-hover">
                    <div class="flex h-40 items-center justify-center bg-gradient-to-br {{ $dest->gradient_classes ?: 'from-blue/10 to-indigo-100' }}">
                        <span class="text-7xl transition-transform duration-300 group-hover:scale-110">{{ $dest->flag }}</span>
                    </div>
                    <div class="p-5 sm:p-6">
                        <h3 class="font-display text-xl font-bold text-navy group-hover:text-blue transition-colors">{{ $dest->name }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-muted">{{ $dest->short_description }}</p>
                        <a href="{{ route('contact') }}" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-blue hover:underline">
                            Ask about {{ $dest->name }}
                            <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center text-muted">Destinations will be listed here shortly.</p>
            @endforelse
        </div>
    </section>
</x-layouts.public>
