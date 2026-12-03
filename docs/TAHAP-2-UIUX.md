# TAHAP 2 — RANCANGAN UI/UX
## Portal SPBU BPS Kabupaten Nunukan

| | |
|---|---|
| **Status** | Selesai — siap direview |
| **Deliverable** | Design token, spesifikasi komponen, wireframe, prototipe visual |
| **Prototipe** | [`design/preview-portal.html`](../design/preview-portal.html) · [`design/preview-admin.html`](../design/preview-admin.html) |
| **Prinsip** | Modern, minimalis, profesional, terasa sebagai portal instansi — bukan template SaaS |

> **Pembaruan (Tahap 8):** arah desain pada dokumen ini diperbarui oleh
> [`TAHAP-8-REFRESH-TAMPILAN.md`](./TAHAP-8-REFRESH-TAMPILAN.md) — sidebar admin kini gelap dan
> gradien halus dipakai pada tombol/ikon/hero/footer. Palet biru BPS, header dua baris, dan kartu
> kategori bernomor 01–08 tetap dipertahankan.

---

## 1. Arah Desain

Portal ini dipakai pegawai setiap hari untuk mencari dokumen. Karena itu prioritasnya **kecepatan menemukan**, bukan kesan visual yang ramai.

| Aspek | Keputusan |
|---|---|
| Karakter | Tenang, rapi, instansional, rapat |
| Warna | Biru BPS sebagai aksen; sebagian besar permukaan putih/abu |
| Tipografi | Plus Jakarta Sans; hierarki jelas lewat ukuran & ketebalan, bukan warna |
| Ikon | Lucide garis 1.75px, konsisten 18–22px |
| Sudut | 8px input/tombol, 12px kartu |
| Bayangan | Nyaris tidak ada; hanya 1 level untuk elemen terangkat |
| Gradien | Tidak dipakai |
| Animasi | Transisi opacity/transform 150ms pada dropdown, modal, tab |

**Yang sengaja dihindari** (ciri template AI generik):
- Hero dengan gradien ungu-biru dan blob dekoratif.
- Kartu statistik berwarna-warni dengan ikon besar di tengah.
- Ilustrasi 3D isometrik.
- Tombol pill serba membulat.
- Sidebar gelap dengan gradien dan avatar bulat besar.
- Emoji sebagai ikon.

**Yang menjadi ciri khas portal ini:**
- Pita identitas tipis di paling atas berisi nama instansi dan tautan cepat.
- Header dua baris: identitas instansi, lalu navigasi dengan indikator aktif berupa garis bawah 2px.
- Kartu kategori **bernomor 01–08** dengan ikon garis — mengikuti "Daftar Isi" situs lama.
- Blok "Akses cepat" berbentuk daftar bertaut, bukan kartu ikon.
- Tabel admin bergaya dokumen: header abu, garis horizontal tipis, tanpa zebra.

---

## 2. Design Token

### 2.1 Warna

```css
:root {
  /* Merek — diturunkan dari warna primer situs lama rgba(30,108,147,1) */
  --brand-800: #0E3D55;
  --brand-700: #14506E;
  --brand-600: #1E6C93;   /* utama */
  --brand-500: #2A82AD;
  --brand-100: #D6E7F0;
  --brand-50:  #EDF5F9;

  /* Netral */
  --ink-900: #1B2730;     /* judul */
  --ink-700: #33424D;     /* teks isi */
  --ink-500: #5B6B77;     /* teks sekunder */
  --ink-400: #7C8B96;     /* placeholder */
  --line-200: #E2E8EC;    /* garis */
  --line-100: #EEF2F4;
  --surface:  #FFFFFF;
  --bg:       #F4F7F9;

  /* Status */
  --success-600: #1F7A5C;
  --success-50:  #E8F4EF;
  --warning-600: #9A6500;
  --warning-50:  #FBF3E2;
  --danger-600:  #A63232;
  --danger-50:   #FBEBEB;
  --info-600:    #1E6C93;
  --info-50:     #EDF5F9;
}
```

Kontras teks utama terhadap putih: `#1B2730` → 14.8:1 (AAA). Teks sekunder `#5B6B77` → 5.2:1 (AA). Biru `#1E6C93` pada putih → 5.0:1 (AA untuk teks normal).

### 2.2 Tipografi

| Token | Ukuran / line-height | Pemakaian |
|---|---|---|
| `--text-xs` | 12 / 18 | label tabel, meta, badge |
| `--text-sm` | 13 / 20 | teks bantu, breadcrumb |
| `--text-base` | 14 / 22 | isi tabel, navigasi |
| `--text-md` | 15 / 24 | isi artikel |
| `--text-lg` | 18 / 28 | judul kartu |
| `--text-xl` | 22 / 30 | judul seksi |
| `--text-2xl` | 28 / 36 | judul halaman |
| `--text-3xl` | 34 / 42 | judul hero |

