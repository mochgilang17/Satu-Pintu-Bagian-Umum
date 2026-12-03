# TAHAP 1 — LAPORAN INVENTARISASI & RANCANGAN SISTEM
## Portal SPBU BPS Kabupaten Nunukan

| | |
|---|---|
| **Proyek** | Dashboard SPBU BPS Kabupaten Nunukan |
| **Sumber migrasi** | https://sites.google.com/view/spbu-6504/home |
| **Tanggal inventarisasi** | 1 Februari 2026 |
| **Status** | Selesai — menunggu persetujuan sebelum Tahap 2 (coding) |
| **Lampiran** | [`LAMPIRAN-A-INVENTARIS.md`](./LAMPIRAN-A-INVENTARIS.md) · [`_migration/inventory.json`](../_migration/inventory.json) |

---

## 1. Ringkasan Eksekutif

Website lama adalah Google Sites dengan **36 halaman** yang dapat diakses publik, memuat **8 kategori utama**, **12 subkategori**, **127 butir konten** (126 tautan/dokumen + 1 konten teks), serta **36 berkas Google Drive** yang disematkan langsung di halaman.

Struktur navigasi Google Sites lama **tidak konsisten**: beberapa kategori utama ternyata hanya berupa tautan ke halaman kategori lain (mis. submenu "Kearsipan" berada di bawah "Keuangan dan Anggaran"), dan ada halaman yatim (orphan) yang hanya bisa dicapai dari menu "More". Sistem baru akan menormalkan struktur ini menjadi **8 kategori utama yang setara**, tanpa menghilangkan satu pun konten.

**Temuan paling penting untuk keamanan:** 55 dari 127 konten bersifat internal (data kepegawaian, surat masuk, SPM, DIPA, BMN, dsb.). Pada Google Sites lama, konten ini terlindung hanya dengan ikon 🔒 dan sebagian berupa folder Drive privat. Sistem baru akan menegakkannya dengan **autentikasi + otorisasi di sisi server**.

**Temuan paling penting untuk migrasi file:** dari 56 tautan Drive yang diaudit, **50 dapat diakses publik** dan **6 memerlukan login** (5 folder privat + 1 tautan tidak valid). File asli **belum** dapat diunduh otomatis karena Drive memblokir unduhan terprogram. Karena itu migrasi Tahap 8 akan menggunakan **pendekatan hybrid**: tautan Drive dipertahankan sebagai `external_url` sampai file asli diserahkan pengelola, lalu diunggah ke storage aplikasi. **Tidak ada file yang dikarang atau diganti dengan data fiktif.**

---

## 2. Metodologi Inventarisasi

| Langkah | Tindakan | Hasil |
|---|---|---|
| 1 | Ambil HTML halaman beranda, ekstrak pohon navigasi dari atribut `data-nav-level` | 71 item navigasi (mengandung duplikasi akibat menu "More") |
| 2 | Crawl BFS seluruh tautan internal `/view/spbu-6504/*` | 36 halaman unik |
| 3 | Ekstrak area `role="main"` per halaman, pisahkan dari header/footer/nav | Blok teks + tautan per halaman |
| 4 | Ekstrak blok sematan Drive (`data-embed-doc-id`, `aria-label`) | 36 berkas embedded |
| 5 | Ekstrak iframe non-Drive (YouTube, Maps, Spreadsheet) | 6 sematan |
| 6 | Normalisasi tautan `google.com/url?q=...` menjadi URL asli | 106 tautan eksternal unik |
| 7 | Audit status akses setiap tautan Drive (deteksi redirect ke `accounts.google.com` / "Request access") | 50 PUBLIC, 5 LOGIN_REQUIRED, 1 HTTP error |
| 8 | Uji HTTP seluruh tautan eksternal | 100 responsif, 5 tidak dapat diverifikasi robot, 1 error |
| 9 | Validasi silang data (slug unik, relasi subkategori valid, duplikasi) | 0 relasi yatim, 1 duplikasi sah (WhatsApp VIRA di 2 kategori) |

**Alat inventarisasi** tersimpan di `_migration/` dan dapat dijalankan ulang kapan pun untuk verifikasi:

| Berkas | Fungsi |
|---|---|
| `crawl.py` | Pengambil halaman + ekstraktor navigasi/konten |
| `crawl_all.py` | Crawler BFS seluruh halaman → `pages.json` |
| `embeds.py` | Ekstraktor berkas Drive tersemat → `embeds.json` |
| `check_links.py` | Uji HTTP tautan eksternal → `links.json` |
| `audit_drive.py` | Audit hak akses Drive → `drive_audit.json` |
| `inventory.json` | **Sumber tunggal data migrasi** |
| `gen_appendix.py` | Generator Lampiran A |

