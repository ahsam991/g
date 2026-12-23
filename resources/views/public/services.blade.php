<x-layouts.public title="Our Services" description="Free counselling, admission support, visa compliance, accommodation and more.">
    <section class="bg-canvas pt-24 pb-12 sm:pt-32 sm:pb-16">
        <div class="mx-auto max-w-4xl px-5 text-center sm:px-8">
            <span class="mb-2 inline-block rounded-full border border-blue/20 bg-blue-sky px-3 py-1 text-xs font-semibold text-blue">Our Services</span>
            <h1 class="font-display text-3xl font-bold text-navy sm:text-4xl md:text-5xl">Everything You Need, <span class="text-blue">In One Place</span></h1>
            <p class="mt-4 text-base text-muted sm:text-lg">From the first conversation to your first day on campus, we handle it all.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 pb-16 sm:px-8 sm:pb-20">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($services as $svc)
                <div class="reveal group overflow-hidden rounded-2xl border border-line bg-white p-6 shadow-card transition-all duration-300 hover:-translate-y-1 hover:shadow-card-hover sm:p-7">
                    <div class="mb-3 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-blue-sky text-blue transition-colors group-hover:bg-blue group-hover:text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    </div>
                    <h3 class="font-display text-xl font-bold text-navy group-hover:text-blue transition-colors">{{ $svc->title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $svc->short_description }}</p>
                </div>
            @empty
                <p class="col-span-full text-center text-muted">Our services will be listed here shortly.</p>
            @endforelse
        </div>
    </section>

    <section class="relative overflow-hidden bg-navy py-14 sm:py-20">
        <div class="pointer-events-none absolute -left-24 top-1/2 h-72 w-72 -translate-y-1/2 rounded-full bg-blue/20 blur-3xl"></div>
        <div class="relative mx-auto max-w-3xl px-5 text-center sm:px-8">
            <h2 class="font-display text-3xl font-bold text-white sm:text-4xl">Need Help Choosing?</h2>
            <p class="mt-3 text-base text-white/70 sm:text-lg">Book a free counselling session and we will map out your path together.</p>
            <a href="{{ route('contact') }}" class="mt-8 inline-flex items-center gap-2 rounded-full bg-blue px-8 py-4 font-semibold text-white shadow-lg transition-all duration-300 hover:bg-blue-bright hover:shadow-xl active:scale-[.98]">
                Book Free Counselling
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
    </section>
</x-layouts.public>
