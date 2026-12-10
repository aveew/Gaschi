@extends('layouts.app')

@section('title', 'gaschi. — Smart Campus Expert System')

@section('content')
{{-- Hero Section: Asymmetric Swiss Grid --}}
<div class="flex-1 grid grid-cols-1 lg:grid-cols-12">

    {{-- Left Column: Brand Title & Vertically Rotated Index 001 --}}
    <section class="lg:col-span-5 border-b lg:border-b-0 lg:border-r border-light-outline px-gutter-md sm:px-gutter-xl py-gutter-xl flex flex-col justify-between gap-gutter-xl">
        <div class="pt-gutter-sm">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">INDEKS // {{ date('Y') }}</span>
        </div>

        <div class="my-auto py-gutter-lg lg:py-section">
            <h1 class="font-display text-[64px] sm:text-[96px] lg:text-display-xl leading-none tracking-[-2px] lg:tracking-[-4px] font-bold text-light-on-surface select-none w-fit">
                gaschi.
            </h1>
        </div>

        <div class="flex items-end justify-between">
            <span class="font-display text-display-lg-mobile sm:text-display-lg text-light-on-surface tabular-nums leading-none"
                  style="writing-mode: vertical-rl; transform: rotate(180deg);">001</span>
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">AKADEMIK / SKRIPSI</span>
        </div>
    </section>

    {{-- Center-Right Focal Area: Micro-metadata + Vermilion Block + 3D Sculpture + Action CTA --}}
    <section class="lg:col-span-6 px-gutter-md sm:px-gutter-xl py-gutter-xl flex flex-col justify-between gap-gutter-xl">

        {{-- Top-Center Micro-Metadata Blocks --}}
        <div class="grid grid-cols-1 sm:grid-cols-12 gap-gutter-md sm:gap-gutter-lg border-b border-light-outline pb-gutter-lg">
            <div class="sm:col-span-5">
                <p class="font-label text-label-sm uppercase text-light-on-surface">
                    SMART CAMPUS /<br>EXPERT ASSISTANT
                </p>
            </div>
            <div class="sm:col-span-7">
                <p class="font-label text-label-sm uppercase text-light-on-surface-variant text-pretty">
                    SISTEM PAKAR FORWARD CHAINING — PENENTUAN KONSENTRASI &amp; JUDUL SKRIPSI.
                </p>
            </div>
        </div>

        {{-- Wide Horizontal Vivid Vermilion Block + Anchored CTA --}}
        <div class="relative w-full flex-1 min-h-[340px] sm:min-h-[440px] flex items-center justify-center my-auto">
            <div class="relative w-full h-[300px] sm:h-[380px] bg-vermilion flex items-center justify-center overflow-visible">
                {{-- Action CTA Anchored at Bottom-Left Corner of Vermilion Block --}}
                <div class="absolute bottom-0 left-0 z-10">
                    <a href="{{ route('consultation.index') }}"
                       class="group inline-flex items-center gap-gutter-md bg-light-primary text-light-on-primary px-gutter-lg py-gutter-md rounded-none border border-light-outline font-label text-label-md uppercase tracking-widest transition-colors duration-state-change ease-state-change hover:bg-light-on-surface-variant">
                        <span aria-hidden="true" class="font-label text-title-md transition-transform duration-state-change ease-state-change group-hover:translate-x-1">&rarr;</span>
                        <span>MULAI KONSULTASI</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Subtle Bottom Grid Alignment Metadata --}}
        <div class="border-t border-light-outline pt-gutter-md flex items-center justify-between">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">METODE: FORWARD CHAINING</span>
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">STATUS: AKTIF</span>
        </div>

    </section>

    {{-- Far-Right Vertical Rotated Caption Rail --}}
    <aside class="hidden lg:flex lg:col-span-1 border-l border-light-outline py-gutter-xl items-center justify-center">
        <span class="font-label text-label-sm uppercase text-light-on-surface whitespace-nowrap"
              style="writing-mode: vertical-rl;">GASCHI — INFERENCE ENGINE V1.0</span>
    </aside>

</div>
@endsection
