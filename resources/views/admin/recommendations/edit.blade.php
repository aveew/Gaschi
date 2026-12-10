@extends('layouts.admin')

@section('title', 'edit rekomendasi. — gaschi. Admin')

@section('content')
@php
    $examplesText = old('thesis_examples_text', implode("\n", $recommendation->thesis_examples ?? []));
@endphp
<div class="max-w-2xl flex flex-col gap-gutter-lg">
    <header class="border-b border-light-outline pb-gutter-md">
        <span class="font-label text-label-sm uppercase text-light-on-surface-variant">04 // REKOMENDASI KONSENTRASI</span>
        <h1 class="font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface leading-none mt-gutter-xs">edit rekomendasi.</h1>
    </header>

    <form action="{{ route('admin.recommendations.update', $recommendation) }}" method="POST" class="border border-light-outline bg-light-surface p-gutter-lg flex flex-col gap-gutter-lg">
        @csrf
        @method('PUT')
        <div class="flex flex-col gap-gutter-xs">
            <label for="title" class="font-label text-label-sm uppercase text-light-on-surface-variant">JUDUL KONSENTRASI</label>
            <input type="text" id="title" name="title" value="{{ old('title', $recommendation->title) }}" required
                   class="w-full bg-transparent border-0 border-b border-light-outline px-0 py-gutter-sm rounded-none font-title text-title-md text-light-on-surface focus:ring-0 focus:outline-none focus:border-vermilion">
        </div>
        <div class="flex flex-col gap-gutter-xs">
            <label for="description" class="font-label text-label-sm uppercase text-light-on-surface-variant">DESKRIPSI KONSENTRASI</label>
            <textarea id="description" name="description" rows="3" required
                      class="w-full bg-light-surface-container-low border border-light-outline p-gutter-sm rounded-none font-body text-body-md text-light-on-surface focus:ring-0 focus:outline-none focus:border-vermilion">{{ old('description', $recommendation->description) }}</textarea>
        </div>
        <div class="flex flex-col gap-gutter-xs">
            <label for="thesis_examples_text" class="font-label text-label-sm uppercase text-light-on-surface-variant">CONTOH JUDUL SKRIPSI (1 JUDUL PER BARIS)</label>
            <textarea id="thesis_examples_text" name="thesis_examples_text" rows="4"
                      class="w-full bg-light-surface-container-low border border-light-outline p-gutter-sm rounded-none font-body text-body-md text-light-on-surface focus:ring-0 focus:outline-none focus:border-vermilion">{{ $examplesText }}</textarea>
        </div>

        <div class="flex flex-wrap gap-gutter-sm pt-gutter-sm">
            <button type="submit"
                    class="px-gutter-lg py-gutter-md bg-light-primary text-light-on-primary border border-light-outline rounded-none font-label text-label-sm uppercase tracking-widest hover:bg-vermilion hover:text-on-vermilion transition-colors cursor-pointer">
                PERBARUI REKOMENDASI
            </button>
            <a href="{{ route('admin.recommendations.index') }}"
               class="px-gutter-lg py-gutter-md bg-light-surface text-light-on-surface border border-light-outline rounded-none font-label text-label-sm uppercase tracking-widest hover:bg-light-surface-container transition-colors">
                BATAL
            </a>
        </div>
    </form>
</div>
@endsection
