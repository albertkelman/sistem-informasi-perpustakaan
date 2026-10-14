# Sistem Informasi Perpustakaan Sederhana 

UAS Pemrograman Web Framework (SYS61645) — **Kelompok 8**  
Program Studi Sistem Informasi, Universitas Singaperbangsa Karawang 

## Anggota Tim | Nama | NPM | GitHub | | --- | --- | --- | 
| Albert Kelman Sitorus | 2410631250038 | @albertkelman | 
| Nisa Ainul Hakim | 2410631250026 | @nisainlhk | 
| Muhammad Rheza Shahzada Mustahfiz Farhan | 2410631250019 | @rhezashahz | 

## Deskripsi 

Aplikasi web manajemen perpustakaan sederhana dengan fitur:
- Manajemen user (admin & petugas) dengan sistem role
- Manajemen kategori buku
- Manajemen buku (CRUD + detail + kategori)
- Manajemen anggota perpustakaan- Transaksi peminjaman & pengembalian buku
- Dashboard statistik perpustakaan 

## Tech Stack
- **Framework:** Laravel 12
- **Bahasa:** PHP 8.2
- **Database:** MySQL (via XAMPP)
- **Auth:** Laravel Breeze (session-based, Blade stack)
- **CSS:** Tailwind CSS
- **JS:** Alpine.js 

## Setup Lokal 
### Prasyarat

- PHP 8.2+ (via XAMPP)
- Composer
- Node.js 22.x (LTS)
- MySQL (via XAMPP) 
- Git 

### Langkah Install 

1. Clone repo: git clone https://github.com/albertkelman/sistem-informasi-perpustakaan.git cd sisteminformasi-perpustakaan
2. Install dependency: composer install npm install npm run build
3. Copy `.env.example` jadi `.env`, lalu generate key: copy .env.example .env php artisan key:generate
4. Buat database `library_app` di phpMyAdmin (collation `utf8mb4_unicode_ci`), lalu edit `.env`: DB_CONNECTION=mysql DB_DATABASE=library_app DB_USERNAME=root DB_PASSWORD=
5. Jalankan migration: php artisan migrate
6. Nyalakan server: php artisan serve
7. Buka `http://127.0.0.1:8000` di browser. 

## Status Pengembangan 

Proyek sedang dalam tahap pengembangan sebagai bagian dari UAS Pemrograman Web Framework. Checkpoint:

- [x] Pertemuan 9 — Setup Laravel & GitHub
- [ ] Pertemuan 10 — MVC & Database
- [ ] Pertemuan 11 — CRUD
- [ ] Pertemuan 13 — Validation & Relationship
- [ ] Pertemuan 14 — Authentication & Authorization
- [ ] Pertemuan 16 — UAS Final Presentation