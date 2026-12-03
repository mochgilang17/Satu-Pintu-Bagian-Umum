# Struktur Berkas Proyek Portal SPBU

Lokasi proyek: `D:\laragon\www\spbu`
Stack: Laravel 12 · PHP 8.3 · MySQL 5.7 · Blade + Bootstrap 5 · Lucide Icons

Dokumen ini menjelaskan **letak berkas** dan **fungsinya**. Gunakan bagian
"Cheat sheet" di akhir untuk tahu harus membuka berkas mana saat ingin mengubah sesuatu.

---

## 1. Berkas di akar proyek

| Berkas | Fungsi |
|---|---|
| `artisan` | CLI Laravel (`php artisan ...`). |
| `composer.json` / `composer.lock` | Daftar dependensi PHP dan versi terkuncinya. |
| `package.json` / `vite.config.js` | Tooling frontend bawaan Laravel. Tidak dipakai aktif karena aset CSS/JS disajikan langsung dari `public/`. |
| `phpunit.xml` | Konfigurasi test (memakai SQLite `:memory:`). |
| `.env` | Konfigurasi rahasia lokal (DB, `APP_KEY`). **Tidak di-commit.** |
| `.env.example` | Contoh/template konfigurasi untuk instalasi baru. |
| `.gitignore` | Daftar berkas yang tidak masuk Git. |
| `README.md` | Keterangan singkat proyek. |

---

## 2. `app/` — logika aplikasi

### 2.1 `app/Console/Commands/`

| Berkas | Fungsi |
|---|---|
| `FetchDriveFiles.php` | Perintah `php artisan files:fetch` untuk mengunduh berkas Google Drive ke penyimpanan privat. |

### 2.2 `app/Http/Controllers/`

**Admin** (`Admin/`) — hanya untuk role administrator:

| Berkas | Fungsi |
|---|---|
| `DashboardController.php` | Statistik dashboard (kategori, konten, berkas, pengguna, pengumuman). |
| `CategoryController.php` | CRUD kategori + endpoint JSON subkategori per kategori. |
| `SubcategoryController.php` | CRUD subkategori. |
| `ContentController.php` | CRUD konten (tautan/dokumen/informasi) + unggah berkas. |
| `AnnouncementController.php` | CRUD pengumuman. |
| `UserController.php` | CRUD akun pengguna & role. |
| `SettingController.php` | Pengaturan situs (nama, alamat, kontak, copyright). |
| `ActivityLogController.php` | Daftar log aktivitas + filter tanggal + ekspor CSV. |
| `ProfileController.php` | Ringkasan portal, edit profil, ganti kata sandi (semua user login). |

**Autentikasi** (`Auth/`):

| Berkas | Fungsi |
|---|---|
| `AuthenticatedSessionController.php` | Proses login, logout, pencatatan log. |

**Portal publik** (`Portal/`):

| Berkas | Fungsi |
|---|---|
| `HomeController.php` | Beranda: statistik, kategori, pengumuman, konten terbaru. |
| `CategoryController.php` | Daftar kategori + halaman kategori (filter subkategori/jenis/pencarian). |
| `ContentController.php` | Detail konten + konten terkait. |
| `SearchController.php` | Halaman pencarian + endpoint saran instan (`/pencarian/saran`). |
| `AnnouncementController.php` | Daftar & detail pengumuman. |
| `FileController.php` | Menyajikan berkas privat: `show()` = unduh, `view()` = pratinjau inline. |
| `SitemapController.php` | Membuat `sitemap.xml` (hanya konten publik). |

### 2.3 `app/Http/Middleware/`

| Berkas | Fungsi |
|---|---|
| `EnsureUserIsAdmin.php` | Membatasi rute admin; pengguna biasa diarahkan ke `admin.overview`. |
| `EnsureUserIsActive.php` | Memaksa logout bila akun dinonaktifkan. |
| `SecurityHeaders.php` | Menambahkan header keamanan (nosniff, X-Frame-Options, dll.). |

### 2.4 `app/Http/Requests/`

