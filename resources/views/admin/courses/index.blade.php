@extends('layouts.admin')

@section('title', 'mata kuliah. — gaschi. Admin')

@section('content')
<div class="flex flex-col gap-gutter-lg">
    <header class="border-b border-light-outline pb-gutter-lg flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">02 // FAKTA PRASYARAT</span>
            <h1 class="font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface leading-none">mata kuliah.</h1>
        </div>
        <a href="{{ route('admin.courses.create') }}"
           class="inline-flex items-center justify-center bg-light-primary text-light-on-primary px-gutter-lg py-gutter-sm rounded-none border border-light-outline font-label text-label-sm uppercase tracking-widest hover:bg-vermilion hover:text-on-vermilion transition-colors duration-state-change ease-state-change">
            + TAMBAH MATA KULIAH
        </a>
    </header>

    <div class="w-full border border-light-outline bg-light-surface overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-light-outline bg-light-surface-container-low">
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-light-on-surface w-36">KODE</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-light-on-surface">NAMA MATA KULIAH</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-light-on-surface text-right w-48">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courses as $course)
                    <tr class="{{ !$loop->last ? 'border-b border-light-outline-variant' : '' }}">
                        <td class="px-gutter-md py-gutter-md">
                            <span class="inline-block px-gutter-sm py-gutter-xs border border-light-outline bg-light-surface-container-low font-label text-label-sm uppercase tabular-nums">
                                {{ $course->code }}
                            </span>
                        </td>
                        <td class="px-gutter-md py-gutter-md font-title text-title-md text-light-on-surface">
                            {{ $course->name }}
                        </td>
                        <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-gutter-xs">
                                <a href="{{ route('admin.courses.edit', $course) }}"
                                   class="px-gutter-sm py-gutter-xs bg-light-surface text-light-on-surface border border-light-outline rounded-none font-label text-label-sm uppercase hover:bg-light-surface-container transition-colors">
                                    EDIT
                                </a>
                                <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus mata kuliah ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-gutter-sm py-gutter-xs bg-light-primary text-light-on-primary border border-light-outline rounded-none font-label text-label-sm uppercase hover:bg-vermilion hover:text-on-vermilion transition-colors cursor-pointer">
                                        HAPUS
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-gutter-md py-gutter-xl text-center font-label text-label-sm uppercase text-light-on-surface-variant">
                            BELUM ADA DATA MATA KULIAH.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
