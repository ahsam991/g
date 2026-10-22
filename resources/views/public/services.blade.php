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
            @foreach([
                ['Free Counselling', 'M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5', 'One-on-one sessions to understand your goals, qualifications and budget before recommending the best options.'],
                ['University Selection', 'M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z', 'We shortlist universities matched to your grades, budget and career goals across 15+ countries.'],
                ['Application Support', 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z', 'Personal statements, reference letters, document preparation — we handle the paperwork so you can focus on studying.'],
                ['Visa Guidance', 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z', 'Step-by-step visa compliance support including CAS letters, financial evidence and interview preparation.'],
                ['Scholarship Search', 'M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z', 'We identify scholarships and funding opportunities you qualify for, helping reduce your study costs.'],
                ['Accommodation Help', 'M8.25 21v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21m0 0h4.5V3.545M12.75 21h7.5V10.75M2.25 21h1.5m18 0h-18M2.25 9l4.5-1.636M18.75 3l-1.5.545m0 6.205 3 1m1.5.5-1.5-.5M6.75 7.364V3h-3v18m3-13.636 10.5-3.819', 'From university halls to private rentals, we help you find safe, affordable accommodation near your campus.'],
                ['Airport Pickup', 'M6 12 3.269 3.125A7.502 7.502 0 0 1 16.837 2.44 6.998 6.998 0 0 1 21 8.646a6.996 6.996 0 0 1-1.654 3.662l-.397.453-.018.02-.017.02a25.996 25.996 0 0 1-4.244 3.17A25.99 25.99 0 0 1 12 17.756a25.99 25.99 0 0 1-2.67-1.756 25.996 25.996 0 0 1-4.244-3.17l-.018-.02-.017-.02-.397-.453Z', 'Arrive stress-free — we arrange airport transfers so someone is waiting for you when you land.'],
                ['Career Advice', 'M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0', 'Post-study work visa options, CV support and interview prep to help you launch your international career.'],
                ['Ongoing Support', 'M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z', 'Our relationship does not end at enrolment. We stay in touch to help with any issues during your studies.'],
            ] as $i => $svc)
                <div class="reveal group overflow-hidden rounded-2xl border border-line bg-white p-6 shadow-card transition-all duration-300 hover:-translate-y-1 hover:shadow-card-hover sm:p-7">
                    <div class="mb-3 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-blue-sky text-blue transition-colors group-hover:bg-blue group-hover:text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $svc[1] }}"/></svg>
                    </div>
                    <h3 class="font-display text-xl font-bold text-navy group-hover:text-blue transition-colors">{{ $svc[0] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $svc[2] }}</p>
                </div>
            @endforeach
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
