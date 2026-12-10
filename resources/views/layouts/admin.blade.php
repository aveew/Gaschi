<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel — gaschi.')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&family=Space+Mono:wght@400;500;700&family=Ubuntu:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased selection:bg-vermilion selection:text-on-vermilion">
    <div class="w-full max-w-[1440px] min-h-screen mx-auto bg-light-surface flex flex-col lg:flex-row border-x border-light-outline-variant">

        {{-- Mobile Topbar --}}
        <div class="lg:hidden border-b border-light-outline px-gutter-md py-gutter-md flex items-center justify-between bg-light-surface sticky top-0 z-40">
            <div class="flex items-center gap-gutter-sm">
                <a href="{{ route('home') }}" class="font-display text-headline-lg-mobile text-light-on-surface leading-none">gaschi.</a>
                <span class="font-label text-label-sm uppercase bg-light-primary text-light-on-primary px-gutter-xs py-0.5">ADMIN / PAKAR</span>
            </div>
            <button type="button"
                    id="admin-sidebar-toggle"
                    aria-label="Toggle Menu Admin"
                    class="inline-flex items-center justify-center w-8 h-8 border border-light-outline bg-light-surface text-light-on-surface cursor-pointer">
                <svg width="20" height="10" viewBox="0 0 24 10" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <line x1="0" y1="1.5" x2="24" y2="1.5" stroke="currentColor" stroke-width="1.5"></line>
                    <line x1="0" y1="8.5" x2="24" y2="8.5" stroke="currentColor" stroke-width="1.5"></line>
                </svg>
            </button>
        </div>

        {{-- Left Sidebar (220px width, 1px right border — Stitch Reference) --}}
        <aside id="admin-sidebar"
               class="hidden lg:flex w-full lg:w-[220px] shrink-0 lg:min-h-screen bg-light-surface border-b lg:border-b-0 lg:border-r border-light-outline p-gutter-lg flex-col justify-between gap-gutter-xl">
            <div class="flex flex-col gap-gutter-xl">
                {{-- Top Logo & Badge --}}
                <div class="hidden lg:flex flex-col gap-gutter-xs border-b border-light-outline pb-gutter-lg">
                    <a href="{{ route('home') }}" class="font-display text-headline-lg text-light-on-surface w-fit leading-none hover:text-vermilion transition-colors duration-state-change ease-state-change">
                        gaschi.
                    </a>
                    <span class="font-label text-label-sm uppercase bg-light-primary text-light-on-primary px-gutter-xs py-0.5 w-fit">
                        ADMIN / PAKAR
                    </span>
                </div>

                {{-- Navigation Menu --}}
                @php
                    $navItems = [
                        ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => '01 DASHBOARD'],
                        ['route' => 'admin.courses.index', 'pattern' => 'admin.courses.*', 'label' => '02 MATA KULIAH'],
                        ['route' => 'admin.interests.index', 'pattern' => 'admin.interests.*', 'label' => '03 MINAT'],
                        ['route' => 'admin.recommendations.index', 'pattern' => 'admin.recommendations.*', 'label' => '04 REKOMENDASI'],
                        ['route' => 'admin.rules.index', 'pattern' => 'admin.rules.*', 'label' => '05 ATURAN PAKAR (RULES)'],
                        ['route' => 'admin.histories.index', 'pattern' => 'admin.histories.*', 'label' => '06 RIWAYAT & VALIDASI'],
                    ];
                @endphp
                <nav aria-label="Menu Admin Pakar" class="flex flex-col gap-gutter-md">
                    @foreach ($navItems as $item)
                        @php $active = request()->routeIs($item['pattern']); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center gap-gutter-sm pl-gutter-sm font-label text-label-sm uppercase transition-colors duration-state-change ease-state-change {{ $active ? 'border-l-4 border-vermilion text-light-on-surface font-bold' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            {{-- Bottom Links & Logout --}}
            <div class="border-t border-light-outline pt-gutter-md flex flex-col gap-gutter-sm">
                <a href="{{ route('home') }}"
                   class="font-label text-label-sm uppercase text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
                    WEB PUBLIK &nearr;
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="font-label text-label-sm uppercase text-light-on-surface hover:text-vermilion transition-colors duration-state-change ease-state-change cursor-pointer">
                        LOGOUT &rarr;
                    </button>
                </form>

                <span class="font-label text-label-sm text-light-on-surface-variant truncate pt-gutter-xs" title="{{ auth()->user()->email }}">
                    {{ auth()->user()->email }}
                </span>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <main class="flex-1 flex flex-col bg-light-surface min-w-0">
            @if (session('success'))
                <div class="border-b border-light-outline bg-light-surface-container-low px-gutter-md sm:px-gutter-xl py-gutter-md flex items-center gap-gutter-sm">
                    <span class="w-2.5 h-2.5 bg-vermilion shrink-0"></span>
                    <span class="font-label text-label-sm uppercase text-light-on-surface">{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="border-b border-light-outline bg-vermilion text-on-vermilion px-gutter-md sm:px-gutter-xl py-gutter-md">
                    <p class="font-label text-label-sm uppercase font-bold mb-1">TERJADI KESALAHAN VALIDASI:</p>
                    <ul class="list-disc list-inside font-body text-body-md space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex-1 p-gutter-md sm:p-gutter-xl">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        document.getElementById('admin-sidebar-toggle')?.addEventListener('click', function () {
            const sidebar = document.getElementById('admin-sidebar');
            sidebar?.classList.toggle('hidden');
            sidebar?.classList.toggle('flex');
        });
    </script>
</body>
</html>
