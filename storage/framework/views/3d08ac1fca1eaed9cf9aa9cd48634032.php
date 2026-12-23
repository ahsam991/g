<header x-data="{ open: false, scrolled: false, studyOpen: false, resOpen: false }"
        @scroll.window="scrolled = window.scrollY > 20"
        class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
        :class="scrolled ? 'bg-white/95 backdrop-blur-md shadow-sm border-b border-line' : 'bg-white'">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8" aria-label="Main">
        
        <a href="<?php echo e(route('home')); ?>" class="flex shrink-0 items-center">
            <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Global Consultancy, Leading Education Support" class="h-10 w-auto sm:h-12" width="800" height="186">
        </a>

        
        <div class="hidden items-center gap-7 lg:flex">
            <a href="<?php echo e(route('home')); ?>" class="text-sm font-medium transition-colors <?php echo e(request()->routeIs('home') ? 'text-blue' : 'text-ink hover:text-blue'); ?>">Home</a>
            <a href="<?php echo e(route('about')); ?>" class="text-sm font-medium transition-colors <?php echo e(request()->routeIs('about') ? 'text-blue' : 'text-ink hover:text-blue'); ?>">About</a>

            
            <div class="relative" @mouseenter="studyOpen = true" @mouseleave="studyOpen = false" @click.outside="studyOpen = false" @keydown.escape="studyOpen = false">
                <button type="button" @click="studyOpen = !studyOpen" :aria-expanded="studyOpen.toString()" aria-haspopup="true" class="flex min-h-[44px] items-center gap-1 text-sm font-medium transition-colors text-ink hover:text-blue">
                    Study Abroad
                    <svg class="h-3.5 w-3.5 transition-transform" :class="studyOpen && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                </button>
                <div x-show="studyOpen" x-cloak
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute left-1/2 top-full z-50 mt-2 w-52 -translate-x-1/2 rounded-xl border border-line bg-white p-2 shadow-card">
                    <?php $__currentLoopData = ['🇬🇧 United Kingdom', '🇺🇸 United States', '🇨🇦 Canada', '🇦🇺 Australia', '🇯🇵 Japan', '🇪🇺 Europe']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('destinations')); ?>" class="block rounded-lg px-3 py-2 text-sm text-ink transition-colors hover:bg-blue-sky hover:text-blue"><?php echo e($country); ?></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <a href="<?php echo e(route('services')); ?>" class="text-sm font-medium transition-colors <?php echo e(request()->routeIs('services') ? 'text-blue' : 'text-ink hover:text-blue'); ?>">Services</a>

            
            <div class="relative" @mouseenter="resOpen = true" @mouseleave="resOpen = false" @click.outside="resOpen = false" @keydown.escape="resOpen = false">
                <button type="button" @click="resOpen = !resOpen" :aria-expanded="resOpen.toString()" aria-haspopup="true" class="flex min-h-[44px] items-center gap-1 text-sm font-medium transition-colors text-ink hover:text-blue">
                    Resources
                    <svg class="h-3.5 w-3.5 transition-transform" :class="resOpen && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                </button>
                <div x-show="resOpen" x-cloak
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute left-1/2 top-full z-50 mt-2 w-52 -translate-x-1/2 rounded-xl border border-line bg-white p-2 shadow-card">
                    <a href="<?php echo e(route('courses')); ?>" class="block rounded-lg px-3 py-2 text-sm text-ink transition-colors hover:bg-blue-sky hover:text-blue">Courses</a>
                    <a href="<?php echo e(route('services')); ?>" class="block rounded-lg px-3 py-2 text-sm text-ink transition-colors hover:bg-blue-sky hover:text-blue">Scholarships</a>
                </div>
            </div>

            <a href="<?php echo e(route('contact')); ?>" class="text-sm font-medium transition-colors <?php echo e(request()->routeIs('contact') ? 'text-blue' : 'text-ink hover:text-blue'); ?>">Contact</a>
        </div>

        
        <div class="hidden items-center gap-3 lg:flex">
            <a href="<?php echo e(route('contact')); ?>" class="group inline-flex items-center gap-2 rounded-full bg-blue px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-blue-bright hover:shadow-md active:scale-[.98]">
                Book Free Consultation
                <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>

        
        <button @click="open = !open" class="lg:hidden" aria-label="Menu">
            <svg class="h-6 w-6 text-navy" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path x-show="!open" d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round"/>
                <path x-show="open" x-cloak d="M6 18L18 6M6 6l12 12" stroke-linecap="round"/>
            </svg>
        </button>
    </nav>

    
    <div x-show="open" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0 -translate-y-1"
         @click.outside="open = false" class="border-t border-line bg-white lg:hidden">
        <div class="space-y-1 px-5 py-4">
            <?php $__currentLoopData = ['home' => 'Home', 'about' => 'About', 'destinations' => 'Study Abroad', 'services' => 'Services', 'courses' => 'Resources', 'contact' => 'Contact']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $route => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route($route)); ?>" class="block rounded-lg px-3 py-3 text-base font-medium <?php echo e(request()->routeIs($route) ? 'text-blue bg-blue-sky' : 'text-ink hover:bg-canvas'); ?>"><?php echo e($label); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('contact')); ?>" class="mt-3 block rounded-full bg-blue px-5 py-3 text-center text-base font-semibold text-white">Book Free Consultation</a>
        </div>
    </div>
</header>
<?php /**PATH /home/u783099551/domains/gconsultancy.site/public_html/resources/views/components/public/header.blade.php ENDPATH**/ ?>