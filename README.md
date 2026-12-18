<div align="center">

# 🚆 Rail Nusantara
### Aplikasi Pemesanan Tiket Kereta Api

*Cari jadwal, pilih kursi, bayar, dan berangkat — semuanya dari satu aplikasi web.*

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-Template-F9322C?style=for-the-badge)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

</div>

---

## ✨ Tentang Proyek

**Rail Nusantara** adalah aplikasi web pemesanan tiket kereta api yang dibangun dengan **Laravel 12** sebagai proyek praktikum **Pemrograman Web**. Penumpang bisa mencari jadwal perjalanan, memesan kursi, mengunggah bukti pembayaran, dan memantau status pesanan. Di sisi lain, **admin** mengelola data kereta, jadwal, dan memverifikasi pembayaran lewat panel khusus.

## 🎯 Fitur Utama

### 👤 Untuk Penumpang
- 🔐 **Registrasi & Login** dengan validasi password minimal 8 karakter
- 🔎 **Cari jadwal** berdasarkan stasiun asal, tujuan, tanggal, dan jumlah penumpang
- 🎫 **Pesan tiket** (1–10 kursi per pesanan) dengan **kode booking otomatis**
- 💳 **Unggah bukti pembayaran** langsung dari halaman pesanan
- 📋 **Riwayat pesanan** lengkap dengan status *pending*, *confirmed*, atau *cancelled*
- ❌ **Batalkan pesanan** — kursi otomatis dikembalikan ke jadwal

### 🛠️ Untuk Admin
- 🚂 **CRUD Kereta** (kode, nama, kelas Ekonomi / Bisnis / Eksekutif)
- 🗓️ **CRUD Jadwal** (rute, waktu berangkat & tiba, harga, kapasitas kursi)
- ✅ **Konfirmasi atau tolak pesanan** setelah memeriksa bukti pembayaran
- 🔒 Bukti pembayaran disimpan di **storage privat**, hanya admin yang bisa melihatnya

### 🛡️ Keamanan & Keandalan
- **Role-based access control** lewat middleware (`admin` dan `user`)
- **Database transaction + `lockForUpdate()`** mencegah kursi terjual ganda saat banyak yang memesan bersamaan
- Tiket tidak bisa dipesan jika jadwal sudah lewat waktu keberangkatan
- Pengguna hanya bisa mengakses pesanan miliknya sendiri

## 🧰 Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 12, PHP 8.2+ |
| Frontend | Blade Template, CSS kustom, JavaScript |
| Database | SQLite (bisa diganti MySQL lewat `.env`) |
| Autentikasi | Session-based auth + Role Middleware |
| Package manager | Composer |

## 🗂️ Struktur Database

```
users ──< bookings >── schedules >── trains
```

| Tabel | Isi |
|---|---|
| `users` | Akun pengguna dengan kolom `role` (admin / user) |
| `trains` | Kode, nama, dan kelas kereta |
| `schedules` | Rute, jam berangkat & tiba, harga, total & sisa kursi |
| `bookings` | Kode booking, jumlah kursi, total harga, status, bukti bayar |

## 🚀 Cara Menjalankan

### Prasyarat
- PHP **8.2** atau lebih baru
- [Composer](https://getcomposer.org/)
- Ekstensi PHP `sqlite3` / `pdo_sqlite` aktif

### Langkah Instalasi

```bash
# 1. Clone repository
git clone https://github.com/<username-kamu>/pemesanan-tiket-kereta.git
cd pemesanan-tiket-kereta

# 2. Install dependency
composer install

# 3. Salin file environment lalu generate app key
cp .env.example .env
php artisan key:generate

# 4. Buat file database SQLite
touch database/database.sqlite        # Windows (CMD): type nul > database\database.sqlite

# 5. Jalankan migrasi dan isi data contoh
php artisan migrate --seed

# 6. Jalankan server
php artisan serve
```

Buka **http://localhost:8000** di browser. 🎉

> 💡 Seeder otomatis membuat **7 rute kereta** untuk **30 hari ke depan**, jadi aplikasi langsung bisa dicoba.

## 🔑 Akun Demo

| Role | Email | Password |
|---|---|---|
| 🛠️ Admin | `admin@railway.test` | `password` |
| 👤 Penumpang | `alya@railway.test` | `password` |
| 👤 Penumpang | `bima@railway.test` | `password` |

## 🚉 Rute Contoh

| Kereta | Rute |
|---|---|
| Anggrek (KA1 / KA2) | Gambir ⇄ Surabaya Pasarturi |
| Argo Semeru (KA5 / KA6) | Gambir ⇄ Surabaya Gubeng |
| Brawijaya (KA51 / KA52) | Gambir ⇄ Malang |
| Muria (KA18) | Gambir → Semarang Tawang |

*Harga dan jumlah kursi pada data seeder adalah nilai demo.*

## 🧭 Alur Penggunaan

```
Daftar/Login → Cari Jadwal → Pesan Kursi → Unggah Bukti Bayar → Admin Konfirmasi → Tiket Terkonfirmasi ✅
```

## 📁 Struktur Folder

```
├── app/
│   ├── Http/Controllers/      # Auth, Home, Schedule, Booking
│   │   └── Admin/             # Train, Schedule, Booking (admin)
│   ├── Http/Middleware/       # RoleMiddleware
│   └── Models/                # User, Train, Schedule, Booking
├── database/
│   ├── migrations/            # Skema tabel
│   └── seeders/               # Data contoh
├── resources/views/           # Halaman Blade (auth, home, schedules, bookings, admin)
├── routes/web.php             # Definisi rute
└── public/                    # CSS dan gambar
```

## 👨‍💻 Pengembang

**Tyo Dzaky Kamaludin**
Proyek Praktikum Pemrograman Web

---

<div align="center">

⭐ Kalau proyek ini bermanfaat, jangan lupa kasih bintang ya! ⭐

</div>