> Catatan: HTML mentah disimpan di `_migration/cache/` sebagai bukti audit. Folder ini **tidak** ikut ke produksi.

---

## 3. Inventarisasi Struktur Navigasi Lama

### 3.1 Pohon navigasi sebagaimana tampil di Google Sites

```
SPBU
├── Home
├── Kepegawaian
│   ├── Data Pegawai
│   ├── Struktur Organisasi dan Statistik Kepegawaian
│   ├── Layanan Kepegawaian
│   │   ├── Alur Tugas Belajar
│   │   ├── Alur Izin Belajar
│   │   ├── Disiplin Kepegawaian
│   │   ├── Kelengkapan Pembuatan KARIS/KARSU
│   │   ├── Kelengkapan Kenaikan Pangkat
│   │   ├── Konseling
│   │   └── Usul Gelar
│   ├── Matriks Beban Kerja 2026        (tautan spreadsheet)
│   └── SAPA "360"
│       ├── Indikator Penilaian
│       ├── Sertifikat
│       ├── Lembar Kerja
│       └── Link Penilaian Pegawai
├── Keuangan dan Anggaran
│   ├── (Pedoman Administrasi Keuangan 🔒)
│   ├── (Kartu Kendali SPM 🔒)
│   ├── (SBM, SHKS 🔒)
│   ├── (DIPA/POK 🔒)
│   ├── (Digitalisasi SPM 2026)
│   ├── (SPI 🔒)
│   ├── (E-Monev Bappenas)
│   └── Kearsipan                     ← KATEGORI UTAMA, salah tempat di menu
│       └── Format Dokumen
├── Kehumasan
│   ├── Pedoman dan SOP
│   ├── Media Sosial
│   ├── (Matriks Beban Kerja HumPro)
│   └── (Digitalisasi)
├── Hukum dan Organisasi              ← KATEGORI UTAMA, salah tempat di menu
│   ├── (Peraturan Kepegawaian)
│   ├── (Peraturan Keuangan)
│   ├── (Peraturan SAKIP)
│   ├── (Peraturan Tentang Organisasi BPS)
│   ├── (Kepka Mitra Statistik)
│   └── (Peraturan Lain)
├── Persediaan dan BMN                ← KATEGORI UTAMA, salah tempat di menu
├── Perlengkapan dan Rumah Tangga
│   ├── (Form Saran Pengembangan Kantor)
│   └── Tentang Pegawai Outsourcing
│       ├── (Laporan Penyedia)
│       ├── (Database Pegawai)
│       └── (Jadwal Satpam)
├── Masterlink
│   ├── (Database Mitra 2026 dan Yang Terblacklist)
│   └── (Bahan Paparan Pimpinan)
├── Inovasi                           ← halaman yatim, konten kosong
└── SENSUS EKONOMI 2026               ← halaman yatim, menempel di bawah Outsourcing
    ├── Bidang Administrasi dan Hubungan Masyarakat      (kosong)
    ├── Bidang Teknis Pendataan dan Manajemen Lapangan   (judul saja)
    ├── Bidang Pengolahan, Teknologi Informasi dan Diseminasi (judul saja)
    └── Bidang Analisis, Kualitas Data dan Manajemen Risiko   (judul saja)
```

Tanda `( )` = item tanpa halaman sendiri, hanya berupa tautan eksternal atau berkas tersemat.
Tanda 🔒 = ditandai terkunci di situs lama.

### 3.2 Masalah struktur yang dinormalkan

| # | Masalah pada situs lama | Penanganan di sistem baru |
|---|---|---|
| 1 | "Kearsipan" adalah kategori utama tetapi diletakkan sebagai submenu Keuangan | Dijadikan kategori utama setara (urutan 3) |
| 2 | "Hukum dan Organisasi" diletakkan sebagai submenu Kehumasan | Dijadikan kategori utama setara (urutan 5) |
| 3 | "Persediaan dan BMN" diletakkan sebagai submenu Kehumasan | Dijadikan kategori utama setara (urutan 6) |
| 4 | "Inovasi" dan "Sensus Ekonomi 2026" hanya dapat diakses lewat menu "More" | Dipindahkan ke Masterlink sebagai subkategori |
| 5 | Konten 🔒 hanya dilindungi ikon, bukan hak akses | Ditegakkan dengan `access_level` + middleware |
| 6 | Tidak ada fitur pencarian | Ditambahkan pencarian lintas judul/deskripsi/kategori |
| 7 | Tidak ada pengumuman terstruktur | Ditambahkan modul Pengumuman |
| 8 | Tidak ada log aktivitas | Ditambahkan Activity Log |

