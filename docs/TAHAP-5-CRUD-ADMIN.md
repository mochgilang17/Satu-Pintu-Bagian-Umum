# Tahap 5 — CRUD Admin, Unggah Berkas, dan Log Aktivitas

> Tanggal: 26 November 2026
> Status: **Selesai & terverifikasi** — 54 tes lulus (173 asersi), verifikasi manual HTTP lulus.

---

## 1. Cakupan tahap

Seluruh menu pada sidebar admin kini menjadi tautan aktif (tidak ada lagi menu "Belum tersedia"):

| Menu | Rute | Fungsi |
|---|---|---|
| Kategori | `admin.categories.*` | daftar + cari, tambah, ubah, hapus (terproteksi) |
| Subkategori | `admin.subcategories.*` | daftar + filter kategori, tambah, ubah, hapus (terproteksi) |
| Konten | `admin.contents.*` | daftar + filter (kategori/jenis/status/akses), tambah, ubah, hapus |
| Pengumuman | `admin.announcements.*` | daftar + cari/status, tambah, ubah, hapus |
| Pengguna | `admin.users.*` | daftar + filter peran, tambah, ubah, hapus (terproteksi diri sendiri) |
| Pengaturan Situs | `admin.settings.*` | ubah identitas instansi + visi/misi |
| Log Aktivitas | `admin.logs.index` | daftar + filter tindakan/modul/tanggal/pencarian |
| *(portal)* Berkas | `files.show` | unduh berkas terproteksi dari disk privat |

---

## 2. Berkas yang dibuat/diubah

### Dukungan (baru)

| Berkas | Fungsi |
|---|---|
| `app/Support/Slug.php` | `Slug::make($teks, $tabel, $abaikanId)` — slug unik otomatis, tidak pernah menimpa slug lama |
| `app/Support/FileStorage.php` | simpan/hapus/cek berkas pada disk **privat** (`local`) |

### Form Request (baru) — `app/Http/Requests/Admin/`

| Berkas | Aturan utama |
|---|---|
| `CategoryRequest.php` | nama wajib (maks 120), slug unik + pola `[a-z0-9-]`, urutan bilangan bulat |
| `SubcategoryRequest.php` | kategori induk wajib + `exists`, nama wajib, slug unik |
| `ContentRequest.php` | kategori wajib, subkategori **wajib berasal dari kategori terpilih**, jenis menentukan isian wajib, unggahan PDF/Office/CSV/TXT maks 10 MB |
| `AnnouncementRequest.php` | judul wajib, isi wajib, slug unik, status `draft/published` |
| `UserRequest.php` | email unik, kata sandi wajib saat tambah, `min:8` + konfirmasi |
| `SettingsRequest.php` | `site_name` wajib, email berformat valid, panjang maks per kolom |

Semua `authorize()` memaksa `$this->user()->isAdmin()` — form tidak dapat disubmit oleh pengguna biasa walau rutenya dibuka.

### Kontroler (baru) — `app/Http/Controllers/`

| Berkas | Aksi |
|---|---|
| `Admin/CategoryController.php` | `index` `create` `store` `edit` `update` `destroy` `subcategoriesJson` |
| `Admin/SubcategoryController.php` | `index` `create` `store` `edit` `update` `destroy` |
| `Admin/ContentController.php` | `index` `create` `store` `edit` `update` `destroy` |
| `Admin/AnnouncementController.php` | `index` `create` `store` `edit` `update` `destroy` |
| `Admin/UserController.php` | `index` `create` `store` `edit` `update` `destroy` |
| `Admin/SettingController.php` | `index` `update` |
| `Admin/ActivityLogController.php` | `index` |
| `Portal/FileController.php` | `show` — unduh berkas terproteksi |

### Tampilan (baru) — `resources/views/admin/`

