<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ?? 'CRM' }} &middot; {{ settings('company.name', config('app.name')) }}</title>
    <x-favicon />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Source+Sans+3:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans text-slate-900 antialiased selection:bg-blue/15 selection:text-blue"
      style="background: radial-gradient(1200px 600px at 20% -100px, rgba(18, 100, 216, 0.07) 0%, transparent 60%), radial-gradient(900px 500px at 85% -80px, rgba(244, 181, 68, 0.05) 0%, transparent 60%), #F8FAFC;">

<div x-data="{ sidebar: false, searchOpen: false }" class="min-h-full lg:flex">

    {{-- Sidebar: Apple Executive Translucent Deep Navy --}}
    <aside
        class="fixed inset-y-0 left-0 z-40 flex w-[280px] flex-col -translate-x-full apple-glass-sidebar text-ink transition-transform duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] lg:static lg:translate-x-0"
        :class="sidebar && 'translate-x-0'"
    >
        {{-- Logo area with specular light highlight --}}
        <div class="relative flex h-16 shrink-0 items-center justify-between border-b border-line px-5">
            <a href="{{ route('dashboard') }}" class="group flex items-center gap-3 apple-press">
                <div class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-white/20 to-white/5 border border-line shadow-inner">
                    <img src="{{ asset('images/logo-mark.png') }}" alt="" class="h-7 w-7" width="28" height="28">
                </div>
                <div class="leading-tight">
                    <span class="font-display text-sm font-bold tracking-tight text-ink group-hover:text-gold transition-colors">Global <span class="text-[#8B6508]">Consultancy</span></span>
                </div>
            </a>
            <button @click="sidebar = false" class="rounded-lg p-1.5 text-muted hover:bg-canvas hover:text-ink lg:hidden" aria-label="Close navigation">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Navigation: one list of groups. Each link is defined once, with its own permission. --}}
        @php
            $u = auth()->user();
            $navIcons = [
        'dashboard' => 'm2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25',
        'leads.index' => 'M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM4 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 10.374 21c-2.331 0-4.512-.645-6.374-1.766Z',
        'candidates.index' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z',
        'applications.index' => 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z',
        'appointments.index' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5',
        'admin.documents.index' => 'M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75',
        'reports.index' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z',
        'admin.catalogue.index' => 'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25',
        'admin.universities.index' => 'M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z',
        'admin.scholarships.index' => 'M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342',
        'admin.catalogue.deadlines' => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        'finance.commissions.index' => 'M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z',
        'finance.invoices.index' => 'M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z',
        'finance.payroll.index' => 'M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        'finance.consultants.index' => 'M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        'earnings' => 'M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        'admin.destinations.index' => 'M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418',
        'admin.services.index' => 'M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l5.654-4.654m5.896-2.682a3.75 3.75 0 0 0-5.303 5.303',
        'admin.testimonials.index' => 'M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z',
        'admin.sliders.index' => 'm2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z',
        'admin.users.index' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z',
        'admin.roles.index' => 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z',
        'admin.branches.index' => 'M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21',
        'admin.document-types.index' => 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z',
        'admin.settings.edit' => 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z',
        'admin.data-requests.index' => 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z',
        'admin.backups.index' => 'M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 5.625c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125',
        'admin.audit.index' => 'M3.75 9.776c.112-.017.227-.026.344-.026h15.812c.117 0 .232.009.344.026m-16.5 0a2.25 2.25 0 0 0-1.883 2.542l.857 6a2.25 2.25 0 0 0 2.227 1.932H19.05a2.25 2.25 0 0 0 2.227-1.932l.857-6a2.25 2.25 0 0 0-1.883-2.542m-16.5 0V6A2.25 2.25 0 0 1 6 3.75h3.879a1.5 1.5 0 0 1 1.06.44l2.122 2.12a1.5 1.5 0 0 0 1.06.44H18A2.25 2.25 0 0 1 20.25 9v.776',
            ];
            $navGroups = [
                ['label' => 'Work', 'items' => [
                    ['dashboard', ['dashboard'], 'Dashboard', true],
                    ['leads.index', ['leads.*'], 'Leads', $u->can('leads.view')],
                    ['candidates.index', ['candidates.*'], 'Students', $u->can('candidates.view')],
                    ['applications.index', ['applications.*'], 'Applications', $u->can('applications.view')],
                    ['appointments.index', ['appointments.*', 'availability.*'], 'Appointments', $u->can('appointments.manage')],
                    ['admin.documents.index', ['admin.documents.*'], 'Documents', $u->can('documents.view')],
                    ['reports.index', ['reports.*'], 'Reports', $u->can('reports.view')],
                ]],
                ['label' => 'Catalogue', 'items' => [
                    ['admin.catalogue.index', ['admin.catalogue.index', 'admin.courses.*'], 'Courses', $u->can('catalogue.view')],
                    ['admin.universities.index', ['admin.universities.*'], 'Universities', $u->can('catalogue.manage')],
                    ['admin.scholarships.index', ['admin.scholarships.*'], 'Scholarships', $u->can('catalogue.manage')],
                    ['admin.catalogue.deadlines', ['admin.catalogue.deadlines'], 'Deadlines', $u->can('catalogue.view')],
                ]],
                ['label' => 'Money', 'items' => [
                    ['finance.commissions.index', ['finance.commissions.*'], 'Commissions', $u->can('finance.manage') || $u->can('finance.view.all')],
                    ['finance.invoices.index', ['finance.invoices.*'], 'Invoices', $u->can('finance.manage') || $u->can('finance.view.all')],
                    ['finance.payroll.index', ['finance.payroll.*'], 'Payroll', $u->can('finance.manage')],
                    ['finance.consultants.index', ['finance.consultants.*'], 'Pay terms', $u->can('finance.manage')],
                    ['earnings', ['earnings', 'finance.commissions.*'], 'My earnings', ! $u->can('finance.manage') && ! $u->can('finance.view.all') && $u->can('finance.view.own')],
                ]],
                ['label' => 'Website', 'collapsible' => true, 'items' => [
                    ['admin.destinations.index', ['admin.destinations.*'], 'Destinations', $u->can('catalogue.manage')],
                    ['admin.services.index', ['admin.services.*'], 'Services', $u->can('catalogue.manage')],
                    ['admin.testimonials.index', ['admin.testimonials.*'], 'Testimonials', $u->can('catalogue.manage')],
                    ['admin.sliders.index', ['admin.sliders.*'], 'Home slider', $u->can('settings.manage')],
                ]],
                ['label' => 'Admin', 'collapsible' => true, 'items' => [
                    ['admin.users.index', ['admin.users.*'], 'Users', $u->can('users.manage')],
                    ['admin.roles.index', ['admin.roles.*'], 'Roles', $u->can('users.manage')],
                    ['admin.branches.index', ['admin.branches.*'], 'Branches', $u->can('users.manage')],
                    ['admin.document-types.index', ['admin.document-types.*'], 'Document fields', $u->can('settings.manage')],
                    ['admin.settings.edit', ['admin.settings.*'], 'Settings', $u->can('settings.manage')],
                    ['admin.data-requests.index', ['admin.data-requests.*'], 'Data requests', $u->can('gdpr.manage')],
                    ['admin.backups.index', ['admin.backups.*'], 'Backups', $u->can('settings.manage')],
                    ['admin.audit.index', ['admin.audit.*'], 'Audit log', $u->can('audit.view')],
                ]],
            ];
        @endphp
        <nav class="flex-1 overflow-y-auto px-3.5 py-4 space-y-5" aria-label="CRM navigation">
            @foreach($navGroups as $group)
                @php($items = array_values(array_filter($group['items'], fn ($item) => $item[3])))
                @continue($items === [])
                @php($groupActive = collect($items)->contains(fn ($item) => request()->routeIs(...$item[1])))
                <div @if(! empty($group['collapsible'])) x-data="{ open: @js($groupActive) }" @endif>
                    @if(! empty($group['collapsible']))
                        <button type="button" @click="open = !open" :aria-expanded="open.toString()"
                                class="mb-1 flex min-h-[36px] w-full items-center justify-between rounded-lg px-3 text-[11px] font-bold uppercase tracking-wider text-muted hover:text-ink">
                            {{ $group['label'] }}
                            <svg class="h-3.5 w-3.5 transition-transform" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                        </button>
                    @else
                        <p class="mb-1.5 px-3 text-[11px] font-bold uppercase tracking-wider text-muted">{{ $group['label'] }}</p>
                    @endif
                    <div class="space-y-0.5" @if(! empty($group['collapsible'])) x-show="open" x-collapse @endif>
                        @foreach($items as [$route, $patterns, $label])
                            <x-crm.nav-link :href="route($route)" :active="request()->routeIs(...$patterns)">
                                <x-slot name="icon"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $navIcons[$route] }}"/></svg></x-slot>
                                {{ $label }}
                            </x-crm.nav-link>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        {{-- User profile footer: Apple ID Card --}}
        <div class="border-t border-line p-3.5 bg-black/10">
            <div class="flex items-center gap-3 rounded-xl bg-white/[0.04] p-2.5 border border-line">
                <div class="relative grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-gradient-to-tr from-blue to-blue-bright text-xs font-bold text-white shadow-sm ring-1 ring-line">
                    {{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}
                    <span class="absolute -bottom-0.5 -right-0.5 h-2.5 w-2.5 rounded-full border-2 border-[#0B1F3A] bg-emerald-400"></span>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-xs font-semibold text-ink">{{ auth()->user()->name }}</p>
                    <p class="truncate text-[11px] text-muted">{{ auth()->user()->role?->name ?? 'User' }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Sign out" class="apple-press rounded-lg p-1.5 text-muted hover:bg-canvas hover:text-ink transition-colors">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Mobile Scrim with Apple blur --}}
    <div x-show="sidebar" x-cloak @click="sidebar = false"
         x-transition:enter="transition-opacity ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-30 bg-slate-900/50 backdrop-blur-sm lg:hidden"></div>

    {{-- Main View Container --}}
    <div class="flex min-w-0 flex-1 flex-col overflow-hidden">
        {{-- Sticky Header: Translucent Apple Glass Toolbar --}}
        <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between gap-4 apple-glass-toolbar px-4 sm:px-8">
            <div class="flex items-center gap-3 min-w-0">
                <button @click="sidebar = !sidebar" class="apple-press rounded-xl p-2 text-slate-700 hover:bg-slate-100 lg:hidden" aria-label="Toggle navigation">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round"/>
                    </svg>
                </button>

                {{-- Page Title / Breadcrumbs --}}
                <div class="min-w-0">
                    <h1 class="truncate font-display text-base sm:text-lg font-bold tracking-tight text-slate-900">{{ $title ?? 'Dashboard' }}</h1>
                </div>
            </div>

            {{-- Right Header Actions --}}
            <div class="flex items-center gap-3">
                {{-- Office Location Chip --}}
                <div class="hidden md:flex items-center gap-1.5 rounded-full border border-slate-200/80 bg-white/70 px-3 py-1 text-xs text-slate-600 shadow-sm backdrop-blur-sm">
                    <svg class="h-3.5 w-3.5 text-blue" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                    <span>Your office:</span>
                    <span class="font-medium text-slate-800">{{ auth()->user()->branch?->name ?? 'No office set' }}</span>
                </div>

                <x-notification-bell />

                {{-- User Profile Pill & Dropdown --}}
                <div x-data="{ menu: false }" class="relative">
                    <button @click="menu = !menu"
                            class="apple-press flex items-center gap-2.5 rounded-xl border border-slate-200/80 bg-white/80 p-1.5 pr-3 shadow-sm backdrop-blur-sm hover:bg-white hover:border-slate-300 transition-all">
                        <x-avatar :user="auth()->user()" />
                        <span class="hidden text-xs font-semibold text-slate-800 sm:block">{{ Str::before(auth()->user()->name, ' ') }}</span>
                        <svg class="h-3.5 w-3.5 text-slate-400 transition-transform duration-200" :class="menu && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                    </button>

                    <div x-show="menu" x-cloak @click.outside="menu = false"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                         class="absolute right-0 mt-2 w-60 overflow-hidden rounded-2xl border border-slate-200/80 bg-white/95 shadow-2xl backdrop-blur-2xl ring-1 ring-black/5 z-50">
                        <div class="border-b border-slate-100 bg-slate-50/70 px-4 py-3">
                            <p class="truncate text-xs font-bold text-slate-900">{{ auth()->user()->name }}</p>
                            <p class="truncate text-[11px] text-slate-500">{{ auth()->user()->email }}</p>
                            <span class="mt-1.5 inline-flex rounded-full bg-blue/10 px-2 py-0.5 text-[11px] font-semibold text-blue">{{ auth()->user()->role?->name ?? 'User' }}</span>
                        </div>
                        <div class="p-1.5 space-y-0.5">
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100/80 hover:text-slate-900 transition-colors">
                                <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                                Account Settings
                            </a>
                            <a href="{{ route('two-factor.show') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100/80 hover:text-slate-900 transition-colors">
                                <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                                Two-Factor Security
                            </a>
                            <div class="my-1 border-t border-slate-100"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-medium text-rose-600 hover:bg-rose-50 transition-colors">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75"/></svg>
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Main Page Content Canvas --}}
        <main class="flex-1 overflow-auto p-4 sm:p-8">
            {{-- Apple-style Flash notification --}}
            @if (session('status'))
                <div x-data="{ show: true }" x-show="show" x-transition
                     class="mb-6 flex items-center justify-between rounded-2xl border border-emerald-200/80 bg-emerald-50/80 px-4 py-3.5 text-xs font-medium text-emerald-800 shadow-sm backdrop-blur-sm">
                    <div class="flex items-center gap-2.5">
                        <div class="grid h-5 w-5 place-items-center rounded-full bg-emerald-600 text-white shrink-0">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        </div>
                        <span>{{ session('status') }}</span>
                    </div>
                    <button @click="show = false" class="text-emerald-600 hover:text-emerald-900 apple-press">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div x-data="{ show: true }" x-show="show" x-transition
                     class="mb-6 flex items-center justify-between rounded-2xl border border-rose-200/80 bg-rose-50/80 px-4 py-3.5 text-xs font-medium text-rose-800 shadow-sm backdrop-blur-sm">
                    <div class="flex items-center gap-2.5">
                        <div class="grid h-5 w-5 place-items-center rounded-full bg-rose-600 text-ink shrink-0">
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </div>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button @click="show = false" class="text-rose-600 hover:text-rose-900 apple-press">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>
