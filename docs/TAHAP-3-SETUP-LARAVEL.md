# TAHAP 3 — SETUP LARAVEL 12 & DATABASE

## Portal SPBU BPS Kabupaten Nunukan

| | |
|---|---|
| **Status** | Selesai dan terverifikasi |
| **Framework** | Laravel 12.74.0 |
| **PHP** | 8.3.16 (ZTS, x64) |
| **Database** | MySQL 5.7.39 — `spbu_portal` (utf8mb4) |
| **Lokasi proyek** | `D:\laragon\www\spbu` |

---

## 1. Ringkasan

Tahap 3 memasang kerangka aplikasi Laravel 12 di `D:\laragon\www\spbu`, menyambungkannya ke MySQL, membuat seluruh tabel sesuai rancangan Tahap 1, lalu mengimpor 8 kategori, 12 subkategori, dan 127 konten dari `_migration/inventory.json`.

Aplikasi sudah dapat dijalankan dan merespons HTTP 200. Belum ada halaman kustom — antarmuka portal dan admin dibangun pada Tahap 5–6.

---

## 2. Perbaikan Lingkungan

Dua masalah lingkungan ditemukan dan diselesaikan agar sesuai kebutuhan (PHP 8.3 + MySQL).

### 2.1 PHP 8.3.16

Folder `D:\laragon\bin\php\php-8.3.16-Win32-vs16-x64` sebelumnya **hanya berisi `php.ini`** tanpa binary, sehingga PHP CLI memakai 8.2.29.

Tindakan:

1. Mengunduh binary resmi `php-8.3.16-Win32-vs16-x64.zip` dari `windows.php.net/downloads/releases/archives/`.
2. Mengekstrak ke folder tersebut tanpa menimpa `php.ini` yang sudah ada.
3. Mengaktifkan ekstensi `zip` pada `php.ini` (`;extension=zip` → `extension=zip`).

Hasil verifikasi:

```
PHP 8.3.16 (cli) (built: Jan 30 2025 05:33:48) (ZTS Visual C++ 2019 x64)
```

Ekstensi tersedia: `bcmath, curl, fileinfo, gd, intl, mbstring, mysqli, openssl, pdo_mysql, tokenizer, xml, zip`.

> Catatan: Laragon mungkin perlu di-restart (Menu → PHP → Version) agar PHP 8.3.16 terpilih juga untuk Apache/Nginx.

### 2.2 MySQL

| Versi | Port | Kondisi |
|---|---|---|
| MySQL 8.0.30 | 3307 | Rusak — `component_reference_cache.dll` hilang, datadir tidak valid |
| MySQL 5.7.39 | 3307 | Dipakai — datadir `D:/laragon/data/mysql` valid |

MySQL 5.7.39 dijalankan dengan:

```powershell
Start-Process -FilePath "D:\laragon\bin\mysql\mysql-5.7.39-winx64\bin\mysqld.exe" `
  -ArgumentList "--defaults-file=D:\laragon\bin\mysql\mysql-5.7.39-winx64\my.ini" `
  -WindowStyle Hidden
```

Database dibuat tanpa menyentuh database lain:

