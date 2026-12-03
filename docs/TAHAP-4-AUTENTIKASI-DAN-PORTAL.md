# TAHAP 4 — AUTENTIKASI, LAYOUT & HALAMAN PORTAL

## Portal SPBU BPS Kabupaten Nunukan

| | |
|---|---|
| **Status** | Selesai dan terverifikasi (23 tes lulus) |
| **Rute** | 12 rute portal + admin + auth |
| **Halaman** | Beranda, Kategori, Detail kategori, Detail konten, Pencarian, Pengumuman, Profil, Login, Dashboard admin, 403, 404 |
| **Uji** | `php artisan test` → **23 passed (47 assertions)** |

---

## 1. Lingkup

| Bagian | Isi |
|---|---|
| Autentikasi | Login, logout, rate limit 5 percobaan, blokir akun nonaktif, sesi diregenerasi |
| Hak akses | Middleware `admin` dan `active`, kontrol konten publik/internal, draf tersembunyi |
| Layout | `portal`, `admin`, `auth` + 7 komponen Blade |
| Portal | 7 halaman berfungsi dengan data asli dari database |
| Admin | Dashboard dengan statistik, aktivitas, dan pemberitahuan |
| Aset | Bootstrap 5.3.3 dan Lucide tersimpan **lokal** di `public/vendor` |
| Pengujian | 23 tes fitur/unit pada SQLite in-memory |

---

## 2. Berkas yang Dibuat

### 2.1 Kontroler

| Berkas | Tugas |
|---|---|
| `app/Http/Controllers/Auth/AuthenticatedSessionController.php` | `create` tampilan login, `store` proses masuk, `destroy` keluar |
| `app/Http/Controllers/Admin/DashboardController.php` | Statistik, status konten, aktivitas, konten terakhir |
| `app/Http/Controllers/Portal/HomeController.php` | Kategori + konten terbaru + pengumuman |
| `app/Http/Controllers/Portal/CategoryController.php` | Daftar kategori dan isi kategori (filter subkategori, jenis, kata kunci) |
| `app/Http/Controllers/Portal/ContentController.php` | Halaman konten + peningkatan pengunjung |
| `app/Http/Controllers/Portal/SearchController.php` | Pencarian judul/deskripsi/isi |
| `app/Http/Controllers/Portal/AnnouncementController.php` | Daftar dan detail pengumuman |

### 2.2 Permintaan, middleware, model

| Berkas | Tugas |
|---|---|
| `app/Http/Requests/Auth/LoginRequest.php` | Aturan validasi, rate limiter, pesan galat berbahasa Indonesia |
| `app/Http/Middleware/EnsureUserIsAdmin.php` | `403` untuk selain administrator |
| `app/Http/Middleware/EnsureUserIsActive.php` | Paksa keluar bila akun dinonaktifkan |
| `bootstrap/app.php` | Alias `admin` dan `active`; `active` ditambahkan ke grup `web` |
| `app/Models/Content.php` | Scope `visibleTo()` — tamu hanya melihat konten publik |
| `app/Providers/AppServiceProvider.php` | `Paginator::useBootstrapFive()` + berbagi `$site` ke semua view |

### 2.3 Layout & komponen

```
resources/views/
├── components/
│   ├── icon.blade.php                  (ikon Lucide, aria-hidden)
│   ├── layouts/
│   │   ├── portal.blade.php             (skip-link, header, nav, footer)
│   │   ├── admin.blade.php              (sidebar, topbar, flash, page-head)
│   │   └── auth.blade.php               (panel biru + kartu formulir)
│   ├── portal/
│   │   ├── header.blade.php             pita identitas + identitas + aksi pengguna
│   │   ├── nav.blade.php                navigasi utama (muncul saat rute tersedia)
│   │   ├── footer.blade.php             3 kolom dari tabel settings
│   │   ├── category-card.blade.php      kartu bernomor 01–08
│   │   ├── content-row.blade.php        baris daftar konten
│   │   └── empty-state.blade.php         keadaan kosong
│   └── admin/
│       ├── sidebar.blade.php            grup menu + jumlah data
│       ├── topbar.blade.php             breadcrumb, notifikasi, menu pengguna
│       └── flash.blade.php              sukses / galat / peringatan
├── auth/login.blade.php
├── portal/
│   ├── home.blade.php
│   ├── about.blade.php
│   ├── search.blade.php
│   ├── categories/{index,show}.blade.php
│   ├── contents/show.blade.php
│   └── announcements/{index,show}.blade.php
├── admin/dashboard.blade.php
└── errors/{403,404}.blade.php
```