**Prinsip:** tidak ada kategori, subkategori, atau konten yang dihapus. Perubahan hanya berupa **penataan ulang posisi** dan **penambahan atribut keamanan**.

---

## 4. Inventarisasi Kategori (8 Kategori)

| # | Kategori | Slug | Ikon (Lucide) | Sub | Konten |
|---|---|---|---|---|---|
| 1 | Kepegawaian | `kepegawaian` | `users` | 4 | 20 |
| 2 | Keuangan dan Anggaran | `keuangan-dan-anggaran` | `wallet` | 0 | 8 |
| 3 | Kearsipan | `kearsipan` | `archive` | 1 | 16 |
| 4 | Kehumasan | `kehumasan` | `megaphone` | 2 | 11 |
| 5 | Hukum dan Organisasi | `hukum-dan-organisasi` | `scale` | 0 | 26 |
| 6 | Persediaan dan BMN | `persediaan-dan-bmn` | `package` | 0 | 11 |
| 7 | Perlengkapan dan Rumah Tangga | `perlengkapan-dan-rumah-tangga` | `building-2` | 1 | 4 |
| 8 | Masterlink | `masterlink` | `link-2` | 4 | 31 |
| | **TOTAL** | | | **12** | **127** |

Deskripsi resmi tiap kategori **dikutip dari teks situs lama**, bukan dikarang. Lihat `inventory.json` → `categories[].description`.

---

## 5. Inventarisasi Subkategori (12 Subkategori)

| Kategori | Subkategori | Slug | Sumber halaman lama |
|---|---|---|---|
| Kepegawaian | Data Pegawai | `data-pegawai` | `/kepegawaian/data-pegawai` |
| Kepegawaian | Struktur Organisasi dan Statistik Kepegawaian | `struktur-organisasi-dan-statistik-kepegawaian` | `/kepegawaian/struktur-organisasi-dan-statistik-kepegawaian` |
| Kepegawaian | Layanan Kepegawaian | `layanan-kepegawaian` | `/kepegawaian/layanan-kepegawaian` |
| Kepegawaian | SAPA "360" | `sapa-360` | `/kepegawaian/sapa-360` |
| Kearsipan | Format Dokumen 2026 | `format-dokumen-2026` | `/kearsipan/format-dokumen` |
| Kehumasan | Pedoman dan SOP | `pedoman-dan-sop` | `/kehumasan/pedoman-dan-sop` |
| Kehumasan | Media Sosial | `media-sosial` | `/kehumasan/media-sosial` |
| Perlengkapan dan RT | Tentang Pegawai Outsourcing | `tentang-pegawai-outsourcing` | `/perlengkapan-dan-rumah-tangga/tentang-pegawai-outsourching` |
| Masterlink | Database Mitra 2026 dan Yang Terblacklist | `database-mitra-2026` | `/masterlink/database-mitra-2026-dan-yang-terblacklist` |
| Masterlink | Bahan Paparan Pimpinan | `bahan-paparan-pimpinan` | `/bahan-paparan` |
| Masterlink | Sensus Ekonomi 2026 | `sensus-ekonomi-2026` | `/se2026` |
| Masterlink | Inovasi | `inovasi` | `/inovasi` |

> Halaman lama `Layanan Kepegawaian` memiliki 7 anak halaman (Alur Tugas Belajar, Alur Izin Belajar, Disiplin, KARIS/KARSU, Kenaikan Pangkat, Konseling, Usul Gelar). Anak-anak ini **tidak** dijadikan subkategori terpisah, melainkan **konten** di dalam subkategori `layanan-kepegawaian` — agar kedalaman navigasi portal tetap maksimal 2 tingkat (kategori → subkategori) dan tidak membingungkan pengguna.

---

## 6. Inventarisasi Konten (127 Butir)

Rincian lengkap per kategori ada di **[Lampiran A](./LAMPIRAN-A-INVENTARIS.md)**. Ringkasan komposisi:

| Jenis konten | Jumlah | Keterangan |
|---|---|---|
| `link` | 126 | Tautan eksternal: Google Docs/Sheets/Drive folder, formulir, aplikasi kedinasan, media sosial, YouTube |
| `info` | 1 | Teks naratif (Indikator Penilaian SAPA "360") |
| `file` | 0 | **Belum ada** — file akan diunggah ke storage aplikasi pada Tahap 8 setelah file asli diserahkan |

| Tingkat akses | Jumlah |
|---|---|
| `public` | 72 |
| `internal` | 55 |

### 6.1 Konten yang ditandai 🔒 pada situs lama → `internal`

Tujuh butir yang secara eksplisit diberi ikon kunci pada beranda lama:

