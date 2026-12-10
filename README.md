# GASCHI — Smart Campus Expert Assistant

**GASCHI** adalah aplikasi Sistem Pakar berbasis web untuk membantu mahasiswa Teknik Informatika menentukan **konsentrasi tugas akhir/skripsi** berdasarkan nilai mata kuliah prasyarat dan minat bidang, menggunakan metode **Forward Chaining**, **Certainty Factor (CF)**, **Partial Matching (> 50%)**, serta **Explanation Facility** (*Jejak Penalaran*).

---

## Fitur Utama

- **Konsultasi Sistem Pakar (`/consultation`)**: Form wizard Neo-Brutalism untuk input identitas (Nama, NIM), nilai mata kuliah (`A/B/C/D`), dan minat bidang.
- **Mesin Inferensi Forward Chaining + CF (`InferenceEngineService`)**: Evaluasi aturan berbasis `JSONB`, penggabungan CF untuk multi-rule, fallback *Partial Matching* (`> 50%`), dan *Explanation Facility* (`reasoning_trace`).
- **Pohon Keputusan (`/decision-tree`)**: Visualisasi alur `Fakta -> Rule -> Konsentrasi` secara dinamis menggunakan Mermaid.js dan kartu aturan.
- **Export PDF Bukti Konsultasi (`/consultation/{id}/export-pdf`)**: Cetak surat rekomendasi akademik resmi menggunakan `barryvdh/laravel-dompdf`.
- **Panel Admin / Pakar (`/admin`)**:
  - Autentikasi login/logout (`admin@gaschi.app` / `password123`).
  - Dashboard statistik konsultasi, distribusi konsentrasi, dan **Tingkat Akurasi Sistem**.
  - CRUD penuh untuk **Mata Kuliah**, **Minat**, **Rekomendasi & Contoh Judul Skripsi**, dan **Aturan Pakar (Rules)** dengan form builder visual tanpa mengetik JSON manual.
  - Verifikasi Akurasi Pakar (`/admin/histories`) dan **Export Dokumentasi Knowledge Base (PDF)** (`/admin/export-kb`).

---

## Tech Stack

- **Backend**: Laravel Framework (`^13.17`, kompatibel standar Laravel 11+), PHP (`8.2+` / `8.3+`)
- **Database**: PostgreSQL (kolom `JSONB` + **GIN Index** pada `rules.conditions`)
- **Frontend**: Blade Templates, Tailwind CSS v4 (tema *Neo-Brutalism*), Vite, Mermaid.js (CDN)
- **PDF Generator**: `barryvdh/laravel-dompdf` (`^3.1`)
- **Testing**: PHPUnit (`^12.5`) dengan SQLite `:memory:`

---

## Panduan Instalasi Lokal

1. **Clone & masuk ke direktori proyek**
   ```bash
   cd Gaschi
   ```

2. **Install dependensi PHP & Node.js**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment (`.env`)**
   Salin `.env.example` menjadi `.env`, generate application key, dan sesuaikan kredensial PostgreSQL (`gaschi_db`):
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Pastikan bagian database di `.env` sesuai dengan PostgreSQL lokal Anda:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=gaschi_db
   DB_USERNAME=postgres
   DB_PASSWORD=password_postgres_anda
   ```

4. **Jalankan Migrasi & Seeder Demo**
   Gunakan perintah kustom berikut untuk mereset database, mengisi akun admin, data master Knowledge Base, dan 10 riwayat konsultasi demo:
   ```bash
   php artisan gaschi:reset-demo
   ```
   > **Akun Admin Default:** `admin@gaschi.app` / `password123`

5. **Build Aset Tailwind CSS & Jalankan Server**
   ```bash
   npm run build
   php artisan serve
   ```
   Akses aplikasi di `http://127.0.0.1:8000`.

---

## Menjalankan Pengujian (Testing)

Seluruh unit test dan feature test dijalankan menggunakan PHPUnit dengan database in-memory SQLite (`phpunit.xml`):

```bash
php artisan test
```

Untuk menjalankan pengujian akurasi mesin inferensi secara spesifik:

```bash
php artisan test --filter=InferenceEngineTest
```