Bobot: 400 (isi), 500 (label/nav), 600 (judul kartu/tombol), 700 (judul halaman).
`letter-spacing`: `-0.01em` pada ukuran ≥22px.

### 2.3 Spasi, radius, bayangan

```css
--space-1: 4px;  --space-2: 8px;  --space-3: 12px; --space-4: 16px;
--space-5: 20px; --space-6: 24px; --space-8: 32px; --space-10: 40px;
--space-12: 48px; --space-16: 64px;

--radius-sm: 6px;   /* badge */
--radius-md: 8px;   /* input, tombol */
--radius-lg: 12px;  /* kartu, panel */
--radius-xl: 16px;  /* modal */

--shadow-xs: 0 1px 2px rgba(16,40,55,.06);
--shadow-md: 0 8px 24px rgba(16,40,55,.10);
```

### 2.4 Grid & container

| Breakpoint | Container | Grid kategori | Sidebar admin |
|---|---|---|---|
| ≥1400px | 1240px | 4 kolom | 248px tetap |
| 1200–1399 | 1140px | 4 kolom | 248px tetap |
| 992–1199 | 960px | 3 kolom | 248px, dapat dilipat |
| 768–991 | 720px | 2 kolom | off-canvas |
| <768 | 100% (padding 16px) | 1 kolom | off-canvas |

---

## 3. Wireframe — Portal Pengguna

### 3.1 Beranda (desktop ≥1200px)

```
┌──────────────────────────────────────────────────────────────────────────┐
│ ▔▔▔▔▔▔▔▔▔▔▔ pita biru tua 3px ▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔▔ │
│ BPS Kabupaten Nunukan · Kalimantan Utara        Beranda BPS  |  Email  │
├──────────────────────────────────────────────────────────────────────────┤
│ [LOGO]  SPBU                                      [🔍]  [Masuk]         │
│         Badan Pusat Statistik Kabupaten Nunukan                         │
├──────────────────────────────────────────────────────────────────────────┤
│ Beranda   Kategori ▾   Pengumuman   Masterlink   Tentang                │
│ ───────                                                                 │
├──────────────────────────────────────────────────────────────────────────┤
│                                                                          │
│  PORTAL INTERNAL BAGIAN UMUM                                             │
│  Selamat Datang di Portal SPBU                                           │
│  Pusat Informasi dan Layanan Penunjang Bagian Umum                       │
│  BPS Kabupaten Nunukan                                                   │
│                                                                          │
│  ┌──────────────────────────────────────────────┐  ┌──────────────────┐  │
│  │ 🔍 Cari dokumen, layanan, atau kategori…     │  │ AKSES CEPAT      │  │
│  └──────────────────────────────────────────────┘  │ · Data Pegawai   │  │
│                                                    │ · Kartu Kendali  │  │
│  Populer: Surat Masuk · SBM-SHKS · Kenaikan Pangkat│ · Srikandi       │  │
│                                                    │ · SAKTI          │  │
│                                                    │ · Form Persediaan│  │
│                                                    └──────────────────┘  │
├──────────────────────────────────────────────────────────────────────────┤
│ KATEGORI LAYANAN                                        Lihat semua →    │
│ ┌────────────┐ ┌────────────┐ ┌────────────┐ ┌────────────┐             │
│ │ 01  [ikon] │ │ 02  [ikon] │ │ 03  [ikon] │ │ 04  [ikon] │             │
│ │ Kepegawaian│ │ Keuangan   │ │ Kearsipan  │ │ Kehumasan  │             │
│ │ 20 konten  │ │ 8 konten   │ │ 16 konten  │ │ 11 konten  │             │
│ └────────────┘ └────────────┘ └────────────┘ └────────────┘             │
│ ┌────────────┐ ┌────────────┐ ┌────────────┐ ┌────────────┐             │
│ │ 05         │ │ 06         │ │ 07         │ │ 08         │             │
│ │ Hukum & Org│ │ Persediaan │ │ Perlengkapan│ │ Masterlink │             │
│ └────────────┘ └────────────┘ └────────────┘ └────────────┘             │
├──────────────────────────────────────────────────────────────────────────┤
│ PENGUMUMAN TERBARU (2/3)              │ KONTEN TERBARU (1/3)            │
│ ┌───────────────────────────────────┐ │ ┌─────────────────────────────┐ │
│ │ [Tgl] Judul pengumuman            │ │ │ Matriks Beban Kerja 2026    │ │
│ │       Ringkasan 2 baris…          │ │ │ Kepegawaian · 2 hari lalu   │ │
│ ├───────────────────────────────────┤ │ ├─────────────────────────────┤ │
│ │ [Tgl] Judul pengumuman            │ │ │ Format Dokumen 2026         │ │
│ └───────────────────────────────────┘ │ └─────────────────────────────┘ │
├──────────────────────────────────────────────────────────────────────────┤
│ FOOTER — biru tua                                                        │
│ BPS Kabupaten Nunukan        | Navigasi      | Kontak                    │
│ Jl. Bharatu Muh. Aldy …      | Beranda       | Telp (0556) 2027937       │
│ Nunukan Selatan …            | Kategori      | bps6504@bps.go.id         │
│ ©2025 BPS Kabupaten Nunukan  | Pengumuman    |                           │
└──────────────────────────────────────────────────────────────────────────┘
```