1. Pedoman Administrasi Keuangan
2. Kartu Kendali SPM
3. SBM, SHKS
4. DIPA/POK
5. SPI
6. Surat Masuk
7. Arsip BMN dan Persediaan — **tidak memiliki URL tujuan** (lihat Temuan)

Selain itu, konten yang secara sifat memuat data pegawai/internal juga ditetapkan `internal`: Data Pegawai, Database Pegawai (Outsourcing), Database Mitra 2026, Matriks Beban Kerja (3 varian), Surat Masuk, Penomoran, Tata Naskah Dinas, SK KPA, SK Kepala, format dokumen dinas, formulir persediaan/BMN, formulir SAPA "360", dan spreadsheet internal Masterlink.

### 6.2 Konten yang tetap `public`

Peraturan perundang-undangan (Perpres, PP, PMK, Perka BPS, Perban, Kepka), pedoman media sosial, akun media sosial resmi, video tutorial/testimoni, bahan paparan pimpinan, aplikasi kedinasan publik (SAKTI, SPANINT, ASN Digital, Jafung, dll.), serta formulir pengembangan kantor.

---

## 7. Inventarisasi Berkas (36 Berkas Tersemat)

Berkas tersemat tersebar pada 12 halaman. Sebagian besar berupa PDF; satu berkas Excel.

| Halaman asal | Jumlah | Berkas |
|---|---|---|
| `/home` | 1 | SK Tim Aksi Perubahan.pdf |
| `/kepegawaian/data-pegawai` | 1 | Daftar Pegawai_20250608142419.xlsx |
| `/kepegawaian/layanan-kepegawaian/alur-tugas-belajar` | 1 | ALUR PENGAJUAN TUGAS BELAJAR ASN BPS.pdf |
| `/kepegawaian/layanan-kepegawaian/alur-izin-belajar` | 1 | ALUR PENGAJUAN IZIN BELAJAR ASN.pdf |
| `/kepegawaian/layanan-kepegawaian/disiplin-kepegawaian` | 1 | HUKUMAN DISIPLIN PEGAWAI TERKAIT KEKURANGAN JAM KERJA_Rev.pdf |
| `/kepegawaian/layanan-kepegawaian/kelengkapan-pembuatan-kariskarsu` | 1 | B-197 Pembuatan Karis Karsu di Aplikasi My ASN (1).pdf |
| `/kepegawaian/layanan-kepegawaian/kelengkapan-kenaikan-pangkat` | 2 | Syarat KP Pilihan.pdf · Syarat KP Reguler.pdf |
| `/kepegawaian/layanan-kepegawaian/konseling` | 1 | Tim pelayanan konseling pegawai BPS Nunukan.pdf |
| `/kepegawaian/layanan-kepegawaian/usul-gelar` | 1 | Alur Pengajuan Usul Gelar PNS.pdf |
| `/kepegawaian/struktur-organisasi-dan-statistik-kepegawaian` | 1 | Struktur Organisasi BPS Nunukan.pdf |
| `/hukum-dan-organisasi` | 20 | Perpres 11/2024 · Peraturan BKN 6/2022 · Peraturan BPS 3/2024 · Peraturan BPS 4/2022 · PP 94/2021 · Kepka 182/2024 · SE Kepala BKN 16/2023 · SE Kepala BPS 2/2024 · PMK 210/2022 · PMK 62/2023 · PMK 119/2023 · Perka BPS 165/2024 · Perka BPS 115/2024 · Permen 53/2014 · Peraturan Kepala BPS 3/2022 · Perpres 86/2007 · Peraturan BPS 7/2020 · PP 51/1999 · Perka BPS 5/2023 · Kepka Mitra Statistik 2024 |
| `/bahan-paparan` | 5 | Dinamika Pembangunan 2025 · Kontribusi Tenaga Kerja 2025 · Langkah Strategis SE2026 · Peran BPS dalam DTSEN 2026 · Perkembangan Harga Januari 2025 |

Semua ID Drive tercatat di `embeds.json` dan `inventory.json` (`drive_id`), sehingga dapat diunduh ulang secara manual oleh pengelola.

### 7.1 Sematan non-berkas

| Halaman | Jenis | Tautan |
|---|---|---|
| `/home` | Peta kantor | `maps-api-ssl.google.com` (koordinat 4.09109, 117.699318) |
| `/home` | YouTube | Tutorial SPBU — `youtube.com/watch?v=uMezCynTrjo` |
| `/home` | YouTube | Testimoni SPBU — `youtube.com/watch?v=IzV0ZER9ddc` |
| `/kepegawaian/sapa-360` | YouTube | Video Tutorial SAPA "360" — `youtube.com/watch?v=I9iNJHb7JsU` |
| `/kepegawaian/sapa-360/lembar-kerja` | Spreadsheet | Lembar Kerja |
| `/masterlink/database-mitra-2026...` | Spreadsheet | Database Mitra 2026 |
| `/se2026` | Spreadsheet | SE20266504 |

