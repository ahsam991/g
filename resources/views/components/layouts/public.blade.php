<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $title ?? 'Study Abroad Consultancy' }} &middot; {{ settings('company.name', 'Global Consultancy Education') }}</title>
    <x-favicon />
    <meta name="description" content="{{ $description ?? 'Explore international study opportunities with personalised guidance on university applications, scholarships and visa preparation.' }}">

    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title ?? settings('company.name') }}">
    <meta property="og:description" content="{{ $description ?? settings('company.tagline') }}">
    <meta property="og:type" content="website">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Public-only theme & animation system (CRM untouched) */
        .public-site {
            --pub-primary: #0f172a;
            --pub-accent: #0d9488;
            --pub-accent-hover: #0f766e;
            --pub-accent-soft: #ccfbf1;
            --pub-highlight: #f59e0b;
            --pub-surface: #f8fafc;
        }
        .public-site .bg-canvas { background-color: var(--pub-surface) !important; }
        .public-site .bg-blue { background-color: var(--pub-accent) !important; }
        .public-site .hover\:bg-blue-bright:hover { background-color: var(--pub-accent-hover) !important; }
        .public-site .text-blue { color: var(--pub-accent) !important; }
        .public-site .bg-blue-sky { background-color: var(--pub-accent-soft) !important; }
        .public-site .text-navy { color: var(--pub-primary) !important; }
        .public-site .border-blue\/30:hover { border-color: rgba(13, 148, 136, 0.4) !important; }

        /* Smooth reveal animations */
        .public-site .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.7s cubic-bezier(0.16, 1, 0.3, 1), transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .public-site .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .public-site .reveal-delay-1 { transition-delay: 80ms; }
        .public-site .reveal-delay-2 { transition-delay: 160ms; }
        .public-site .reveal-delay-3 { transition-delay: 240ms; }
        .public-site .reveal-delay-4 { transition-delay: 320ms; }

        /* Subtle floating animation for hero badges/cards */
        @keyframes pubFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        .public-site .pub-float {
            animation: pubFloat 5s ease-in-out infinite;
        }

        /* Card hover polish */
        .public-site .pub-card {
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.3s ease;
        }
        .public-site .pub-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.08), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
        }

        /* Glassmorphic header on scroll */
        .public-site header.scrolled {
            background-color: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(12px);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
        }

        @media (prefers-reduced-motion: reduce) {
            .public-site .reveal { opacity: 1; transform: none; transition: none; }
            .public-site .pub-float { animation: none; }
            .public-site .pub-card:hover { transform: none; }
        }
    </style>

    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "EducationalOrganization",
        "name": "{{ settings('company.name') }}",
        "url": "{{ settings('company.website') }}",
        "email": "{{ settings('company.email') }}",
        "telephone": "{{ settings('company.phone_uk') }}",
        "sameAs": ["{{ settings('social.facebook') }}"]
    }
    </script>
</head>
<body class="public-site bg-white font-sans text-ink antialiased">
<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-blue focus:px-4 focus:py-2 focus:text-white">Skip to content</a>

<x-public.header />

<main id="main">
    {{ $slot }}
</main>

<x-public.footer />

{{-- Scroll reveal observer --}}
<script>
(function() {
    function initReveal() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.querySelectorAll('.reveal').forEach(function(el) { el.classList.add('visible'); });
            return;
        }
        var io = new IntersectionObserver(function(entries) {
            entries.forEach(function(e) { if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); } });
        }, { threshold: 0.08, rootMargin: '0px 0px -32px 0px' });
        document.querySelectorAll('.reveal').forEach(function(el) { io.observe(el); });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initReveal);
    } else {
        initReveal();
    }

    // Header scroll effect
    window.addEventListener('scroll', function() {
        var header = document.querySelector('.public-site header');
        if (!header) return;
        if (window.scrollY > 20) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    }, { passive: true });
})();
</script>

@stack('scripts')
</body>
</html>