### 3.2 Beranda (mobile <768px)

```
┌──────────────────────────┐
│ pita biru tipis          │
│ [☰] SPBU        [🔍]     │
│     BPS Nunukan          │
├──────────────────────────┤
│ PORTAL INTERNAL          │
│ Selamat Datang di        │
│ Portal SPBU              │
│ Pusat Informasi …        │
│ ┌──────────────────────┐ │
│ │ 🔍 Cari dokumen…     │ │
│ └──────────────────────┘ │
├──────────────────────────┤
│ KATEGORI LAYANAN         │
│ ┌──────────────────────┐ │
│ │ 01 Kepegawaian   20  │ │
│ └──────────────────────┘ │
│ ┌──────────────────────┐ │
│ │ 02 Keuangan       8  │ │
│ └──────────────────────┘ │
│ …                        │
├──────────────────────────┤
│ PENGUMUMAN TERBARU       │
│ …                        │
└──────────────────────────┘
```

### 3.3 Halaman Kategori

```
Breadcrumb: Beranda / Kepegawaian

┌─────────────────────────────────────────────────────────────┐
│ [ikon]  Kepegawaian                                         │
│         Informasi data pegawai, struktur organisasi, …      │
│         20 konten · 4 subkategori · Diperbarui 2 Feb 2026   │
└─────────────────────────────────────────────────────────────┘

┌── Subkategori ──────────────────────────────────────────────┐
│ [Data Pegawai] [Struktur Organisasi] [Layanan] [SAPA "360"] │
└─────────────────────────────────────────────────────────────┘

Filter:  [Semua jenis ▾] [Semua akses ▾]        Urut: [Terbaru ▾]

┌─────────────────────────────────────────────────────────────┐
│ 📄  Syarat Kenaikan Pangkat Pilihan          PDF · 12 Agu 25 │
│     Layanan Kepegawaian · Publik           [Buka] [Unduh]   │
├─────────────────────────────────────────────────────────────┤
│ 🔗  Matriks Beban Kerja 2026                Tautan · Internal│
│     Kepegawaian · Perlu masuk              [Buka tautan]    │
└─────────────────────────────────────────────────────────────┘
```

### 3.4 Halaman Konten

```
Breadcrumb: Beranda / Kepegawaian / Syarat Kenaikan Pangkat Pilihan

┌───────────────────────────────────────────┬──────────────────┐
│ [PDF]  Syarat Kenaikan Pangkat Pilihan    │ INFORMASI        │
│                                           │ Kategori         │
│ Deskripsi konten …                        │ Kepegawaian      │
│                                           │ Subkategori      │
│ ┌───────────────────────────────────────┐ │ Layanan Kepegaw. │
│ │  Pratinjau dokumen (jika PDF publik)  │ │ Jenis   Dokumen  │
│ │                                       │ │ Akses   Publik   │
│ └───────────────────────────────────────┘ │ Diperbarui       │
│                                           │ 12 Agu 2025      │
│ [Buka di tab baru]  [Unduh]               │                  │
└───────────────────────────────────────────┴──────────────────┘
```

---

## 4. Wireframe — Admin Dashboard

### 4.1 Layout

