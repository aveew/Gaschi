@extends('layouts.admin')

@section('title', 'admin dashboard. — gaschi. Smart Campus Expert System')

@section('content')
@php
    $topConcentration = $distribution->first()?->recommendation?->title ?? 'Belum Ada';
@endphp

<div class="flex flex-col">
    {{-- Top Bar --}}
    <header class="w-full border-b border-light-outline pb-gutter-lg flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">MANAJEMEN BASIS PENGETAHUAN</span>
            <h1 class="font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface leading-none w-fit">Overview.</h1>
        </div>

        <a href="{{ route('admin.export-kb') }}"
           class="inline-flex items-center justify-center bg-vermilion text-on-vermilion px-gutter-lg py-gutter-md rounded-none border border-light-outline font-label text-label-md uppercase tracking-widest transition-colors duration-state-change ease-state-change hover:bg-light-primary hover:text-light-on-primary">
            EXPORT KNOWLEDGE BASE (PDF) &darr;
        </a>
    </header>

    {{-- KPI Metrics Row (4 sharp-bordered cards) --}}
    <section aria-label="Ringkasan metrik sistem pakar" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-md py-gutter-lg border-b border-light-outline">
        {{-- Card 1 --}}
        <div class="border border-light-outline bg-light-surface p-gutter-lg rounded-none flex flex-col justify-between gap-gutter-md">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">TOTAL KONSULTASI</span>
            <span class="font-display text-display-lg-mobile sm:text-display-lg text-light-on-surface tabular-nums leading-none">
                {{ $totalConsultations }}
            </span>
        </div>

        {{-- Card 2 --}}
        <div class="border border-light-outline bg-light-surface p-gutter-lg rounded-none flex flex-col justify-between gap-gutter-md">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">ATURAN AKTIF (RULES)</span>
            <span class="font-display text-display-lg-mobile sm:text-display-lg text-light-on-surface tabular-nums leading-none">
                {{ $totalRules }}
            </span>
        </div>

        {{-- Card 3: Highlighted Accuracy Card --}}
        <div class="border border-light-outline bg-light-surface-container-low p-gutter-lg rounded-none flex flex-col justify-between gap-gutter-md">
            <span class="font-label text-label-sm uppercase text-light-on-surface">TINGKAT AKURASI SISTEM</span>
            <div class="flex flex-col gap-gutter-sm">
                <span class="font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface tabular-nums leading-none">
                    {{ $accuracyRate !== null ? $accuracyRate . '%' : 'N/A' }}
                </span>
                <div class="w-full h-2 bg-light-surface border border-light-outline rounded-none overflow-hidden">
                    <div class="h-full bg-vermilion" style="width: {{ $accuracyRate ?? 0 }}%;"></div>
                </div>
                <span class="font-label text-label-sm uppercase text-light-on-surface-variant tabular-nums">
                    {{ $accurateCount }}/{{ $validatedCount }} TERVALIDASI
                </span>
            </div>
        </div>

        {{-- Card 4 --}}
        <div class="border border-light-outline bg-light-surface p-gutter-lg rounded-none flex flex-col justify-between gap-gutter-md">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">KONSENTRASI TERBANYAK</span>
            <span class="font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface leading-tight">
                {{ $topConcentration }}
            </span>
        </div>
    </section>

    {{-- Lower Section: Recent Consultations & Expert Validation Table --}}
    <section class="pt-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <span class="font-label text-label-sm uppercase text-light-on-surface">RIWAYAT KONSULTASI &amp; VALIDASI PAKAR</span>
            <div class="flex items-center gap-gutter-md">
                <span class="font-label text-label-sm uppercase text-light-on-surface-variant tabular-nums">
                    MENAMPILKAN {{ $recentConsultations->count() }} DATA TERBARU
                </span>
                <a href="{{ route('admin.histories.index') }}"
                   class="font-label text-label-sm uppercase text-vermilion hover:text-light-on-surface transition-colors">
                    LIHAT SEMUA &rarr;
                </a>
            </div>
        </div>

        <div class="w-full border border-light-outline bg-light-surface overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-light-outline bg-light-surface-container-low">
                        <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-light-on-surface">NIM / MAHASISWA</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-light-on-surface">HASIL SISTEM</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-light-on-surface">CF SCORE</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-light-on-surface">STATUS VALIDASI</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-light-on-surface text-right">AKSI PAKAR</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentConsultations as $history)
                        @php
                            $validation = $history->expert_validation ?? 'pending';
                            $badgeClass = match ($validation) {
                                'accurate' => 'bg-light-primary text-light-on-primary',
                                'inaccurate' => 'bg-vermilion text-on-vermilion',
                                default => 'bg-light-surface text-light-on-surface',
                            };
                            $badgeLabel = match ($validation) {
                                'accurate' => 'TERVALIDASI',
                                'inaccurate' => 'REVISI',
                                default => 'MENUNGGU',
                            };
                        @endphp
                        <tr class="{{ !$loop->last ? 'border-b border-light-outline-variant' : '' }}">
                            <td class="px-gutter-md py-gutter-md">
                                <div class="flex flex-col">
                                    <span class="font-title text-title-md text-light-on-surface">{{ $history->user_name }}</span>
                                    <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">{{ $history->user_nim }}</span>
                                </div>
                            </td>
                            <td class="px-gutter-md py-gutter-md">
                                <span class="font-body text-body-md text-light-on-surface">
                                    {{ $history->recommendation?->title ?? 'Belum ada kecocokan' }}
                                </span>
                            </td>
                            <td class="px-gutter-md py-gutter-md">
                                <span class="font-label text-label-md text-light-on-surface tabular-nums">
                                    {{ $history->final_cf !== null ? number_format($history->final_cf * 100, 0) . '%' : '-' }}
                                </span>
                            </td>
                            <td class="px-gutter-md py-gutter-md">
                                <span class="inline-block px-gutter-sm py-gutter-xs border border-light-outline font-label text-label-sm uppercase {{ $badgeClass }}">
                                    {{ $badgeLabel }}
                                </span>
                            </td>
                            <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                                <form action="{{ route('admin.histories.validate', $history) }}" method="POST" class="inline-flex items-center gap-gutter-xs">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            name="expert_validation"
                                            value="accurate"
                                            class="px-gutter-sm py-gutter-xs bg-light-primary text-light-on-primary border border-light-outline rounded-none font-label text-label-sm uppercase hover:bg-vermilion hover:text-on-vermilion transition-colors duration-state-change ease-state-change cursor-pointer">
                                        SESUAI
                                    </button>
                                    <button type="submit"
                                            name="expert_validation"
                                            value="inaccurate"
                                            class="px-gutter-sm py-gutter-xs bg-light-surface text-light-on-surface border border-light-outline rounded-none font-label text-label-sm uppercase hover:bg-light-surface-container transition-colors duration-state-change ease-state-change cursor-pointer">
                                        TIDAK SESUAI
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-gutter-md py-gutter-xl text-center font-label text-label-sm uppercase text-light-on-surface-variant">
                                BELUM ADA RIWAYAT KONSULTASI.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
