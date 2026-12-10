@extends('layouts.admin')

@section('title', 'tambah aturan pakar. — gaschi. Admin')

@section('content')
<div class="max-w-3xl flex flex-col gap-gutter-lg">
    <header class="border-b border-light-outline pb-gutter-md">
        <span class="font-label text-label-sm uppercase text-light-on-surface-variant">05 // ATURAN PAKAR</span>
        <h1 class="font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface leading-none mt-gutter-xs">tambah aturan.</h1>
    </header>

    <form action="{{ route('admin.rules.store') }}" method="POST" class="border border-light-outline bg-light-surface p-gutter-lg flex flex-col gap-gutter-lg">
        @csrf
        @include('admin.rules._form', ['rule' => null])

        <div class="flex flex-wrap gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
            <button type="submit"
                    class="px-gutter-lg py-gutter-md bg-light-primary text-light-on-primary border border-light-outline rounded-none font-label text-label-sm uppercase tracking-widest hover:bg-vermilion hover:text-on-vermilion transition-colors cursor-pointer">
                SIMPAN ATURAN PAKAR
            </button>
            <a href="{{ route('admin.rules.index') }}"
               class="px-gutter-lg py-gutter-md bg-light-surface text-light-on-surface border border-light-outline rounded-none font-label text-label-sm uppercase tracking-widest hover:bg-light-surface-container transition-colors">
                BATAL
            </a>
        </div>
    </form>
</div>
@endsection
