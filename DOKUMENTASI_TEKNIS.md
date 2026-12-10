# Dokumentasi Teknis Sistem Pakar — GASCHI

Dokumen ini disusun sebagai referensi teknis Laporan Tugas Sistem Pakar **GASCHI (Smart Campus Expert Assistant)** untuk penentuan konsentrasi Program Studi Teknik Informatika.

---

## 1. Arsitektur Sistem & Skema Database

GASCHI menggunakan arsitektur **MVC (Model–View–Controller)** dengan lapisan **Service (`InferenceEngineService`)** terpisah untuk memisahkan logika inferensi Forward Chaining dari lapisan HTTP controller.

- **Presentation Layer**: Blade Templates (`resources/views/`) bertema *Neo-Brutalism* dengan Tailwind CSS v4, Mermaid.js untuk Pohon Keputusan, dan DomPDF untuk ekspor dokumen akademik.
- **Application Layer**: `ConsultationController`, `DecisionTreeController`, serta `Admin\*Controller` yang dilindungi middleware `auth` dan `throttle`.
- **Domain / Inference Layer**: `App\Services\InferenceEngineService` yang membaca basis aturan `JSONB`, mengevaluasi premis, menghitung Certainty Factor (CF), dan menghasilkan `reasoning_trace`.
- **Persistence Layer**: PostgreSQL dengan kolom `JSONB` serta indeks `GIN` (`rules_conditions_gin_idx`) pada `rules.conditions`.

