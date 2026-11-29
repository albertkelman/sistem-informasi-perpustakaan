# Sistem Informasi Perpustakaan Sederhana

UAS Final Project mata kuliah **Pemrograman Web Framework (SYS61645)**
Program Studi S1 Sistem Informasi, Universitas Singaperbangsa Karawang
Dosen pengampu: Billy Ibrahim Hasbi

**Kelompok 8**

| Nama | NPM | GitHub |
|---|---|---|
| Albert Kelman Sitorus | 2410631250038 | [@albertkelman](https://github.com/albertkelman) |
| Nisa Ainul Hakim | 2410631250026 | [@nisainlhk](https://github.com/nisainlhk) |
| Muhammad Rheza Shahzada Mustahfiz Farhan | 2410631250019 | [@rhezafarhan2006-del](https://github.com/rhezafarhan2006-del) |

Repository: https://github.com/albertkelman/sistem-informasi-perpustakaan

---

## Deskripsi

Aplikasi web untuk membantu pengelolaan perpustakaan sederhana: data kategori, buku, anggota, serta transaksi peminjaman dan pengembalian buku. Aplikasi digunakan oleh dua jenis pengguna, yaitu **Admin** dan **Petugas**, dengan hak akses yang berbeda.

Setiap transaksi peminjaman mencatat petugas yang melayani, anggota yang meminjam, tanggal peminjaman, jatuh tempo (7 hari), dan daftar buku yang dipinjam. Stok buku berkurang otomatis saat dipinjam dan bertambah kembali saat dikembalikan.

---

## Fitur Aplikasi

### Hak akses

| Fitur | Admin | Petugas |
|---|:---:|:---:|
| Login / logout | ✅ | ✅ |
| Dashboard | ✅ | ✅ |
| Kelola pengguna (user) dan role | ✅ | ❌ |
| Lihat kategori | ✅ | ✅ |
| Tambah, edit, hapus kategori | ✅ | ❌ |
| Kelola buku | ✅ | ✅ |
| Kelola anggota | ✅ | ✅ |
| Kelola peminjaman dan pengembalian | ✅ | ✅ |

Pembatasan akses dilakukan di sisi server menggunakan **middleware `role`** dan **Gate**. Petugas yang membuka URL khusus admin secara langsung akan mendapat halaman **403 Akses Ditolak**.

### Modul

**1. Authentication**
- Login dan logout (Laravel Breeze)
- Semua halaman internal hanya bisa diakses setelah login
- Registrasi publik dinonaktifkan, akun hanya dibuat oleh admin

![Authentication](docs/authentication.png)

**2. Dashboard**
- Jumlah judul buku
- Jumlah stok buku
- Jumlah anggota
- Jumlah buku yang sedang dipinjam
- 5 transaksi peminjaman terakhir

![Dashboard](docs/dashboard.png)

**3. Manajemen Pengguna** (khusus admin)
- Daftar, detail, tambah, edit, dan hapus user
- Menentukan role: `admin` atau `petugas`
- Pencarian dan pagination
- Admin tidak bisa menghapus akunnya sendiri atau mengubah role akunnya sendiri
- User yang sudah mencatat transaksi tidak bisa dihapus

![Users](docs/users.png)

**4. Manajemen Kategori**
- Daftar, detail (beserta buku di dalamnya), tambah, edit, dan hapus kategori
- Pencarian dan pagination
- Kategori yang masih dipakai buku tidak bisa dihapus

![Categories](docs/categories.png)

**5. Manajemen Buku**
- Daftar, detail, tambah, edit, dan hapus buku
- Menentukan kategori buku
- Pencarian berdasarkan judul atau penulis, dan pagination
- Buku yang sedang atau pernah dipinjam tidak bisa dihapus, supaya riwayat transaksi tetap utuh

![Books](docs/books.png)

**6. Manajemen Anggota**
- Daftar, detail (beserta riwayat peminjaman), tambah, edit, dan hapus anggota
- Anggota yang punya peminjaman aktif atau riwayat peminjaman tidak bisa dihapus

![Members](docs/members.png)

**7. Peminjaman dan Pengembalian**
- Satu transaksi bisa berisi hingga 3 judul buku sekaligus
- Mencatat petugas, anggota, tanggal peminjaman, jatuh tempo otomatis 7 hari, dan status `borrowed`
- Stok setiap buku berkurang otomatis. Kalau salah satu buku stoknya tidak cukup, seluruh transaksi dibatalkan
- Pengembalian mencatat tanggal pengembalian, mengubah status menjadi `returned`, dan menambah stok kembali
- Transaksi yang sudah dikembalikan tidak bisa diproses ulang, sehingga stok tidak bertambah dua kali
- Penanda "Terlambat X hari" untuk peminjaman yang melewati jatuh tempo
- Transaksi yang masih dipinjam bisa dibatalkan (stok dikembalikan). Transaksi yang sudah dikembalikan tidak bisa dihapus

![Borrowings](docs/borrowings.png)

---

## Teknologi yang Digunakan

| Komponen | Versi / Keterangan |
|---|---|
| PHP | 8.2 |
| Laravel | 12 |
| Database | MySQL / MariaDB (XAMPP) |
| Autentikasi | Laravel Breeze (Blade) |
| Tampilan | Blade, Tailwind CSS, Alpine.js |
| Build tool | Vite |
| Dependency manager | Composer, npm |

---

## Persyaratan Sistem

- PHP 8.2 atau lebih baru
- Composer 2
- Node.js 22 LTS (minimal 20.19, karena Vite 7) beserta npm
- MySQL atau MariaDB (misalnya lewat XAMPP)
- Git

---

## Instalasi dan Konfigurasi

1. Clone repository dan masuk ke foldernya:

   ```bash
   git clone https://github.com/albertkelman/sistem-informasi-perpustakaan.git
   cd sistem-informasi-perpustakaan
   ```

2. Install dependency PHP dan JavaScript, lalu build aset tampilan:

   ```bash
   composer install
   npm install
   npm run build
   ```

   Di Windows PowerShell, kalau `npm` diblokir oleh execution policy, gunakan `npm.cmd install` dan `npm.cmd run build`.

3. Salin file environment dan buat application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Di Windows (CMD/PowerShell) gunakan `copy .env.example .env`.

4. Buat database kosong bernama `library_app` (misalnya lewat phpMyAdmin). Pengaturan di `.env` sudah disiapkan:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=library_app
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` kalau MySQL kamu memakai password.

5. Jalankan migration beserta data awal (akun demo, kategori, buku, dan anggota):

   ```bash
   php artisan migrate --seed
   ```

6. Jalankan server:

   ```bash
   php artisan serve
   ```

7. Buka `http://127.0.0.1:8000` di browser, lalu login memakai akun demo di bawah.

---

## Akun Demo

Akun berikut dibuat otomatis oleh seeder dan **hanya untuk keperluan demonstrasi**.

| Role | Email | Password |
|---|---|---|
| Admin | `admin@lib.test` | `admin123` |
| Petugas | `petugas@lib.test` | `petugas123` |

Seeder juga mengisi 4 kategori, 10 buku, dan 5 anggota contoh.

---

## Struktur Basis Data

| Tabel | Keterangan |
|---|---|
| `users` | Akun admin dan petugas (kolom `role`) |
| `categories` | Kategori buku |
| `books` | Data buku dan stok |
| `members` | Anggota perpustakaan |
| `borrowings` | Transaksi peminjaman (petugas, anggota, tanggal, jatuh tempo, tanggal kembali, status) |
| `borrowing_details` | Buku-buku yang dipinjam dalam satu transaksi beserta jumlahnya |

Relasi:

- `categories` 1 — N `books`
- `users` 1 — N `borrowings` (petugas yang mencatat transaksi)
- `members` 1 — N `borrowings`
- `borrowings` 1 — N `borrowing_details`
- `books` 1 — N `borrowing_details`

ERD (notasi crow's foot):

![ERD](docs/erd.png)

---

## Struktur Project (MVC)

```
app/
├── Http/
│   ├── Controllers/   # UserController, CategoryController, BookController,
│   │                  # MemberController, BorrowingController, DashboardController
│   ├── Middleware/    # RoleMiddleware (pembatasan akses admin/petugas)
│   └── Requests/      # FormRequest untuk validasi setiap form
├── Models/            # User, Category, Book, Member, Borrowing, BorrowingDetail
└── Providers/         # AppServiceProvider (definisi Gate)
database/
├── migrations/        # Struktur tabel
└── seeders/           # Data awal dan akun demo
resources/views/       # Tampilan Blade per modul
routes/
├── web.php            # Route aplikasi dan pembagian hak akses
└── auth.php           # Route login/logout
```

---

## Pengujian

Pengujian fungsional dilakukan secara manual menggunakan test case. Ringkasan skenario utama:

| Fitur | Skenario | Hasil yang Diharapkan |
|---|---|---|
| Login | Email dan password benar | Berhasil masuk ke dashboard |
| Login | Password salah | Login ditolak |
| Otorisasi | Belum login membuka halaman internal | Diarahkan ke login |
| Otorisasi | Petugas membuka `/users` atau `/categories/create` lewat URL | Ditolak (403) |
| Kategori | Nama kategori kosong atau sudah ada | Pesan validasi muncul |
| Buku | Stok negatif | Data ditolak |
| Peminjaman | Stok mencukupi (stok 5, pinjam 2) | Transaksi tersimpan, stok menjadi 3 |
| Peminjaman | Jumlah melebihi stok | Transaksi ditolak, stok tidak berubah |
| Peminjaman | Anggota tidak dipilih atau jumlah 0 | Transaksi ditolak |
| Pengembalian | Mengembalikan transaksi `borrowed` | Status `returned`, tanggal kembali terisi, stok bertambah |
| Pengembalian | Memproses ulang transaksi `returned` | Ditolak, stok tidak bertambah lagi |
| Hapus data | Hapus buku/anggota yang punya riwayat peminjaman | Ditolak dengan pesan |

---

## Status Pengembangan

- [x] Pertemuan 9 — Setup Laravel dan GitHub
- [x] Pertemuan 10 — MVC dan Database
- [x] Pertemuan 11 — CRUD
- [x] Pertemuan 13 — Validation dan Relationship
- [x] Pertemuan 14 — Authentication dan Authorization
- [x] Pertemuan 15 — Finalisasi, Pengujian, dan Dokumentasi
- [ ] Pertemuan 16 — Presentasi UAS
