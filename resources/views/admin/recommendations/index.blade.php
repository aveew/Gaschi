@extends('layouts.admin')

@section('title', 'rekomendasi. — gaschi. Admin')

@section('content')
<div class="flex flex-col gap-gutter-lg">
    <header class="border-b border-light-outline pb-gutter-lg flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">04 // KONSENTRASI &amp; TOPIK SKRIPSI</span>
            <h1 class="font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface leading-none">rekomendasi.</h1>
        </div>
        <a href="{{ route('admin.recommendations.create') }}"
           class="inline-flex items-center justify-center bg-light-primary text-light-on-primary px-gutter-lg py-gutter-sm rounded-none border border-light-outline font-label text-label-sm uppercase tracking-widest hover:bg-vermilion hover:text-on-vermilion transition-colors duration-state-change ease-state-change">
            + TAMBAH REKOMENDASI
        </a>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        @forelse ($recommendations as $recommendation)
            <div class="border border-light-outline bg-light-surface p-gutter-lg flex flex-col justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-xs">
                        <span class="font-label text-label-sm uppercase bg-light-surface-container-low border border-light-outline px-gutter-sm py-0.5 tabular-nums">
                            {{ $recommendation->rules_count }} RULE TERKAIT
                        </span>
                        <span class="w-2 h-2 bg-vermilion inline-block" aria-hidden="true"></span>
                    </div>

                    <h2 class="font-display text-title-md sm:text-headline-lg-mobile text-light-on-surface">
                        {{ $recommendation->title }}
                    </h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        {{ $recommendation->description }}
                    </p>

                    @if (!empty($recommendation->thesis_examples))
                        <div class="border border-light-outline-variant bg-light-surface-container-low p-gutter-md mt-gutter-xs">
                            <span class="block font-label text-label-sm uppercase text-light-on-surface mb-gutter-xs">CONTOH JUDUL SKRIPSI</span>
                            <ol class="list-decimal list-inside font-body text-body-md text-light-on-surface space-y-1">
                                @foreach ($recommendation->thesis_examples as $example)
                                    <li>{{ $example }}</li>
                                @endforeach
                            </ol>
                        </div>
                    @endif
                </div>

                <div class="flex items-center gap-gutter-xs pt-gutter-sm border-t border-light-outline-variant">
                    <a href="{{ route('admin.recommendations.edit', $recommendation) }}"
                       class="px-gutter-md py-gutter-xs bg-light-surface text-light-on-surface border border-light-outline rounded-none font-label text-label-sm uppercase hover:bg-light-surface-container transition-colors">
                        EDIT
                    </a>
                    <form action="{{ route('admin.recommendations.destroy', $recommendation) }}" method="POST"
                          onsubmit="return confirm('Hapus rekomendasi ini? Semua rule terkait juga akan terhapus.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-gutter-md py-gutter-xs bg-light-primary text-light-on-primary border border-light-outline rounded-none font-label text-label-sm uppercase hover:bg-vermilion hover:text-on-vermilion transition-colors cursor-pointer">
                            HAPUS
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 border border-light-outline bg-light-surface p-gutter-xl text-center font-label text-label-sm uppercase text-light-on-surface-variant">
                BELUM ADA DATA REKOMENDASI KONSENTRASI.
            </div>
        @endforelse
    </div>
</div>
@endsection