| Berkas | Fungsi |
|---|---|
| `Admin/ContentRequest.php` | Validasi form konten (judul, slug, tipe, akses, berkas, dll.). |
| `Admin/CategoryRequest.php` | Validasi form kategori. |
| `Admin/SubcategoryRequest.php` | Validasi form subkategori. |
| `Admin/AnnouncementRequest.php` | Validasi form pengumuman. |
| `Admin/UserRequest.php` | Validasi form pengguna (email unik, role, sandi). |
| `Admin/SettingsRequest.php` | Validasi form pengaturan situs. |
| `Auth/LoginRequest.php` | Validasi login + pembatasan percobaan (rate limit 5×/menit). |

### 2.5 `app/Models/`

| Berkas | Fungsi |
|---|---|
| `User.php` | Akun, role (`admin`/`user`), status aktif. |
| `Category.php` | Kategori layanan (8 kategori utama). |
| `Subcategory.php` | Subkategori di bawah kategori. |
| `Content.php` | Konten portal: tipe, akses, status, berkas, URL, scope `published()`/`visibleTo()`. |
| `Announcement.php` | Pengumuman + scope `published()`. |
| `ActivityLog.php` | Pencatatan aktivitas (`record()`). |
| `Setting.php` | Pengaturan situs + cache (`allCached()`). |

### 2.6 `app/Providers/`

| Berkas | Fungsi |
|---|---|
| `AppServiceProvider.php` | Paginasi Bootstrap 5 + membagikan variabel `$site` (pengaturan) ke semua view. |

### 2.7 `app/Support/`

| Berkas | Fungsi |
|---|---|
| `FileStorage.php` | Simpan/hapus/cek berkas di disk privat `storage/app/private/contents`. |
| `Slug.php` | Pembuat slug unik. |
| `Drive/DriveFetcher.php` | Mengunduh berkas Google Drive berdasarkan ID. |
| `Drive/DownloadedFile.php` | Objek hasil unduhan (nama, mime, ukuran, isi). |

---

## 3. `routes/`

| Berkas | Fungsi |
|---|---|
| `web.php` | Semua rute: portal, pencarian, sitemap/robots, login, admin, profil. |
| `console.php` | Registrasi perintah console/penjadwalan. |

---

## 4. `resources/views/` — tampilan Blade

### 4.1 Layout

| Berkas | Fungsi |
|---|---|
| `components/layouts/portal.blade.php` | Layout publik: meta SEO/OG, favicon, CSS/JS, header, nav, footer. |
| `components/layouts/admin.blade.php` | Layout panel admin: sidebar, topbar, area konten. |
| `components/layouts/auth.blade.php` | Layout halaman login (panel kiri + kartu form). |

### 4.2 Portal publik (`portal/`)

| Berkas | Fungsi |
|---|---|
| `home.blade.php` | Beranda: hero + background foto pegawai, panduan 3 langkah, kategori, pengumuman, konten terbaru. |
| `about.blade.php` | Halaman "Tentang" (profil, visi misi, kontak). |
| `search.blade.php` | Halaman hasil pencarian. |
| `categories/index.blade.php` | Daftar semua kategori. |
| `categories/show.blade.php` | Isi kategori + legenda akses + filter. |
| `contents/show.blade.php` | Detail konten: pratinjau PDF/gambar, unduh, salin tautan, info. |
| `announcements/index.blade.php` | Daftar pengumuman. |
| `announcements/show.blade.php` | Detail pengumuman. |

### 4.3 Admin (`admin/`)

| Berkas | Fungsi |
|---|---|
| `dashboard.blade.php` | Dashboard statistik untuk administrator. |
| `overview.blade.php` | Ringkasan untuk pengguna non-admin. |
| `categories/index|create|edit|form.blade.php` | Daftar & form kategori. |
| `subcategories/index|create|edit|form.blade.php` | Daftar & form subkategori. |
| `contents/index|create|edit|form.blade.php` | Daftar & form konten (form dipakai bersama create/edit). |
| `announcements/index|create|edit|form.blade.php` | Daftar & form pengumuman. |
| `users/index|create|edit|form.blade.php` | Daftar & form pengguna. |
| `logs/index.blade.php` | Log aktivitas + filter + tombol ekspor CSV. |
| `settings/index.blade.php` | Form pengaturan situs. |
| `profile/edit.blade.php` | Edit profil & ganti kata sandi. |