```sql
CREATE DATABASE IF NOT EXISTS spbu_portal
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

> MySQL 5.7 dipilih karena datadir MySQL 8 rusak. Skema yang dibuat kompatibel dengan MySQL 5.7 dan 8. Jika MySQL 8 diperbaiki nanti, cukup ubah `DB_PORT`/datadir — tidak ada perubahan kode.

---

## 3. Pemasangan Laravel

```powershell
cd D:\laragon\www\spbu
$env:PATH = "D:\laragon\bin\php\php-8.3.16-Win32-vs16-x64;" + $env:PATH
composer create-project laravel/laravel:^12.0 _laravel_tmp --no-interaction --prefer-dist
```

Isi `_laravel_tmp` dipindahkan ke root proyek, sehingga `docs/`, `_migration/`, dan `design/` tetap utuh. Folder sementara dihapus.

Versi terpasang: **Laravel Framework 12.74.0**.

---

## 4. Konfigurasi `.env`

```dotenv
APP_NAME="SPBU BPS Nunukan"
APP_URL=http://spbu.test
APP_TIMEZONE=Asia/Makassar
APP_LOCALE=id
APP_FALLBACK_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=spbu_portal
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local
```

`config/app.php` diubah agar zona waktu mengikuti `APP_TIMEZONE` (default `Asia/Makassar`, WITA).

`.env.example` disamakan (tanpa `APP_KEY`), supaya orang lain yang memasang proyek ini mendapat konfigurasi yang benar.

---

## 5. Skema Database

Sembilan migrasi dijalankan:

| Migrasi | Tabel |
|---|---|
| `0001_01_01_000000_create_users_table` | `users`, `password_reset_tokens`, `sessions` |
| `0001_01_01_000001_create_cache_table` | `cache`, `cache_locks` |
| `0001_01_01_000002_create_jobs_table` | `jobs`, `job_batches`, `failed_jobs` |
| `2026_01_01_000001_create_categories_table` | `categories` |
| `2026_01_01_000002_create_subcategories_table` | `subcategories` |
| `2026_01_01_000003_create_contents_table` | `contents` |
| `2026_01_01_000004_create_announcements_table` | `announcements` |
| `2026_01_01_000005_create_activity_logs_table` | `activity_logs` |
| `2026_01_01_000006_create_settings_table` | `settings` |

### 5.1 `users`

Kolom tambahan di luar bawaan Laravel: `role` (`admin`/`user`), `is_active`, `last_login_at`, `last_login_ip`.

### 5.2 `categories`

`id, name, slug (unik), description, icon, color, sort_order, is_active, timestamps`

### 5.3 `subcategories`

`id, category_id (FK cascade), name, slug (unik), description, sort_order, is_active, timestamps`

### 5.4 `contents`

| Kolom | Keterangan |
|---|---|
| `category_id`, `subcategory_id` | FK; subkategori boleh kosong |
| `title`, `slug` | slug unik |
| `description` | ringkasan |
| `content_type` | `link`, `document`, `information` |
| `file_path`, `file_name`, `file_size`, `mime_type` | berkas unggahan (storage privat) |
| `external_url`, `drive_id` | tautan luar dan jejak Drive |
| `source_url` | halaman asal di situs lama (audit migrasi) |
| `body` | isi teks untuk tipe `information` |
| `access_level` | `public` / `internal` |
| `status` | `draft` / `published` |
| `published_at`, `views_count` | publikasi dan penghitung tampilan |
| `created_by`, `updated_by` | FK ke `users` |
| `deleted_at` | soft delete |

Indeks: `(category_id, status, published_at)`, `(subcategory_id, status)`, `(content_type, access_level)`.

### 5.5 `announcements`

`id, title, slug (unik), excerpt, body, status, published_at, created_by, updated_by, timestamps, deleted_at`

### 5.6 `activity_logs`

`id, user_id, user_name, action, module, description, subject_type, subject_id, ip_address, user_agent, created_at`

### 5.7 `settings`

`id, key (unik), value, group, timestamps`

---

## 6. Model

| Model | Berkas | Relasi & scope |
|---|---|---|
| `User` | `app/Models/User.php` | `contents()`, `announcements()`, `isAdmin()` |
| `Category` | `app/Models/Category.php` | `subcategories()`, `contents()`, `scopeActive`, `scopeOrdered` |
| `Subcategory` | `app/Models/Subcategory.php` | `category()`, `contents()`, `scopeActive` |
| `Content` | `app/Models/Content.php` | `category()`, `subcategory()`, `creator()`, `updater()`, `scopePublished`, `scopePublicAccess`, `targetUrl()` |
| `Announcement` | `app/Models/Announcement.php` | `creator()`, `updater()`, `scopePublished` |
| `ActivityLog` | `app/Models/ActivityLog.php` | `user()`, `ActivityLog::record()` |
| `Setting` | `app/Models/Setting.php` | `get()`, `put()`, `array()`, cache otomatis |

Semua model konten memakai `slug` sebagai route key.

---

## 7. Seeder & Hasil Impor

| Seeder | Isi |
|---|---|
| `AdminUserSeeder` | 1 akun administrator |
| `InventorySeeder` | 8 kategori, 12 subkategori, 127 konten, 10 pengaturan situs |

Sumber data: `_migration/inventory.json`. Seeder **idempoten** — setiap baris dicocokkan berdasarkan slug, sehingga dijalankan ulang tidak menggandakan data.

Pemetaan tipe: `link` → `link`, `info` → `information`, `document` → `document`.
Status seluruh konten hasil impor: `published`; `published_at` = 1 Februari 2026 dengan selisih menit mengikuti urutan inventaris.

### 7.1 Hasil verifikasi

```
kategori=8
subkategori=12
konten=127
internal=55
publik=72
settings=10
users=1
dup_slug=0
```

Setelah `php artisan db:seed` dijalankan ulang:

```
konten=127 sub=12 kat=8 user=1
```

### 7.2 Akun administrator awal

| | |
|---|---|
| Email | `admin@spbu.local` |
| Kata sandi | `SpbuNunukan2026!` |

Dapat diubah lewat `.env` sebelum seeding:

```dotenv
SEED_ADMIN_EMAIL=admin@spbu.local
SEED_ADMIN_PASSWORD=SpbuNunukan2026!
```

> **Wajib** mengganti kata sandi setelah login pertama (fitur ubah kata sandi dibuat pada Tahap 4).

---

## 8. Verifikasi Aplikasi

```powershell
cd D:\laragon\www\spbu
$env:PATH = "D:\laragon\bin\php\php-8.3.16-Win32-vs16-x64;" + $env:PATH

