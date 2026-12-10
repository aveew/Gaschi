<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'gaschi. — Smart Campus Expert System')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&family=Space+Mono:wght@400;500;700&family=Ubuntu:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased selection:bg-vermilion selection:text-on-vermilion">
    <div class="w-full max-w-[1440px] min-h-screen mx-auto bg-light-surface flex flex-col border-x border-light-outline-variant">
        {{-- Top Navigation Bar (Stitch Swiss Editorial Reference) --}}
        <header class="w-full border-b border-light-outline px-gutter-md sm:px-gutter-xl py-gutter-lg flex items-center justify-between bg-light-surface sticky top-0 z-50">
            <div class="flex items-center gap-gutter-lg sm:gap-gutter-xl">
                <span class="font-label text-label-sm uppercase text-light-on-surface tabular-nums">+1</span>
                <a href="{{ route('home') }}"
                   class="font-label text-label-sm uppercase transition-colors duration-state-change ease-state-change {{ request()->routeIs('home') ? 'text-vermilion font-bold' : 'text-light-on-surface hover:text-vermilion' }}">
                    BERANDA
                </a>
            </div>

            <nav aria-label="Navigasi utama" class="flex items-center gap-gutter-lg sm:gap-gutter-xl">
                <a href="{{ route('consultation.index') }}"
                   class="hidden md:inline-block font-label text-label-sm uppercase transition-colors duration-state-change ease-state-change {{ request()->routeIs('consultation.*') ? 'text-vermilion font-bold' : 'text-light-on-surface hover:text-vermilion' }}">
                    KONSULTASI
                </a>
                <a href="{{ route('decision-tree.index') }}"
                   class="hidden md:inline-block font-label text-label-sm uppercase transition-colors duration-state-change ease-state-change {{ request()->routeIs('decision-tree.*') ? 'text-vermilion font-bold' : 'text-light-on-surface hover:text-vermilion' }}">
                    POHON KEPUTUSAN
                </a>
                @auth
                    <a href="{{ route('admin.dashboard') }}"
                       class="hidden md:inline-block font-label text-label-sm uppercase text-light-on-surface hover:text-vermilion transition-colors duration-state-change ease-state-change">
                        DASHBOARD PAKAR
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="hidden md:inline-block font-label text-label-sm uppercase transition-colors duration-state-change ease-state-change {{ request()->routeIs('login') ? 'text-vermilion font-bold' : 'text-light-on-surface hover:text-vermilion' }}">
                        LOGIN PAKAR
                    </a>
                @endauth

                <button type="button"
                        id="mobile-nav-toggle"
                        aria-label="Buka menu navigasi"
                        aria-expanded="false"
                        class="inline-flex items-center justify-center w-8 h-8 bg-light-surface text-light-on-surface rounded-none hover:text-vermilion transition-colors duration-state-change ease-state-change md:hidden cursor-pointer">
                    <svg width="24" height="10" viewBox="0 0 24 10" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <line x1="0" y1="1.5" x2="24" y2="1.5" stroke="currentColor" stroke-width="1.5"></line>
                        <line x1="0" y1="8.5" x2="24" y2="8.5" stroke="currentColor" stroke-width="1.5"></line>
                    </svg>
                </button>
            </nav>
        </header>

        {{-- Mobile Navigation Drawer --}}
        <div id="mobile-nav-menu" class="hidden md:hidden border-b border-light-outline bg-light-surface-container-low px-gutter-md py-gutter-md flex-col gap-gutter-sm">
            <a href="{{ route('consultation.index') }}"
               class="py-gutter-xs font-label text-label-sm uppercase {{ request()->routeIs('consultation.*') ? 'text-vermilion font-bold' : 'text-light-on-surface' }}">
                01 KONSULTASI
            </a>
            <a href="{{ route('decision-tree.index') }}"
               class="py-gutter-xs font-label text-label-sm uppercase {{ request()->routeIs('decision-tree.*') ? 'text-vermilion font-bold' : 'text-light-on-surface' }}">
                02 POHON KEPUTUSAN
            </a>
            @auth
                <a href="{{ route('admin.dashboard') }}"
                   class="py-gutter-xs font-label text-label-sm uppercase text-light-on-surface">
                    03 DASHBOARD PAKAR
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="py-gutter-xs font-label text-label-sm uppercase {{ request()->routeIs('login') ? 'text-vermilion font-bold' : 'text-light-on-surface' }}">
                    03 LOGIN PAKAR
                </a>
            @endauth
        </div>

        {{-- Main Content --}}
        <main class="flex-1 flex flex-col">
            @yield('content')
        </main>

        {{-- Minimal Swiss Editorial Footer --}}
        <footer class="border-t border-light-outline px-gutter-md sm:px-gutter-xl py-gutter-md flex flex-wrap items-center justify-between gap-gutter-sm bg-light-surface">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">
                &copy; {{ date('Y') }} GASCHI. &mdash; SMART CAMPUS EXPERT SYSTEM
            </span>
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">
                FORWARD CHAINING // CERTAINTY FACTOR
            </span>
        </footer>
    </div>

    <script>
        document.getElementById('mobile-nav-toggle')?.addEventListener('click', function () {
            const menu = document.getElementById('mobile-nav-menu');
            const expanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', String(!expanded));
            menu?.classList.toggle('hidden');
            menu?.classList.toggle('flex');
        });
    </script>
</body>
</html>