---

## 8. Audit Status Tautan & Akses

### 8.1 Hasil audit tautan Drive (56 tautan)

| Status | Jumlah | Tindakan |
|---|---|---|
| `PUBLIC` — dapat dibuka tanpa login | 50 | Dipertahankan sebagai `external_url` |
| `LOGIN_REQUIRED` — dialihkan ke halaman login Google | 5 | Dipertahankan, ditandai `internal`, dan **dicari padanan publiknya** |
| `ERROR` — bukan tautan Drive yang valid | 1 | Tautan formulir (`docs.google.com/forms/...`), bukan berkas — valid, hanya salah klasifikasi oleh skrip audit |

**Lima folder privat** pada beranda lama:

| Folder | Padanan publik yang ditemukan |
|---|---|
| Pedoman Administrasi Keuangan | Folder `13or-wbduoZ9zGYm3vlkKUm_FYurdYL5W` (PUBLIC) di halaman kategori |
| Kartu Kendali SPM | Folder `1DQH3J9RcqHgS2RyYOCP8fJxp_Ey9tlpZ` (PUBLIC) |
| DIPA/POK | Folder `1s7ckoGHaN98_9L_OeZrLA6pmVV02nCZc` (PUBLIC) |
| SPI | Folder `1PVzVhxG3hA2sXBL6olG0bOVDuyJxnLr_` (PUBLIC) |
| Surat Masuk | Dokumen `1dngStS7Z8TNygEkNrexPECn4GTqVX1X2` (PUBLIC) |

Karena padanan publik tersedia, migrasi akan memakai **tautan publik dari halaman kategori**, bukan tautan privat dari beranda. Ini memperbaiki 5 tautan rusak tanpa mengubah maksud konten.

### 8.2 Tautan eksternal non-Drive yang tidak dapat diverifikasi robot

| Tautan | Penyebab | Status |
|---|---|---|
| `monsakti.kemenkeu.go.id` | Koneksi diputus server (proteksi bot) | `UNVERIFIED` |
| `backoffice.bps.go.id` | Koneksi ditolak | `UNVERIFIED` |
| `monev.bps.go.id` | Koneksi diputus server | `UNVERIFIED` |
| `sinergi.web.bps.go.id` | Koneksi diputus server | `UNVERIFIED` |
| `sipecut.bps.go.id` | Koneksi diputus server | `UNVERIFIED` |

Kelima tautan ini **tetap dimigrasikan apa adanya** dan ditandai `UNVERIFIED` pada data. Sistem akan menampilkan penanda "tautan belum diverifikasi" di admin, bukan menghapus atau menggantinya. Verifikasi final dilakukan manual oleh pengelola saat Tahap 8.

### 8.3 Aset visual

Logo BPS pada situs lama dilayani dari `sites.google.com/sitesv-images-rt/...` yang mengembalikan **403 Forbidden** untuk permintaan non-browser. Logo tidak dapat diambil otomatis. **Tindakan:** pengelola menyiapkan berkas logo resmi BPS (PNG/SVG) untuk diunggah melalui menu Pengaturan Portal. Sampai berkas tersedia, sistem menampilkan penanda teks "BPS" bergaya tipografis — bukan logo karangan.

---

## 9. Temuan Masalah Konten Lama

| # | Temuan | Dampak | Rencana |
|---|---|---|---|
| 1 | `/inovasi` tidak memiliki konten teks (hanya gambar) | Halaman kosong | Subkategori tetap dibuat dengan deskripsi dari menu; admin melengkapi |
| 2 | `/se2026/bidang-administrasi-dan-hubungan-masyarakat` kosong total | Halaman kosong | Konten dibuat sebagai penanda, diisi admin |
| 3 | 3 halaman bidang SE2026 lain hanya berisi judul | Halaman kosong | idem |
| 4 | `/perlengkapan-dan-rumah-tangga/tentang-pegawai-outsourching` hanya berisi judul | Halaman kosong | Konten 3 butir (Laporan Penyedia, Database Pegawai, Jadwal Satpam) tetap dimigrasikan |
| 5 | "Arsip BMN dan Persediaan 🔒" tidak memiliki URL | Tautan mati | Dimigrasikan sebagai konten `info` bertanda "menunggu tautan dari pengelola" |
| 6 | Sertifikat SAPA "360" sebagian "masih belum tersedia" | Tautan belum lengkap | Dimigrasikan apa adanya, ditandai `draft` |
| 7 | Salah ketik pada situs lama: "Digilasisasi", "Kapka", "Outsourching", "Karisu" | Kualitas data | Judul dinormalkan ejaannya, teks asli disimpan di `description` |
| 8 | Dua butir "WhatsApp VIRA" identik di Kehumasan dan Masterlink | Duplikasi sah (konteks beda) | Keduanya dipertahankan |