### 2.4 Aset

```
public/vendor/bootstrap.min.css      232 KB   Bootstrap 5.3.3
public/vendor/bootstrap.bundle.min.js  80 KB   Bootstrap JS (dropdown, modal)
public/vendor/lucide.min.js          357 KB   Ikon garis Lucide
public/css/app.css                    33 KB   Design system Tahap 2
public/js/app.js                     2,3 KB  ikon, sidebar off-canvas, notifikasi, lihat sandi
```

Bootstrap dan Lucide **diunduh lokal** sehingga portal tetap berfungsi tanpa internet.

---

## 3. Peta Rute

| Metode | Rute | Nama | Akses |
|---|---|---|---|
| GET | `/` | `home` | Publik |
| GET | `/pencarian` | `search` | Publik |
| GET | `/tentang` | `about` | Publik |
| GET | `/kategori` | `categories.index` | Publik |
| GET | `/kategori/{category}` | `categories.show` | Publik (isi disaring hak akses) |
| GET | `/konten/{content}` | `contents.show` | Publik/internal; draf → 404 |
| GET | `/pengumuman` | `announcements.index` | Publik |
| GET | `/pengumuman/{announcement}` | `announcements.show` | Publik |
| GET | `/login` | `login` | Tamu |
| POST | `/login` | `login.store` | Tamu |
| POST | `/logout` | `logout` | Masuk |
| GET | `/admin` | `admin.dashboard` | `auth` + `admin` |

---

## 4. Keamanan

| Pengaman | Penerapan |
|---|---|
| Kata sandi | Hash `bcrypt` (12 ronde) lewat cast `hashed` |
| CSRF | `@csrf` pada seluruh formulir + metode POST |
| Rate limit | `RateLimiter` 5 percobaan per `email|IP`, pesan sisa waktu |
| Sesi | `regenerate()` saat masuk, `invalidate()` saat keluar |
| Akun nonaktif | Diblokir saat masuk dan dipaksa keluar tiap permintaan (`active`) |
| Peran | `admin` → `403` untuk peran lain |
| Konten internal | Tamu diarahkan ke `/login`, URL tujuan disimpan (`redirect()->guest`) |
| Konten draf | `404` untuk semua peran selain pengelola |
| SQL injection | Seluruh kueri lewat query builder Eloquent dengan binding |
| XSS | Seluruh nilai lolos `{{ }}` (escape); hanya `nl2br(e(...))` untuk isi pengumuman |
| Pembatasan SQL LIKE | `%` dan `_` diekstap pada pencarian |
| Meta | `noindex` pada area admin dan halaman login |
| Aset | Tidak ada ketergantungan CDN pada Bootstrap/Lucide |

---

## 5. Aturan Akses Konten

```
konten.status = draft          → 404 untuk semua orang
konten.access_level = internal → tamu  → redirect /login
                                  user  → tampil
konten.access_level = public   → semua tampil
```

Pemilihan ditangani scope `Content::visibleTo(?User $user)` sehingga **setiap** kueri daftar (beranda, kategori, pencarian, konten terkait) otomatis menyaring.

---

## 6. Halaman Portal

| Halaman | Sumber data |
|---|---|
| Beranda | 8 kategori + jumlah konten terlihat, 6 konten terbaru, 3 pengumuman terbaru, akses cepat |
| Kategori | 8 kartu bernomor + jumlah konten & subkategori |
| Detail kategori | Chip subkategori, filter jenis, pencarian dalam kategori, paginasi 12/halaman |
| Detail konten | Judul, metadata, tombol buka tautan/unduh, konten terkait, panel informasi |
| Pencarian | Kata kunci 2–100 karakter pada judul, deskripsi, dan isi |
| Pengumuman | Daftar + detail; **sekarang masih kosong** (belum ada data pengumuman resmi) |
| Tentang | Visi, misi, kontak dari tabel `settings` |

