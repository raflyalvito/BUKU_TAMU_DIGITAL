# Sistem Informasi Buku Tamu Digital Terintegrasi Berbasis QR Code
**PCJL Site BGP · PetroChina International Jabung Ltd**

Aplikasi web berbasis Laravel 12 untuk menggantikan dua buku tamu fisik (Main Gate dan Pos Area Operasional) menjadi satu sistem terintegrasi berbasis QR Code.

Dokumen kebutuhan produk dan alur bisnis yang sesuai dengan implementasi saat ini tersedia di [PRD.md](PRD.md).

## Fitur Utama (Sesuai PRD)
- **Publik (Tamu)**: Formulir pendaftaran tamu mandiri (`/`), persetujuan pengolahan data pribadi, pembuatan token QR unik acak (tanpa data pribadi di QR), kartu Visitor Pass dengan unduh PNG & mode cetak.
- **Portal Petugas (`/login` -> `/petugas/*`)**:
  - **Petugas Main Gate**: Beranda tamu hari ini, daftar tamu dengan pencarian & filter, detail tamu & cetak ulang kartu QR, riwayat kunjungan, serta penandaan tamu keluar (*check-out* -> `Selesai`).
  - **Petugas Pos Area Operasional**: Semua fitur daftar & riwayat ditambah **Pemindai QR lewat kamera browser** (`html5-qrcode`) serta input kode manual, pencocokan data tamu tanpa ketik ulang, dan verifikasi **Setujui / Tolak** (penolakan wajib disertai alasan).
- **Portal Admin (`/admin/*`)**: Beranda rekap statistik, laporan kunjungan per periode & ekspor Excel, manajemen akun pengguna (Admin & Petugas terikat pos), serta manajemen data pos.

## Akun Bawaan (Seeder)
| Peran | Pos | Username | Kata Sandi |
| :--- | :--- | :--- | :--- |
| Administrator | - | `admin` | `admin123` |
| Petugas Main Gate | Pos Main Gate | `maingate` | `petugas123` |
| Petugas Area Operasional | Pos Area Operasional | `operasional` | `petugas123` |

## Menjalankan di Server Lokal (XAMPP)

### Opsi A: Langsung Jalan (SQLite - Sudah Siap Pakai)
Database SQLite di `database/database.sqlite` sudah dimigrasi dan diisi data awal. Jalankan:
```bash
php artisan serve
```
Buka `http://127.0.0.1:8000` di browser.

### Opsi B: Menggunakan MySQL XAMPP
1. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Buat database bernama `buku_tamu_digital` melalui phpMyAdmin (`http://localhost/phpmyadmin`).
3. Ubah konfigurasi database di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=buku_tamu_digital
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate --seed
   ```
5. Jalankan aplikasi:
   ```bash
   php artisan serve
   ```

> **Catatan Kamera Browser**: Pemindai kamera di `/petugas/pindai` memerlukan konteks aman (`https://` atau `http://localhost` / `http://127.0.0.1`). Jika diakses dari perangkat lain melalui jaringan lokal, aktifkan HTTPS lokal pada Apache/XAMPP.

## Pengujian Otomatis
```bash
php artisan test
```
