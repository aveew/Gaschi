@extends('layouts.admin')

@section('title', 'minat bidang. — gaschi. Admin')

@section('content')
<div class="flex flex-col gap-gutter-lg">
    <header class="border-b border-light-outline pb-gutter-lg flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">03 // KATEGORI MINAT</span>
            <h1 class="font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface leading-none">minat bidang.</h1>
        </div>
        <a href="{{ route('admin.interests.create') }}"
           class="inline-flex items-center justify-center bg-light-primary text-light-on-primary px-gutter-lg py-gutter-sm rounded-none border border-light-outline font-label text-label-sm uppercase tracking-widest hover:bg-vermilion hover:text-on-vermilion transition-colors duration-state-change ease-state-change">
            + TAMBAH MINAT
        </a>
    </header>

    <div class="w-full border border-light-outline bg-light-surface overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-light-outline bg-light-surface-container-low">
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-light-on-surface w-56">NAMA MINAT</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-light-on-surface">DESKRIPSI</th>
                    <th class="px-gutter-md py-gutter-sm font-label text-label-sm uppercase text-light-on-surface text-right w-48">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($interests as $interest)
                    <tr class="{{ !$loop->last ? 'border-b border-light-outline-variant' : '' }}">
                        <td class="px-gutter-md py-gutter-md font-title text-title-md text-light-on-surface">
                            {{ $interest->name }}
                        </td>
                        <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant">
                            {{ $interest->description ?: '-' }}
                        </td>
                        <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-gutter-xs">
                                <a href="{{ route('admin.interests.edit', $interest) }}"
                                   class="px-gutter-sm py-gutter-xs bg-light-surface text-light-on-surface border border-light-outline rounded-none font-label text-label-sm uppercase hover:bg-light-surface-container transition-colors">
                                    EDIT
                                </a>
                                <form action="{{ route('admin.interests.destroy', $interest) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus minat ini?');">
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
                            BELUM ADA DATA MINAT.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
