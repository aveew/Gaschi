@extends('layouts.admin')

@section('title', 'aturan pakar. — gaschi. Admin')

@section('content')
<div class="flex flex-col gap-gutter-lg">
    <header class="border-b border-light-outline pb-gutter-lg flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">05 // FORWARD CHAINING RULES</span>
            <h1 class="font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface leading-none">aturan pakar.</h1>
        </div>
        <a href="{{ route('admin.rules.create') }}"
           class="inline-flex items-center justify-center bg-light-primary text-light-on-primary px-gutter-lg py-gutter-sm rounded-none border border-light-outline font-label text-label-sm uppercase tracking-widest hover:bg-vermilion hover:text-on-vermilion transition-colors duration-state-change ease-state-change">
            + TAMBAH RULE
        </a>
    </header>

    <div class="flex flex-col gap-gutter-md">
        @forelse ($rules as $rule)
            @php
                $reqCourses = $rule->conditions['required_courses'] ?? [];
                $reqInterests = $rule->conditions['required_interests'] ?? [];
            @endphp
            <div class="border border-light-outline bg-light-surface p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex flex-wrap items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
                    <div class="flex flex-wrap items-center gap-gutter-xs">
                        <span class="px-gutter-sm py-gutter-xs bg-light-primary text-light-on-primary font-label text-label-sm uppercase tabular-nums">
                            R-{{ str_pad((string) $rule->id, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <span class="px-gutter-sm py-gutter-xs border border-light-outline bg-light-surface-container-low font-label text-label-sm uppercase tabular-nums">
                            CF: {{ number_format($rule->cf_weight, 2) }}
                        </span>
                        <span class="px-gutter-sm py-gutter-xs border border-light-outline bg-vermilion text-on-vermilion font-label text-label-sm uppercase">
                            THEN &rarr; {{ $rule->recommendation?->title ?? '-' }}
                        </span>
                    </div>

                    <div class="inline-flex items-center gap-gutter-xs">
                        <a href="{{ route('admin.rules.edit', $rule) }}"
                           class="px-gutter-sm py-gutter-xs bg-light-surface text-light-on-surface border border-light-outline rounded-none font-label text-label-sm uppercase hover:bg-light-surface-container transition-colors">
                            EDIT
                        </a>
                        <form action="{{ route('admin.rules.destroy', $rule) }}" method="POST"
                              onsubmit="return confirm('Hapus aturan pakar ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-gutter-sm py-gutter-xs bg-light-primary text-light-on-primary border border-light-outline rounded-none font-label text-label-sm uppercase hover:bg-vermilion hover:text-on-vermilion transition-colors cursor-pointer">
                                HAPUS
                            </button>
                        </form>
                    </div>
                </div>

                @if ($rule->description)
                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $rule->description }}</p>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <div class="p-gutter-md border border-light-outline-variant bg-light-surface-container-low">
                        <div class="font-label text-label-sm uppercase text-light-on-surface mb-gutter-xs">SYARAT MATA KULIAH (IF)</div>
                        @if (!empty($reqCourses))
                            <ul class="space-y-1 font-label text-label-sm">
                                @foreach ($reqCourses as $req)
                                    @php $course = $courses->get((int) ($req['course_id'] ?? 0)); @endphp
                                    <li class="text-light-on-surface">
                                        &bull; {{ $course ? "{$course->code} - {$course->name}" : "Course #{$req['course_id']}" }}
                                        <span class="ml-1 px-1.5 py-0.5 bg-light-surface border border-light-outline">
                                            MIN: {{ $req['min_grade'] ?? 'D' }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <span class="font-label text-label-sm text-light-on-surface-variant">TIDAK ADA SYARAT MATA KULIAH.</span>
                        @endif
                    </div>

                    <div class="p-gutter-md border border-light-outline-variant bg-light-surface-container-low">
                        <div class="font-label text-label-sm uppercase text-light-on-surface mb-gutter-xs">SYARAT MINAT (IF)</div>
                        @if (!empty($reqInterests))
                            <ul class="space-y-1 font-label text-label-sm">
                                @foreach ($reqInterests as $interestId)
                                    @php $interest = $interests->get((int) $interestId); @endphp
                                    <li class="text-light-on-surface">&bull; {{ $interest ? $interest->name : "Minat #{$interestId}" }}</li>
                                @endforeach
                            </ul>
                        @else
                            <span class="font-label text-label-sm text-light-on-surface-variant">TIDAK ADA SYARAT MINAT.</span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="border border-light-outline bg-light-surface p-gutter-xl text-center font-label text-label-sm uppercase text-light-on-surface-variant">
                BELUM ADA ATURAN PAKAR (RULES).
            </div>
        @endforelse
    </div>
</div>
@endsection