### 4.4 Komponen (`components/`)

| Berkas | Fungsi |
|---|---|
| `portal/header.blade.php` | Topstrip + logo + nama portal + tombol masuk/akun. |
| `portal/nav.blade.php` | Menu navigasi utama (Beranda, Kategori, Pengumuman, Masterlink, Tentang). |
| `portal/footer.blade.php` | Footer: logo BPS, alamat, navigasi, kontak, copyright. |
| `portal/category-card.blade.php` | Kartu kategori di beranda. |
| `portal/content-row.blade.php` | Baris konten pada daftar (termasuk tombol "Terkunci" untuk tamu). |
| `portal/empty-state.blade.php` | Tampilan "data kosong" yang konsisten. |
| `admin/sidebar.blade.php` | Sidebar admin (logo BPS, menu, item non-aktif). |
| `admin/topbar.blade.php` | Topbar admin (breadcrumb, notifikasi, menu akun). |
| `admin/flash.blade.php` | Pesan sukses/error. |
| `admin/errors.blade.php` | Ringkasan error validasi. |
| `icon.blade.php` | Wrapper ikon Lucide (`<x-icon name="..." />`). |

### 4.5 Lain-lain

| Berkas | Fungsi |
|---|---|
| `auth/login.blade.php` | Form login. |
| `errors/403|404|419|500|503.blade.php` | Halaman error kustom. |
| `sitemap.blade.php` | Template XML `sitemap.xml`. |
| `welcome.blade.php` | Halaman bawaan Laravel (tidak dipakai). |

---

## 5. `public/` — aset yang diakses browser

| Berkas | Fungsi |
|---|---|
| `index.php` | Front controller Laravel. |
| `.htaccess` | Rewrite Apache (Laragon). |
| `css/app.css` | **Seluruh desain sistem**: variabel warna, layout, komponen, responsif. |
| `js/app.js` | Sidebar mobile, flash, toggle sandi, **live search**, salin tautan. |
| `images/logo-bps-mark.png` | Logo BPS (mark) untuk header/sidebar/favicon. |
| `images/logo-bps-nunukan.png` | Logo BPS Kabupaten Nunukan (lockup). |
| `images/background.jpeg` | Foto pegawai untuk background hero. |
| `images/banner-spbu.jpg` | Gambar banner/OG image. |
| `images/kantor-bps-nunukan.jpg` | Foto kantor (background halaman login). |
| `vendor/bootstrap.min.css` | Bootstrap 5 lokal. |
| `vendor/bootstrap.bundle.min.js` | JS Bootstrap lokal. |
| `vendor/lucide.min.js` | Ikon Lucide lokal. |
| `favicon.ico`, `favicon-16.png`, `favicon-32.png`, `apple-touch-icon.png` | Favicon dari logo BPS. |

---

## 6. `database/`

| Berkas | Fungsi |
|---|---|
| `migrations/0001_01_01_*` | Tabel bawaan Laravel (users, cache, jobs). |
| `migrations/2026_01_01_000001_create_categories_table.php` | Tabel kategori. |
| `migrations/2026_01_01_000002_create_subcategories_table.php` | Tabel subkategori. |
| `migrations/2026_01_01_000003_create_contents_table.php` | Tabel konten. |
| `migrations/2026_01_01_000004_create_announcements_table.php` | Tabel pengumuman. |
| `migrations/2026_01_01_000005_create_activity_logs_table.php` | Tabel log aktivitas. |
| `migrations/2026_01_01_000006_create_settings_table.php` | Tabel pengaturan. |
| `migrations/2026_11_26_000001_add_file_source_to_contents_table.php` | Kolom sumber berkas (drive/upload). |
| `seeders/DatabaseSeeder.php` | Pemanggil seeder utama. |
| `seeders/AdminUserSeeder.php` | Akun admin awal. |
| `seeders/InventorySeeder.php` | Data inventaris awal (8 kategori, 12 subkategori, 127 konten). **Jangan dijalankan ulang setelah konten diedit.** |
| `factories/UserFactory.php` | Factory user untuk test. |
| `database.sqlite` | Basis data SQLite lokal/test (tidak dipakai produksi). |