```
┌──────────────┬───────────────────────────────────────────────────────────┐
│ [BPS] SPBU   │ Beranda / Dashboard                        [🔍] [Admin ▾] │
│ Admin        ├───────────────────────────────────────────────────────────┤
│              │ Dashboard                                                 │
│ UTAMA        │ Ringkasan pengelolaan portal SPBU                         │
│ ▸ Dashboard  │                                                           │
│              │ ┌─────────┐ ┌─────────┐ ┌─────────┐                       │
│ KONTEN       │ │ Kategori│ │Subkateg.│ │ Konten  │                       │
│ ▸ Kategori   │ │    8    │ │   12    │ │  127    │                       │
│ ▸ Subkategori│ └─────────┘ └─────────┘ └─────────┘                       │
│ ▸ Konten     │ ┌─────────┐ ┌─────────┐ ┌─────────┐                       │
│ ▸ Dokumen    │ │ Dokumen │ │Pengguna │ │Pengumum.│                       │
│ ▸ Pengumuman │ │   36    │ │   3     │ │   2     │                       │
│              │ └─────────┘ └─────────┘ └─────────┘                       │
│ SISTEM       │                                                           │
│ ▸ Pengguna   │ ┌─────────────────────────────────┬─────────────────────┐ │
│ ▸ Pengaturan │ │ AKTIVITAS TERAKHIR              │ AKSI CEPAT          │ │
│ ▸ Log        │ │ 10:24 Admin menambah konten …   │ + Konten baru       │ │
│              │ │ 09:58 Admin mengubah kategori…  │ + Pengumuman        │ │
│              │ │ 09:12 Admin login               │ + Unggah dokumen    │ │
│              │ └─────────────────────────────────┴─────────────────────┘ │
└──────────────┴───────────────────────────────────────────────────────────┘
```

### 4.2 Halaman daftar (contoh: Konten)

```
Konten                                        [+ Tambah konten]
Kelola seluruh konten portal

┌──────────────────────────────────────────────────────────────────────┐
│ [🔍 Cari judul…]  [Kategori ▾] [Jenis ▾] [Status ▾]     127 data    │
├──────┬───────────────────────┬────────────┬────────┬───────┬─────────┤
│ No   │ Judul                 │ Kategori   │ Jenis  │Status │ Aksi    │
├──────┼───────────────────────┼────────────┼────────┼───────┼─────────┤
│ 1    │ Syarat Kenaikan …     │ Kepegaw.   │ Dokumen│ Terbit│ ✎  🗑   │
│ 2    │ Matriks Beban Kerja   │ Kepegaw.   │ Tautan │ Terbit│ ✎  🗑   │
│ 3    │ DIPA/POK              │ Keuangan   │ Tautan │ Draf  │ ✎  🗑   │
└──────┴───────────────────────┴────────────┴────────┴───────┴─────────┘
                                              ‹ 1 2 3 … 13 ›
```

### 4.3 Form konten

```
Tambah Konten
─────────────────────────────────────────────
Judul *                 [___________________]
Kategori *              [Pilih kategori    ▾]
Subkategori             [Pilih subkategori ▾]
Jenis konten *          ( ) Tautan  (•) Dokumen  ( ) Informasi
Deskripsi *             [___________________]
                        [___________________]
— Jika Dokumen —        [Pilih berkas] PDF/DOCX/XLSX/PPTX maks 10 MB
— Jika Tautan —         [https://…]
— Jika Informasi —      [editor teks]
Tingkat akses *         (•) Publik  ( ) Internal
Status *                (•) Terbit  ( ) Draf
                        [Batal]  [Simpan konten]
```

---

## 5. Spesifikasi Komponen

### 5.1 Portal

| Komponen | Aturan |
|---|---|
| `portal/header` | Tinggi 68px desktop; logo 36px; nama situs 18px/700; subjudul 12px/500 warna sekunder |
| `portal/nav` | Tinggi 44px; item 14px/500; aktif = garis bawah 2px `--brand-600`; dropdown kategori 2 kolom |
| `portal/search-bar` | Tinggi 48px; ikon kiri 20px; border `--line-200`; fokus ring 3px `--brand-100` |
| `portal/category-card` | Nomor 11px/600 warna `--ink-400`; ikon 22px `--brand-600`; judul 15px/600; meta 12px; hover: border `--brand-500`, bg `--brand-50` |
| `portal/content-card` | Baris: ikon jenis · judul 14px/600 · meta 12px; garis pemisah `--line-100` |
| `portal/badge` | 11px/600; padding 2px 8px; radius 6px; latar 50-tone sesuai status |
| `portal/pagination` | Kotak 32px; aktif biru solid; non-aktif border |
| `portal/empty-state` | Ikon 40px `--ink-400`; judul 16px; teks 13px; tombol sekunder |
| `portal/footer` | Latar `--brand-800`; teks `#D6E7F0`; 3 kolom; garis atas `--brand-700` |

### 5.2 Admin