```
admin/categories/{index,create,edit,form}.blade.php
admin/subcategories/{index,create,edit,form}.blade.php
admin/contents/{index,create,edit,form}.blade.php
admin/announcements/{index,create,edit,form}.blade.php
admin/users/{index,create,edit,form}.blade.php
admin/settings/index.blade.php
admin/logs/index.blade.php
components/admin/errors.blade.php     ← ringkasan error validasi
```

### Diubah

| Berkas | Perubahan |
|---|---|
| `routes/web.php` | 33 rute admin + `files.show` + `admin.categories.subcategories` (JSON subkategori) |
| `public/css/app.css` | `.panel-body.p-3/p-4` agar padding util Bootstrap menang atas default `.panel-body` |
| `tests/Feature/AdminCrudTest.php` | **31 tes baru** |

---

## 3. Rute admin

```
GET    /admin                              admin.dashboard
GET    /admin/kategori                     admin.categories.index
GET    /admin/kategori/tambah              admin.categories.create
POST   /admin/kategori                     admin.categories.store
GET    /admin/kategori/{category}/ubah     admin.categories.edit
PUT    /admin/kategori/{category}          admin.categories.update
DELETE /admin/kategori/{category}          admin.categories.destroy
GET    /admin/kategori/{category}/subkategori   admin.categories.subcategories (JSON)

GET    /admin/subkategori[/...]            admin.subcategories.*
GET    /admin/konten[/...]                 admin.contents.*
GET    /admin/pengumuman[/...]             admin.announcements.*
GET    /admin/pengguna[/...]               admin.users.*
GET|PUT /admin/pengaturan                 admin.settings.index / admin.settings.update
GET    /admin/log                          admin.logs.index
GET    /konten/{content}/berkas            files.show
```

Seluruh rute berada dalam grup `middleware(['auth', 'admin'])`, prefix `admin`, name `admin.`.
Pemetaan model memakai **slug** (`getRouteKeyName()`), kecuali pengguna yang memakai `id`.

---

## 4. Aturan bisnis & keamanan yang diterapkan

1. **Otorisasi berlapis** — `auth` → `admin` (role) → `active` (akun nonaktif diblokir) → `authorize()` pada tiap Form Request.
2. **CSRF** otomatis pada seluruh form (`@csrf` + `@method`).
3. **Validasi** seluruh input; pesan galat berbahasa Indonesia; atribut isian dinormalisasi.
4. **Slug unik** dibangkitkan otomatis; slug lama tidak pernah ditimpa saat judul diubah.
5. **Unggahan berkas**
   - hanya untuk `content_type=document`;
   - aturan `mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,csv,txt` + `max:10240` (10 MB);
   - disimpan ke `storage/app/private/contents/` (disk `local`, **tidak dapat diakses langsung peramban**);
   - mengunggah berkas baru otomatis mengganti & menghapus berkas lama;
   - mengubah jenis ke non-dokumen menghapus berkas beserta kolomnya.
6. **Akses berkas** (`files.show`): hanya konten terbit → konten internal wajib masuk → hanya tipe dokumen → hanya bila berkas benar-benar ada. `Cache-Control: private, no-store` + `X-Content-Type-Options: nosniff`.
7. **Draf** tidak pernah tampil di portal maupun dapat diunduh (404).
8. **Relasi wajib**: subkategori harus berasal dari kategori yang dipilih pada konten yang sama.
9. **Hapus berlindung**
   - kategori berisi konten/subkategori → ditolak;
   - subkategori berisi konten → ditolak;
   - pengguna tidak dapat menghapus akunnya sendiri;
   - minimal satu administrator harus tersisa.
10. **Audit** — setiap `create/update/delete` pada kategori, subkategori, konten, pengumuman, pengguna, serta pengaturan situs dicatat ke `activity_logs` (nama pengguna, IP, user agent, subjek).

---

## 5. Pengujian

```
php artisan test
```

**Tests: 54 passed (173 assertions)** — 23 tes Tahap 4 + **31 tes Tahap 5** (`tests/Feature/AdminCrudTest.php`).

