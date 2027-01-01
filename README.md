# Toscana Restaurant

Website restoran dengan reservasi meja dan panel admin. Laravel 10, PHP 8.1 ke atas, MySQL 8.

## Menjalankan

1. Buka Laragon, klik **Start All**, lalu **Terminal**.
2. Masuk ke folder ini dan ketik `setup`:

```
cd toscana-restaurant
setup
```

`setup` memasang Laravel, membuat database `toscana`, mengisi data contoh, lalu menyalakan website. Berikutnya cukup ketik `mulai`, yang juga memperbarui database bila ada perubahan.

| | |
|---|---|
| Website | http://localhost:8000 |
| Admin | http://localhost:8000/masuk, nama pengguna `admin`, sandi `toscana-admin` |

Ganti sandi admin di halaman **Akun saya** setelah masuk pertama kali.

### Alternatif tanpa Laragon

Siapkan PHP dengan ekstensi PDO MySQL, Composer, dan MySQL. Buat database lokal kosong bernama `toscana`. Dari direktori proyek di Bash, jalankan perintah berikut.

```bash
composer install
test -f .env || cp .env.example .env
```

Di `.env`, sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`. Pastikan koneksi mengarah ke database lokal tadi. Jalankan `php artisan key:generate` hanya jika `APP_KEY` masih kosong.

```bash
php artisan migrate --seed
php artisan serve --port=8000
```

Buka [halaman reservasi](http://localhost:8000/reservasi) untuk memeriksa formulir. Tekan Ctrl+C untuk berhenti. Pada pemakaian berikutnya, jalankan `php artisan migrate` bila ada migrasi baru, lalu nyalakan server tanpa mengulang seeding.

## Menyalin data dari website lama

```
php artisan toscana:impor-lama
```

Menyalin user, meja, dan booking dari database `restaurant`. Database lama hanya dibaca. Sandi lama di-hash, dan semua akun masuk sebagai tamu. Menu tidak ikut disalin.

## Yang sering diubah

| Apa | Di mana |
|---|---|
| Alamat, telepon, jam buka, lama reservasi | `config/toscana.php` |
| Menu, harga, meja, foto, ulasan | Panel admin |
| Teks beranda, tentang, kontak | `resources/views/home.blade.php`, `about.blade.php`, `contact.blade.php` |
| Warna dan font | bagian `:root` di `public/assets/css/base.css` |
| Menu yang tampil di beranda | Panel admin, centang "Tampilkan di beranda" |

## Struktur

| Bagian | Lokasi |
|---|---|
| Aturan bentrok meja | `app/Models/DiningTable.php`, `app/Services/ReservationService.php` |
| Penjaga halaman admin | `app/Http/Middleware/EnsureUserIsAdmin.php` |
| Struktur database | `database/migrations` |
| Tampilan | `resources/views` |
| Tes otomatis | `tests/Feature`, jalankan `php artisan test` (perlu ekstensi `pdo_sqlite`) |

## Sebelum online

Di `.env`, isi `APP_ENV=production`, `APP_DEBUG=false`, dan `MAIL_*` dengan akun SMTP. Selama `MAIL_MAILER=log`, email lupa sandi hanya tercatat di `storage/logs/laravel.log`. Arahkan domain ke folder `public`, bukan ke folder utama.

Font Ysabeau dan Figtree berlisensi OFL.

## Sumber foto

Semua foto dari Unsplash (https://unsplash.com/license): gratis untuk dipakai, termasuk komersial. Ganti dengan foto asli restoran begitu ada, terutama foto ruangan dan juru masak. Nomor foto di Unsplash:

- https://images.unsplash.com/photo-1574071318508-1cdbab80d002
- https://images.unsplash.com/photo-1574894709920-11b28e7367e3
- https://images.unsplash.com/photo-1568901346375-23c9450c58cd
- https://images.unsplash.com/photo-1528735602780-2552fd46c7af
- https://images.unsplash.com/photo-1540189549336-e6e99c3679fe
- https://images.unsplash.com/photo-1467003909585-2f8a72700288
- https://images.unsplash.com/photo-1551024709-8f23befc6f87
- https://images.unsplash.com/photo-1536935338788-846bb9981813
- https://images.unsplash.com/photo-1510812431401-41d2bd2722f3
- https://images.unsplash.com/photo-1488477181946-6428a0291777
- https://images.unsplash.com/photo-1578985545062-69928b1d9587
- https://images.unsplash.com/photo-1565958011703-44f9829ba187
- https://images.unsplash.com/photo-1562376552-0d160a2f238d
- https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd
- https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9
- https://images.unsplash.com/photo-1517248135467-4c7edcad34c4
- https://images.unsplash.com/photo-1552566626-52f8b828add9
- https://images.unsplash.com/photo-1528605248644-14dd04022da1
- https://images.unsplash.com/photo-1495474472287-4d71bcdd2085
- https://images.unsplash.com/photo-1533777857889-4be7c70b33f7
- https://images.unsplash.com/photo-1544025162-d76694265947
- https://images.unsplash.com/photo-1533089860892-a7c6f0a88666
- https://images.unsplash.com/photo-1473093295043-cdd812d0e601
- https://images.unsplash.com/photo-1560512823-829485b8bf24
- https://images.unsplash.com/photo-1600565193348-f74bd3c7ccdf
- https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c
- https://images.unsplash.com/photo-1497534446932-c925b458314e
- https://images.unsplash.com/photo-1551538827-9c037cb4f32a
- https://images.unsplash.com/photo-1633499657469-eeea918b50e6
- https://images.unsplash.com/photo-1551218808-94e220e084d2
- https://images.unsplash.com/photo-1414235077428-338989a2e8c0
- https://unsplash.com/photos/-XqtRzegiaM (Vicky Ng)