php artisan about
php artisan migrate:status
php artisan route:list
php artisan serve --port=8123
```

Hasil:

```
Application Name .... SPBU BPS Nunukan
Laravel Version ..... 12.74.0
PHP Version ......... 8.3.16
Database ............ mysql
URL ................. spbu.test
Locale .............. id
```

Uji HTTP: `GET http://127.0.0.1:8123/` → **200 OK**.

---

## 9. Cara Menjalankan Sehari-hari

1. Pastikan MySQL 5.7 berjalan di port 3307 (Laragon → Database, atau perintah di bagian 2.2).
2. Buka `http://spbu.test` (Laragon otomatis membuat virtual host untuk folder `spbu`), atau jalankan `php artisan serve`.
3. Untuk pengembangan aset: `npm install` lalu `npm run dev`.

---

## 10. Catatan Penting

- `_migration/cache/` berisi 36 berkas HTML mentah hasil crawl. **Jangan** diunggah ke server produksi; folder ini hanya untuk audit.
- `InventorySeeder` menimpa kolom hasil impor bila dijalankan ulang. Setelah admin mulai menyunting konten, **jangan** jalankan seeder inventaris lagi.
- `docs/`, `_migration/`, dan `design/` berada di root proyek dan tidak dapat diakses lewat web (di luar `public/`).
- Berkas unggahan nantinya disimpan di `storage/app/private` dan diakses melalui route terkontrol, bukan lewat symlink publik.

---

## 11. Checklist Tahap 3

- [x] Laravel 12 terpasang dan berjalan
- [x] PHP 8.3.16 aktif beserta ekstensi yang dibutuhkan
- [x] Koneksi MySQL `spbu_portal` berhasil
- [x] 9 migrasi berjalan tanpa galat
- [x] 7 model dengan relasi dan scope
- [x] Seeder idempoten; jumlah data sesuai inventaris (8/12/127)
- [x] Akun admin tersedia
- [x] Aplikasi merespons HTTP 200
- [ ] Halaman portal & admin (Tahap 4–6)
