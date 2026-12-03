# TAHAP 8 — REFRESH TAMPILAN & PERAPIAN UI

## Portal SPBU BPS Kabupaten Nunukan

| | |
|---|---|
| **Status** | Selesai — lolos uji dan diverifikasi visual |
| **Cakupan** | Portal publik + panel admin (desktop & mobile) |
| **Arah gaya** | Modern, tetap nuansa biru BPS — **dipertahankan untuk serah terima** |
| **Pengujian** | 83 tes / 280 asersi lulus |

---

## 1. Latar Belakang

Permintaan perbaikan: *"perbaiki dan ubah tampilannya"* untuk portal publik **dan** panel admin,
dengan arah **modern namun tetap nuansa BPS** (palet biru `#1E6C93` dipertahankan).

Hasil pemeriksaan visual (screenshot headless 1440px) menemukan dua masalah nyata selain estetika:

1. **Bug tata letak**: elemen `<div class="sidebar-overlay">` ikut menjadi *grid item* pada
   `.admin-shell` di layar lebar, sehingga kolom `1fr` terisi overlay dan `<div class="admin-main">`
   terdorong ke baris berikutnya. Akibatnya seluruh isi halaman admin (dashboard, tabel, profil)
   **tidak terlihat** pada tampilan desktop padahal HTML-nya benar.
2. **Ketimpangan kolom**: kolom kiri dashboard ±1230px vs kolom kanan ±330px; kolom pengumuman di
   beranda kosong karena belum ada data, sehingga menyisakan ruang mati yang besar.
3. **Data menyesatkan**: kategori yang seluruh isinya internal menampilkan **"0 konten"** bagi tamu.

---

## 2. Perubahan Design Token

File: `public/css/app.css` (ditulis ulang; nama kelas dipertahankan agar seluruh Blade tetap kompatibel)

| Token | Sebelum | Sesudah |
|---|---|---|
| `--brand-900` | — | `#082B3E` (untuk pita/footer/sidebar) |
| `--brand-500` | `#2A82AD` | `#2E86B2` |
| `--brand-400` | — | `#5CA6C6` |
| Radius | 6 / 8 / 12 / 16 px | 8 / 10 / 14 / 20 px |
| Bayangan | 2 level (`xs`, `md`) | 4 level (`xs`, `sm`, `md`, `lg`) |
| Body | 14.5px | 14.5px, `line-height` 1.6, `letter-spacing` judul `-0.022em` |
| Aksen hangat | — | `--gold-500 #D99A2B` (hanya untuk pita footer & glow auth) |

Baru ditambahkan: `.hero-stats`, `.hero-stat`, `.cat-card .arrow`, `.auth-features`,
`.quick-actions`, `.progress` beraksen, `.panel-body.p-4` ditambahkan penimpa.

---

## 3. Portal Publik

| Elemen | Perubahan |
|---|---|
| Header | Transparan + `backdrop-filter`, navigasi *sticky* dengan indikator aktif gradien |
| Hero | Gradien lembut + dua glow radial; chip eyebrow berdot; **baris statistik nyata** (kategori / konten terbit / pengumuman) dari `HomeController` |
| Pencarian | Input 54px dengan fokus-cincin, tombol bergradien, kata kunci populer berbentuk pil |
| Kartu kategori | Ikon ber-*chip* gradien, aksen baris atas saat hover, angka 01–08, **panah muncul saat hover** |
| Panel | Radius 14px, kepala panel bergradien tipis, baris mini dengan efek geser |
| Panel baru **Kategori Terlengkap** | 4 kategori teratas berdasarkan jumlah konten — mengisi kolom kiri beranda |
| Halaman kategori | `.page-banner` gradien + ikon bergradien, meta bertitik |
| Footer | Gradien biru tua + pita aksen emas 3px |
| Halaman login | Sisi kiri gradien + **daftar manfaat** (`auth-features`), kartu masuk 410px |

---

## 4. Panel Admin

