@extends('layouts.app')

@section('title', 'decision tree. — gaschi. Smart Campus Expert System')

@section('content')
@php
    $uniqueRecommendations = $rules->pluck('recommendation')->filter()->unique('id')->values();
@endphp

<div class="flex-1 flex flex-col">
    {{-- Editorial Page Header --}}
    <section class="w-full border-b border-light-outline px-gutter-md sm:px-gutter-xl py-gutter-md flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs shrink-0">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">BASIS PENGETAHUAN // FORWARD CHAINING</span>
            <h1 class="font-display text-headline-lg-mobile sm:text-display-lg text-light-on-surface w-fit leading-none">decision tree.</h1>
        </div>

        <div class="flex flex-wrap items-center justify-start lg:justify-end gap-gutter-md">
            {{-- Filter Buttons --}}
            <div class="flex flex-wrap items-center justify-start lg:justify-end gap-gutter-xs" role="tablist" aria-label="Filter aturan konsentrasi">
                <button type="button"
                        role="tab"
                        aria-selected="true"
                        data-filter-tab="all"
                        class="px-gutter-md py-gutter-sm border border-light-outline rounded-none font-label text-label-sm uppercase bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change cursor-pointer">
                    SEMUA ATURAN
                </button>
                @foreach ($uniqueRecommendations as $rec)
                    <button type="button"
                            role="tab"
                            aria-selected="false"
                            data-filter-tab="rec-{{ $rec->id }}"
                            class="px-gutter-md py-gutter-sm border border-light-outline rounded-none font-label text-label-sm uppercase bg-light-surface text-light-on-surface hover:bg-light-surface-container transition-colors duration-state-change ease-state-change cursor-pointer">
                        {{ $rec->title }}
                    </button>
                @endforeach
            </div>

            {{-- Vertical Index 004 --}}
            <div class="hidden xl:flex pl-gutter-md border-l border-light-outline items-center shrink-0">
                <span class="font-display text-headline-lg text-light-on-surface tabular-nums leading-none"
                      style="writing-mode: vertical-rl; transform: rotate(180deg);">004</span>
            </div>
        </div>
    </section>

    {{-- Main Content Area: Single Expansive Framed Container --}}
    <section class="flex-1 p-gutter-md sm:p-gutter-xl flex flex-col">
        <div class="flex-1 border border-light-outline flex flex-col justify-between relative overflow-hidden bg-light-surface"
             style="background-image: radial-gradient(rgba(10, 10, 10, 0.14) 1px, transparent 1px); background-size: 18px 18px;">

            {{-- Container Top Bar --}}
            <div class="w-full border-b border-light-outline bg-light-surface px-gutter-md sm:px-gutter-lg py-gutter-sm flex flex-wrap items-center justify-between gap-gutter-md">
                <span class="font-label text-label-sm uppercase text-light-on-surface">
                    DIAGRAM POHON KEPUTUSAN (FORWARD CHAINING ENGINE)
                </span>

                <div class="flex flex-wrap items-center gap-gutter-md sm:gap-gutter-lg">
                    <div class="flex items-center gap-gutter-xs">
                        <span class="w-2 h-2 bg-light-on-primary border border-light-outline inline-block" aria-hidden="true"></span>
                        <span class="font-label text-label-sm uppercase text-light-on-surface">FAKTA / PREMIS</span>
                    </div>
                    <div class="flex items-center gap-gutter-xs">
                        <span class="w-2 h-2 bg-light-primary inline-block" aria-hidden="true"></span>
                        <span class="font-label text-label-sm uppercase text-light-on-surface">ATURAN (RULE &amp; CF)</span>
                    </div>
                    <div class="flex items-center gap-gutter-xs">
                        <span class="w-2 h-2 bg-vermilion border border-light-outline inline-block" aria-hidden="true"></span>
                        <span class="font-label text-label-sm uppercase text-light-on-surface">KONSENTRASI</span>
                    </div>
                    <div class="flex items-center gap-gutter-xs sm:border-l sm:border-light-outline sm:pl-gutter-md">
                        <span class="w-2 h-2 bg-vermilion inline-block" aria-hidden="true"></span>
                        <span class="font-label text-label-sm uppercase text-light-on-surface tabular-nums">
                            <span id="active-rule-count">{{ $rules->count() }}</span> RULES ACTIVE
                        </span>
                    </div>
                </div>
            </div>

            @if ($rules->isEmpty())
                <div class="p-gutter-xl text-center font-label text-label-md uppercase text-light-on-surface-variant my-auto">
                    BELUM ADA ATURAN (RULES) DI BASIS PENGETAHUAN.
                </div>
            @else
                {{-- Column Header Labels (Desktop) --}}
                <div class="w-full px-gutter-md sm:px-gutter-xl pt-gutter-lg hidden lg:grid grid-cols-[290px_1fr_170px_1fr_310px] items-center">
                    <span class="font-label text-label-sm uppercase text-light-on-surface-variant">01 :: FAKTA / PREMIS (NILAI &amp; MINAT)</span>
                    <span></span>
                    <span class="font-label text-label-sm uppercase text-light-on-surface-variant text-center">02 :: ATURAN (CF)</span>
                    <span></span>
                    <span class="font-label text-label-sm uppercase text-light-on-surface-variant">03 :: REKOMENDASI KONSENTRASI</span>
                </div>

                {{-- Diagram Stage: Dynamic Horizontal Rule Branches --}}
                <div class="w-full overflow-x-auto my-auto">
                    <div id="diagram-stage" class="w-full px-gutter-md sm:px-gutter-xl py-gutter-lg flex flex-col gap-gutter-xl transition-transform duration-state-change ease-state-change origin-center">
                        @foreach ($rules as $rule)
                            @php
                                $reqCourses = $rule->conditions['required_courses'] ?? [];
                                $reqInterests = $rule->conditions['required_interests'] ?? [];
                                $premises = [];

                                foreach ($reqCourses as $req) {
                                    $course = $courses->get((int) ($req['course_id'] ?? 0));
                                    $minGrade = strtoupper((string) ($req['min_grade'] ?? 'D'));
                                    $premises[] = [
                                        'type' => 'course',
                                        'label' => $course
                                            ? "{$course->code} {$course->name} >= {$minGrade}"
                                            : "MK #{$req['course_id']} >= {$minGrade}",
                                    ];
                                }

                                foreach ($reqInterests as $interestId) {
                                    $interest = $interests->get((int) $interestId);
                                    $premises[] = [
                                        'type' => 'interest',
                                        'label' => 'Minat: '.($interest ? $interest->name : "#{$interestId}"),
                                    ];
                                }

                                $premiseCount = max(1, count($premises));
                                $svgHeight = max(88, $premiseCount * 44);
                                $midY = $svgHeight / 2;
                                $markerId = "arrow-rule-{$rule->id}";
                                $markerIdB = "arrow-rule-{$rule->id}-b";
                            @endphp

                            <div data-branch="rec-{{ $rule->recommendation_id }}"
                                 class="grid grid-cols-1 lg:grid-cols-[290px_1fr_170px_1fr_310px] items-center gap-gutter-sm lg:gap-0">

                                {{-- Left Premise Nodes --}}
                                <div class="flex flex-col gap-gutter-xs">
                                    @forelse ($premises as $premise)
                                        <div class="{{ $premise['type'] === 'course' ? 'bg-light-on-primary' : 'bg-light-surface-container-low' }} border border-light-outline px-gutter-md py-gutter-sm rounded-none">
                                            <span class="font-label text-label-sm text-light-on-surface">{{ $premise['label'] }}</span>
                                        </div>
                                    @empty
                                        <div class="bg-light-on-primary border border-light-outline px-gutter-md py-gutter-sm rounded-none">
                                            <span class="font-label text-label-sm text-light-on-surface-variant">Tanpa prasyarat</span>
                                        </div>
                                    @endforelse
                                </div>

                                {{-- Converging Orthogonal Arrows 1 -> 2 --}}
                                <div class="hidden lg:block w-full" style="height: {{ $svgHeight }}px;" aria-hidden="true">
                                    <svg class="w-full h-full" viewBox="0 0 180 {{ $svgHeight }}" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <defs>
                                            <marker id="{{ $markerId }}" markerWidth="8" markerHeight="8" refX="7" refY="4" orient="auto">
                                                <path d="M0,0 L8,4 L0,8 Z" fill="#0A0A0A"></path>
                                            </marker>
                                        </defs>
                                        @foreach ($premises as $idx => $premise)
                                            @php
                                                $nodeY = ($svgHeight / $premiseCount) * ($idx + 0.5);
                                            @endphp
                                            <path d="M 0 {{ $nodeY }} L 84 {{ $nodeY }} L 84 {{ $midY }}" stroke="#0A0A0A" stroke-width="1.5"></path>
                                        @endforeach
                                        <path d="M 84 {{ $midY }} L 176 {{ $midY }}" stroke="#0A0A0A" stroke-width="1.5" marker-end="url(#{{ $markerId }})"></path>
                                    </svg>
                                </div>

                                {{-- Center Rule Node --}}
                                <div class="bg-light-primary text-light-on-primary border border-light-outline px-gutter-md py-gutter-md rounded-none flex flex-col items-center justify-center text-center gap-gutter-xs">
                                    <div class="flex items-center gap-gutter-xs">
                                        <span class="w-2 h-2 bg-vermilion inline-block" aria-hidden="true"></span>
                                        <span class="font-label text-label-md uppercase text-light-on-primary">
                                            RULE R-{{ str_pad((string) $rule->id, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                    </div>
                                    <span class="font-label text-label-sm uppercase text-light-surface-container tabular-nums">
                                        CF: {{ number_format((float) $rule->cf_weight * 100, 0) }}%
                                    </span>
                                </div>

                                {{-- Horizontal Arrow 2 -> 3 --}}
                                <div class="hidden lg:block h-[40px] w-full" aria-hidden="true">
                                    <svg class="w-full h-full" viewBox="0 0 180 40" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <defs>
                                            <marker id="{{ $markerIdB }}" markerWidth="8" markerHeight="8" refX="7" refY="4" orient="auto">
                                                <path d="M0,0 L8,4 L0,8 Z" fill="#0A0A0A"></path>
                                            </marker>
                                        </defs>
                                        <path d="M 0 20 L 176 20" stroke="#0A0A0A" stroke-width="1.5" marker-end="url(#{{ $markerIdB }})"></path>
                                    </svg>
                                </div>

                                {{-- Right Conclusion Node --}}
                                <div class="bg-vermilion text-on-vermilion border border-light-outline p-gutter-md rounded-none flex flex-col gap-gutter-xs">
                                    <span class="font-label text-label-sm uppercase text-on-vermilion">KONSENTRASI</span>
                                    <p class="font-title text-title-md text-on-vermilion font-bold">
                                        {{ $rule->recommendation?->title ?? 'Konsentrasi Terkait' }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Bottom-Right Floating Zoom Controls inside Diagram Container --}}
            <div class="w-full px-gutter-md sm:px-gutter-lg pb-gutter-md sm:pb-gutter-lg flex justify-end">
                <div class="inline-flex items-center border border-light-outline bg-light-on-primary" role="group" aria-label="Kontrol perbesaran diagram">
                    <button id="zoom-in" type="button" aria-label="Perbesar diagram"
                            class="w-9 h-9 bg-light-on-primary text-light-on-surface border-r border-light-outline rounded-none font-label text-label-md hover:bg-light-primary hover:text-light-on-primary transition-colors duration-state-change ease-state-change cursor-pointer">
                        +
                    </button>
                    <button id="zoom-out" type="button" aria-label="Perkecil diagram"
                            class="w-9 h-9 bg-light-on-primary text-light-on-surface border-r border-light-outline rounded-none font-label text-label-md hover:bg-light-primary hover:text-light-on-primary transition-colors duration-state-change ease-state-change cursor-pointer">
                        -
                    </button>
                    <button id="zoom-reset" type="button"
                            class="px-gutter-md h-9 bg-light-on-primary text-light-on-surface rounded-none font-label text-label-sm uppercase hover:bg-light-primary hover:text-light-on-primary transition-colors duration-state-change ease-state-change cursor-pointer">
                        RESET
                    </button>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    (function () {
        let currentScale = 1;
        const stage = document.getElementById('diagram-stage');
        const countEl = document.getElementById('active-rule-count');

        const applyScale = () => {
            if (stage) {
                stage.style.transform = `scale(${currentScale.toFixed(2)})`;
            }
        };

        document.getElementById('zoom-in')?.addEventListener('click', () => {
            currentScale = Math.min(1.25, currentScale + 0.1);
            applyScale();
        });

        document.getElementById('zoom-out')?.addEventListener('click', () => {
            currentScale = Math.max(0.75, currentScale - 0.1);
            applyScale();
        });

        document.getElementById('zoom-reset')?.addEventListener('click', () => {
            currentScale = 1;
            applyScale();
        });

        document.querySelectorAll('[data-filter-tab]').forEach((tab) => {
            tab.addEventListener('click', () => {
                const filter = tab.dataset.filterTab;

                document.querySelectorAll('[data-filter-tab]').forEach((t) => {
                    t.setAttribute('aria-selected', 'false');
                    t.classList.remove('bg-light-primary', 'text-light-on-primary');
                    t.classList.add('bg-light-surface', 'text-light-on-surface');
                });

                tab.setAttribute('aria-selected', 'true');
                tab.classList.remove('bg-light-surface', 'text-light-on-surface');
                tab.classList.add('bg-light-primary', 'text-light-on-primary');

                let visibleCount = 0;
                document.querySelectorAll('[data-branch]').forEach((branch) => {
                    const matches = filter === 'all' || branch.dataset.branch === filter;
                    branch.classList.toggle('hidden', !matches);
                    if (matches) {
                        visibleCount++;
                    }
                });

                if (countEl) {
                    countEl.textContent = String(visibleCount);
                }
            });
        });
    })();
</script>
@endsection
