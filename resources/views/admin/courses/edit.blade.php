@extends('layouts.admin')

@section('title', 'edit mata kuliah. — gaschi. Admin')

@section('content')
<div class="max-w-2xl flex flex-col gap-gutter-lg">
    <header class="border-b border-light-outline pb-gutter-md">
        <span class="font-label text-label-sm uppercase text-light-on-surface-variant">02 // MATA KULIAH</span>
        <h1 class="font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface leading-none mt-gutter-xs">edit mata kuliah.</h1>
    </header>

    <form action="{{ route('admin.courses.update', $course) }}" method="POST" class="border border-light-outline bg-light-surface p-gutter-lg flex flex-col gap-gutter-lg">
        @csrf
        @method('PUT')
        <div class="flex flex-col gap-gutter-xs">
            <label for="code" class="font-label text-label-sm uppercase text-light-on-surface-variant">KODE MATA KULIAH</label>
            <input type="text" id="code" name="code" value="{{ old('code', $course->code) }}" required
                   class="w-full bg-transparent border-0 border-b border-light-outline px-0 py-gutter-sm rounded-none font-label text-label-md text-light-on-surface focus:ring-0 focus:outline-none focus:border-vermilion">
        </div>
        <div class="flex flex-col gap-gutter-xs">
            <label for="name" class="font-label text-label-sm uppercase text-light-on-surface-variant">NAMA MATA KULIAH</label>
            <input type="text" id="name" name="name" value="{{ old('name', $course->name) }}" required
                   class="w-full bg-transparent border-0 border-b border-light-outline px-0 py-gutter-sm rounded-none font-title text-title-md text-light-on-surface focus:ring-0 focus:outline-none focus:border-vermilion">
        </div>

        <div class="flex flex-wrap gap-gutter-sm pt-gutter-sm">
            <button type="submit"
                    class="px-gutter-lg py-gutter-md bg-light-primary text-light-on-primary border border-light-outline rounded-none font-label text-label-sm uppercase tracking-widest hover:bg-vermilion hover:text-on-vermilion transition-colors cursor-pointer">
                PERBARUI MATA KULIAH
            </button>
            <a href="{{ route('admin.courses.index') }}"
               class="px-gutter-lg py-gutter-md bg-light-surface text-light-on-surface border border-light-outline rounded-none font-label text-label-sm uppercase tracking-widest hover:bg-light-surface-container transition-colors">
                BATAL
            </a>
        </div>
    </form>
</div>
@endsection