### Diagram ERD (Entity-Relationship Diagram)

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string password
        timestamp email_verified_at
    }

    COURSES {
        bigint id PK
        string code UK
        string name
    }

    INTERESTS {
        bigint id PK
        string name
        text description
    }

    RECOMMENDATIONS {
        bigint id PK
        string title
        jsonb thesis_examples
        text description
    }

    RULES {
        bigint id PK
        jsonb conditions
        bigint recommendation_id FK
        float cf_weight
        text description
    }

    CONSULTATION_HISTORIES {
        bigint id PK
        string user_name
        string user_nim
        jsonb facts_input
        bigint recommendation_id FK
        float final_cf
        jsonb reasoning_trace
        string expert_validation
        text expert_notes
    }

    RECOMMENDATIONS ||--o{ RULES : "memiliki banyak"
    RECOMMENDATIONS ||--o{ CONSULTATION_HISTORIES : "direkomendasikan pada"
```

---

## 2. Basis Pengetahuan (Knowledge Base)

Data awal pada `ExpertSystemSeeder` mendefinisikan fakta mata kuliah, minat bidang, dan aturan produksi `IF-THEN`.

### 2.1 Daftar Fakta: Mata Kuliah Prasyarat (`courses`)

| ID | Kode MK | Nama Mata Kuliah |
| :--- | :--- | :--- |
| 1 | `IF101` | Kecerdasan Buatan |
| 2 | `IF102` | Rekayasa Perangkat Lunak |
| 3 | `IF103` | Jaringan Komputer |
| 4 | `IF104` | Struktur Data & Algoritma |

### 2.2 Daftar Fakta: Minat Bidang (`interests`)

| ID | Nama Minat | Deskripsi |
| :--- | :--- | :--- |
| 1 | `Data Science` | Minat pada analisis data, machine learning, penalaran cerdas, dan pemodelan prediktif. |
| 2 | `Web Development` | Minat pada perancangan arsitektur aplikasi web, backend/frontend, dan rekayasa perangkat lunak modern. |
| 3 | `Cyber Security` | Minat pada keamanan jaringan, pengujian penetrasi, kriptografi, dan infrastruktur server. |

### 2.3 Tabel Aturan Produksi (`rules`)

| Kode Rule | Premis / Kondisi (`IF`) | Kesimpulan (`THEN`) | Bobot CF (`cf_weight`) |
| :--- | :--- | :--- | :---: |
| **R1** | `IF101` (Kecerdasan Buatan) $\ge$ `B` **AND** `IF104` (Struktur Data & Algoritma) $\ge$ `B` **AND** Minat `Data Science` | **Konsentrasi AI** | `0.90` |
| **R2** | `IF102` (Rekayasa Perangkat Lunak) $\ge$ `B` **AND** `IF104` (Struktur Data & Algoritma) $\ge$ `C` **AND** Minat `Web Development` | **Konsentrasi Software Engineering** | `0.85` |
| **R3** | `IF103` (Jaringan Komputer) $\ge$ `B` **AND** Minat `Cyber Security` | **Konsentrasi Jaringan** | `0.88` |

---

## 3. Alur Algoritma Forward Chaining & Partial Matching

Logika inferensi diimplementasikan pada `App\Services\InferenceEngineService::analyze(array $userInput)`:

1. **Normalisasi Fakta Input**:
   - Nilai mata kuliah dipetakan ke peringkat numerik: `A = 4`, `B = 3`, `C = 2`, `D = 1`, `E = 0`.
   - Daftar ID minat dinormalisasi menjadi array integer unik.
2. **Evaluasi Aturan (Forward Chaining)**:
   - Seluruh data pada tabel `rules` dimuat bersama relasi `recommendation`.
   - Untuk setiap rule, `evaluateRulePremises()` memeriksa setiap syarat `required_courses` (`userRank >= minRank`) dan `required_interests`.
   - Setiap premis yang terpenuhi dicatat ke `matched_facts`, sedangkan yang belum terpenuhi dicatat ke `missing_facts`.
3. **Perhitungan Certainty Factor (CF)**:
   - Bobot bukti nilai mahasiswa (`evidence_cf`) dihitung dari rata-rata skor nilai mata kuliah syarat (`rank / 4.0`, sehingga nilai `A = 1.0`, `B = 0.75`, `C = 0.50`, `D = 0.25`).
   - Nilai kepastian per rule: $\text{CF}_{\text{rule}} = \text{cf\_weight} \times \text{evidence\_cf}$.
   - Jika lebih dari satu rule terpenuhi 100% untuk `recommendation_id` yang sama, nilai CF digabung dengan rumus:
     $$\text{CF}_{\text{combined}} = \text{CF}_1 + \text{CF}_2 \times (1 - \text{CF}_1)$$
4. **Mekanisme Fallback Partial Matching (`> 50%`)**:
   - Jika **tidak ada** rule yang terpenuhi 100%, sistem menghitung persentase kecocokan tiap rule:
     $$\text{match\_percentage} = \frac{\text{matched\_conditions}}{\text{total\_conditions}} \times 100\%$$
   - Rule dengan `match_percentage > 50%` dimasukkan ke kandidat alternatif dengan CF terdiskon: $\text{CF}_{\text{partial}} = \text{CF}_{\text{rule}} \times \frac{\text{match\_percentage}}{100}$.
   - Sistem memilih kandidat dengan `match_percentage` tertinggi (dan `final_cf` tertinggi sebagai tie-breaker) serta menandai `is_partial_match = true`.
   - Jika tidak ada rule yang mencapai `> 50%`, `analyze()` mengembalikan `null` dan halaman hasil menampilkannya secara elegan tanpa error.
5. **Explanation Facility (`reasoning_trace`)**:
   - Seluruh hasil evaluasi rule (`rule_code`, `status`, `match_percentage`, `matched_facts`, `missing_facts`, `if_then`, dan rincian `rule_cf`) disimpan ke kolom `JSONB` `reasoning_trace` pada `consultation_histories`.

---

## 4. Skenario Demo Presentasi

Sebelum presentasi, jalankan `php artisan gaschi:reset-demo` agar database dan 10 riwayat sampel siap digunakan.

### Skenario 1: Kasus Cocok 100% (*Exact Match*)
1. Buka halaman `/consultation`.
2. Isi Nama & NIM mahasiswa.
3. Pilih nilai `IF101 (Kecerdasan Buatan) = A`, `IF104 (Struktur Data & Algoritma) = A`, dan centang minat **Data Science**.
4. Klik **Proses Analisis Pakar**.
5. **Hasil yang Diharapkan**: Sistem merekomendasikan **Konsentrasi AI** dengan **CF 90.0%**, menampilkan 2 contoh judul skripsi, dan pada bagian **Jejak Penalaran Sistem** rule `R1` berstatus `TERPICU 100%`. Klik **Download Bukti Konsultasi (PDF)** untuk menunjukkan surat rekomendasi PDF.

### Skenario 2: Kasus Partial Match (*Fallback > 50%*)
1. Buka kembali `/consultation`.
2. Isi Nama & NIM mahasiswa.
3. Pilih nilai `IF101 = A` dan `IF104 = A`, namun centang minat **Web Development** (bukan *Data Science*).
4. Klik **Proses Analisis Pakar**.
5. **Hasil yang Diharapkan**: Tidak ada rule yang 100% cocok, namun rule `R1` cocok `2/3` kondisi (`66.7% > 50%`). Sistem menampilkan banner **Partial Match**, merekomendasikan **Konsentrasi AI** sebagai alternatif, dan menunjukkan pada **Jejak Penalaran Sistem** bahwa `[X] Minat Data Science belum dipilih`.

### Skenario 3: Validasi Pakar & Export Knowledge Base di Dashboard Admin
1. Klik **Login Pakar** (`/login`) dan masuk dengan `admin@gaschi.app` / `password123`.
2. Buka menu **Riwayat & Validasi** (`/admin/histories`), lalu klik **Sesuai** atau **Tidak Sesuai** pada salah satu hasil konsultasi (opsional tambahkan catatan pakar).
3. Kembali ke **Dashboard** (`/admin`) untuk melihat kartu **Tingkat Akurasi Sistem** dan progress bar terupdate secara real-time, serta grafik distribusi konsentrasi.
4. Klik **Export Knowledge Base (PDF)** (`/admin/export-kb`) untuk mengunduh dokumentasi lengkap fakta, tabel aturan IF-THEN, dan ringkasan akurasi.
