<footer class="bg-navy text-white/80">
    <div class="mx-auto grid max-w-7xl gap-8 px-5 py-12 sm:grid-cols-2 sm:gap-10 sm:px-8 sm:py-16 lg:grid-cols-4">
        <div class="sm:col-span-2 lg:col-span-1">
            <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Global Consultancy, Leading Education Support" class="h-12 w-auto brightness-0 invert" width="800" height="186" loading="lazy">
            </a>
            <p class="mt-4 text-sm leading-relaxed text-white/60">Your trusted partner for global education. Helping students explore international study opportunities with personalised guidance.</p>
            <div class="mt-5 flex gap-3">
                <a href="<?php echo e(settings('social.facebook')); ?>" target="_blank" rel="noopener" aria-label="Facebook" class="grid h-9 w-9 place-items-center rounded-full bg-white/10 transition-colors hover:bg-blue">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a href="<?php echo e(settings('social.instagram')); ?>" target="_blank" rel="noopener" aria-label="Instagram" class="grid h-9 w-9 place-items-center rounded-full bg-white/10 transition-colors hover:bg-blue">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                </a>
                <a href="<?php echo e(settings('social.youtube')); ?>" target="_blank" rel="noopener" aria-label="YouTube" class="grid h-9 w-9 place-items-center rounded-full bg-white/10 transition-colors hover:bg-blue">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                </a>
                <a href="<?php echo e(settings('social.whatsapp')); ?>" target="_blank" rel="noopener" aria-label="WhatsApp" class="grid h-9 w-9 place-items-center rounded-full bg-white/10 transition-colors hover:bg-[#25D366]">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                </a>
            </div>
        </div>

        <div>
            <h3 class="font-display text-base font-bold text-white">Study Destinations</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                <?php $__currentLoopData = ['United Kingdom', 'United States', 'Canada', 'Australia', 'Japan', 'Europe']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><a href="<?php echo e(route('destinations')); ?>" class="transition-colors hover:text-blue-bright"><?php echo e($country); ?></a></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>

        <div>
            <h3 class="font-display text-base font-bold text-white">Quick Links</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li><a href="<?php echo e(route('about')); ?>" class="transition-colors hover:text-blue-bright">About Us</a></li>
                <li><a href="<?php echo e(route('services')); ?>" class="transition-colors hover:text-blue-bright">Services</a></li>
                <li><a href="<?php echo e(route('courses')); ?>" class="transition-colors hover:text-blue-bright">Courses</a></li>
                <li><a href="<?php echo e(route('contact')); ?>" class="transition-colors hover:text-blue-bright">Contact</a></li>
                <li><a href="<?php echo e(route('login')); ?>" class="transition-colors hover:text-blue-bright">Student Portal</a></li>
            </ul>
        </div>

        <div>
            <h3 class="font-display text-base font-bold text-white">Contact</h3>
            <ul class="mt-4 space-y-3 text-sm">
                <li>
                    <span class="block font-medium text-white">London Office</span>
                    <span class="text-white/60"><?php echo e(settings('company.address_london')); ?></span>
                </li>
                <li>
                    <span class="block font-medium text-white">Khulna Office</span>
                    <span class="text-white/60"><?php echo e(settings('company.address_khulna')); ?></span>
                </li>
                <li>
                    <a href="mailto:<?php echo e(settings('company.email')); ?>" class="transition-colors hover:text-blue-bright"><?php echo e(settings('company.email')); ?></a>
                </li>
                <li class="space-y-1">
                    <a href="tel:<?php echo e(settings('company.phone_uk')); ?>" class="block transition-colors hover:text-blue-bright"><?php echo e(settings('company.phone_uk')); ?></a>
                    <a href="tel:<?php echo e(settings('company.phone_bd_1')); ?>" class="block transition-colors hover:text-blue-bright"><?php echo e(settings('company.phone_bd_1')); ?></a>
                    <a href="tel:<?php echo e(settings('company.phone_bd_2')); ?>" class="block transition-colors hover:text-blue-bright"><?php echo e(settings('company.phone_bd_2')); ?></a>
                </li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-5 py-5 text-xs text-white/50 sm:flex-row sm:px-8 sm:py-6">
            <p>&copy; <?php echo e(date('Y')); ?> <?php echo e(settings('company.name', 'Global Consultancy Education')); ?>. All rights reserved.</p>
            <div class="flex gap-4">
                <a href="<?php echo e(route('privacy')); ?>" class="transition-colors hover:text-blue-bright">Privacy Policy</a>
                <a href="<?php echo e(route('terms')); ?>" class="transition-colors hover:text-blue-bright">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH /home/u783099551/domains/gconsultancy.site/public_html/resources/views/components/public/footer.blade.php ENDPATH**/ ?>