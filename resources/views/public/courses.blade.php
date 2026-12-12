<x-layouts.public title="Find Your Course" description="Search courses by subject, level, country and intake.">
    <section class="bg-canvas pt-24 pb-12 sm:pt-32 sm:pb-16">
        <div class="mx-auto max-w-4xl px-5 text-center sm:px-8">
            <span class="mb-2 inline-block rounded-full border border-blue/20 bg-blue-sky px-3 py-1 text-xs font-semibold text-blue">Course Finder</span>
            <h1 class="font-display text-3xl font-bold text-navy sm:text-4xl md:text-5xl">Find Your <span class="text-blue">Perfect Course</span></h1>
            <p class="mt-4 text-base text-muted sm:text-lg">Tell us what you want to study. We will match you to the right universities.</p>
        </div>
        <div class="mx-auto mt-8 max-w-4xl px-5 sm:mt-10 sm:px-8">
            <form method="GET" action="{{ route('courses') }}" class="rounded-2xl border border-line bg-white p-4 shadow-card sm:p-5">
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <label class="sr-only" for="subject">Subject</label>
                    <select id="subject" name="subject" class="rounded-xl border-line text-sm focus:border-blue focus:ring-blue">
                        <option value="">All subjects</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" @selected(($filters['subject'] ?? null) == $subject->id)>{{ $subject->name }}</option>
                        @endforeach
                    </select>
                    <label class="sr-only" for="level">Level</label>
                    <select id="level" name="level" class="rounded-xl border-line text-sm focus:border-blue focus:ring-blue">
                        <option value="">All levels</option>
                        @foreach($levels as $level)
                            <option value="{{ $level->id }}" @selected(($filters['level'] ?? null) == $level->id)>{{ $level->name }}</option>
                        @endforeach
                    </select>
                    <label class="sr-only" for="country">Country</label>
                    <select id="country" name="country" class="rounded-xl border-line text-sm focus:border-blue focus:ring-blue">
                        <option value="">All countries</option>
                        @foreach($destinations as $destination)
                            <option value="{{ $destination->id }}" @selected(($filters['country'] ?? null) == $destination->id)>{{ $destination->name }}</option>
                        @endforeach
                    </select>
                    <button class="rounded-xl bg-blue px-5 py-2.5 text-sm font-semibold text-white transition-all hover:bg-blue-bright active:scale-[.98]">Search</button>
                </div>
            </form>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 pb-16 sm:px-8 sm:pb-20">
        @if($universities->isEmpty())
            <div class="rounded-2xl border border-dashed border-line bg-white p-10 text-center">
                <p class="font-semibold text-navy">No courses match that search yet.</p>
                <p class="mt-2 text-sm text-muted">Try another subject, level or country, or <a href="{{ route('contact') }}" class="font-semibold text-blue hover:underline">ask us directly</a>. We can check options that are not listed here.</p>
            </div>
        @else
            <p class="mb-6 text-sm text-muted">{{ $universities->total() }} {{ Str::plural('university', $universities->total()) }} found</p>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($universities as $uni)
                    <div class="group rounded-2xl border border-line bg-white p-6 shadow-card transition-all duration-300 hover:-translate-y-1 hover:shadow-card-hover">
                        <div class="flex items-start gap-3">
                            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-blue-sky text-sm font-bold text-blue">{{ \Illuminate\Support\Str::upper(substr($uni->name, 0, 2)) }}</div>
                            <div>
                                <h3 class="font-semibold text-navy group-hover:text-blue transition-colors">{{ $uni->name }}</h3>
                                <p class="text-xs text-muted">{{ collect([$uni->city, $uni->destination?->name])->filter()->join(', ') }}</p>
                            </div>
                        </div>
                        @php($subjectNames = $uni->courses->pluck('subject.name')->filter()->unique()->take(6))
                        @if($subjectNames->isNotEmpty())
                            <div class="mt-4 border-t border-line pt-3">
                                <p class="text-xs font-medium text-muted">Subjects</p>
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    @foreach($subjectNames as $name)
                                        <span class="rounded-full bg-canvas px-2.5 py-0.5 text-xs text-ink">{{ $name }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <a href="{{ route('contact') }}" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-blue hover:underline">
                            Enquire now
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                @endforeach
            </div>
            <div class="mt-10">{{ $universities->links() }}</div>
        @endif
    </section>

    <section class="relative overflow-hidden bg-navy py-14 sm:py-20">
        <div class="pointer-events-none absolute -right-24 top-1/2 h-72 w-72 -translate-y-1/2 rounded-full bg-blue/20 blur-3xl"></div>
        <div class="relative mx-auto max-w-3xl px-5 text-center sm:px-8">
            <h2 class="font-display text-3xl font-bold text-white sm:text-4xl">Not Sure What to Study?</h2>
            <p class="mt-3 text-base text-white/70 sm:text-lg">Book a free counselling session and a certified adviser will shortlist courses matched to your grades and budget.</p>
            <a href="{{ route('contact') }}" class="mt-8 inline-flex items-center gap-2 rounded-full bg-blue px-8 py-4 font-semibold text-white shadow-lg transition-all duration-300 hover:bg-blue-bright hover:shadow-xl active:scale-[.98]">
                Book Free Counselling
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
    </section>
</x-layouts.public>
