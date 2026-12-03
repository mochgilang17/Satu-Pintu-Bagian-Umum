# Portal SPBU — BPS Kabupaten Nunukan

Portal internal **Sistem Pendukung Bagian Umum (SPBU)** Badan Pusat Statistik Kabupaten Nunukan.
Menggantikan situs lama di Google Sites dengan aplikasi Laravel yang dikelola sendiri.

- **Portal publik/internal**: kategori, konten, pengumuman, pencarian, unduhan berkas.
- **Panel admin**: CRUD kategori, subkategori, konten, pengumuman, pengguna, pengaturan situs, dan log aktivitas.

## Teknologi

| Komponen | Versi |
|---|---|
| PHP | 8.3 |
| Laravel | 12 |
| Database | MySQL 5.7 / 8.x |
| UI | Bootstrap 5.3.3 (lokal) |
| Ikon | Lucide (lokal) |
| Font | Plus Jakarta Sans (Google Fonts) |

Tidak ada dependensi CDN untuk CSS/JS inti; aset disimpan di `public/vendor/`.

## Kebutuhan Server

- PHP 8.3 dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `ctype`, `json`, `tokenizer`, `xml`.
- Composer 2.
- MySQL 5.7+.
- Ruang penyimpanan untuk berkas konten (contoh saat ini ±150 MB di `storage/app/private/contents`).

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan `.env`:

```dotenv
APP_URL=http://localhost:8123

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=spbu_portal
DB_USERNAME=root
DB_PASSWORD=
```

Siapkan basis data lalu jalankan migrasi dan seeder inventaris:

```bash
mysql -u root -P 3307 -h 127.0.0.1 -e "CREATE DATABASE spbu_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate
php artisan db:seed
```

Seeder bersifat **idempoten**: aman dijalankan ulang, tetapi **jangan** menjalankan ulang
`InventorySeeder` setelah admin mulai menyunting konten karena akan menimpa data hasil suntingan.

## Berkas dari Google Drive

Konten hasil migrasi menyimpan `drive_id` sebagai jejak audit. Untuk mengunduh berkas
Drive yang masih berupa tautan (`drive.google.com/file/d/…`) ke penyimpanan lokal:

```bash
php artisan files:fetch           # proses semua tautan berkas yang belum lokal
php artisan files:fetch --dry-run # pratinjau tanpa mengunduh
```

Tautan Google Docs/Sheets/Folder **tidak** diunduh otomatis (butuh ekspor manual).

## Menjalankan

Pengembangan di Windows/Laragon:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/start-dev.ps1
```

Atau manual:

```bash
php artisan serve --host=127.0.0.1 --port=8123
```

Buka `http://localhost:8123`. Panel admin di `/admin`.

## Akun Awal

Seeder membuat satu akun administrator:

| Email | Kata sandi |
|---|---|
| `admin@spbu.local` | `SpbuNunukan2026!` |

> **Wajib diganti setelah login pertama** melalui menu **Profil Saya → Ubah kata sandi**.
> Jangan biarkan kredensial bawaan aktif di server produksi.

## Pengujian

```bash
php artisan test
```

Pengujian menggunakan SQLite `:memory:` dan tidak menyentuh basis data produksi.

## Tampilan

Sistem desain ada di `public/css/app.css` (ditulis ulang pada Tahap 8: hierarki, spasi, kartu,
sidebar admin gelap, dan gradien halus dengan palet biru BPS `#1E6C93`). Detail perubahan dan
hasil verifikasi ada di [`docs/TAHAP-8-REFRESH-TAMPILAN.md`](docs/TAHAP-8-REFRESH-TAMPILAN.md).
CSS dan JS dilayani lokal tanpa CDN; versi otomatis lewat `?v=filemtime`.

## Struktur Penting

```
app/Http/Controllers/Admin/     # CRUD panel admin
app/Http/Controllers/Portal/    # Halaman portal + unduhan berkas
app/Http/Middleware/            # admin, active, security headers
app/Support/FileStorage.php     # penyimpanan berkas privat
app/Support/Drive/              # pengunduh Drive
resources/views/                # Blade: portal, admin, komponen, error
routes/web.php                  # seluruh rute
_migration/inventory.json       # sumber data inventaris awal
docs/                           # dokumentasi tiap tahap
```

## Keamanan

- Autentikasi manual dengan hashing kata sandi dan pembatasan percobaan login.
- Middleware peran `admin`/`user`, akun nonaktif otomatis dikeluarkan.
- Validasi formulir di sisi server, proteksi CSRF, unggahan dibatasi MIME dan ukuran.
- Berkas disimpan di disk privat; unduhan melewati rute terkontrol (`files.show`).
- Konten draf dan konten internal tidak dapat diakses pengguna biasa.
- Header keamanan: `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`,
  `Permissions-Policy`, dan HSTS saat HTTPS.

## Produksi

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Pastikan `APP_DEBUG=false`, `APP_ENV=production`, dan `APP_URL` sesuai domain.
Arahkan document root web server ke folder `public/`. Lindungi `storage/` dan `.env`
dari akses langsung. Lakukan pencadangan rutin untuk basis data dan
`storage/app/private/contents/`.
