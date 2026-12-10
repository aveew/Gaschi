<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Bukti Konsultasi Akademik — GASCHI</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #111111;
            line-height: 1.45;
            margin: 24px 28px;
        }
        .header {
            border-bottom: 3px solid #000000;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header-title {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin: 0;
        }
        .header-subtitle {
            font-size: 11px;
            color: #333333;
            margin: 2px 0 0 0;
        }
        .doc-meta {
            margin-top: 6px;
            font-size: 10px;
            color: #444444;
        }
        .section {
            margin-bottom: 16px;
            page-break-inside: avoid;
        }
        .section-title {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            background-color: #f3f4f6;
            border-left: 4px solid #000000;
            padding: 5px 8px;
            margin: 0 0 8px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table.bordered th,
        table.bordered td {
            border: 1px solid #222222;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        table.bordered th {
            background-color: #e5e7eb;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        table.meta-table td {
            padding: 3px 4px;
            vertical-align: top;
        }
        .result-box {
            border: 2px solid #000000;
            background-color: #fffbeb;
            padding: 12px;
        }
        .result-heading {
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0 0 4px 0;
        }
        .badge {
            display: inline-block;
            border: 1px solid #000000;
            background-color: #fef08a;
            padding: 2px 6px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-partial {
            background-color: #fecdd3;
        }
        ul.clean-list {
            margin: 4px 0 0 18px;
            padding: 0;
        }
        ul.clean-list li {
            margin-bottom: 4px;
        }
        .signature-block {
            margin-top: 28px;
            width: 100%;
        }
        .signature-cell {
            width: 50%;
            vertical-align: top;
        }
        .text-right {
            text-align: right;
        }
        .muted {
            color: #555555;
            font-size: 10px;
        }
    </style>
</head>
<body>
    @php
        $trace = $history->reasoning_trace;
        $isPartial = ($trace['mode'] ?? null) === 'partial_match';
        $inputCourses = $history->facts_input['courses'] ?? [];
        $inputInterests = $history->facts_input['interests'] ?? [];
    @endphp

    {{-- Campus Letterhead --}}
    <div class="header">
        <p class="header-title">GASCHI &mdash; Smart Campus Expert Assistant</p>
        <p class="header-subtitle">Surat Bukti Hasil Konsultasi Penentuan Konsentrasi Program Studi Teknik Informatika</p>
        <p class="doc-meta">
            Nomor Dokumen: GASCHI/FC/{{ str_pad((string) $history->id, 5, '0', STR_PAD_LEFT) }}
            &nbsp;|&nbsp;
            Tanggal Cetak: {{ $history->created_at?->format('d F Y, H:i') ?? now()->format('d F Y, H:i') }} WIB
        </p>
    </div>

    {{-- Student Identity --}}
    <div class="section">
        <div class="section-title">1. Identitas Mahasiswa</div>
        <table class="meta-table">
            <tr>
                <td style="width: 150px;"><strong>Nama Lengkap</strong></td>
                <td style="width: 10px;">:</td>
                <td>{{ $history->user_name }}</td>
            </tr>
            <tr>
                <td><strong>Nomor Induk Mahasiswa</strong></td>
                <td>:</td>
                <td>{{ $history->user_nim }}</td>
            </tr>
            <tr>
                <td><strong>ID Riwayat Konsultasi</strong></td>
                <td>:</td>
                <td>#{{ $history->id }}</td>
            </tr>
        </table>
    </div>

    {{-- Input Facts --}}
    <div class="section">
        <div class="section-title">2. Fakta Masukan (Nilai Mata Kuliah &amp; Minat)</div>
        <table class="bordered" style="margin-bottom: 8px;">
            <thead>
                <tr>
                    <th style="width: 90px;">Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th style="width: 80px;">Nilai</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($inputCourses as $courseId => $grade)
                    @php $course = $courses->get((int) $courseId); @endphp
                    <tr>
                        <td>{{ $course?->code ?? "ID-{$courseId}" }}</td>
                        <td>{{ $course?->name ?? "Mata Kuliah #{$courseId}" }}</td>
                        <td><strong>{{ $grade }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="muted">Tidak ada nilai mata kuliah yang diinput.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div>
            <strong>Minat Bidang yang Dipilih:</strong>
            @if (!empty($inputInterests))
                @php
                    $interestNames = collect($inputInterests)
                        ->map(fn ($id) => $interests->get((int) $id)?->name ?? "Minat #{$id}")
                        ->implode(', ');
                @endphp
                {{ $interestNames }}
            @else
                <span class="muted">Tidak ada minat dipilih.</span>
            @endif
        </div>
    </div>

    {{-- Inference Result --}}
    <div class="section">
        <div class="section-title">3. Hasil Inferensi Sistem Pakar</div>
        @if ($history->recommendation)
            <div class="result-box">
                <p class="result-heading">{{ $history->recommendation->title }}</p>
                <p style="margin: 0 0 6px 0;">
                    <span class="badge {{ $isPartial ? 'badge-partial' : '' }}">
                        Tingkat Kepastian (CF): {{ $history->final_cf !== null ? number_format($history->final_cf * 100, 1) . '%' : '-' }}
                    </span>
                    @if ($isPartial)
                        <span class="badge badge-partial" style="margin-left: 4px;">Rekomendasi Alternatif (Partial Match)</span>
                    @endif
                </p>
                <p style="margin: 0;">{{ $history->recommendation->description }}</p>
            </div>
        @else
            <div class="result-box">
                <p class="result-heading">Belum Ada Aturan yang Terpenuhi</p>
                <p style="margin: 0;">Kombinasi nilai mata kuliah dan minat belum memenuhi syarat aturan pakar yang tersedia.</p>
            </div>
        @endif
    </div>

    {{-- Reasoning Trace --}}
    @if (!empty($trace['rules']))
        <div class="section">
            <div class="section-title">4. Jejak Penalaran (Forward Chaining Trace)</div>
            @if (!empty($trace['summary']))
                <p style="margin: 0 0 8px 0;"><strong>Ringkasan:</strong> {{ $trace['summary'] }}</p>
            @endif
            <table class="bordered">
                <thead>
                    <tr>
                        <th style="width: 55px;">Rule</th>
                        <th style="width: 90px;">Status</th>
                        <th>Evaluasi Premis &amp; Kesimpulan</th>
                        <th style="width: 75px;">Skor / CF</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($trace['rules'] as $ruleTrace)
                        <tr>
                            <td><strong>{{ $ruleTrace['rule_code'] ?? '-' }}</strong></td>
                            <td>
                                {{ strtoupper((string) ($ruleTrace['status'] ?? 'unmatched')) }}
                                ({{ $ruleTrace['match_percentage'] ?? 0 }}%)
                            </td>
                            <td>
                                <div><strong>THEN:</strong> {{ $ruleTrace['target_recommendation'] ?? '-' }}</div>
                                @if (!empty($ruleTrace['matched_facts']))
                                    <div class="muted">Terpenuhi: {{ implode('; ', $ruleTrace['matched_facts']) }}</div>
                                @endif
                                @if (!empty($ruleTrace['missing_facts']))
                                    <div class="muted">Belum terpenuhi: {{ implode('; ', $ruleTrace['missing_facts']) }}</div>
                                @endif
                            </td>
                            <td>
                                {{ $ruleTrace['matched_conditions'] ?? 0 }}/{{ $ruleTrace['total_conditions'] ?? 0 }}
                                <br>
                                CF: {{ number_format(($ruleTrace['rule_cf'] ?? 0) * 100, 1) }}%
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{-- Thesis Recommendations --}}
    @if ($history->recommendation && !empty($history->recommendation->thesis_examples))
        <div class="section">
            <div class="section-title">5. Rekomendasi Contoh Judul Skripsi</div>
            <ul class="clean-list">
                @foreach ($history->recommendation->thesis_examples as $example)
                    <li>{{ $example }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formal Signature --}}
    <table class="signature-block">
        <tr>
            <td class="signature-cell">
                <span class="muted">Dokumen ini dihasilkan secara otomatis oleh Sistem Pakar GASCHI.</span>
            </td>
            <td class="signature-cell text-right">
                <div>Mengetahui,</div>
                <div><strong>Koordinator Konsentrasi / Sistem Pakar</strong></div>
                <br><br><br>
                <div>____________________________</div>
                <div class="muted">GASCHI Smart Campus Assistant</div>
            </td>
        </tr>
    </table>
</body>
</html>
