# Tahap 6 — Migrasi Berkas Google Drive ke Penyimpanan Portal

> Tanggal: 26 November 2026
> Status: **Selesai & terverifikasi** — 35 berkas dipindahkan (150,9 MB), 70 tes lulus (232 asersi).

---

## 1. Ringkasan

Sebelumnya seluruh 127 konten menunjuk ke Google Drive. Kini **35 berkas PDF** (semua tautan `drive.google.com/file/d`) sudah terunduh, tersimpan di penyimpanan privat, dan disajikan portal lewat rute terproteksi `files.show`.

| Keadaan data | Jumlah |
|---|---|
| Total konten | 127 |
| Berkas tersimpan di portal (`file_path` terisi) | **35** |
| Masih hanya tautan Drive | 45 |
| Tanpa berkas & tanpa tautan (hanya deskripsi) | 47 |
| Ukuran total berkas | **150,9 MB** (terbesar 22,4 MB) |

Rincian 45 tautan Drive yang **tidak** dipindahkan (sengaja, karena bukan berkas biasa):

| Bentuk tautan | Jumlah | Alasan |
|---|---|---|
| Folder Drive (`drive.google.com/drive/folders/…`) | 19 | tidak ada berkas tunggal untuk diunduh |
| Google Docs (`docs.google.com/document/d/…`) | 13 | perlu ekspor format; masih dapat dibuka daring |
| Google Sheets (`docs.google.com/spreadsheets/d/…`) | 10 | idem (data pegawai — sesuai keputusan tahap 1 tetap berupa tautan) |
| Folderview (`docs.google.com/folderview?id=…`) | 2 | folder |
| Berkas tanpa `drive_id` terdeteksi | 1 | tautan bukan pola `file/d` |

---

## 2. Berkas yang dibuat/diubah

### Baru

| Berkas | Fungsi |
|---|---|
| `app/Support/Drive/DownloadedFile.php` | objek hasil unduhan (path sementara, nama, ekstensi, ukuran, MIME) + `dispose()` |
| `app/Support/Drive/DriveFetcher.php` | pengunduh Drive tanpa pustaka tambahan (stream PHP + `usercontent`, deteksi HTML/izin, validasi ID) |
| `app/Console/Commands/FetchDriveFiles.php` | perintah `php artisan files:fetch` |
| `database/migrations/2026_11_26_000001_add_file_source_to_contents_table.php` | kolom `file_source`, `file_fetched_at` |
| `scripts/verify-stage6.ps1` | verifikasi HTTP manual tahap 6 |
| `tests/Feature/DriveMigrationTest.php` | **15 tes** migrasi berkas |

### Diubah

| Berkas | Perubahan |
|---|---|
| `app/Support/FileStorage.php` | `putFromFile()`, `path()` — simpan berkas dari direktori sementara |
| `app/Models/Content.php` | `targetUrl()` kini **mengutamakan berkas lokal**; tambah `hasStoredFile()`, `hasDriveTrace()`; cast `file_fetched_at` |
| `app/Http/Controllers/Portal/FileController.php` | izin unduh berdasarkan keberadaan berkas, bukan `content_type` (perbaikan bug) |
| `app/Http/Controllers/Admin/ContentController.php` | isi `file_source`/`file_fetched_at`; filter daftar berdasarkan ketersediaan berkas |
| `resources/views/portal/contents/show.blade.php` | tombol **Unduh berkas** + tautan Drive sebagai sekunder; label jenis tautan (spreadsheet/folder); badge "Tersedia di portal"; ID Drive tidak lagi ditampilkan |
| `resources/views/admin/contents/index.blade.php` | kolom & filter **Berkas** (Lokal / Drive) |
| `resources/views/admin/contents/form.blade.php` | info berkas tersimpan + sumber (Drive/unggahan) + waktu |

---

## 3. Perintah

```powershell
$env:PATH = "D:\laragon\bin\php\php-8.3.16-Win32-vs16-x64;" + $env:PATH

php artisan migrate --force        # kolom file_source, file_fetched_at
php artisan files:fetch --dry-run  # cek tanpa menyimpan
php artisan files:fetch            # unduh & simpan (hanya drive.google.com/file/d)
```

Opsi perintah `files:fetch`:

| Opsi | Arti |
|---|---|
| `--id=ID` | hanya satu berkas tertentu |
| `--limit=N` | batasi jumlah konten yang diproses |
| `--dry-run` | unduh ke sementara, laporkan, tidak menyimpan |
| `--force` | unduh ulang walau berkas lokal sudah ada |
| `--max-mb=N` | batas ukuran (bawaan 50 MB) |
| `--all` | ikutkan Docs/Sheets/Folder (bawaan tidak) |

Perintah bersifat **idempoten**: berkas yang sudah ada dilewati (`SKIP`) kecuali `--force`.

---

## 4. Hasil eksekusi

```
Memproses 35 konten…
Ringkasan: 35 unduh, 0 lewat, 0 gagal unduh, 0 melebihi batas ukuran.
```

Semua 35 berkas ber-MIME `application/pdf`, total **150,9 MB**, tersimpan di `storage/app/private/contents/`. Nama berkas asli (dari `Content-Disposition` Drive) dipertahankan sebagai `file_name`, sedangkan path penyimpanan acak 40 karakter + ekstensi.

Contoh:

