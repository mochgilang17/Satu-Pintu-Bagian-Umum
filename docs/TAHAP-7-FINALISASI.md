# Tahap 7 — Finalisasi, Penguatan, dan Serah Terima

Dokumen ini mencatat pekerjaan penyelesaian portal SPBU BPS Kabupaten Nunukan:
perbaikan fungsional terakhir, penguatan keamanan, verifikasi menyeluruh, dan
bahan serah terima.

## 1. Ringkasan Perubahan

### 1.1 Profil dan kata sandi mandiri

Sebelumnya hanya administrator yang dapat mengubah kata sandi pengguna melalui
menu Pengguna. Pada tahap ini ditambahkan halaman **Profil Saya** yang dapat
diakses semua pengguna terautentikasi:

| Rute | Nama rute | Fungsi |
|---|---|---|
| `GET /admin/profil` | `admin.profile.edit` | Form identitas + kata sandi + aktivitas sendiri |
| `PUT /admin/profil` | `admin.profile.update` | Ubah nama dan email |
| `PUT /admin/profil/kata-sandi` | `admin.profile.password` | Ubah kata sandi (wajib kata sandi saat ini) |

Ketentuan kata sandi baru: minimal 8 karakter, dikonfirmasi, dan berbeda dari
kata sandi lama. Setiap perubahan dicatat pada log aktivitas.

### 1.2 Ringkasan portal untuk pengguna biasa

Pengguna dengan peran `user` kini memiliki halaman `GET /admin/ringkasan`
(`admin.overview`) berisi statistik publik, daftar kategori beserta jumlah
konten publik/internal, pengumuman terbaru, dan konten terbaru.

Middleware `admin` tidak lagi menghasilkan 403 mentah untuk pengguna biasa;
mereka diarahkan ke ringkasan portal dengan pesan informatif. Tamu tetap
diarahkan ke halaman masuk.

### 1.3 Statistik dashboard berbasis data nyata

Angka pada dashboard admin sebelumnya memuat teks tetap yang tidak selalu benar.
Sekarang seluruh keterangan dihitung dari basis data:

- kategori aktif dari total kategori;
- jumlah kategori yang benar-benar memiliki subkategori;
- jumlah berkas lokal dan sisa tautan Drive yang belum dimigrasi;
- jumlah administrator dari total pengguna;
- jumlah pengumuman terbit dan draf.

### 1.4 Keamanan

- Middleware baru `SecurityHeaders` menambahkan:
  `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`,
  `Referrer-Policy: strict-origin-when-cross-origin`,
  `Permissions-Policy: camera=(), microphone=(), geolocation=()`,
  `X-Permitted-Cross-Domain-Policies: none`, dan HSTS saat HTTPS.
- `public/robots.txt` melarang perayapan `/admin`, `/login`, `/logout`, dan
  `/pencarian`.
- Halaman galat kustom: 403, 404 (sudah ada), serta 419, 500, dan 503 (baru).

### 1.5 Bahasa dan dokumentasi

- Ditambahkan `lang/id/validation.php`, `lang/id/auth.php`,
  `lang/id/pagination.php`, dan `lang/id/actions.php` agar pesan validasi
  bawaan Laravel tampil dalam Bahasa Indonesia.
- `.env.example` disesuaikan untuk produksi (`APP_ENV=production`,
  `APP_DEBUG=false`, `LOG_LEVEL=warning`, `MAIL_FROM_ADDRESS` instansi, tanpa
  konfigurasi Vite).
- `README.md` diganti dari templat Laravel menjadi panduan proyek: instalasi,
  basis data, migrasi berkas Drive, akun awal, pengujian, keamanan, dan
  langkah produksi.

## 2. Verifikasi

### 2.1 Pengujian otomatis

```
php artisan test --compact
Tests: 83 passed (280 assertions)
```

Cakupan baru pada tahap ini (`tests/Feature/AccountAndHardeningTest.php`):
akses profil, pembaruan identitas, keunikan email, perubahan kata sandi
(kasus benar/salah/tidak dikonfirmasi), login dengan kata sandi baru, header
keamanan, halaman 404 kustom, keterbacaan halaman galat, `robots.txt`, dan
statistik dashboard.

Dua pengujian lama disesuaikan karena pengguna biasa kini diarahkan ke
ringkasan portal, bukan menerima 403.

### 2.2 Uji jalur HTTP dengan data produksi

Server dijalankan pada `http://127.0.0.1:8123` dan diuji dengan basis data
`spbu_portal` yang berisi data sebenarnya.

