@extends('layouts.app')

@section('title', 'hasil analisis. — gaschi. Smart Campus Expert System')

@section('content')
@php
    $trace = $history->reasoning_trace;
    $isPartialMatch = ($trace['mode'] ?? null) === 'partial_match';
    $examples = $history->recommendation?->thesis_examples ?? [];
@endphp

<div class="flex-1 flex flex-col">
    {{-- Thin Metadata Strip --}}
    <div class="w-full border-b border-light-outline px-gutter-md sm:px-gutter-xl py-gutter-sm flex flex-wrap items-center justify-between gap-gutter-sm bg-light-surface">
        <div class="flex items-center gap-gutter-xl">
            <span class="font-label text-label-sm uppercase text-light-on-surface tabular-nums">
                MAHASISWA: {{ $history->user_name }} / {{ $history->user_nim }}
            </span>
        </div>
        <div class="flex items-center gap-gutter-lg sm:gap-gutter-xl">
            <div class="flex items-center gap-gutter-xs">
                <span class="w-2 h-2 bg-vermilion inline-block" aria-hidden="true"></span>
                <span class="font-label text-label-sm uppercase text-light-on-surface">
                    STATUS: {{ $history->recommendation ? ($isPartialMatch ? 'PARTIAL MATCH' : 'INFERENCE COMPLETE') : 'NO RULE MATCHED' }}
                </span>
            </div>
            <span class="font-label text-label-sm uppercase text-light-on-surface tabular-nums">- 03</span>
        </div>
    </div>

    {{-- Hero Result Banner (Asymmetric Split) --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 border-b border-light-outline">
        {{-- Left Side: Primary Concentration Recommendation --}}
        <div class="lg:col-span-8 border-b lg:border-b-0 lg:border-r border-light-outline px-gutter-md sm:px-gutter-xl py-gutter-xl flex flex-col justify-between gap-gutter-lg">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">
                {{ $isPartialMatch ? 'REKOMENDASI ALTERNATIF (PARTIAL MATCH)' : 'REKOMENDASI KONSENTRASI UTAMA' }}
            </span>

            @if ($history->recommendation)
                <h1 class="font-display text-headline-lg sm:text-display-lg text-light-on-surface text-balance">
                    {{ $history->recommendation->title }}.
                </h1>

                <div class="space-y-gutter-sm">
                    <p class="font-body text-body-md text-light-on-surface-variant max-w-prose text-pretty">
                        {{ $history->recommendation->description }}
                    </p>
                    @if ($isPartialMatch && !empty($trace['summary']))
                        <p class="font-label text-label-sm uppercase text-vermilion border-l-2 border-vermilion pl-gutter-sm">
                            {{ $trace['summary'] }}
                        </p>
                    @endif
                </div>
            @else
                <h1 class="font-display text-headline-lg sm:text-display-lg text-light-on-surface text-balance">
                    Belum Ada Aturan yang Terpenuhi.
                </h1>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-prose text-pretty">
                    Kombinasi nilai mata kuliah dan minat yang Anda masukkan belum memenuhi syarat aturan pakar (minimal &gt; 50% kecocokan). Silakan coba konsultasi ulang.
                </p>
            @endif
        </div>

        {{-- Right Side: Vivid Vermilion CF Score Block --}}
        <div class="lg:col-span-4 bg-vermilion text-on-vermilion px-gutter-md sm:px-gutter-xl py-gutter-xl flex flex-col justify-between gap-gutter-md">
            <span class="font-label text-label-sm uppercase text-on-vermilion">TINGKAT KEPASTIAN (CF SCORE)</span>

            <div class="py-gutter-sm sm:py-gutter-md">
                <span class="font-display text-[64px] sm:text-[96px] lg:text-display-xl text-on-vermilion tabular-nums leading-none">
                    {{ $history->final_cf !== null ? number_format($history->final_cf * 100, 0) . '%' : '0%' }}
                </span>
            </div>

            <span class="font-label text-label-sm uppercase text-on-vermilion">METODE: CERTAINTY FACTOR</span>
        </div>
    </section>

    {{-- Lower Section: 2-Column Grid separated by 1px black lines --}}
    <section class="flex-1 grid grid-cols-1 lg:grid-cols-12 border-b border-light-outline">

        {{-- Left Column: Rekomendasi Judul Skripsi --}}
        <div class="lg:col-span-6 border-b lg:border-b-0 lg:border-r border-light-outline px-gutter-md sm:px-gutter-xl py-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between border-b border-light-outline pb-gutter-sm">
                <span class="font-label text-label-sm uppercase text-light-on-surface">REKOMENDASI JUDUL SKRIPSI</span>
                <span class="font-label text-label-sm uppercase text-light-on-surface-variant">
                    {{ count($examples) }} TOPIK PRIORITAS
                </span>
            </div>

            @if (!empty($examples))
                <ol class="flex flex-col">
                    @foreach ($examples as $index => $example)
                        <li class="group py-gutter-md flex items-start justify-between gap-gutter-md {{ !$loop->last ? 'border-b border-light-outline-variant' : '' }}">
                            <div class="flex items-baseline gap-gutter-md">
                                <span class="font-label text-label-md text-light-on-surface-variant tabular-nums shrink-0">
                                    {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="font-title text-title-md text-light-on-surface group-hover:text-vermilion transition-colors duration-state-change ease-state-change">
                                    {{ $example }}
                                </span>
                            </div>
                            <span class="font-title text-title-md text-light-on-surface group-hover:text-vermilion group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform duration-state-change ease-state-change shrink-0" aria-hidden="true">&#8599;</span>
                        </li>
                    @endforeach
                </ol>
            @else
                <p class="font-body text-body-md text-light-on-surface-variant py-gutter-md">
                    Belum ada referensi judul skripsi untuk hasil ini.
                </p>
            @endif
        </div>

        {{-- Right Column: Jejak Penalaran (Forward Chaining Trace) --}}
        <div class="lg:col-span-6 px-gutter-md sm:px-gutter-xl py-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between border-b border-light-outline pb-gutter-sm">
                <span class="font-label text-label-sm uppercase text-light-on-surface">JEJAK PENALARAN (FORWARD CHAINING TRACE)</span>
                <span class="font-label text-label-sm uppercase text-light-on-surface-variant">LOG INFERENSI</span>
            </div>

            @if (!empty($trace['rules']))
                @if (!empty($trace['summary']))
                    <div class="border border-light-outline bg-light-surface-container-low px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface">
                        &gt; {{ $trace['summary'] }}
                    </div>
                @endif

                <div class="flex flex-col gap-gutter-md">
                    @foreach ($trace['rules'] as $ruleTrace)
                        @php $status = $ruleTrace['status'] ?? 'unmatched'; @endphp
                        <div class="flex flex-col border border-light-outline bg-light-surface">
                            <div class="grid grid-cols-12 border-b border-light-outline-variant px-gutter-md py-gutter-sm bg-light-surface-container-low">
                                <span class="col-span-4 font-label text-label-sm uppercase text-light-on-surface font-bold">
                                    [{{ $ruleTrace['rule_code'] ?? 'RULE' }}]
                                </span>
                                <span class="col-span-8 font-label text-label-sm uppercase tabular-nums {{ $status === 'matched' ? 'text-light-on-surface font-bold' : ($status === 'partial' ? 'text-vermilion font-bold' : 'text-light-on-surface-variant') }}">
                                    {{ strtoupper($status) }} ({{ $ruleTrace['match_percentage'] ?? 0 }}%) &bull; SKOR {{ $ruleTrace['matched_conditions'] ?? 0 }}/{{ $ruleTrace['total_conditions'] ?? 0 }}
                                </span>
                            </div>

                            <div class="grid grid-cols-12 border-b border-light-outline-variant px-gutter-md py-gutter-sm">
                                <span class="col-span-4 font-label text-label-sm uppercase text-light-on-surface-variant">RULE IF-THEN</span>
                                <span class="col-span-8 font-label text-label-sm text-light-on-surface">
                                    {{ $ruleTrace['if_then'] ?? $ruleTrace['rule_description'] ?? '-' }}
                                </span>
                            </div>

                            @if (!empty($ruleTrace['matched_facts']))
                                <div class="grid grid-cols-12 border-b border-light-outline-variant px-gutter-md py-gutter-sm">
                                    <span class="col-span-4 font-label text-label-sm uppercase text-light-on-surface-variant">TERPENUHI</span>
                                    <span class="col-span-8 font-label text-label-sm text-light-on-surface">
                                        {{ implode(' · ', $ruleTrace['matched_facts']) }}
                                    </span>
                                </div>
                            @endif

                            @if (!empty($ruleTrace['missing_facts']))
                                <div class="grid grid-cols-12 border-b border-light-outline-variant px-gutter-md py-gutter-sm">
                                    <span class="col-span-4 font-label text-label-sm uppercase text-light-on-surface-variant">BELUM COCOK</span>
                                    <span class="col-span-8 font-label text-label-sm text-vermilion">
                                        {{ implode(' · ', $ruleTrace['missing_facts']) }}
                                    </span>
                                </div>
                            @endif

                            <div class="grid grid-cols-12 px-gutter-md py-gutter-sm bg-light-surface-container-low">
                                <span class="col-span-4 font-label text-label-sm uppercase text-light-on-surface">KALKULASI CF</span>
                                <span class="col-span-8 font-label text-label-sm text-light-on-surface tabular-nums">
                                    {{ $ruleTrace['cf_weight'] ?? 0 }} &times; {{ $ruleTrace['evidence_cf'] ?? 0 }} = {{ $ruleTrace['rule_cf'] ?? 0 }} ({{ number_format(($ruleTrace['rule_cf'] ?? 0) * 100, 1) }}%)
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="border border-light-outline bg-light-surface px-gutter-md py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase">
                    TIDAK ADA LOG PENALARAN YANG TERCATAT UNTUK KONSULTASI INI.
                </div>
            @endif
        </div>

    </section>

    {{-- Bottom Action Bar --}}
    <div class="w-full px-gutter-md sm:px-gutter-xl py-gutter-md flex flex-wrap items-center justify-between gap-gutter-md bg-light-surface">
        <div class="flex flex-wrap items-center gap-gutter-md">
            <a href="{{ route('consultation.export-pdf', $history->id) }}"
               class="inline-flex items-center justify-center bg-light-primary text-light-on-primary px-gutter-lg sm:px-gutter-xl py-gutter-md rounded-none border border-light-outline font-label text-label-md uppercase tracking-widest transition-colors duration-state-change ease-state-change hover:bg-vermilion hover:text-on-vermilion">
                DOWNLOAD BUKTI KONSULTASI (PDF) &darr;
            </a>

            <a href="{{ route('consultation.index') }}"
               class="inline-flex items-center justify-center bg-light-surface text-light-on-surface px-gutter-lg sm:px-gutter-xl py-gutter-md rounded-none border border-light-outline font-label text-label-md uppercase tracking-widest transition-colors duration-state-change ease-state-change hover:bg-light-surface-container">
                KONSULTASI ULANG
            </a>

            <a href="{{ route('decision-tree.index') }}"
               class="inline-flex items-center justify-center bg-light-surface text-light-on-surface px-gutter-lg py-gutter-md rounded-none border border-light-outline font-label text-label-md uppercase tracking-widest transition-colors duration-state-change ease-state-change hover:bg-light-surface-container">
                POHON KEPUTUSAN
            </a>
        </div>

        <span class="font-label text-label-sm uppercase text-light-on-surface-variant">GASCHI — EXPERT SYSTEM ARCHIVE</span>
    </div>
</div>
@endsection
