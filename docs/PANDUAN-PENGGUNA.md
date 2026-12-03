# Panduan Pengguna Portal SPBU

Panduan singkat untuk pengelola dan pengguna Portal SPBU BPS Kabupaten Nunukan.

## 1. Masuk dan Keluar

1. Buka alamat portal, lalu pilih **Masuk**.
2. Isi email dan kata sandi akun Anda.
3. Setelah masuk, administrator diarahkan ke **Dashboard**; pengguna biasa ke
   **Ringkasan Portal**.
4. Untuk keluar, gunakan tombol **Keluar** pada sidebar.

Jika akun dinonaktifkan oleh administrator, sesi Anda akan diakhiri otomatis dan
Anda tidak dapat masuk kembali sampai akun diaktifkan.

## 2. Mengubah Profil dan Kata Sandi

Buka **Profil Saya** pada sidebar.

- **Identitas akun**: ubah nama dan email. Email harus unik dan dipakai untuk masuk.
- **Ubah kata sandi**: masukkan kata sandi saat ini, kata sandi baru (minimal
  8 karakter), lalu ulangi. Kata sandi baru harus berbeda dari yang lama.
- **Aktivitas saya**: menampilkan 10 tindakan terakhir yang Anda lakukan.

> Ganti kata sandi administrator bawaan segera setelah serah terima.

## 3. Struktur Konten

Portal memiliki 8 kategori utama:

1. Kepegawaian
2. Keuangan dan Anggaran
3. Kearsipan
4. Kehumasan
5. Hukum dan Organisasi
6. Persediaan dan BMN
7. Perlengkapan dan Rumah Tangga
8. Masterlink

Beberapa kategori memiliki subkategori, misalnya Masterlink memuat Inovasi,
Bahan Paparan Pimpinan, dan Sensus Ekonomi 2026.

## 4. Mengelola Kategori dan Subkategori

Menu **Kategori** dan **Subkategori** hanya tersedia untuk administrator.

- Kategori/subkategori nonaktif tidak ditampilkan pada portal.
- Urutan tampilan diatur melalui kolom **Urutan**.
- Kategori yang masih memiliki konten atau subkategori tidak dapat dihapus
  sebelum isinya dipindahkan atau dihapus.

## 5. Mengelola Konten

Menu **Konten** memuat seluruh dokumen, tautan, dan informasi.

### Jenis konten

| Jenis | Kegunaan | Berkas |
|---|---|---|
| **Dokumen** | Berkas yang dapat diunduh | Wajib diunggah |
| **Tautan** | Tautan ke situs/Drive | Opsional |
| **Informasi** | Halaman informasi tanpa berkas | Tidak perlu |

### Tingkat akses

- **Publik** — dapat dibaca semua pengunjung.
- **Internal** — hanya untuk pengguna yang sudah masuk.

### Status

- **Draf** — hanya terlihat di panel admin, tidak tampil di portal.
- **Terbit** — tampil sesuai tingkat akses dan tanggal terbit.

### Unggahan berkas

- Format: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, CSV, TXT.
- Ukuran maksimal 10 MB per berkas.
- Berkas disimpan di penyimpanan privat dan diunduh melalui tautan terkontrol.
- Untuk konten hasil migrasi, kolom **ID Drive** menyimpan jejak audit tautan asal.

### Tautan Google Drive

Tautan berkas langsung (`drive.google.com/file/d/…`) dapat diunduh ke server
oleh administrator sistem melalui perintah `php artisan files:fetch`. Tautan
Google Docs, Sheets, dan Folder tidak diunduh otomatis; ekspor dan unggah manual
bila berkas lokal diperlukan.

## 6. Mengelola Pengumuman

Menu **Pengumuman** digunakan untuk informasi resmi singkat.

- **Judul** wajib diisi; **ringkasan** opsional.
- **Isi** wajib diisi.
- Status **Draf/Terbit** mengikuti aturan yang sama dengan konten.
- Selama belum ada pengumuman terbit, portal menampilkan keadaan kosong yang jelas.

## 7. Mengelola Pengguna

Menu **Pengguna** hanya untuk administrator.

- Tambahkan akun dengan nama, email, peran, dan kata sandi awal.
- Peran **Administrator** dapat mengelola seluruh portal.
- Peran **Pengguna** hanya dapat membaca portal dan mengubah profil sendiri.
- Akun nonaktif tidak dapat masuk, tetapi datanya tetap tersimpan.
- Administrator tidak dapat menghapus akunnya sendiri.

## 8. Pengaturan Situs

Menu **Pengaturan** mengubah identitas portal yang tampil di halaman publik:

- nama portal dan tagline;
- nama instansi, alamat, telepon, faks, email;
- visi dan misi;
- teks hak cipta pada footer.

Perubahan langsung berlaku pada halaman portal.

## 9. Log Aktivitas

Menu **Log Aktivitas** mencatat masuk/keluar, pembuatan, perubahan, penghapusan,
dan unggahan, lengkap dengan pengguna, waktu, dan alamat IP. Gunakan log ini
untuk menelusuri perubahan data.

## 10. Alur Kerja yang Disarankan

1. Periksa kategori dan subkategori.
2. Tambahkan konten sebagai **Draf**.
3. Periksa judul, ringkasan, tingkat akses, dan berkas.
4. Ubah status menjadi **Terbit** setelah siap.
5. Catat perubahan penting melalui pengumuman bila diperlukan.

## 11. Jika Terjadi Masalah

| Gejala | Tindakan |
|---|---|
| Lupa kata sandi | Hubungi administrator untuk pengaturan ulang |
| Muncul 419 saat menyimpan | Halaman terlalu lama terbuka; muat ulang lalu ulangi |
| Berkas gagal diunggah | Periksa format dan ukuran (maks. 10 MB) |
| Konten tidak tampil di portal | Pastikan status **Terbit** dan kategori aktif |
| Konten internal tidak terlihat | Pengunjung harus masuk terlebih dahulu |