Judul dan tagline diambil dari `settings`, bukan ditulis keras di template.

---

## 7. Dashboard Admin

- 6 kartu statistik: kategori, subkategori, konten, tautan Drive, pengguna, pengumuman.
- Tabel **5 konten terakhir diubah** + **panel status konten** (terbit/draf/internal).
- **Aktivitas terakhir** — baris `activity_logs` nyata.
- **Notifikasi lonceng** di topbar: jumlah konten/pengumuman yang masih draf.
- Menu sidebar yang rutenya belum dibuat tampil non-aktif (dengan keterangan "Belum tersedia") — tidak ada tautan mati.

---

## 8. Pengujian

```powershell
$env:PATH = "D:\laragon\bin\php\php-8.3.16-Win32-vs16-x64;" + $env:PATH
php artisan test
```

```
Tests: 23 passed (47 assertions)
```

`phpunit.xml` disetel memakai **SQLite `:memory:`** agar pengujian tidak pernah menyentuh database `spbu_portal`.

### 8.1 `tests/Feature/AuthTest.php` (10 tes)

Halaman login, tamu dialihkan ke login, kredensial salah, kredensial benar, akun nonaktif, peran bukan admin, admin dapat mengakses dashboard, logout, pencatatan aktivitas.

### 8.2 `tests/Feature/PortalAccessTest.php` (12 tes)

Beranda dengan kategori, halaman kategori, konten publik, konten internal → login, setelah masuk tampil, draf → 404, draf tidak terdaftar, tamu tidak melihat internal, pencarian, 404, filter subkategori.

---

## 9. Verifikasi Manual

```powershell
# Terminal 1 — pastikan MySQL hidup, lalu server
powershell -ExecutionPolicy Bypass -File scripts\start-dev.ps1

# Terminal 2
php artisan route:list --except-vendor
```

Uji yang sudah dilakukan pada port 8123:

| URL | Hasil |
|---|---|
| `/` | 200 |
| `/login` | 200 |
| `/kategori`, `/kategori/kepegawaian` | 200 |
| `/pencarian?q=surat` | 200 |
| `/pengumuman`, `/tentang` | 200 |
| `/admin` tanpa sesi | 302 → `/login` |
| `/admin` sebagai admin | 200, 6 kartu statistik |
| `/konten/{internal}` sebagai tamu | 302 → `/login` |
| `/konten/{internal}` setelah masuk | 200 |
| `/kategori/tidak-ada` | 404 |
| `/css/app.css`, `/vendor/*.js` | 200 |
| Login keliru | redirect + `errors.email` |
| Logout | sesi dibersihkan; konten internal kemudian kembali diarahkan ke `/login` |

---

## 10. Catatan

- **MySQL harus berjalan di port 3307.** Pada sesi uji sempat mati dan menimbulkan `SQLSTATE[HY000] [2002]`; jalankan `scripts/start-dev.ps1` (otomatis memulai MySQL bila port tertutup).
- Menu admin (kategori, konten, pengguna, pengaturan, log) **sengaja belum** dibuat — itu lingkup Tahap 5. Saat ini sidebar menampilkan menu tersebut sebagai butir non-aktif.
- Halaman pengumuman kosong karena belum ada data pengumuman resmi; tidak dibuat contoh pengumuman palsu.
- Tombol "Unduh berkas" baru berfungsi setelah `files.show` dibuat pada Tahap 6 (unggah berkas + akses berkas terproteksi).

---

## 11. Checklist Tahap 4

- [x] Login/logout dengan rate limit dan akun nonaktif
- [x] Middleware `admin` + `active`
- [x] Layout portal, admin, auth sesuai design token Tahap 2
- [x] Bootstrap & Lucide tersimpan lokal
- [x] 7 halaman portal berfungsi dengan data database
- [x] Kontrol konten publik/internal/draf diuji otomatis
- [x] Dashboard admin dengan data nyata + notifikasi
- [x] 23 tes lulus
- [ ] CRUD admin (Tahap 5)
- [x] Halaman 403 dan 404
