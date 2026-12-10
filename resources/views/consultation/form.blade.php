@extends('layouts.app')

@section('title', 'konsultasi. — gaschi. Smart Campus Expert System')

@section('content')
{{-- Main Layout: 2-Column Asymmetric Grid (30% / 70%) --}}
<div class="flex-1 grid grid-cols-1 lg:grid-cols-10">

    {{-- Left Column (30%): Title, Vertical Index 002, Step Indicator, Forward Chaining Micro-copy --}}
    <aside class="lg:col-span-3 border-b lg:border-b-0 lg:border-r border-light-outline px-gutter-md sm:px-gutter-xl py-gutter-xl flex flex-col justify-between gap-gutter-xl">
        <div class="flex flex-col gap-gutter-lg">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">FORMULIR // INFERENSI</span>

            <h1 class="font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface select-none w-fit">konsultasi.</h1>

            <div class="pt-gutter-sm hidden lg:block">
                <span class="font-display text-display-lg text-light-on-surface tabular-nums leading-none"
                      style="writing-mode: vertical-rl; transform: rotate(180deg);">002</span>
            </div>
        </div>

        {{-- Minimalist Vertical Step Indicator with Hairline Connectors --}}
        <nav aria-label="Tahapan konsultasi" class="hidden sm:flex flex-col">
            <div class="flex items-center gap-gutter-sm">
                <span class="w-2 h-2 bg-vermilion inline-block" aria-hidden="true"></span>
                <span class="font-label text-label-sm uppercase text-light-on-surface">01 / IDENTITAS</span>
            </div>
            <div class="w-px h-5 bg-light-outline ml-[3.5px]" aria-hidden="true"></div>
            <div class="flex items-center gap-gutter-sm">
                <span class="w-2 h-2 border border-light-outline bg-light-surface inline-block" aria-hidden="true"></span>
                <span class="font-label text-label-sm uppercase text-light-on-surface">02 / NILAI PRASYARAT</span>
            </div>
            <div class="w-px h-5 bg-light-outline ml-[3.5px]" aria-hidden="true"></div>
            <div class="flex items-center gap-gutter-sm">
                <span class="w-2 h-2 border border-light-outline bg-light-surface inline-block" aria-hidden="true"></span>
                <span class="font-label text-label-sm uppercase text-light-on-surface">03 / MINAT KEAHLIAN</span>
            </div>
        </nav>

        {{-- Micro-copy explaining Forward Chaining --}}
        <div class="border-t border-light-outline pt-gutter-md">
            <p class="font-label text-label-sm uppercase text-light-on-surface-variant mb-gutter-xs">MESIN INFERENSI</p>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                Forward Chaining mengevaluasi nilai mata kuliah prasyarat dan minat keahlian Anda terhadap basis aturan pakar untuk menentukan konsentrasi serta topik skripsi terbaik.
            </p>
        </div>
    </aside>

    {{-- Right Column (70%): Structured Technical Form --}}
    <section class="lg:col-span-7 px-gutter-md sm:px-gutter-xl py-gutter-xl flex flex-col justify-between gap-gutter-lg">
        @if ($errors->any())
            <div class="border border-light-outline bg-vermilion text-on-vermilion p-gutter-md">
                <p class="font-label text-label-sm uppercase font-bold mb-1">PERIKSA KEMBALI INPUT ANDA:</p>
                <ul class="list-disc list-inside font-body text-body-md space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="consultation-form" action="{{ route('consultation.process') }}" method="POST" class="flex-1 flex flex-col justify-between gap-gutter-lg">
            @csrf

            {{-- Section 01: Identitas Mahasiswa --}}
            <div class="border-b border-light-outline pb-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between">
                    <span class="font-label text-label-sm uppercase text-light-on-surface">01 / IDENTITAS MAHASISWA</span>
                    <span class="font-label text-label-sm uppercase text-light-on-surface-variant">WAJIB DIISI</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-lg sm:gap-gutter-xl pt-gutter-xs">
                    <div class="flex flex-col gap-gutter-xs">
                        <label for="user_name" class="font-label text-label-sm uppercase text-light-on-surface-variant">NAMA LENGKAP</label>
                        <input id="user_name"
                               name="user_name"
                               type="text"
                               value="{{ old('user_name') }}"
                               placeholder="MASUKKAN NAMA LENGKAP"
                               required
                               class="w-full bg-transparent border-0 border-b border-light-outline px-0 py-gutter-sm rounded-none font-title text-title-md text-light-on-surface placeholder:text-light-on-surface-variant focus:ring-0 focus:outline-none focus:border-vermilion">
                        @error('user_name')
                            <span class="font-label text-label-sm text-vermilion">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-gutter-xs">
                        <label for="user_nim" class="font-label text-label-sm uppercase text-light-on-surface-variant">NIM MAHASISWA</label>
                        <input id="user_nim"
                               name="user_nim"
                               type="text"
                               value="{{ old('user_nim') }}"
                               placeholder="CONTOH: 202310370311001"
                               required
                               class="w-full bg-transparent border-0 border-b border-light-outline px-0 py-gutter-sm rounded-none font-label text-label-md text-light-on-surface tabular-nums placeholder:text-light-on-surface-variant focus:ring-0 focus:outline-none focus:border-vermilion">
                        @error('user_nim')
                            <span class="font-label text-label-sm text-vermilion">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Section 02: Nilai Mata Kuliah Prasyarat --}}
            <div class="border-b border-light-outline pb-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between">
                    <span class="font-label text-label-sm uppercase text-light-on-surface">02 / NILAI MATA KULIAH PRASYARAT</span>
                    <span class="font-label text-label-sm uppercase text-light-on-surface-variant">SKALA HURUF (A–D)</span>
                </div>

                @error('courses')
                    <span class="font-label text-label-sm text-vermilion">{{ $message }}</span>
                @enderror

                <div class="flex flex-col">
                    @foreach ($courses as $course)
                        @php $selectedGrade = old("courses.{$course->id}"); @endphp
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm py-gutter-sm {{ !$loop->last ? 'border-b border-light-outline-variant' : '' }}">
                            <div class="flex items-center gap-gutter-md">
                                <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums shrink-0">{{ $course->code }}</span>
                                <span class="font-title text-title-md text-light-on-surface">{{ $course->name }}</span>
                            </div>

                            <div class="inline-flex border border-light-outline self-start sm:self-auto" role="group" aria-label="Nilai {{ $course->name }}">
                                @foreach (['A', 'B', 'C', 'D'] as $grade)
                                    <label class="cursor-pointer {{ !$loop->last ? 'border-r border-light-outline' : '' }}">
                                        <input type="radio"
                                               name="courses[{{ $course->id }}]"
                                               value="{{ $grade }}"
                                               @checked($selectedGrade === $grade)
                                               class="sr-only peer">
                                        <span class="inline-flex items-center justify-center w-10 h-9 font-label text-label-md bg-light-surface text-light-on-surface hover:bg-light-surface-container peer-checked:bg-light-primary peer-checked:text-light-on-primary transition-colors duration-state-change ease-state-change">
                                            {{ $grade }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Section 03: Kategori Minat --}}
            <div class="border-b border-light-outline pb-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between">
                    <span class="font-label text-label-sm uppercase text-light-on-surface">03 / KATEGORI MINAT</span>
                    <span class="font-label text-label-sm uppercase text-light-on-surface-variant">PILIH MINAT KEAHLIAN</span>
                </div>

                @error('interests')
                    <span class="font-label text-label-sm text-vermilion">{{ $message }}</span>
                @enderror

                <div class="flex flex-wrap gap-gutter-sm pt-gutter-xs" role="group" aria-label="Kategori Minat Keahlian">
                    @foreach ($interests as $interest)
                        <label class="cursor-pointer">
                            <input type="checkbox"
                                   name="interests[]"
                                   value="{{ $interest->id }}"
                                   @checked(in_array($interest->id, old('interests', [])))
                                   class="sr-only peer">
                            <span class="inline-block px-gutter-lg py-gutter-sm border border-light-outline rounded-none font-label text-label-md uppercase bg-light-surface text-light-on-surface hover:bg-light-surface-container peer-checked:bg-vermilion peer-checked:text-on-vermilion transition-colors duration-state-change ease-state-change">
                                {{ $interest->name }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Bottom Action CTA --}}
            <div class="flex items-stretch w-full pt-gutter-xs">
                <button type="submit"
                        class="flex-1 flex items-center justify-between bg-light-primary text-light-on-primary px-gutter-lg sm:px-gutter-xl py-gutter-md rounded-none border border-light-outline font-label text-label-md uppercase tracking-widest transition-colors duration-state-change ease-state-change hover:bg-light-on-surface-variant cursor-pointer">
                    <span>PROSES ANALISIS FORWARD CHAINING &rarr;</span>
                </button>
                <div class="w-10 sm:w-14 bg-vermilion border-y border-r border-light-outline shrink-0" aria-hidden="true"></div>
            </div>

        </form>
    </section>

</div>
@endsection
