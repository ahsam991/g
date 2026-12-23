<?php if (isset($component)) { $__componentOriginal8c0e86a062c1c5bb6d0e151b7076f3fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c0e86a062c1c5bb6d0e151b7076f3fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.public','data' => ['title' => 'Study Abroad Consultancy','description' => '100% FREE education counselling and application processing. British Council certified consultants helping international students study in the UK, USA, Canada, Australia and more.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.public'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Study Abroad Consultancy','description' => '100% FREE education counselling and application processing. British Council certified consultants helping international students study in the UK, USA, Canada, Australia and more.']); ?>

    
    <section class="relative overflow-hidden bg-canvas pt-24 pb-0 sm:pt-28">
        <div class="mx-auto grid max-w-7xl items-center gap-8 px-5 sm:px-8 lg:grid-cols-2 lg:gap-12">
            
            <div class="reveal max-w-xl pb-12 lg:pb-20">
                <span class="mb-5 inline-flex items-center gap-2 rounded-full bg-blue-sky px-4 py-2 text-xs font-semibold text-blue">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418"/></svg>
                    Your Global Education Partner
                </span>
                <h1 class="font-display text-4xl font-extrabold leading-[1.08] tracking-tight text-navy sm:text-5xl lg:text-[3.5rem]">
                    Turn Your Study Abroad
                    <span class="text-blue">Dreams into Reality</span>
                </h1>
                <p class="mt-5 text-base leading-relaxed text-muted sm:text-lg">
                    100% FREE education counselling and application processing. We help international students achieve their global education goals with complete support from consultation to settling in.
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="<?php echo e(route('contact')); ?>" class="group inline-flex items-center gap-2 rounded-full bg-blue px-7 py-3.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-blue-bright hover:shadow-md active:scale-[.98]">
                        Book Free Consultation
                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    </a>
                    <a href="<?php echo e(route('destinations')); ?>" class="group inline-flex items-center gap-2 rounded-full border border-line bg-white px-7 py-3.5 text-sm font-semibold text-navy shadow-sm transition-all hover:border-blue/30 hover:shadow-md">
                        Explore Destinations
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-blue text-white transition-transform group-hover:translate-x-0.5">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                        </span>
                    </a>
                </div>
                
                <div class="mt-8 flex items-center gap-3">
                    <div class="flex -space-x-2">
                        <?php $__currentLoopData = ['👩🏽', '👨🏽', '👩🏻', '👨🏾']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emoji): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-white bg-blue-sky text-lg"><?php echo e($emoji); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-navy">1,000+</p>
                        <p class="text-xs text-muted">Students Guided Successfully</p>
                    </div>
                </div>
            </div>

            
            <div class="reveal relative hidden lg:block" style="transition-delay:.12s">
                <div class="relative h-[480px] w-full overflow-hidden rounded-3xl bg-gradient-to-br from-blue/10 via-blue-sky to-blue/5">
                    
                    <div class="absolute -right-8 -top-8 h-40 w-40 rounded-full bg-blue/10"></div>
                    <div class="absolute bottom-12 left-8 h-24 w-24 rounded-full bg-[#D4941A]/10"></div>
                    <div class="absolute right-16 top-1/2 h-16 w-16 rounded-full bg-blue/5"></div>

                    
                    <div class="absolute inset-0 flex items-center justify-center">
                        <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Global Consultancy Education" class="w-[85%] max-w-md h-auto drop-shadow-lg" width="800" height="186">
                    </div>

                    
                    <div class="absolute left-6 top-8 animate-float rounded-full bg-white p-2 shadow-card">
                        <span class="text-2xl">🇬🇧</span>
                    </div>
                    <div class="absolute right-10 top-12 animate-float rounded-full bg-white p-2 shadow-card" style="animation-delay:1s">
                        <span class="text-2xl">🇺🇸</span>
                    </div>
                    <div class="absolute bottom-20 left-10 animate-float rounded-full bg-white p-2 shadow-card" style="animation-delay:2s">
                        <span class="text-2xl">🇨🇦</span>
                    </div>
                    <div class="absolute bottom-16 right-6 animate-float rounded-full bg-white p-2 shadow-card" style="animation-delay:0.5s">
                        <span class="text-2xl">🇦🇺</span>
                    </div>
                    <div class="absolute left-1/2 top-6 animate-float rounded-full bg-white p-2 shadow-card" style="animation-delay:1.5s">
                        <span class="text-2xl">🇯🇵</span>
                    </div>
                </div>

                
                <div class="absolute right-4 top-8 z-20 animate-float rounded-xl border border-line bg-white px-4 py-3 shadow-card">
                    <p class="text-[11px] font-medium uppercase tracking-wider text-muted">Study in</p>
                    <p class="text-sm font-bold text-navy">Top Global Universities</p>
                    <div class="mt-1.5 flex flex-wrap gap-1.5 text-[11px] text-muted">
                        <span>UK</span><span>•</span><span>USA</span><span>•</span><span>Canada</span><span>•</span><span>Australia</span>
                        <span>Japan</span><span>•</span><span>Europe & More</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="border-y border-line bg-white py-6 sm:py-8">
        <div class="mx-auto grid max-w-7xl grid-cols-2 gap-5 px-5 sm:grid-cols-4 sm:px-8">
            <?php $__currentLoopData = [
                ['Trusted & Experienced', 'Years of expertise in student consultation', 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                ['End-to-End Support', 'From application to visa and beyond', 'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z'],
                ['Top Global Universities', 'Wide range of courses and destinations', 'M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5'],
                ['Personalised Guidance', 'Tailored to your goals and academic profile', 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-sky text-blue">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="<?php echo e($item[2]); ?>"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-navy"><?php echo e($item[0]); ?></p>
                        <p class="mt-0.5 text-xs text-muted"><?php echo e($item[1]); ?></p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

    
    <section class="bg-white py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div class="reveal flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="mb-2 inline-block rounded-full border border-blue/20 bg-blue-sky px-3 py-1 text-xs font-semibold text-blue">Popular Destinations</span>
                    <h2 class="font-display text-3xl font-bold text-navy sm:text-4xl">Explore Top <span class="text-blue">Study Destinations</span></h2>
                    <p class="mt-2 max-w-lg text-sm text-muted">Discover world-class education, diverse cultures, and global career opportunities.</p>
                </div>
                <a href="<?php echo e(route('destinations')); ?>" class="group inline-flex items-center gap-1.5 text-sm font-semibold text-blue transition-colors hover:text-blue-bright">
                    View All Destinations <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>

            <div class="mt-10 grid grid-cols-2 gap-4 sm:gap-5 lg:grid-cols-5 stagger">
                <?php $__currentLoopData = $destinations->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('destinations')); ?>" class="reveal group overflow-hidden rounded-2xl border border-line bg-white shadow-card transition-all duration-300 hover:-translate-y-1 hover:shadow-card-hover">
                        <div class="relative flex h-36 items-center justify-center bg-gradient-to-br <?php echo e($dest->gradient_classes ?: 'from-blue/10 to-indigo-100'); ?> sm:h-44">
                            <span class="text-6xl transition-transform duration-300 group-hover:scale-110"><?php echo e($dest->flag); ?></span>
                        </div>
                        <div class="p-4">
                            <p class="text-xs text-muted">Study in</p>
                            <h3 class="font-display text-lg font-bold text-navy"><?php echo e($dest->name); ?></h3>
                            <p class="mt-1 text-xs leading-relaxed text-muted"><?php echo e($dest->short_description); ?></p>
                            <span class="mt-3 inline-flex h-8 w-8 items-center justify-center rounded-full border border-line text-blue transition-all group-hover:bg-blue group-hover:text-white group-hover:border-blue">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                            </span>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    
    <section class="bg-canvas py-16 sm:py-24">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 sm:px-8 lg:grid-cols-2 lg:gap-16">
            <div class="reveal">
                <span class="mb-2 inline-block rounded-full border border-blue/20 bg-blue-sky px-3 py-1 text-xs font-semibold text-blue">Why Choose GCE</span>
                <h2 class="font-display text-3xl font-bold text-navy sm:text-4xl">
                    Your Success is <span class="text-blue">Our Priority</span>
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-muted sm:text-base">
                    Global Consultancy Education (GCE) is a British Council certified consultancy helping international students study abroad. With partner universities across the UK, USA, Canada, Australia, EU and more, we offer end-to-end support from consultation to settling in.
                </p>
                <ul class="mt-6 space-y-3">
                    <?php $__currentLoopData = [
                        'British Council certified consultants',
                        '100% FREE counselling and application processing',
                        'Visa guidance and compliance assistance',
                        'Accommodation and pre-departure support',
                        'Partner universities across all our destinations',
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $benefit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="flex items-center gap-3">
                            <svg class="h-5 w-5 shrink-0 text-blue" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
                            <span class="text-sm text-ink"><?php echo e($benefit); ?></span>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <a href="<?php echo e(route('about')); ?>" class="group mt-8 inline-flex items-center gap-2 rounded-full border-2 border-navy bg-navy px-7 py-3 text-sm font-semibold text-white transition-all hover:bg-navy-700 active:scale-[.98]">
                    Learn More About Us <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
            <div class="reveal relative hidden lg:block" style="transition-delay:.1s">
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-navy via-navy-700 to-blue p-10">
                    
                    <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/5"></div>
                    <div class="absolute -bottom-8 -left-8 h-32 w-32 rounded-full bg-[#D4941A]/10"></div>

                    <div class="relative text-center">
                        <img src="<?php echo e(asset('images/logo.png')); ?>" alt="" class="mx-auto h-auto w-full max-w-xs brightness-0 invert opacity-90" width="800" height="186" loading="lazy">
                        <p class="mt-6 font-display text-2xl font-bold text-white">Dream · Plan · Apply · Fly</p>
                        <p class="mt-2 text-sm text-white/60">Your journey to world-class education starts here</p>
                    </div>

                    
                    <div class="mt-8 flex flex-wrap justify-center gap-3">
                        <?php $__currentLoopData = ['🇬🇧 UK', '🇺🇸 USA', '🇨🇦 Canada', '🇦🇺 Australia', '🇯🇵 Japan', '🇪🇺 Europe']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="rounded-full bg-white/10 px-3 py-1.5 text-xs font-medium text-white/90"><?php echo e($c); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                
                <div class="absolute -left-4 bottom-8 z-10 rounded-xl border border-line bg-white px-5 py-3 shadow-card">
                    <p class="text-xs text-muted">More Than</p>
                    <p class="font-display text-xl font-bold text-navy">1,000+ Students</p>
                    <p class="text-xs font-medium text-blue">Trust GCE</p>
                </div>
            </div>
        </div>
    </section>

    
    <section class="bg-white py-16 sm:py-24">
        <div class="mx-auto max-w-5xl px-5 sm:px-8">
            <div class="reveal text-center">
                <span class="mb-2 inline-block rounded-full border border-blue/20 bg-blue-sky px-3 py-1 text-xs font-semibold text-blue">Our Process</span>
                <h2 class="font-display text-3xl font-bold text-navy sm:text-4xl">A Simple Path to Your <span class="text-blue">Global Future</span></h2>
                <p class="mt-2 text-sm text-muted">We make your study abroad journey smooth and stress-free.</p>
            </div>
            <div class="reveal mt-12 grid grid-cols-2 gap-6 sm:gap-0 md:grid-cols-4" style="transition-delay:.1s">
                <?php $__currentLoopData = [
                    ['01', 'Counselling & Course Selection', 'Find the right course and university for your goals', 'M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155', 'bg-red-50 text-red-500'],
                    ['02', 'Application Support', 'We assist with documentation and application process', 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z', 'bg-blue-sky text-blue'],
                    ['03', 'Visa Guidance', 'Expert support for a successful visa process', 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z', 'bg-green-50 text-green-500'],
                    ['04', 'Pre-Departure & Beyond', 'Get ready to fly with confidence and stay supported after arrival', 'M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5', 'bg-orange-50 text-orange'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="relative text-center sm:px-4">
                        <?php if($i < 3): ?>
                            <div aria-hidden="true" class="absolute right-0 top-8 hidden w-full translate-x-1/2 sm:block">
                                <svg class="mx-auto h-4 w-full max-w-[80px] text-line" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 80 16"><path d="M0 8h72m0 0-6-6m6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                        <?php endif; ?>
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl <?php echo e($step[4]); ?>">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="<?php echo e($step[3]); ?>"/></svg>
                        </div>
                        <p class="mt-3 text-xs font-bold text-blue"><?php echo e($step[0]); ?></p>
                        <h3 class="mt-1 font-display text-sm font-bold text-navy sm:text-base"><?php echo e($step[1]); ?></h3>
                        <p class="mt-1 text-xs text-muted"><?php echo e($step[2]); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    
    <section class="bg-gradient-to-r from-blue to-blue-bright py-8 sm:py-10" x-data="counterStrip({ students: <?php echo e((int) $stats['students']); ?>, universities: <?php echo e((int) $stats['universities']); ?>, destinations: <?php echo e((int) $stats['destinations']); ?>, rate: <?php echo e((int) ($stats['success_rate'] ?? 0)); ?> })" x-intersect.once="start()">
        <div class="mx-auto grid max-w-6xl grid-cols-2 gap-6 px-5 sm:grid-cols-4 sm:px-8">
            <?php $__currentLoopData = collect([
                ['students', $stats['students'], 'Students Guided', 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z'],
                ['universities', $stats['universities'], 'Partner Universities', 'M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z'],
                ['destinations', $stats['destinations'], 'Study Destinations', 'M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418'],
                ['rate', $stats['success_rate'], 'Success Rate', 'M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z'],
            ])->filter(fn ($s) => $s[1] !== null); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center gap-3 text-white">
                    <svg class="h-6 w-6 shrink-0 text-white/70" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="<?php echo e($stat[3]); ?>"/></svg>
                    <div>
                        <p class="font-display text-2xl font-bold sm:text-3xl">
                            <span x-text="<?php echo e($stat[0]); ?>.toLocaleString()">0</span><?php echo e($stat[0] === 'rate' ? '%' : '+'); ?>

                        </p>
                        <p class="text-xs font-medium text-white/80"><?php echo e($stat[2]); ?></p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

    
    <section class="bg-white py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div class="reveal flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="mb-2 inline-block rounded-full border border-blue/20 bg-blue-sky px-3 py-1 text-xs font-semibold text-blue">What Our Students Say</span>
                    <h2 class="font-display text-3xl font-bold text-navy sm:text-4xl">Real Stories, <span class="text-blue">Brighter Futures</span></h2>
                </div>
                <a href="<?php echo e(route('contact')); ?>" class="group inline-flex items-center gap-1.5 text-sm font-semibold text-blue transition-colors hover:text-blue-bright">
                    View All Reviews <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 stagger">
                <?php $__empty_1 = true; $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <figure class="reveal rounded-2xl border border-line bg-canvas p-6 shadow-card transition-all hover:-translate-y-1 hover:shadow-card-hover">
                        <div class="mb-4 text-3xl text-blue/20">"</div>
                        <blockquote class="-mt-2 text-sm leading-relaxed text-ink"><?php echo e($story->quote); ?></blockquote>
                        <div class="mt-5 flex items-center gap-3 border-t border-line pt-4">
                            <?php if($story->photo): ?>
                                <img src="<?php echo e(asset('storage/' . $story->photo)); ?>" alt="" class="h-10 w-10 rounded-full object-cover" loading="lazy">
                            <?php else: ?>
                                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue text-sm font-bold text-white"><?php echo e(mb_substr($story->name, 0, 1)); ?></span>
                            <?php endif; ?>
                            <div>
                                <p class="text-sm font-bold text-navy"><?php echo e($story->name); ?></p>
                                <p class="text-xs text-muted"><?php echo e($story->visa_type); ?></p>
                            </div>
                        </div>
                    </figure>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <?php $__currentLoopData = [
                        ['I am extremely grateful to the Global Consultancy team for helping me secure my UK student visa. Their guidance was exceptional.', 'Pushpita Das', 'Student Visa, UK'],
                        ['The team at GCE provided outstanding guidance and visa support throughout my entire application journey.', 'Jannatul Ferdous', 'Student Visa, UK'],
                        ['From university selection to visa interview preparation, GCE was with me at every step. Truly a student-first consultancy.', 'Fahima Momtaz', 'Student Visa, UK'],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fallback): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <figure class="reveal rounded-2xl border border-line bg-canvas p-6 shadow-card transition-all hover:-translate-y-1 hover:shadow-card-hover">
                            <div class="mb-4 text-3xl text-blue/20">"</div>
                            <blockquote class="-mt-2 text-sm leading-relaxed text-ink"><?php echo e($fallback[0]); ?></blockquote>
                            <div class="mt-5 flex items-center gap-3 border-t border-line pt-4">
                                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue text-sm font-bold text-white"><?php echo e(mb_substr($fallback[1], 0, 1)); ?></span>
                                <div>
                                    <p class="text-sm font-bold text-navy"><?php echo e($fallback[1]); ?></p>
                                    <p class="text-xs text-muted"><?php echo e($fallback[2]); ?></p>
                                </div>
                            </div>
                        </figure>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    
    <section class="relative overflow-hidden bg-gradient-to-br from-blue to-navy py-16 sm:py-20">
        <div class="pointer-events-none absolute -left-20 top-1/2 h-64 w-64 -translate-y-1/2 rounded-full bg-white/5 blur-3xl"></div>
        <div class="reveal relative mx-auto max-w-3xl px-5 text-center sm:px-8">
            <span class="mb-3 inline-block rounded-full bg-white/10 px-4 py-1.5 text-xs font-semibold text-white/80">Ready to Start?</span>
            <h2 class="font-display text-3xl font-bold text-white sm:text-4xl md:text-5xl">Let's Build Your <span class="text-blue-sky">Global Future</span> Together</h2>
            <p class="mt-4 text-base text-white/70">Book a free consultation with our expert counsellors today.</p>
            <div class="mt-8 flex flex-col items-center gap-4 sm:flex-row sm:justify-center">
                <a href="<?php echo e(route('contact')); ?>" class="group inline-flex items-center gap-2 rounded-full bg-white px-8 py-4 font-semibold text-blue shadow-lg transition-all hover:shadow-xl active:scale-[.98]">
                    Book Free Consultation
                    <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
                <div class="flex items-center gap-2 text-sm text-white/70">
                    <div class="flex -space-x-1.5">
                        <?php $__currentLoopData = ['👩🏽', '👨🏽', '👩🏻']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="flex h-7 w-7 items-center justify-center rounded-full border-2 border-blue bg-blue-sky text-sm"><?php echo e($e); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    Join thousands of successful students
                </div>
            </div>
        </div>
    </section>

    
    <a href="https://wa.me/447402993321" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"
       class="fixed bottom-6 right-6 z-40 flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg transition-transform duration-300 hover:scale-110 active:scale-95 sm:bottom-8 sm:right-8">
        <svg class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
    </a>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c0e86a062c1c5bb6d0e151b7076f3fd)): ?>
<?php $attributes = $__attributesOriginal8c0e86a062c1c5bb6d0e151b7076f3fd; ?>
<?php unset($__attributesOriginal8c0e86a062c1c5bb6d0e151b7076f3fd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c0e86a062c1c5bb6d0e151b7076f3fd)): ?>
<?php $component = $__componentOriginal8c0e86a062c1c5bb6d0e151b7076f3fd; ?>
<?php unset($__componentOriginal8c0e86a062c1c5bb6d0e151b7076f3fd); ?>
<?php endif; ?>
<?php /**PATH /home/u783099551/domains/gconsultancy.site/public_html/resources/views/public/home.blade.php ENDPATH**/ ?>