---

## 10. Rancangan Struktur Aplikasi

### 10.1 Peta situs portal pengguna

```
/                                   Beranda (hero, pencarian, 8 kategori, pengumuman, terbaru)
/kategori/{slug}                    Detail kategori (deskripsi, subkategori, dokumen, tautan)
/konten/{slug}                      Detail konten (judul, jenis, kategori, tanggal, tombol buka/unduh)
/cari?q=&kategori=&jenis=           Pencarian + filter kategori & jenis konten
/pengumuman                         Daftar pengumuman terbit
/pengumuman/{slug}                  Detail pengumuman
/profil                             Profil pengguna (butuh login)
/masuk  /lupa-password              Autentikasi
```

### 10.2 Peta situs admin

```
/admin                              Dashboard (6 kartu statistik + aktivitas terakhir)
/admin/kategori                     CRUD kategori (urut, ikon, status aktif)
/admin/subkategori                  CRUD subkategori (relasi ke kategori)
/admin/konten                       CRUD konten (jenis, kategori, subkategori, publikasi)
/admin/dokumen                      Unggah/ganti/hapus berkas + deskripsi
/admin/pengumuman                   CRUD + publikasi pengumuman
/admin/pengguna                     CRUD pengguna + role + status aktif
/admin/pengaturan                   Identitas portal + profil + ganti password
/admin/log-aktivitas                Riwayat aktivitas (filter aksi & pengguna)
```

### 10.3 Aturan akses

| Aktor | Hak |
|---|---|
| Tamu (belum login) | Beranda, kategori, konten `public` & berstatus `published`, pencarian, pengumuman terbit, halaman masuk |
| User (login) | Semua di atas **+** konten `internal` yang `published`, profil, keluar |
| Admin (login) | Semua di atas **+** seluruh `/admin/*`, termasuk konten `draft` |

Penegakan berlapis: **middleware `auth`** → **middleware `role:admin`** → **query scope `published`** → **policy `access_level`** → **route unduhan bertanda tangan**. Konten `draft` **tidak pernah** masuk hasil pencarian pengguna biasa.

### 10.4 Rancangan basis data

Enam tabel sesuai spesifikasi, dengan tambahan kolom yang dibutuhkan fitur:

```
users
  id, name, email (unique), password, role[admin|user],
  is_active, last_login_at, remember_token, timestamps

categories
  id, name, slug (unique), description, icon, color,
  sort_order, is_active, timestamps

subcategories
  id, category_id FK->categories (cascade),
  name, slug, description, sort_order, is_active, timestamps
  UNIQUE(category_id, slug)

contents
  id, category_id FK->categories (restrict),
  subcategory_id FK->subcategories (nullOnDelete),
  title, slug (unique), description,
  content_type[link|file|info],
  file_path, file_name, file_size, mime_type,
  external_url, body,
  access_level[public|internal],
  status[draft|published],
  published_at, views_count,
  created_by FK->users, updated_by FK->users (nullOnDelete),
  timestamps, softDeletes
  INDEX(category_id, status), INDEX(content_type), FULLTEXT(title, description)

announcements
  id, title, slug (unique), excerpt, body,
  status[draft|published], published_at,
  is_pinned, created_by FK->users, updated_by FK->users, timestamps

activity_logs
  id, user_id FK->users (nullOnDelete), user_name (snapshot),
  action, subject_type, subject_id, description,
  ip_address, user_agent, created_at
  INDEX(user_id), INDEX(action), INDEX(created_at)
```

**Alasan penambahan kolom di luar spesifikasi minimum:**

| Kolom | Alasan |
|---|---|
| `contents.access_level` | Menegakkan 55 konten internal yang di situs lama hanya diberi ikon 🔒 |
| `contents.file_name/file_size/mime_type` | Menampilkan metadata berkas & memvalidasi tipe unduhan |
| `contents.published_at` | Mengurutkan "konten terbaru" secara bermakna |
| `contents.views_count` | Statistik dashboard |
| `contents.deleted_at` | Soft delete agar penghapusan konten tidak permanen (aturan "jangan hapus tanpa alasan") |
| `categories.color` | Aksen warna kartu kategori tanpa mengubah identitas BPS |
| `users.is_active` | Fitur "menonaktifkan akun" pada spesifikasi |
| `activity_logs.user_name` | Log tetap terbaca meski akun dihapus |

