# Laravel

Project Laravel 12: struk belanja, kamar hotel, ganjil genap, dan dasar PHP.
Hasil struk dan pemesanan kamar bisa disimpan ke halaman **Riwayat** (SQLite).

Butuh **PHP 8.2+** dan **Composer**. Tidak perlu MySQL atau npm.

## Instalasi

```bash
composer install
composer setup        # salin .env, buat APP_KEY, buat database SQLite, migrate
php artisan serve
```

Buka http://localhost:8000

Cek semuanya jalan: `php artisan test`

## Fitur

- **Struk belanja** (`/`): sampai 6 barang, diskon 10% jika subtotal lebih dari Rp100.000, lalu PPN 11% dari harga setelah diskon.
- **Kamar hotel** (`/hotel`): isi uang dan jumlah malam, lihat kamar yang terjangkau dan kekurangan untuk kamar lain. Kamar bisa dipesan dan disimpan.
- **Ganjil genap** (`/numbers`): cek satu angka (negatif boleh), pisahkan rentang jadi ganjil dan genap beserta jumlahnya, cek plat nomor terhadap tanggal.
- **Dasar** (`/practice`): operator perbandingan, `a = a + step`, bilangan genap dengan `while`.
- **Riwayat** (`/history`): 50 hasil terakhir yang disimpan.

Uang selalu bilangan bulat rupiah, jadi tidak ada masalah pembulatan desimal.

## Struktur

```
core/                       logika bersama (PHP murni, namespace Core\)
  Settings.php              PPN, diskon, daftar kamar: ubah angka di sini
  ReceiptCalculator.php  HotelCalculator.php  NumberTools.php  Practice.php
  Forms.php                 mengubah input request jadi data untuk view
  Messages.php              semua teks error berbahasa Indonesia
app/Models/Record.php       satu-satunya model (struk atau pemesanan)
app/Http/Controllers/       Receipt, Hotel, Numbers, Practice, History
database/migrations/        tabel records
resources/views/            layout + 5 halaman Blade
routes/web.php              semua route
tests/Feature/PagesTest.php tes semua halaman
```

## Upload ke GitHub

```bash
git init
git branch -M main
git add .
git status        # pastikan tidak ada .env dan vendor/
git commit -m "Initial commit"
git remote add origin https://github.com/USERNAME/laravel.git
git push -u origin main
```