| Judul | Berkas asli | Ukuran |
|---|---|---|
| Struktur Organisasi BPS Nunukan | `Struktur Organisasi BPS Nunukan.pdf` | 511,7 KB |
| Peraturan BPS Nomor 4 Tahun 2022 | `Peraturan BPS Nomor 4 Tahun 2022.PDF` | 6,7 MB |
| PMK Nomor 62 Tahun 2023 | `PMK Nomor 62 Tahun 2023.pdf` | 22,4 MB |
| Dinamika Pembangunan Kab. Nunukan 2025 | `DINAMIKA PEMBANGUNAN … 2025.pdf` | 19,6 MB |

---

## 5. Perilaku halaman konten sekarang

1. **Berkas tersedia** → tombol utama **"Unduh berkas"** (`files.show`), nama & ukuran berkas ditampilkan.
2. **Tautan Drive masih ada** → tombol sekunder "Buka di Google Drive" / "Buka spreadsheet" / "Buka folder Drive" (tab baru).
3. **Tanpa berkas & tanpa tautan** (jenis Dokumen) → peringatan "Berkas untuk konten ini belum diunggah."
4. ID Drive **tidak lagi ditampilkan** di halaman publik; jejaknya tetap tersimpan di basis data untuk audit.

`Content::targetUrl()` kini mengembalikan `route('files.show', …)` lebih dulu bila `file_path` ada — jadi tautan internal tidak bergantung pada Drive.

---

## 6. Keamanan berkas

- Berkas berada di `storage/app/private/contents/` — **tidak** dapat diakses langsung lewat URL.
- `files.show` memeriksa berurutan: konten **terbit** (draf → 404) → konten **internal wajib masuk** (tamu → 302 `/login`) → **berkas benar-benar ada** (jika hilang → 404).
- Respons: `Content-Type` dari basis data, `X-Content-Type-Options: nosniff`, `Cache-Control: private`.
- ID Drive divalidasi pola `[A-Za-z0-9_-]{10,}` sebelum membentuk URL — mencegah injeksi path/URL.
- Respons HTML (halaman izin Google) dideteksi dan ditolak, tidak disimpan sebagai "berkas".
- Nama berkas ditampilkan lewat `assertDownload`/header `Content-Disposition`; nama acak mencegah tabrakan & path traversal.

---

## 7. Pengujian

```
php artisan test
```

**Tests: 70 passed (232 assertions)** — 54 sebelumnya + **16 tes Tahap 6**.

| Tes | Yang dipastikan |
|---|---|
| endpoint & ID tidak valid | URL `usercontent` tepat; ID aneh ditolak **tanpa** menyentuh jaringan |
| perintah menyimpan | kolom `file_path`/`file_name`/`mime_type`/`file_size`/`file_source`/`file_fetched_at` terisi, berkas ada di disk |
| `--dry-run` | tidak ada berkas tertulis |
| gagal unduh | konten tidak berubah, tidak ada berkas tersisa |
| melebihi `--max-mb` | ditolak, tidak disimpan |
| berkas sudah ada | dilewati; dengan `--force` diganti |
| filter bawaan | hanya tautan `file/d` diproses, spreadsheet dilewati |
| `--id` | hanya satu konten diproses |
| halaman konten | berkas lokal diutamakan, tautan Drive tetap ada, ID Drive tidak tampil |
| tanpa berkas lokal | memakai tautan eksternal |
| jenis `link` + berkas | tetap dapat diunduh (regresi bug) |
| berkas hilang di disk | 404 |
| unduh PDF | 200 + `Content-Disposition` benar |

### Verifikasi manual (`scripts/verify-stage6.ps1`)

```
LOGIN -> 200 /admin
struktur-organisasi-bps-nunukan   -> 200 | unduh=True | drive=False | badge=True
    Publik, PDF dari Drive : 200 attachment; filename="Struktur Organisasi BPS Nunukan.pdf"
peraturan-bps-nomor-4-tahun-2022  -> 200 | unduh=True | drive=False | badge=True
    PDF besar (6.7 MB) : 200 attachment; filename="Peraturan BPS Nomor 4 Tahun 2022.PDF"
pmk-nomor-62-tahun-2023           -> 200 | unduh=True | drive=False | badge=True
    PDF terbesar (22.4 MB) : 200 attachment; filename="PMK Nomor 62 Tahun 2023.pdf"
sheet (internal, tamu)            -> 302 (dialihkan ke /login)
ADMIN /admin/konten?berkas=lokal  -> 200 | 35 data
ADMIN /admin/konten?berkas=drive  -> 200 | 45 data
PORTAL / /kategori /pengumuman /tentang /pencarian -> 200
```

Pemeriksaan tambahan: konten internal tanpa masuk → 302; konten tidak dikenal → 404; `internal_with_file=1`, `drive_only=45`, `no_source=1`.

---

## 8. Bug yang ditemukan & diperbaiki

`FileController::show()` semula mensyaratkan `content_type === 'document'`. Padahal 35 konten hasil migrasi tetap bertipe `link` (jenis tautan asli), sehingga tombol "Unduh berkas" tampil tetapi unduhan selalu **404**. Izin unduh kini didasarkan pada **keberadaan berkas** (`hasStoredFile()`), bukan pada jenis konten. Ditambahkan tes regresi `test_stored_file_is_downloadable_even_when_type_is_link`.

---

## 9. Langkah berikut (Tahap 7)

1. **Pengumuman nyata** — isi dari data resmi (belum ada; tetap 0 agar tidak ada data palsu).
2. Opsional: ekspor Google Docs/Sheets ke PDF/XLSX lalu unggah, bila diinginkan seluruh berkas lokal.
3. Pemeriksaan akhir menyeluruh (semua rute, aksesibilitas, responsif) + dokumentasi serah terima.
4. Ganti kata sandi admin bawaan `admin@spbu.local`.