| Permintaan | Hasil |
|---|---|
| `GET /` | 200 |
| `GET /login` | 200 |
| `GET /kategori` | 200 |
| `GET /tentang` | 200 |
| `GET /pengumuman` | 200 |
| `GET /pencarian?q=laporan` | 200 |
| `GET /robots.txt` | 200 |
| `GET /alamat-tidak-ada` | 404 (halaman kustom) |
| `GET /admin` (tamu) | 302 → `/login` |
| `POST /login` (admin) | 200 → `/admin` |
| `GET /admin/profil` | 200 |
| `GET /admin/ringkasan` | 200 |
| `GET /admin/konten` | 200 |
| `GET /admin/kategori` | 200 |
| `GET /admin/pengguna` | 200 |
| `GET /admin/pengaturan` | 200 |
| `GET /admin/log` | 200 |
| `GET /admin/pengumuman` | 200 |
| `GET /konten/struktur-organisasi-bps-nunukan` | 200 |
| `GET /konten/struktur-organisasi-bps-nunukan/berkas` | 200, `application/pdf`, 523.964 bita |
| `GET /konten/daftar-pegawai-bps-kabupaten-nunukan` (tamu) | 302 → `/login` (konten internal terlindungi) |

### 2.3 Kondisi data saat serah terima

| Data | Jumlah |
|---|---|
| Kategori | 8 |
| Subkategori | 12 |
| Konten | 127 (127 terbit, 0 draf) |
| Konten akses internal | 55 |
| Berkas lokal tersimpan | 35 |
| Konten dengan tautan Drive belum dimigrasi | 45 |
| Pengumuman | 0 |
| Pengguna | 1 administrator |

## 3. Hal yang Wajib Dilakukan Saat Serah Terima

1. **Ganti kata sandi administrator bawaan** melalui **Profil Saya → Ubah kata
   sandi**. Kredensial awal hanya untuk pengujian.
2. Buat akun pengguna nyata sesuai kebutuhan instansi; jangan menggunakan akun
   bersama.
3. Isi pengumuman hanya jika sudah ada informasi resmi. Portal sengaja
   menampilkan keadaan kosong yang jelas selama belum ada pengumuman.
4. Tentukan kebijakan pencadangan untuk basis data dan
   `storage/app/private/contents/`.
5. Jika seluruh berkas harus tersimpan lokal, ekspor manual tautan Google
   Docs/Sheets/Folder yang tersisa, lalu unggah melalui formulir konten.

## 4. Batasan yang Diketahui

- **45 tautan Drive belum lokal**: 19 folder, 13 Google Docs, 10 Google Sheets,
  2 tautan folderview, dan 1 tautan lain. Perintah `files:fetch` hanya menangani
  tautan berkas langsung (`drive.google.com/file/d/…`), bukan Docs/Sheets/Folder.
- **1 konten tanpa berkas dan tanpa tautan**: hanya berisi deskripsi.
- **Pengumuman masih kosong**: belum ada data resmi yang dapat dimasukkan tanpa
  mengarang isi.
- **Unggahan berkas** dibatasi MIME dan ukuran sesuai konfigurasi validasi;
  berkas besar perlu diunggah satu per satu.

## 5. Perintah Operasional

```bash
# Pengembangan
powershell -ExecutionPolicy Bypass -File scripts/start-dev.ps1

# Migrasi basis data
php artisan migrate

# Impor inventaris awal (hanya sekali, sebelum admin menyunting konten)
php artisan db:seed

# Unduh berkas Drive yang masih berupa tautan langsung
php artisan files:fetch

# Pengujian
php artisan test

# Produksi
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 6. Berkas yang Ditambahkan atau Diubah pada Tahap Ini

```
app/Http/Controllers/Admin/ProfileController.php   (baru)
app/Http/Middleware/SecurityHeaders.php            (baru)
app/Http/Middleware/EnsureUserIsAdmin.php          (diubah)
app/Http/Controllers/Admin/DashboardController.php (diubah)
bootstrap/app.php                                  (diubah)
routes/web.php                                     (diubah)
resources/views/admin/profile/edit.blade.php       (baru)
resources/views/admin/overview.blade.php           (baru)
resources/views/admin/dashboard.blade.php          (diubah)
resources/views/components/admin/sidebar.blade.php (diubah)
resources/views/components/admin/topbar.blade.php  (diubah)
resources/views/components/portal/header.blade.php (diubah)
resources/views/errors/419.blade.php               (baru)
resources/views/errors/500.blade.php               (baru)
resources/views/errors/503.blade.php               (baru)
lang/id/validation.php                             (baru)
lang/id/auth.php                                   (baru)
lang/id/pagination.php                             (baru)
public/robots.txt                                  (baru)
tests/Feature/AccountAndHardeningTest.php          (baru)
tests/Feature/AuthTest.php                         (disesuaikan)
tests/Feature/AdminCrudTest.php                    (disesuaikan)
.env.example                                       (diubah)
README.md                                          (ditulis ulang)
docs/PANDUAN-PENGGUNA.md                           (baru)
docs/TAHAP-7-FINALISASI.md                         (dokumen ini)
```
