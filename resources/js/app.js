import './bootstrap';

import Alpine from 'alpinejs';
import intersect from '@alpinejs/intersect';
import collapse from '@alpinejs/collapse';

Alpine.plugin(intersect);
Alpine.plugin(collapse);

// Stats strip on the home page: counts up once when scrolled into view.
// Targets come from the server (real counts), passed in by the home view.
Alpine.data('counterStrip', (targets = {}) => ({
    students: 0,
    universities: 0,
    destinations: 0,
    rate: 0,
    targets,
    start() {
        this.animateTo('students', this.targets.students ?? 0, 1200);
        this.animateTo('universities', this.targets.universities ?? 0, 1000);
        this.animateTo('destinations', this.targets.destinations ?? 0, 800);
        this.animateTo('rate', this.targets.rate ?? 0, 1400);
    },
    animateTo(prop, target, duration) {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            this[prop] = target;
            return;
        }
        const startedAt = performance.now();
        const step = (now) => {
            const progress = Math.min((now - startedAt) / duration, 1);
            const eased = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
            this[prop] = Math.round(eased * target);
            if (progress < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    },
}));

window.Alpine = Alpine;

Alpine.start();
