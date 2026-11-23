# WISMAPKU — proyek gabungan Laravel

Paket ini menyatukan kode dari empat arsip yang diberikan: website publik/pemesanan, portal Vendor, panel Super Admin, serta model/database dasar. Laragon disediakan terpisah oleh pemilik; paket ini adalah folder proyek yang ditempatkan di `C:\laragon\www\wismapku`.

## Fitur yang disatukan

- Satu aplikasi Laravel dan satu database MySQL.
- Satu halaman login/registrasi dengan role `admin`, `vendor`, dan `user`.
- Halaman publik untuk pencarian wisma, detail, lokasi peta, pemesanan, pembayaran bukti transfer, tiket, dan chat.
- Portal Vendor untuk pendaftaran wisma bertahap, pengelolaan tipe kamar, pesanan, konfirmasi pembayaran, dan chat.
- Panel Super Admin untuk verifikasi wisma/dokumen dan monitoring transaksi.
- Transaksi dibuat dari booking dan diperbarui saat bukti pembayaran dikirim atau vendor memproses pembayaran.

## Persyaratan

- Laragon dengan PHP 8.2 atau lebih baru, MySQL 8, dan ekstensi PHP `pdo_mysql`, `fileinfo`, `openssl`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `curl`, `zip`.
- Composer 2. Laragon minimal yang dikirim tidak menyertakan Composer; pasang Composer jika perintah `composer` belum dikenali.

## Instalasi di Laragon (Windows)

1. Ekstrak folder `WISMAPKU-FINAL` ke `C:\laragon\www\wismapku`.
2. Buka Laragon, klik **Start All**.
3. Buat database kosong bernama `wismapku` melalui HeidiSQL/phpMyAdmin.
4. Buka Terminal Laragon, jalankan:

   ```bash
   cd C:\laragon\www\wismapku
   composer install
   copy .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   ```

5. Pastikan `.env` memakai konfigurasi database Laragon (default: host `127.0.0.1`, port `3306`, user `root`, password kosong).
6. Jika auto virtual host Laragon aktif, buka `http://wismapku.test`. Jika belum, klik **Menu > www > wismapku** atau jalankan `php artisan serve` dan buka `http://127.0.0.1:8000`.

## Akun demo setelah `migrate --seed`

| Role | Email | Password |
|---|---|---|
| Super Admin | `admin@wismapku.test` | `password` |
| Vendor | `vendor@wismapku.test` | `password` |
| Pelanggan | `user@wismapku.test` | `password` |

Ganti password demo sebelum dipakai di server publik. Vendor demo belum memiliki wisma; login sebagai vendor akan mengarahkan ke alur pendaftaran wisma.

## Catatan penting

- `vendor/`, `.env`, dan dependensi Composer tidak disertakan. Composer akan mengunduh paket Laravel sesuai `composer.json` saat instalasi pertama.
- Pembayaran di modul sumber masih berupa simulasi: pelanggan mengunggah gambar bukti dan sistem memberi status `paid`. Ini **bukan** integrasi payment gateway atau verifikasi otomatis bank.
- Tampilan dan logika inti dari modul yang diberikan dipertahankan, tetapi karena arsip sumber berasal dari beberapa rancangan database yang berbeda, skema disatukan ke satu migration baru. Data lama belum dimigrasikan otomatis.
- Saya melakukan pemeriksaan struktur dan sintaks PHP statis di lingkungan ini. Aplikasi belum dapat dijalankan end-to-end di Laragon dari sini karena runtime Windows/Composer dan database MySQL milik perangkatmu tidak tersedia untuk diuji. Jalankan langkah instalasi, lalu kirim pesan error jika ada agar bisa diperbaiki.

Database seeder juga membuat satu wisma contoh berstatus approved beserta dua tipe kamar supaya halaman publik dan alur booking bisa langsung dicoba. Data ini hanya data demo.