---

## 7. `tests/`

| Berkas | Fungsi |
|---|---|
| `TestCase.php` | Kelas dasar test. |
| `Feature/AuthTest.php` | Login, logout, akun nonaktif, rate limit. |
| `Feature/PortalAccessTest.php` | Akses konten publik/internal, draf, pencarian, indikator terkunci. |
| `Feature/AdminCrudTest.php` | CRUD kategori, subkategori, konten, pengumuman, pengguna. |
| `Feature/AccountAndHardeningTest.php` | Profil, ganti sandi, header keamanan. |
| `Feature/DriveMigrationTest.php` | Migrasi berkas Drive & penyajian berkas. |
| `Feature/PortalEnhancementsTest.php` | Saran pencarian, sitemap, robots, ekspor CSV. |
| `Unit/ExampleTest.php`, `Feature/ExampleTest.php` | Contoh test bawaan. |

---

## 8. `config/`

Konfigurasi Laravel: `app.php`, `auth.php`, `cache.php`, `database.php`,
`filesystems.php`, `logging.php`, `mail.php`, `queue.php`, `services.php`,
`session.php`. Ubah di sini bila menyangkut perilaku framework, bukan tampilan.

---

## 9. `storage/`

| Lokasi | Fungsi |
|---|---|
| `storage/app/private/contents/` | **35 berkas PDF internal (150,9 MB)** — tidak masuk Git. |
| `storage/logs/laravel.log` | Log aplikasi. |
| `storage/framework/cache|sessions|views/` | Cache, sesi, dan view terkompilasi. |
| `storage/app/public/` | Area publik (jika ada unggahan publik). |

---

## 10. `scripts/`

| Berkas | Fungsi |
|---|---|
| `start-dev.ps1` | Menyalakan MySQL port 3307 + `php artisan serve`. |
| `backup.ps1` | Backup database + berkas konten ke ZIP, retensi 14 hari. |
| `verify-stage5.ps1`, `verify-stage6.ps1` | Skrip verifikasi tahap pengembangan. |

---

## 11. `docs/`

Dokumentasi tahapan pengembangan: inventaris, UI/UX, setup, autentikasi,
CRUD admin, migrasi Drive, finalisasi, refresh tampilan, panduan pengguna,
serta dokumen ini.

---

## 12. `_migration/`

Skrip dan data hasil crawl situs lama (Google Sites): `crawl.py`,
`inventory.json`, `links.json`, `pages.json`, `embeds.json`, dsb. Disimpan
sebagai jejak migrasi; tidak dipakai saat aplikasi berjalan.

---

## Cheat sheet — "mau ubah X, buka Y"

| Ingin mengubah | Buka berkas |
|---|---|
| Warna, font, jarak, tampilan | `public/css/app.css` |
| Perilaku interaktif (menu, live search, salin tautan) | `public/js/app.js` |
| Teks & susunan beranda | `resources/views/portal/home.blade.php` |
| Menu navigasi atas | `resources/views/components/portal/nav.blade.php` |
| Header / logo / tombol masuk | `resources/views/components/portal/header.blade.php` |
| Footer | `resources/views/components/portal/footer.blade.php` |
| Halaman kategori | `resources/views/portal/categories/show.blade.php` |
| Halaman detail konten | `resources/views/portal/contents/show.blade.php` |
| Halaman login | `resources/views/auth/login.blade.php` + `components/layouts/auth.blade.php` |
| Dashboard admin | `resources/views/admin/dashboard.blade.php` |
| Form tambah/ubah konten | `resources/views/admin/contents/form.blade.php` |
| Sidebar admin | `resources/views/components/admin/sidebar.blade.php` |
| Tambah/ubah rute | `routes/web.php` |
| Aturan validasi | `app/Http/Requests/` |
| Logika konten (akses, status, URL) | `app/Models/Content.php` |
| Teks pengaturan situs (nama, alamat, kontak) | Panel admin → Pengaturan, atau `app/Models/Setting.php` |
| Ganti gambar/logo | `public/images/` |
| Backup data | `scripts/backup.ps1` |
| Konfigurasi DB/`APP_KEY` | `.env` |
