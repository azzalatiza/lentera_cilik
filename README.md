# Lentera Cilik — Sistem Informasi Posyandu & Tumbuh Kembang Balita

Aplikasi berbasis web untuk pencatatan layanan Posyandu, pemantauan grafik Kartu Menuju Sehat (KMS) digital, perhitungan status gizi antropometri standar WHO & Permenkes RI No. 2 Tahun 2020, serta pelaporan bulanan SKDN.

---

## Teknologi yang Digunakan
- **Backend:** PHP 8.2+, Laravel 12 (arsitektur MVC + Service & Form Request)
- **Database:** MySQL / MariaDB (Eloquent ORM & Migrations)
- **Frontend:** Blade Template, Tailwind CSS, Chart.js (visualisasi kurva KMS)

---

## Hak Akses Pengguna (Role)
1. **Administrator (`admin`)**
   - Mengelola master unit Posyandu dan penugasan kader.
   - Mengelola akun kader dan orang tua (aktivasi/nonaktif akun, reset kata sandi).
   - Memantau dashboard eksekutif lintas posyandu, laporan bulanan SKDN, dan log aktivitas (*audit trail*).
2. **Kader Posyandu (`kader`)**
   - Mengelola data balita pada posyandu binaannya.
   - Membuat jadwal kegiatan Posyandu dan mencatat presensi kehadiran balita.
   - Mencatat pemeriksaan antropometri (BB, TB, lingkar kepala, LiLA, vitamin A, obat cacing, PMT, ASI eksklusif) dengan perhitungan Z-score otomatis.
   - Mencatat riwayat imunisasi serta memantau Capaian D/S dan peringatan dini **2T** (berat badan tidak naik 2 kali berturut-turut).
   - Mencetak laporan rekapitulasi bulanan SKDN & stunting serta mengekspor data pemeriksaan ke CSV.
3. **Orang Tua (`orang_tua`)**
   - Melakukan pendaftaran mandiri akun orang tua dan data balita (2 langkah).
   - Memantau dashboard perkembangan anak, status penimbangan bulanan, jadwal Posyandu terdekat, dan rekomendasi imunisasi berikutnya.
   - Melihat Buku KMS Digital (kurva pertumbuhan BB/U dan TB/U standar WHO).

---

## Fitur Utama
- **Kalkulasi Status Gizi Otomatis:** Menghitung Z-score `BB/U`, `TB/U` (stunting), dan `BB/TB` (wasting) melalui `App\Services\AntropometriService`.
- **Buku KMS Digital Interaktif:** Kurva pertumbuhan berat dan tinggi badan balita dibandingkan dengan garis referensi WHO (`+2 SD`, `Median`, `-2 SD`, `-3 SD`).
- **Deteksi Klinis 2T & Capaian D/S:** Memantau partisipasi penimbangan bulanan serta mendeteksi balita yang mengalami status `T` dua kali berturut-turut.
- **Laporan Bulanan SKDN & Ekspor CSV:** Rekap resmi indikator `S`, `K`, `D`, `N`, `T`, dan `B` siap cetak beserta ekspor CSV.
- **Validasi Input & Audit Trail:** Validasi dua lapis (HTML5 + Laravel `FormRequest`) dan pencatatan aktivitas sistem ke tabel `activity_logs`.

---

## Cara Menjalankan Proyek (Lokal)

1. **Clone repositori dan masuk ke folder proyek:**
   ```bash
   git clone <url-repositori-anda>
   cd lentera_cilik
   ```

2. **Install dependensi PHP:**
   ```bash
   composer install
   ```

3. **Salin file konfigurasi environment dan buat app key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Sesuaikan konfigurasi database MySQL di `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=lentera_cilik
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan migrasi dan seeder database:**
   ```bash
   php artisan migrate --seed
   ```

6. **Jalankan server pengembangan:**
   ```bash
   php artisan serve
   ```
   Buka aplikasi di browser pada `http://127.0.0.1:8000`.

---

## Akun Bawaan Seeder
- **Administrator:** `admin@lenteracilik.id` (Password: `Admin123!`)
- **Kader Posyandu:** `rahmawati@lenteracilik.id` / `siti.nurhaliza@lenteracilik.id` (Password: `Kader123!`)
- **Orang Tua:** Dapat mendaftar mandiri melalui halaman `/register`, atau menggunakan akun orang tua hasil seeder (password default seeder: `password123`).
