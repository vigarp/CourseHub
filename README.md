# CourseHub — Platform Belajar Online

**Live Demo (Wasmer Edge):** https://belajar-laravel-vigarp.wasmer.app/

Aplikasi web **CourseHub** adalah platform belajar online berbasis Laravel yang memiliki halaman katalog publik serta panel admin untuk pengelolaan konten kursus, artikel, galeri, dan profil perusahaan.

---

## Identitas Mahasiswa

| Keterangan | Detail |
| :--- | :--- |
| **Nama Lengkap** | Vigar Rivai Putra |
| **NIM** | 251011700088 |
| **Kode Kelas** | 03SIFE003 |
| **Program Studi** | Sistem Informasi S-1, Fakultas Ilmu Komputer, Universitas Pamulang |
| **Dosen Pengampu** | Afif Efendi, M.Kom. |
| **Tema Penugasan** | Platform Belajar Online (Digit Terakhir NIM: 8) |
| **Judul Project** | CourseHub - Platform Belajar Online |

---

## Tech Stack

- **Backend:** Laravel 13, PHP 8.3+ (Sail menggunakan PHP 8.5)
- **Database:** MySQL 8
- **Frontend:** Laravel Blade, Bootstrap 5 (aset lokal di `public/bootstrap/`), Bootstrap Icons, DataTables 2
- **Laporan PDF:** `barryvdh/laravel-dompdf`
- **Dev & Testing:** Laravel Sail (Docker), PHPUnit 12, Laravel Pint

---

## Fitur Project

### 1. Menu & Halaman Publik
- **Beranda & Katalog Kursus (`/`):** Menampilkan daftar kursus dengan filter kategori dinamis (`?category=...`), harga terformat Rupiah / Gratis, dan navigasi cepat.
- **Detail Kursus (`/courses/{slug}`):** Menampilkan informasi lengkap kursus, durasi, instruktur, biaya investasi, modal pendaftaran, serta rekomendasi kursus terkait.
- **Artikel (`/artikel` & `/artikel/{slug}`):** Menampilkan daftar dan detail artikel yang berstatus `Terbit`.
- **Galeri (`/galeri`):** Menampilkan dokumentasi foto kegiatan/kelas.
- **Tentang (`/tentang`):** Menampilkan profil perusahaan (tentang, visi, misi, dan kontak).

### 2. Menu & Dashboard Admin (`/admin`)
- **Dashboard (`/admin`):** Ringkasan total kursus, artikel, galeri, serta daftar 5 kursus terbaru.
- **Kursus / Layanan (`/admin/courses`):** CRUD kursus, pemilihan kategori melalui dropdown, upload gambar, dan **Cetak Laporan PDF** (`/admin/courses/pdf`, A4 landscape).
- **Artikel (`/admin/articles`):** CRUD artikel dengan status `Terbit` / `Draft` dan upload gambar opsional.
- **Galeri (`/admin/galleries`):** CRUD foto galeri dengan judul, deskripsi, dan upload gambar.
- **Profil Perusahaan (`/admin/profile`):** Pengelolaan data profil perusahaan (satu record utama).

### 3. Autentikasi & Keamanan
- **Login Admin Manual berbasis Session** (`/admin/login`, `/admin/logout`) menggunakan `Auth::attempt()` dengan regenerasi session & CSRF token.
- **Proteksi Route:** Seluruh route `/admin/*` dilindungi middleware `auth`; pengunjung belum login otomatis diarahkan ke halaman login admin.
- **Password Hashing:** Password akun admin disimpan dalam bentuk hash (`password => 'hashed'`).

### 4. Validasi Form & Upload Gambar
- Validasi server-side pada setiap form CRUD (field wajib, batas panjang karakter, harga numerik minimal `0`, validasi kategori dropdown via `Rule::in`, status artikel `Terbit`/`Draft`, dan format email).
- Upload gambar terpusat melalui trait `HandlesImageUpload` ke `public/assets/images/` dengan validasi format `png, jpg, jpeg, webp` (maks. 2 MB) dan penghapusan otomatis file lama hasil upload saat edit/hapus data.

---

## Struktur Database

Skema database (`db_course_hub`) terdiri dari 5 tabel utama yang berdiri independen sesuai domain masing-masing (ditambah tabel bawaan Laravel seperti `migrations`, `sessions`, dan `cache`):

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email UK
        string password
        timestamps created_at_updated_at
    }

    courses {
        bigint id PK
        string title
        string slug UK
        string instructor
        string duration
        string image
        decimal price
        string category
        text description
        timestamps created_at_updated_at
    }

    articles {
        bigint id PK
        string title
        string slug UK
        string author
        text content
        string image
        string status
        timestamps created_at_updated_at
    }

    galleries {
        bigint id PK
        string title
        text description
        string image
        timestamps created_at_updated_at
    }

    company_profiles {
        bigint id PK
        string name
        string tagline
        text about
        text vision
        text mission
        string address
        string phone
        string email
        string image
        timestamps created_at_updated_at
    }
```

---

## Panduan Instalasi

### Opsi 1: Native (PHP, Composer & MySQL Lokal / Laragon / XAMPP)

1. **Clone repository & masuk ke folder project:**
   ```bash
   git clone <URL_REPOSITORY>
   cd CourseHub
   ```
2. **Salin file `.env` dan install dependensi:**
   ```bash
   cp .env.example .env
   composer install
   php artisan key:generate
   ```
3. **Buat database MySQL** (misalnya `db_course_hub`) lalu sesuaikan konfigurasi di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_course_hub
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Siapkan tabel & data awal** (pilih salah satu):
   - Via migrasi & seeder:
     ```bash
     php artisan migrate --seed
     ```
   - Atau import langsung file SQL [`database/db_course_hub.sql`](database/db_course_hub.sql) ke database MySQL Anda.
5. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di `http://127.0.0.1:8000`.

---

### Opsi 2: Menggunakan Laravel Sail (Docker)

1. **Salin `.env` dan sesuaikan konfigurasi database serta port di `.env`** (misalnya `APP_PORT=8001`).
2. **Jalankan container Sail:**
   ```bash
   ./vendor/bin/sail up -d
   ```
3. **Generate key, jalankan migrasi, dan seeder:**
   ```bash
   ./vendor/bin/sail artisan key:generate
   ./vendor/bin/sail artisan migrate --seed
   ```
4. **Akses aplikasi** melalui `http://127.0.0.1:<APP_PORT>` (default port `80`).

---

## Akun Admin Default (Hasil Seeder)

- **URL Login:** `/admin/login`
- **Email:** `admin@example.com`
- **Password:** `password`

---

## Pengujian

Jalankan test suite dengan PHPUnit:

```bash
# Native
php artisan test

# Laravel Sail
./vendor/bin/sail artisan test
```