Cakupan tes baru:

| Kelompok | Contoh tes |
|---|---|
| Otorisasi | tamu dialihkan ke `/login`; pengguna biasa menerima 403 pada 6 halaman admin |
| Render | 8 halaman daftar + 5 form tambah tampil 200 |
| Kategori | tambah (slug otomatis + log), validasi nama wajib, ubah, hapus ditolak bila berisi konten |
| Subkategori | tambah berhasil; subkategori lintas kategori ditolak |
| Konten | tautan (wajib URL), informasi (wajib isi & tampil di portal), dokumen (wajib berkas), jenis berkas salah ditolak, unggah + unduh, unduh internal wajib masuk, draf 404, ubah, hapus (soft delete + berkas ikut terhapus) |
| Pengumuman | tambah tampil di portal; draf tidak tampil & 404 |
| Pengguna | tambah (kata sandi ter-hash), konfirmasi wajib, tidak dapat menghapus diri sendiri, ubah tanpa mengganti kata sandi |
| Pengaturan | simpan + terbaca di portal, `site_name` wajib, misi terpisah per baris |
| Log | tampil dan dapat difilter |

---

## 6. Verifikasi manual (server dev `127.0.0.1:8123`, MySQL 5.7 `:3307`)

Skrip: `scripts/verify-stage5.ps1` (dapat dijalankan ulang; otomatis membersihkan data uji).

```
LOGIN                  -> 200 /admin
HALAMAN /admin                   -> 200
HALAMAN /admin/kategori          -> 200
HALAMAN /admin/kategori/tambah   -> 200
HALAMAN /admin/subkategori       -> 200
HALAMAN /admin/subkategori/tambah-> 200
HALAMAN /admin/konten            -> 200
HALAMAN /admin/konten/tambah     -> 200
HALAMAN /admin/pengumuman        -> 200
HALAMAN /admin/pengumuman/tambah -> 200
HALAMAN /admin/pengguna          -> 200
HALAMAN /admin/pengguna/tambah   -> 200
HALAMAN /admin/pengaturan        -> 200
HALAMAN /admin/log               -> 200
POST /admin/kategori             -> 200 /admin/kategori        (berhasil, redirect ke daftar)
POST /admin/konten               -> 200 /admin/konten/dokumen-uji-tahap-5/ubah
UNDUH /konten/.../berkas         -> 200 | attachment; filename=laporan-uji.pdf
HALAMAN /konten/...              -> 200
PORTAL / /kategori /pengumuman /tentang /pencarian -> 200
HAPUS /admin/konten/...          -> 200 /admin/konten
HAPUS /admin/kategori/...        -> 200 /admin/kategori
```

Pascaverifikasi: `categories=8`, `subcategories=12`, `contents=127`, `users=1` (data asli tidak berubah), `storage/app/private/contents/` kosong, 4 entri log baru dari aksi uji tercatat.

---

## 7. Catatan & langkah berikut

- **Sebagian Tahap 6 sudah tuntas** pada tahap ini: unggahan berkas tervalidasi MIME/ukuran, penyimpanan privat, dan rute unduh terproteksi (`files.show`) sehingga tombol **"Unduh berkas"** pada portal sudah berfungsi.
- **Belum dikerjakan** (masuk Tahap 6 lanjutan):
  1. migrasi 36 berkas fisik dari Google Drive ke `storage/app/private/contents/` (masih dilakukan manual);
  2. penanganan `drive_id`/tautan Drive pada tampilan konten (kolom sudah tersimpan, tampilan tautan lama dipertahankan sementara);
  3. pengumuman nyata (saat ini 0 — sengaja, tidak ada data palsu yang disisipkan).
- Data uji pada skrip verifikasi selalu dibersihkan otomatis.
- `InventorySeeder` **tidak boleh** dijalankan ulang setelah admin mulai menyunting konten.