| Komponen | Aturan |
|---|---|
| `admin/sidebar` | Lebar 248px; latar putih; border kanan `--line-200`; grup label 11px/600 uppercase `--ink-400`; item 14px; aktif: bg `--brand-50`, teks `--brand-700`, batang kiri 3px |
| `admin/topbar` | Tinggi 60px; breadcrumb 13px; tombol ikon 36px |
| `admin/stat-card` | Border `--line-200`; label 12px/500 sekunder; angka 26px/700; delta 12px; ikon kanan 20px `--brand-600` pada kotak 36px `--brand-50` |
| `admin/table` | Header 12px/600 uppercase; padding sel 12px 16px; border-bottom `--line-100`; hover baris `--bg` |
| `admin/form-field` | Label 13px/600; input 40px; error 12px `--danger-600`; bantuan 12px sekunder |
| `admin/flash` | Banner radius 8px; ikon 18px; auto-dismiss 5 detik |
| `admin/modal` | Lebar 480px; radius 16px; shadow md; overlay `rgba(15,40,55,.45)` |
| `admin/status-badge` | Terbit = success-50/600; Draf = warning-50/600; Internal = info-50/600; Nonaktif = danger-50/600 |

### 5.3 State yang wajib ada

Setiap halaman daftar wajib menangani: **memuat** (skeleton baris), **kosong** (empty state + CTA), **galat validasi** (ring merah + pesan), **berhasil** (flash), **tidak berhak** (403 dengan tautan kembali), dan **tidak ditemukan** (404 dengan pencarian).

---

## 6. Aksesibilitas

| Butir | Ketentuan |
|---|---|
| Kontras | Teks normal ≥4.5:1; teks besar ≥3:1 |
| Fokus | Outline 2px `--brand-600` + offset 2px; tidak pernah `outline: none` tanpa pengganti |
| Target sentuh | Minimal 40×40px pada perangkat sentuh |
| Form | Setiap input punya `<label for>`; pesan galat terhubung `aria-describedby` |
| Ikon | Ikon dekoratif `aria-hidden="true"`; tombol ikon wajib `aria-label` |
| Navigasi | Skip-link "Langsung ke konten" di awal halaman |
| Tabel | `<th scope="col">`; caption tersembunyi |
| Bahasa | `lang="id"` pada `<html>` |
| Gerak | Hormati `prefers-reduced-motion` |

---

## 7. Pemetaan Komponen → Berkas Blade

| Komponen | Berkas |
|---|---|
| Layout portal | `resources/views/layouts/portal.blade.php` |
| Layout admin | `resources/views/layouts/admin.blade.php` |
| Layout auth | `resources/views/layouts/auth.blade.php` |
| Header & nav | `components/portal/header.blade.php`, `nav.blade.php` |
| Footer | `components/portal/footer.blade.php` |
| Kartu kategori | `components/portal/category-card.blade.php` |
| Kartu konten | `components/portal/content-card.blade.php` |
| Pencarian | `components/portal/search-bar.blade.php` |
| Pengumuman | `components/portal/announcement-item.blade.php` |
| Sidebar admin | `components/admin/sidebar.blade.php` |
| Topbar admin | `components/admin/topbar.blade.php` |
| Kartu statistik | `components/admin/stat-card.blade.php` |
| Badge status | `components/admin/status-badge.blade.php` |
| Modal hapus | `components/admin/delete-modal.blade.php` |
| Flash | `components/admin/flash.blade.php` |

---

## 8. Prototipe Visual

Prototipe statis tersedia untuk direview di browser:

| Berkas | Isi |
|---|---|
| `design/preview-portal.html` | Beranda, kartu 8 kategori, pengumuman, footer |
| `design/preview-admin.html` | Sidebar, 6 kartu statistik, aktivitas, tabel konten |
| `design/preview.css` | Design token + komponen (dipakai ulang saat implementasi) |

Cara membuka: klik dua kali berkas, atau

```powershell
start D:\laragon\www\spbu\design\preview-portal.html
start D:\laragon\www\spbu\design\preview-admin.html
```

> Prototipe ini **artefak desain**, bukan aplikasi. Data yang tampil adalah contoh tampilan, bukan data produksi. Aplikasi sesungguhnya dibangun pada Tahap 3–7 dengan Blade + data dari database.

---

## 9. Checklist Persetujuan Tahap 2

- [ ] Palet biru `#1E6C93` dan tipografi Plus Jakarta Sans disetujui
- [ ] Header dua baris + pita identitas disetujui
- [ ] Kartu kategori bernomor 01–08 disetujui
- [ ] Layout admin: sidebar putih 248px disetujui
- [ ] Tidak ada gradien/ilustrasi dekoratif — sesuai permintaan
- [ ] Siap lanjut implementasi Blade
