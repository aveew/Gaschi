@extends('layouts.admin')

@section('title', 'riwayat & validasi. — gaschi. Admin')

@section('content')
<div class="flex flex-col gap-gutter-lg">
    <header class="border-b border-light-outline pb-gutter-lg flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">06 // VERIFIKASI AKURASI PAKAR</span>
            <h1 class="font-display text-headline-lg-mobile sm:text-headline-lg text-light-on-surface leading-none">riwayat &amp; validasi.</h1>
        </div>

        <div class="flex flex-wrap gap-gutter-xs">
            @php
                $filters = [
                    '' => 'SEMUA',
                    'pending' => 'MENUNGGU',
                    'accurate' => 'TERVALIDASI',
                    'inaccurate' => 'REVISI',
                ];
            @endphp
            @foreach ($filters as $key => $label)
                <a href="{{ route('admin.histories.index', $key !== '' ? ['status' => $key] : []) }}"
                   class="px-gutter-md py-gutter-xs border border-light-outline rounded-none font-label text-label-sm uppercase {{ $status === $key ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface text-light-on-surface hover:bg-light-surface-container' }} transition-colors">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </header>

    <div class="flex flex-col gap-gutter-md">
        @forelse ($histories as $history)
            @php
                $validation = $history->expert_validation ?? 'pending';
                $badgeClass = match ($validation) {
                    'accurate' => 'bg-light-primary text-light-on-primary',
                    'inaccurate' => 'bg-vermilion text-on-vermilion',
                    default => 'bg-light-surface text-light-on-surface',
                };
                $badgeLabel = match ($validation) {
                    'accurate' => 'TERVALIDASI (SESUAI)',
                    'inaccurate' => 'REVISI (TIDAK SESUAI)',
                    default => 'MENUNGGU VALIDASI',
                };
            @endphp

            <div class="border border-light-outline bg-light-surface p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex flex-wrap items-start justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
                    <div class="flex flex-col gap-gutter-xs">
                        <div class="flex flex-wrap items-center gap-gutter-xs">
                            <span class="px-gutter-sm py-0.5 bg-light-primary text-light-on-primary font-label text-label-sm tabular-nums">
                                #{{ $history->id }}
                            </span>
                            <span class="px-gutter-sm py-0.5 border border-light-outline font-label text-label-sm uppercase {{ $badgeClass }}">
                                {{ $badgeLabel }}
                            </span>
                            <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">
                                {{ $history->created_at?->format('d M Y, H:i') }}
                            </span>
                        </div>
                        <h2 class="font-title text-title-md text-light-on-surface">
                            {{ $history->user_name }} <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">/ {{ $history->user_nim }}</span>
                        </h2>
                    </div>

                    <a href="{{ route('consultation.result', $history->id) }}"
                       class="px-gutter-md py-gutter-xs border border-light-outline bg-light-surface font-label text-label-sm uppercase hover:bg-light-surface-container transition-colors">
                        LIHAT DETAIL &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                    <div class="p-gutter-md border border-light-outline-variant bg-light-surface-container-low flex flex-col justify-between gap-gutter-xs">
                        <span class="font-label text-label-sm uppercase text-light-on-surface-variant">HASIL SISTEM PAKAR</span>
                        <span class="font-title text-title-md text-light-on-surface">
                            {{ $history->recommendation?->title ?? 'Belum ada aturan terpenuhi' }}
                        </span>
                        @if ($history->final_cf !== null)
                            <span class="font-label text-label-sm uppercase text-light-on-surface tabular-nums">
                                CF SCORE: {{ number_format($history->final_cf * 100, 1) }}%
                                @if (($history->reasoning_trace['mode'] ?? null) === 'partial_match')
                                    (PARTIAL MATCH)
                                @endif
                            </span>
                        @endif
                    </div>

                    <form action="{{ route('admin.histories.validate', $history) }}" method="POST"
                          class="p-gutter-md border border-light-outline-variant bg-light-surface-container-low flex flex-col gap-gutter-sm">
                        @csrf
                        @method('PATCH')

                        <div class="flex flex-col gap-gutter-xs">
                            <label for="notes-{{ $history->id }}" class="font-label text-label-sm uppercase text-light-on-surface-variant">
                                CATATAN PAKAR (OPSIONAL)
                            </label>
                            <input type="text"
                                   id="notes-{{ $history->id }}"
                                   name="expert_notes"
                                   value="{{ $history->expert_notes }}"
                                   placeholder="Catatan evaluasi pakar..."
                                   class="w-full bg-light-surface border border-light-outline px-gutter-sm py-gutter-xs rounded-none font-body text-body-md text-light-on-surface focus:ring-0 focus:outline-none focus:border-vermilion">
                        </div>

                        <div class="flex flex-wrap gap-gutter-xs">
                            <button type="submit"
                                    name="expert_validation"
                                    value="accurate"
                                    class="px-gutter-md py-gutter-xs bg-light-primary text-light-on-primary border border-light-outline rounded-none font-label text-label-sm uppercase hover:bg-vermilion hover:text-on-vermilion transition-colors cursor-pointer">
                                SESUAI
                            </button>
                            <button type="submit"
                                    name="expert_validation"
                                    value="inaccurate"
                                    class="px-gutter-md py-gutter-xs bg-light-surface text-light-on-surface border border-light-outline rounded-none font-label text-label-sm uppercase hover:bg-light-surface-container transition-colors cursor-pointer">
                                TIDAK SESUAI
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <div class="border border-light-outline bg-light-surface p-gutter-xl text-center font-label text-label-sm uppercase text-light-on-surface-variant">
                BELUM ADA RIWAYAT KONSULTASI UNTUK DITAMPILKAN.
            </div>
        @endforelse
    </div>

    <div>
        {{ $histories->links() }}
    </div>
</div>
@endsection
