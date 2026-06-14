# ERP Duplikat Kunci — Laravel 12 Starter

Starter ERP sederhana untuk usaha duplikat kunci dengan stack:

- Laravel 12+
- Blade + Tailwind CSS + Alpine.js
- MySQL
- Auth custom Blade session auth (mudah diganti ke Breeze jika diinginkan)
- Export / Import Excel: `maatwebsite/excel`
- Export PDF: `barryvdh/laravel-dompdf`
- Import PDF sederhana / arsip PDF: `smalot/pdfparser`
- Dashboard chart: Chart.js

## Fitur Utama

- Dashboard ringkas dengan KPI, stok menipis, transaksi terbaru, chart penjualan & pembelian
- CRUD master data item, kategori, sub kategori, supplier
- Inventory masuk / keluar / adjustment manual + histori stok
- Penjualan + detail item + cetak nota
- Pembelian + detail item + lampiran PDF
- Laporan stok, penjualan, pembelian, item, supplier
- Export Excel dengan format kolom persis sesuai permintaan
- Export PDF laporan
- Import Excel dengan preview sebelum simpan
- Upload PDF untuk arsip + ekstraksi teks dasar bila memungkinkan
- Login, logout, user management, role Admin / Staff

## Catatan Penting

Repositori ini adalah **source project Laravel tanpa folder `vendor` dan `node_modules`**, seperti praktik umum proyek Laravel. Setelah diunduh, jalankan `composer install` dan `npm install`.

## Instalasi Cepat

1. Salin project dan masuk ke folder:
   ```bash
   cd keydup-erp-laravel
   ```
2. Install dependency backend:
   ```bash
   composer install
   ```
3. Copy environment:
   ```bash
   cp .env.example .env
   ```
4. Atur database MySQL di `.env`
5. Generate key:
   ```bash
   php artisan key:generate
   ```
6. Jalankan migrasi + seeder:
   ```bash
   php artisan migrate --seed
   ```
7. Install frontend:
   ```bash
   npm install
   npm run build
   ```
8. Link storage:
   ```bash
   php artisan storage:link
   ```
9. Jalankan server:
   ```bash
   php artisan serve
   ```

## User Login Dummy

- Admin  
  Email: `admin@keydup.test`  
  Password: `password`

- Staff  
  Email: `staff@keydup.test`  
  Password: `password`

## Package yang Dipakai

Tambahkan package berikut:

```bash
composer require maatwebsite/excel
composer require barryvdh/laravel-dompdf
composer require smalot/pdfparser
```

## Struktur Folder Ringkas

```text
app/
  Exports/
  Http/
    Controllers/
    Middleware/
    Requests/
  Imports/
  Models/
  Services/
database/
  factories/
  migrations/
  seeders/
resources/
  views/
routes/
docs/examples/
```

## Catatan Auth

Project ini memakai auth Blade custom agar tetap ringan dan sesuai permintaan Blade + Tailwind + Alpine. Bila ingin Laravel Breeze, Anda bisa mengganti auth layer setelah membuat project baru. Laravel 12 memperkenalkan starter kit baru dan Breeze tidak lagi menerima update tambahan, jadi pendekatan custom Blade di proyek ini lebih aman untuk jangka panjang.

## Fitur Import

### Excel
- Upload file Excel
- Preview baris hasil parse
- Simpan ke item / supplier / transaksi sesuai mode yang dipilih

### PDF
- File PDF disimpan sebagai arsip
- Sistem mencoba ekstrak teks dasar untuk metadata sederhana:
  - nama supplier
  - nomor dokumen
  - tanggal
  - total

## Sample Files

- Template import Excel item: `docs/examples/import-items-template.xlsx`
- Template import Excel pembelian: `docs/examples/import-purchases-template.xlsx`
- Contoh hasil export Excel: `docs/examples/report-export-sample.xlsx`

## Rekomendasi Pengembangan Lanjutan

- Tambah module customer
- Tambah purchase order dan invoice numbering yang lebih kompleks
- Tambah audit trail
- Tambah print thermal receipt
- Tambah unit test
- Tambah API mobile

## Lisensi

Bebas dipakai dan dikembangkan untuk kebutuhan internal usaha.
