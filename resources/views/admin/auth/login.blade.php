@extends('layouts.app')

@section('title', 'login pakar. — gaschi. Smart Campus Expert System')

@section('content')
<div class="flex-1 grid grid-cols-1 lg:grid-cols-12">
    {{-- Left Editorial Column --}}
    <section class="lg:col-span-5 border-b lg:border-b-0 lg:border-r border-light-outline px-gutter-md sm:px-gutter-xl py-gutter-xl flex flex-col justify-between gap-gutter-xl">
        <div class="flex flex-col gap-gutter-md">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">AUTENTIKASI // PAKAR</span>
            <h1 class="font-display text-headline-lg-mobile sm:text-display-lg text-light-on-surface leading-none">
                login pakar.
            </h1>
        </div>

        <div class="border-t border-light-outline pt-gutter-md">
            <p class="font-label text-label-sm uppercase text-light-on-surface-variant mb-gutter-xs">AKSES TERBATAS</p>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Panel manajemen basis pengetahuan untuk mengelola mata kuliah prasyarat, minat, aturan Forward Chaining, dan verifikasi akurasi sistem.
            </p>
        </div>
    </section>

    {{-- Right Login Form Column --}}
    <section class="lg:col-span-7 px-gutter-md sm:px-gutter-xl py-gutter-xl flex items-center justify-center">
        <div class="w-full max-w-md border border-light-outline bg-light-surface p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
            <div class="border-b border-light-outline pb-gutter-md flex items-center justify-between">
                <span class="font-label text-label-sm uppercase text-light-on-surface">KREDENSIAL ADMIN</span>
                <span class="w-2.5 h-2.5 bg-vermilion inline-block" aria-hidden="true"></span>
            </div>

            @if ($errors->any())
                <div class="border border-light-outline bg-vermilion text-on-vermilion p-gutter-md font-label text-label-sm uppercase">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST" class="flex flex-col gap-gutter-lg">
                @csrf

                <div class="flex flex-col gap-gutter-xs">
                    <label for="email" class="font-label text-label-sm uppercase text-light-on-surface-variant">EMAIL</label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="admin@gaschi.app"
                           required
                           autofocus
                           class="w-full bg-transparent border-0 border-b border-light-outline px-0 py-gutter-sm rounded-none font-label text-label-md text-light-on-surface placeholder:text-light-on-surface-variant focus:ring-0 focus:outline-none focus:border-vermilion">
                </div>

                <div class="flex flex-col gap-gutter-xs">
                    <label for="password" class="font-label text-label-sm uppercase text-light-on-surface-variant">PASSWORD</label>
                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="••••••••"
                           required
                           class="w-full bg-transparent border-0 border-b border-light-outline px-0 py-gutter-sm rounded-none font-label text-label-md text-light-on-surface placeholder:text-light-on-surface-variant focus:ring-0 focus:outline-none focus:border-vermilion">
                </div>

                <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 border border-light-outline rounded-none accent-light-primary">
                    <span class="font-label text-label-sm uppercase text-light-on-surface">INGAT SESI LOGIN</span>
                </label>

                <button type="submit"
                        class="w-full flex items-center justify-between bg-light-primary text-light-on-primary px-gutter-lg py-gutter-md rounded-none border border-light-outline font-label text-label-md uppercase tracking-widest transition-colors duration-state-change ease-state-change hover:bg-vermilion hover:text-on-vermilion cursor-pointer">
                    <span>MASUK KE PANEL ADMIN</span>
                    <span aria-hidden="true">&rarr;</span>
                </button>
            </form>
        </div>
    </section>
</div>
@endsection