### 10.5 Rancangan struktur kode

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/LoginController.php
│   │   ├── Portal/{HomeController,CategoryController,ContentController,
│   │   │            SearchController,AnnouncementController,ProfileController}.php
│   │   ├── Admin/{DashboardController,CategoryController,SubcategoryController,
│   │   │            ContentController,DocumentController,AnnouncementController,
│   │   │            UserController,SettingController,ActivityLogController}.php
│   │   └── FileController.php            ← unduhan terproteksi
│   ├── Middleware/{EnsureRoleIs.php, EnsureUserIsActive.php}
│   ├── Requests/Admin/{StoreCategoryRequest, UpdateCategoryRequest, …}.php
│   └── Policies/ContentPolicy.php
├── Models/{User,Category,Subcategory,Content,Announcement,ActivityLog}.php
├── Services/{DocumentService.php, ActivityLogger.php, PortalSetting.php}
└── Support/helpers.php

resources/views/
├── layouts/{portal.blade.php, admin.blade.php, auth.blade.php}
├── components/
│   ├── portal/{header,footer,category-card,content-card,search-bar,pagination,
│   │           announcement-item,breadcrumb,empty-state,icon}.blade.php
│   └── admin/{sidebar,topbar,stat-card,table-toolbar,form-field,
│              delete-modal,status-badge,flash}.blade.php
├── portal/{home,category,content,search,announcement,profile}.blade.php
├── admin/{dashboard,categories,subcategories,contents,documents,
│         announcements,users,settings,logs}/…
└── auth/{login,forgot-password,reset-password}.blade.php

resources/{css/app.css, js/app.js}
public/assets/{logo, css, js}
database/{migrations,seeders,factories}
routes/{web.php, auth.php}
storage/app/private/dokumen/            ← berkas tidak dapat diakses langsung via URL
```

### 10.6 Rancangan UI/UX

**Identitas visual**

| Token | Nilai | Asal |
|---|---|---|
| Biru utama | `#1E6C93` | Warna primer situs lama (`rgba(30,108,147,1)`) |
| Biru tua | `#0F3F58` | Turunan untuk header/footer |
| Biru muda | `#E8F1F6` | Latar kartu terpilih |
| Abu latar | `#F5F7F9` | Latar halaman |
| Abu garis | `#DDE3E8` | Border, pemisah |
| Teks utama | `#212121` | Warna teks situs lama |
| Teks sekunder | `#5A6B76` | — |
| Font | Plus Jakarta Sans (400/500/600/700) | Google Fonts |
| Ikon | Lucide (stroke 1.75px) | — |
| Radius | 10px kartu, 8px input | — |
| Shadow | Hanya 1 level halus pada kartu terangkat; tanpa shadow pada tabel | — |

**Prinsip desain** (menghindari kesan template AI generik):

1. **Header instansional bergaya pita**, bukan header SaaS: garis aksen biru 3px di atas, logo + nama instansi + nama unit vertikal, navigasi horizontal di bawahnya dengan indikator aktif berupa garis bawah tipis.
2. **Kartu kategori bernomor** (01–08) dengan ikon garis, bukan kartu gradien berwarna-warni.
3. **Tipografi dokumen**: judul halaman memakai ukuran sedang (28–32px) dengan *letter-spacing* rapat, bukan hero raksasa.
4. **Tanpa gradient dekoratif**, tanpa blob, tanpa ilustrasi 3D.
5. **Tabel admin rapat dan tenang**: header abu muda, tanpa zebra, garis horizontal tipis, aksi berupa ikon teks.
6. **Sidebar admin 248px** dengan grup menu berlabel, item aktif ditandai batang biru kiri.
7. Animasi dibatasi pada transisi `opacity/transform` 150ms untuk dropdown dan modal.

**Responsivitas**

| Breakpoint | Perilaku |
|---|---|
| ≥1200px | Grid kategori 4 kolom, sidebar admin tetap |
| 992–1199px | Grid kategori 3 kolom, sidebar admin dapat dilipat |
| 768–991px | Grid kategori 2 kolom, sidebar admin menjadi off-canvas |
| <768px | Grid 1 kolom, navigasi menjadi drawer, tabel admin berubah menjadi daftar kartu |

---

## 11. Rencana Migrasi Konten (Tahap 8)

| Kelompok | Jumlah | Metode |
|---|---|---|
| Kategori | 8 | Seeder dari `inventory.json` |
| Subkategori | 12 | Seeder dari `inventory.json` |
| Konten bertautan Drive/Docs | 106 | Seeder `external_url` apa adanya |
| Konten aplikasi kedinasan & media sosial | 20 | Seeder `external_url` apa adanya |
| Konten teks | 1 | Seeder `body` |
| Berkas fisik | 36 | **Manual**: pengelola mengunduh dari Drive lalu mengunggah via `/admin/dokumen`; setelah itu admin mengubah `content_type` konten terkait menjadi `file` |

