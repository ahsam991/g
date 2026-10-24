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
<body class="bg-white font-sans text-ink antialiased">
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
})();
</script>

@stack('scripts')
</body>
</html>
