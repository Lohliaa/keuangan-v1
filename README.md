# PERMATA Finance — Laravel 12 starter project

Sistem informasi keuangan SIT Permata Mojokerto. Starter ini menyediakan modul awal: Dashboard, Anggaran, RKAS, FPA & LKH, Pendapatan, Manajemen Aset, dan Laporan.

## Kebutuhan
- PHP 8.2+ (disarankan PHP 8.4)
- Composer 2
- MySQL 8+
- Ekstensi PHP: OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath, Fileinfo

## Instalasi di Windows/XAMPP
1. Ekstrak folder project ke `C:\xampp\htdocs\permata-finance`.
2. Buka terminal pada folder tersebut.
3. Jalankan:
   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
4. Buat database MySQL bernama `permata_finance`, lalu sesuaikan `.env`.
5. Jalankan:
   ```bash
   php artisan migrate --seed
   php artisan serve
   ```
6. Buka `http://127.0.0.1:8000`.

## Catatan status implementasi
- Form pencatatan pagu, RKAS draft/pengajuan, FPA/LKH, dan pendapatan sudah memiliki alur simpan ke database.
- Data unit awal dan contoh pagu tahun 2026 dibuat oleh seeder. Sesuaikan sebelum dipakai operasional.
- Modul aset saat ini menampilkan struktur data yang disiapkan untuk BIMA. Sinkronisasi API belum dibuat karena memerlukan dokumentasi endpoint, kredensial, dan pemetaan field BIMA.
- Alur persetujuan berjenjang, RBAC rinci, unggah lampiran bukti, perhitungan penyusutan aset, export PDF/Excel, notifikasi tenggat, dan integrasi sistem pembayaran belum diimplementasikan pada starter ini.
- Halaman saat ini belum dilindungi login. Jangan deploy ke server publik atau memasukkan data keuangan riil sebelum autentikasi, otorisasi, audit trail, validasi lanjutan, dan backup diimplementasikan.
- UI menggunakan Bootstrap CDN sehingga styling memerlukan internet. Untuk penggunaan offline, unduh Bootstrap dan simpan secara lokal.

## Struktur modul
- `app/Http/Controllers/FinanceController.php`
- `app/Models/`
- `database/migrations/`
- `database/seeders/DatabaseSeeder.php`
- `resources/views/finance/`
- `routes/web.php`

## Penting
Ini adalah fondasi project untuk pengembangan, bukan sistem keuangan siap produksi. Lakukan review kebutuhan, keamanan, dan pengujian bersama tim keuangan sebelum digunakan.