**Alasan berkas tidak diotomatiskan:** Google Drive memblokir unduhan terprogram untuk berkas privat, dan mengunduh paksa berkas publik berisiko melanggar kebijakan akses. Selain itu, spesifikasi menegaskan agar file dipindahkan "setelah mendapatkan file aslinya". Seeder akan menyediakan kolom `drive_id` agar penelusuran berkas saat unggah manual mudah dilakukan.

**Jaminan tidak ada data hilang:** seeder bersifat idempoten (`updateOrCreate` berdasarkan `slug`), sehingga dapat dijalankan berulang tanpa menggandakan data.

---

## 12. Rencana Pengujian (Tahap 9)

| # | Skenario | Kriteria lulus |
|---|---|---|
| 1 | Login admin & user | Berhasil masuk, diarahkan ke dashboard/beranda sesuai role |
| 2 | User membuka `/admin` | 403 |
| 3 | Tamu membuka konten `internal` | Diarahkan ke halaman masuk |
| 4 | Tamu membuka konten `draft` | 404 |
| 5 | CRUD kategori/subkategori/konten/pengumuman/pengguna | Semua operasi tersimpan, tervalidasi, dan tercatat di log |
| 6 | Unggah berkas valid (PDF/DOCX/XLSX/PPTX) | Tersimpan di storage privat, dapat diunduh |
| 7 | Unggah berkas berbahaya (`.php`, MIME dipalsukan) | Ditolak validasi |
| 8 | Unduh berkas tanpa login | Ditolak |
| 9 | Pencarian kata kunci + filter | Hasil relevan, hanya konten `published` |
| 10 | Pengumuman `draft` | Tidak tampil di portal |
| 11 | Responsif 375px / 768px / 1440px | Tanpa scroll horizontal, navigasi berfungsi |
| 12 | Seed ulang | Jumlah data tetap 8/12/127 |

---

## 13. Keputusan yang Memerlukan Persetujuan Anda

Sebelum masuk Tahap 2, mohon konfirmasi lima hal berikut:

| # | Keputusan | Usulan saya | Alternatif |
|---|---|---|---|
| 1 | **Penataan ulang kategori** — Kearsipan, Hukum dan Organisasi, serta Persediaan dan BMN dinaikkan menjadi kategori utama setara | Ya, sesuai daftar 8 kategori pada spesifikasi Anda | Pertahankan posisi menu lama |
| 2 | **Konten internal** — 55 butir hanya dapat diakses setelah login | Ya | Tampilkan semua untuk publik |
| 3 | **Berkas fisik** — migrasi manual oleh pengelola, sistem menyediakan `drive_id` sebagai jejak | Ya | Menunggu file diserahkan lebih dulu, seeder menandai `draft` |
| 4 | **Logo BPS** — disediakan pengelola; sementara memakai penanda teks | Ya | Saya cari sumber logo resmi lain |
| 5 | **Data pegawai** — apakah `Data Pegawai` dan `Database Pegawai` tetap ditautkan ke Google Sheets, atau akan dipindahkan ke tabel aplikasi sendiri? | Tetap tautan (fase 1), agar migrasi aman | Bangun modul Data Pegawai tersendiri (menambah lingkup) |

Setelah kelima keputusan ini dikonfirmasi, saya lanjut ke **Tahap 2: Rancangan UI/UX (wireframe & design token)**, lalu **Tahap 3: setup Laravel 12 + database**.

---

## 14. Berkas yang Dihasilkan pada Tahap 1

| Berkas | Isi |
|---|---|
| `docs/TAHAP-1-INVENTARISASI-DAN-RANCANGAN.md` | Dokumen ini |
| `docs/LAMPIRAN-A-INVENTARIS.md` | Daftar lengkap 127 konten + URL |
| `_migration/inventory.json` | Sumber data migrasi (dipakai seeder Tahap 8) |
| `_migration/nav.json` | Pohon navigasi hasil ekstraksi |
| `_migration/pages.json` | Konten 36 halaman |
| `_migration/embeds.json` | 36 berkas tersemat + ID Drive |
| `_migration/links.json` | 106 tautan eksternal + status HTTP |
| `_migration/drive_audit.json` | Hasil audit hak akses Drive |
| `_migration/crawl.py`, `crawl_all.py`, `embeds.py`, `check_links.py`, `audit_drive.py`, `gen_appendix.py` | Skrip inventarisasi (dapat dijalankan ulang) |
| `_migration/cache/` | Bukti audit HTML mentah (tidak untuk produksi) |
