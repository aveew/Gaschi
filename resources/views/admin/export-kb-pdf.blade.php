<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Dokumentasi Basis Pengetahuan — GASCHI</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 10.5px;
            color: #111111;
            line-height: 1.4;
            margin: 22px 26px;
        }
        .header {
            border-bottom: 3px solid #000000;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header-title {
            font-size: 17px;
            font-weight: bold;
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
            font-size: 9.5px;
            color: #444444;
        }
        .section {
            margin-bottom: 16px;
        }
        .section-title {
            font-size: 11.5px;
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
            padding: 5px 7px;
            text-align: left;
            vertical-align: top;
        }
        table.bordered th {
            background-color: #e5e7eb;
            font-weight: bold;
            font-size: 9.5px;
            text-transform: uppercase;
        }
        .summary-box {
            border: 2px solid #000000;
            background-color: #fffbeb;
            padding: 10px;
        }
        .muted {
            color: #555555;
            font-size: 9.5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="header-title">GASCHI &mdash; Dokumentasi Basis Pengetahuan (Knowledge Base)</p>
        <p class="header-subtitle">Laporan Teknis Fakta, Aturan Forward Chaining (IF-THEN), dan Akurasi Sistem Pakar</p>
        <p class="doc-meta">
            Dicetak oleh: {{ auth()->user()->email ?? 'Admin Pakar' }}
            &nbsp;|&nbsp;
            Tanggal Cetak: {{ now()->format('d F Y, H:i') }} WIB
        </p>
    </div>

    {{-- 1. Accuracy Summary --}}
    <div class="section">
        <div class="section-title">1. Ringkasan Akurasi &amp; Statistik Verifikasi Pakar</div>
        <div class="summary-box">
            <table class="bordered">
                <thead>
                    <tr>
                        <th>Total Konsultasi</th>
                        <th>Accurate (Sesuai)</th>
                        <th>Inaccurate (Tidak Sesuai)</th>
                        <th>Total Divalidasi</th>
                        <th>Pending</th>
                        <th>Tingkat Akurasi Sistem</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>{{ $totalConsultations }}</strong></td>
                        <td><strong>{{ $accurateCount }}</strong></td>
                        <td><strong>{{ $inaccurateCount }}</strong></td>
                        <td><strong>{{ $validatedCount }}</strong></td>
                        <td>{{ $pendingCount }}</td>
                        <td><strong>{{ $accuracyRate !== null ? $accuracyRate . '%' : 'Belum ada data' }}</strong></td>
                    </tr>
                </tbody>
            </table>
            <p class="muted" style="margin: 6px 0 0 0;">
                Rumus Akurasi: (Jumlah Accurate / Total Data yang Sudah Divalidasi) &times; 100%.
            </p>
        </div>
    </div>

    {{-- 2. Facts: Courses & Interests --}}
    <div class="section">
        <div class="section-title">2. Daftar Fakta: Mata Kuliah Prasyarat ({{ $courses->count() }})</div>
        <table class="bordered">
            <thead>
                <tr>
                    <th style="width: 45px;">ID</th>
                    <th style="width: 90px;">Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td><strong>{{ $course->code }}</strong></td>
                        <td>{{ $course->name }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="muted">Belum ada data mata kuliah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-title">3. Daftar Fakta: Minat Bidang ({{ $interests->count() }})</div>
        <table class="bordered">
            <thead>
                <tr>
                    <th style="width: 45px;">ID</th>
                    <th style="width: 170px;">Nama Minat</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($interests as $interest)
                    <tr>
                        <td>{{ $interest->id }}</td>
                        <td><strong>{{ $interest->name }}</strong></td>
                        <td>{{ $interest->description ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="muted">Belum ada data minat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- 4. Rules Table --}}
    <div class="section">
        <div class="section-title">4. Tabel Aturan Forward Chaining (IF-THEN) &amp; Bobot CF ({{ $rules->count() }})</div>
        <table class="bordered">
            <thead>
                <tr>
                    <th style="width: 50px;">Rule</th>
                    <th>Premis / Kondisi (IF)</th>
                    <th style="width: 150px;">Kesimpulan (THEN)</th>
                    <th style="width: 65px;">Bobot CF</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rules as $rule)
                    @php
                        $reqCourses = $rule->conditions['required_courses'] ?? [];
                        $reqInterests = $rule->conditions['required_interests'] ?? [];
                    @endphp
                    <tr>
                        <td><strong>R{{ $rule->id }}</strong></td>
                        <td>
                            @foreach ($reqCourses as $req)
                                @php $c = $courseMap->get((int) ($req['course_id'] ?? 0)); @endphp
                                <div>&bull; MK {{ $c ? "{$c->code} ({$c->name})" : "#{$req['course_id']}" }} &ge; <strong>{{ $req['min_grade'] ?? 'D' }}</strong></div>
                            @endforeach
                            @foreach ($reqInterests as $iid)
                                @php $i = $interestMap->get((int) $iid); @endphp
                                <div>&bull; Minat: <strong>{{ $i?->name ?? "#{$iid}" }}</strong></div>
                            @endforeach
                            @if ($rule->description)
                                <div class="muted" style="margin-top: 3px;">{{ $rule->description }}</div>
                            @endif
                        </td>
                        <td><strong>{{ $rule->recommendation?->title ?? '-' }}</strong></td>
                        <td><strong>{{ number_format((float) $rule->cf_weight, 2) }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="muted">Belum ada aturan pakar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
