<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 — gaschi. Smart Campus Expert System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&family=Space+Mono:wght@400;500;700&family=Ubuntu:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased selection:bg-vermilion selection:text-on-vermilion">
    <div class="w-full max-w-[1440px] min-h-screen mx-auto bg-light-surface flex flex-col border-x border-light-outline-variant">
        <header class="w-full border-b border-light-outline px-gutter-md sm:px-gutter-xl py-gutter-lg flex items-center justify-between">
            <a href="{{ url('/') }}" class="font-display text-headline-lg-mobile text-light-on-surface leading-none hover:text-vermilion transition-colors">
                gaschi.
            </a>
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant tabular-nums">ERR // 404</span>
        </header>

        <main class="flex-1 grid grid-cols-1 lg:grid-cols-12">
            <section class="lg:col-span-5 border-b lg:border-b-0 lg:border-r border-light-outline px-gutter-md sm:px-gutter-xl py-gutter-xl flex flex-col justify-between gap-gutter-xl">
                <span class="font-label text-label-sm uppercase text-light-on-surface-variant">STATUS // NOT FOUND</span>
                <div class="font-display text-[88px] sm:text-display-xl leading-none tracking-[-3px] text-light-on-surface tabular-nums">404</div>
                <span class="font-label text-label-sm uppercase text-light-on-surface-variant">GASCHI — EXPERT SYSTEM</span>
            </section>

            <section class="lg:col-span-7 px-gutter-md sm:px-gutter-xl py-gutter-xl flex flex-col justify-center gap-gutter-lg">
                <div class="border border-light-outline bg-vermilion text-on-vermilion p-gutter-lg max-w-xl">
                    <span class="font-label text-label-sm uppercase">HALAMAN TIDAK DITEMUKAN</span>
                    <h1 class="font-display text-headline-lg-mobile sm:text-headline-lg text-on-vermilion mt-gutter-xs">
                        Rute Tidak Tersedia.
                    </h1>
                </div>

                <p class="font-body text-body-md text-light-on-surface-variant max-w-xl">
                    URL yang Anda tuju tidak ditemukan atau telah dipindahkan. Silakan kembali ke beranda sistem pakar gaschi.
                </p>

                <div>
                    <a href="{{ url('/') }}"
                       class="inline-flex items-center gap-gutter-md bg-light-primary text-light-on-primary px-gutter-xl py-gutter-md rounded-none border border-light-outline font-label text-label-md uppercase tracking-widest hover:bg-vermilion hover:text-on-vermilion transition-colors duration-state-change ease-state-change">
                        <span>&larr; KEMBALI KE BERANDA</span>
                    </a>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