| Elemen | Perubahan |
|---|---|
| Sidebar | **Gelap** `#082B3E → #0F435D`, item aktif berlatar gradien + border kiri, label grup, penghitung transparan |
| Topbar | 64px, transparan + blur, *breadcrumb* kini `Admin / …` |
| Kartu statistik | Ikon ber-*chip* gradien, nilai 30px, hover terangkat |
| Tabel | Header `#F7FAFC` uppercase 10.5px, baris *hover*, zebra garis |
| Toolbar/pagination/pengguna | Input 38px, tombol pil bergradien, *chip* avatar gradien |
| Aksi cepat | Panel baru di dashboard |
| Dashboard | Kolom disusun ulang: **kiri** = Konten Terakhir + Aktivitas (6 entri), **kanan** = Status Konten + **Status Berkas** (bar progres 35/80 = 44%) + Aksi Cepat → tinggi kolom selisih ±150px (sebelumnya ±900px) |
| Profil | Label log diterjemahkan: `login · auth` → `Masuk · Autentikasi` |

---

## 5. Perbaikan Akurasi Tampilan

- **Kategori khusus internal**: `HomeController` & `CategoryController::index()` kini menghitung
  `contents_all_count` (terbit tanpa filter visibilitas). Kartu menampilkan:
  `X konten` bila ada yang terlihat, **`Konten internal`** bila hanya terlihat oleh pegawai, dan
  `Belum ada konten` bila benar-benar kosong.
- Baris statistik hero memakai angka nyata (bukan angka tetap).
- Dashboard memakai angka langsung dari database (bukan angka bayangan).

---

## 6. Verifikasi

| Metode | Hasil |
|---|---|
| `php artisan test` | **83 tes / 280 asersi lulus** (SQLite `:memory:`, DB produksi tidak tersentuh) |
| Screenshot headless (Edge + CDP) 1440px | login, beranda, kategori, dashboard, konten, profil — semua terender benar |
| Probe computed-style (CDP) desktop 1440px | `.admin-shell` = `260px 1180px`, sidebar `sticky` 260px, overlay `display:none`, toggle tersembunyi, **tanpa overflow horizontal** |
| Probe computed-style (CDP) mobile 443px | sidebar `fixed` `translateX(-272px)` → `translateX(0)` saat terbuka, overlay `opacity 0→1` + `pointer-events auto`, toggle `display:grid`, **tanpa overflow horizontal** |
| Uji overflow di 390px | `/`, `/kategori`, `/pengumuman`, `/tentang`, `/pencarian?q=surat` — semuanya `scrollWidth = 390` |
| Pengunduhan berkas produksi | 35 PDF (150,9 MB) di `storage/app/private/contents/` tidak tersentuh |

---

## 7. Keputusan Desain (pengganti bagian persetujuan Tahap 2)

Checklist Tahap 2 mencatat *"sidebar putih"* dan *"tidak ada gradien"*. Pada tahap ini arahan berubah
menjadi **modern tetap nuansa BPS**, dan untuk serah terima diputuskan:

- [x] Palet biru BPS `#1E6C93` **tetap** sebagai warna utama
- [x] Gradien dipakai **secara halus** (tombol utama, ikon, hero, footer, sidebar admin) — bukan gradien dekoratif ungu/blob
- [x] Sidebar admin **gelap** (bukan putih) untuk kontras dengan area kerja
- [x] Kartu kategori bernomor 01–08, pita identitas, dan navigasi dua baris **dipertahankan**
- [x] Tidak ada ilustrasi 3D, emoji sebagai ikon, atau kartu statistik berwarna-warni

---

## 8. Berkas yang Diubah

```
public/css/app.css                                  # sistem desain ditulis ulang
resources/views/portal/home.blade.php               # hero stats + panel Kategori Terlengkap
resources/views/components/portal/category-card.blade.php  # panah hover + label akurat
resources/views/components/layouts/auth.blade.php   # daftar manfaat di halaman login
resources/views/admin/dashboard.blade.php           # struktur 2 kolom + Status Berkas + Aksi Cepat
resources/views/admin/profile/edit.blade.php        # label log diterjemahkan
app/Http/Controllers/Portal/HomeController.php       # stats + contents_all_count
app/Http/Controllers/Portal/CategoryController.php   # contents_all_count
app/Http/Controllers/Admin/DashboardController.php  # aktivitas 8 → 6 entri
```

> CSS/JS tetap dilayani lokal (tanpa CDN) dan versi otomatis lewat parameter `?v=filemtime`
> sehingga browser memuat gaya baru tanpa pembersihan cache manual.
