# LAMPIRAN A — DAFTAR INVENTARIS KONTEN

Dokumen ini dihasilkan dari `_migration/inventory.json` (sumber tunggal data migrasi).
Setiap baris dapat ditelusuri kembali ke halaman asal pada `source_url`.

Legenda status tautan:

- `PUBLIC` — tautan dapat dibuka tanpa login.
- `UNVERIFIED` — tautan tidak dapat diverifikasi otomatis (server menolak koneksi robot); **bukan** berarti tautan rusak.

Legenda akses:

- `public` — boleh tampil untuk pengunjung portal.
- `internal` — hanya untuk pegawai yang login (berisi data kepegawaian/internal).

## Ringkasan

| # | Kategori | Subkategori | Konten |
|---|----------|-------------|--------|
| 1 | Kepegawaian | 4 | 20 |
| 2 | Keuangan dan Anggaran | 0 | 8 |
| 3 | Kearsipan | 1 | 16 |
| 4 | Kehumasan | 2 | 11 |
| 5 | Hukum dan Organisasi | 0 | 26 |
| 6 | Persediaan dan Barang Milik Negara (BMN) | 0 | 11 |
| 7 | Perlengkapan dan Rumah Tangga | 1 | 4 |
| 8 | Masterlink | 4 | 31 |
| | **TOTAL** | **12** | **127** |

---

## 1. Kepegawaian

`kepegawaian` · ikon `users`

> Informasi data pegawai, struktur organisasi, layanan kepegawaian, dan penilaian pegawai BPS Kabupaten Nunukan.

### Subkategori

| Urut | Nama | Slug | Deskripsi |
|------|------|------|-----------|
| 1 | Data Pegawai | `data-pegawai` | Halaman ini menampilkan database pegawai BPS Kabupaten Nunukan, termasuk informasi nama, jabatan, dan unit kerja masing-masing pegawai. |
| 2 | Struktur Organisasi dan Statistik Kepegawaian | `struktur-organisasi-dan-statistik-kepegawaian` | Halaman ini menyajikan struktur organisasi BPS Kabupaten Nunukan secara lengkap, mulai dari unit kerja hingga jabatan fungsional. |
| 3 | Layanan Kepegawaian | `layanan-kepegawaian` | Menyediakan informasi terkait berbagai layanan kepegawaian bagi pegawai BPS Kabupaten Nunukan, seperti kenaikan pangkat, cuti, dan mutasi. |
| 4 | SAPA "360" | `sapa-360` | Sistem Aspirasi Penilaian Pegawai 360 Derajat, pengembangan dari inovasi StepApp, untuk menilai pegawai berbasis nilai BerAKHLAK. |

### Konten

| # | Judul | Subkategori | Jenis | Akses | Status tautan | Sumber |
|---|-------|-------------|-------|-------|---------------|--------|
| 1 | Daftar Pegawai BPS Kabupaten Nunukan | data-pegawai | link | internal | PUBLIC | `/view/spbu-6504/kepegawaian/data-pegawai` |
| 2 | Struktur Organisasi BPS Nunukan | struktur-organisasi-dan-statistik-kepegawaian | link | public | PUBLIC | `/view/spbu-6504/kepegawaian/struktur-organisasi-dan-statistik-kepegawaian` |
| 3 | Syarat Kenaikan Pangkat Pilihan | layanan-kepegawaian | link | public | PUBLIC | `/view/spbu-6504/kepegawaian/layanan-kepegawaian/kelengkapan-kenaikan-pangkat` |
| 4 | Syarat Kenaikan Pangkat Reguler | layanan-kepegawaian | link | public | PUBLIC | `/view/spbu-6504/kepegawaian/layanan-kepegawaian/kelengkapan-kenaikan-pangkat` |
| 5 | Kelengkapan Pembuatan KARIS/KARSU | layanan-kepegawaian | link | public | PUBLIC | `/view/spbu-6504/kepegawaian/layanan-kepegawaian/kelengkapan-pembuatan-kariskarsu` |
| 6 | Alur Pengajuan Tugas Belajar ASN BPS | layanan-kepegawaian | link | public | PUBLIC | `/view/spbu-6504/kepegawaian/layanan-kepegawaian/alur-tugas-belajar` |
| 7 | Alur Pengajuan Izin Belajar ASN | layanan-kepegawaian | link | public | PUBLIC | `/view/spbu-6504/kepegawaian/layanan-kepegawaian/alur-izin-belajar` |
| 8 | Alur Pengajuan Usul Gelar PNS | layanan-kepegawaian | link | public | PUBLIC | `/view/spbu-6504/kepegawaian/layanan-kepegawaian/usul-gelar` |
| 9 | Tim Pelayanan Konseling Pegawai BPS Nunukan | layanan-kepegawaian | link | public | PUBLIC | `/view/spbu-6504/kepegawaian/layanan-kepegawaian/konseling` |
| 10 | Hukuman Disiplin Pegawai Terkait Kekurangan Jam Kerja | layanan-kepegawaian | link | public | PUBLIC | `/view/spbu-6504/kepegawaian/layanan-kepegawaian/disiplin-kepegawaian` |
| 11 | Jumlah Kekurangan Jam Kerja Bulanan Tahun 2025 | layanan-kepegawaian | link | internal | PUBLIC | `/view/spbu-6504/kepegawaian/layanan-kepegawaian/disiplin-kepegawaian` |
| 12 | Matriks Beban Kerja 2026 | — | link | internal | PUBLIC | `/view/spbu-6504/kepegawaian` |
| 13 | Indikator Penilaian Pegawai Teladan Berbasis Nilai BerAKHLAK | sapa-360 | info | public | — | `/view/spbu-6504/kepegawaian/sapa-360/indikator-penilaian` |
| 14 | Link Penilaian Pegawai ASN Teladan Triwulanan | sapa-360 | link | internal | PUBLIC | `/view/spbu-6504/kepegawaian/sapa-360/link-penilaian-pegawai` |
| 15 | Link Penilaian Petugas PST Terbaik Triwulanan | sapa-360 | link | internal | PUBLIC | `/view/spbu-6504/kepegawaian/sapa-360/link-penilaian-pegawai` |
| 16 | Link Penilaian Pegawai PPPK Teladan Triwulanan | sapa-360 | link | internal | PUBLIC | `/view/spbu-6504/kepegawaian/sapa-360/link-penilaian-pegawai` |
| 17 | Sertifikat SAPA "360" | sapa-360 | link | internal | PUBLIC | `/view/spbu-6504/kepegawaian/sapa-360/sertifikat` |
| 18 | Lembar Kerja SAPA "360" | sapa-360 | link | internal | PUBLIC | `/view/spbu-6504/kepegawaian/sapa-360/lembar-kerja` |
| 19 | Video Tutorial SAPA "360" | sapa-360 | link | public | PUBLIC | `/view/spbu-6504/kepegawaian/sapa-360` |
| 20 | SK Tim Aksi Perubahan | — | link | internal | PUBLIC | `/view/spbu-6504/home` |

<details>
<summary>URL lengkap kategori ini</summary>

- **Daftar Pegawai BPS Kabupaten Nunukan** — https://docs.google.com/spreadsheets/d/1iIuKSCZWhRLWQGRRYhMazbXlwnIMY_yC/edit?usp=sharing
- **Struktur Organisasi BPS Nunukan** — https://drive.google.com/file/d/1J9xLNvkpKuNhsJUAuBjZOxpk63cICF1t/view?usp=sharing
- **Syarat Kenaikan Pangkat Pilihan** — https://drive.google.com/file/d/1-0cXDPR9SvSJkTP4zshOYdHy-rWUVffK/view
- **Syarat Kenaikan Pangkat Reguler** — https://drive.google.com/file/d/1rgJFTGxli3LCD32Oyhh9M8pTEuRYTyWT/view
- **Kelengkapan Pembuatan KARIS/KARSU** — https://drive.google.com/file/d/1Y4PeFeK1MPWDGUmyvdaSwZ4EcTLOHOCj/view
- **Alur Pengajuan Tugas Belajar ASN BPS** — https://drive.google.com/file/d/13KJ4gW_3_vXjdIHsn0fr3ZL053XzCBYX/view
- **Alur Pengajuan Izin Belajar ASN** — https://drive.google.com/file/d/1WyiIa3Nys8RnF2H6dTL1klt0Ker8Uqsq/view
- **Alur Pengajuan Usul Gelar PNS** — https://drive.google.com/file/d/1OdavgD6ra2fJDnNYkNviWGbdpl_wg0sW/view
- **Tim Pelayanan Konseling Pegawai BPS Nunukan** — https://drive.google.com/file/d/1VCZkD2MO-eZoOAQpFLR3drqCWZfdy9s5/view
- **Hukuman Disiplin Pegawai Terkait Kekurangan Jam Kerja** — https://drive.google.com/file/d/16meFb4hk5QsPxth45e7AetddKB0IJErg/view
- **Jumlah Kekurangan Jam Kerja Bulanan Tahun 2025** — https://docs.google.com/folderview?id=1t30kPmNoWECrU2V11xEfgcBVfMehIa46
- **Matriks Beban Kerja 2026** — https://docs.google.com/spreadsheets/d/1QJx_CAmvKGEMxLyZ6pDzYHUw1OKSLc29K3yX8t4ZIKE/edit?usp=sharing
- **Indikator Penilaian Pegawai Teladan Berbasis Nilai BerAKHLAK** — (konten teks, tidak ada URL)
- **Link Penilaian Pegawai ASN Teladan Triwulanan** — https://forms.gle/SNRB7w2k36KJsRTw8
- **Link Penilaian Petugas PST Terbaik Triwulanan** — https://forms.gle/VVeouZJqBJoug7Jy5
- **Link Penilaian Pegawai PPPK Teladan Triwulanan** — https://forms.gle/7v2JpMBLbVpjuZR59
- **Sertifikat SAPA "360"** — https://drive.google.com/open?id=1HWALc5xiZIBNDq60cPGBnZMZPTTN4SMM
- **Lembar Kerja SAPA "360"** — https://docs.google.com/spreadsheets/d/1lMRFCht41HEz3OWPhFDbF3GsTXPXmdZMUo35unFCaQs/edit
- **Video Tutorial SAPA "360"** — https://www.youtube.com/watch?v=I9iNJHb7JsU
- **SK Tim Aksi Perubahan** — https://drive.google.com/file/d/14FooEuBz2n9KPRW9xVpECHw7R0ErEJ4T/view

</details>

---

## 2. Keuangan dan Anggaran

`keuangan-dan-anggaran` · ikon `wallet`

> Pedoman administrasi keuangan, kartu kendali SPM, SBM-SHKS, DIPA/POK, serta sistem monitoring anggaran.

### Konten

| # | Judul | Subkategori | Jenis | Akses | Status tautan | Sumber |
|---|-------|-------------|-------|-------|---------------|--------|
| 1 | Pedoman Administrasi Keuangan | — | link | internal | PUBLIC | `/view/spbu-6504/keuangan-dan-anggaran` |
| 2 | Kartu Kendali SPM | — | link | internal | PUBLIC | `/view/spbu-6504/keuangan-dan-anggaran` |
| 3 | SBM-SHKS | — | link | internal | PUBLIC | `/view/spbu-6504/keuangan-dan-anggaran` |
| 4 | DIPA/POK | — | link | internal | PUBLIC | `/view/spbu-6504/keuangan-dan-anggaran` |
| 5 | Digitalisasi SPM 2026 | — | link | internal | PUBLIC | `/view/spbu-6504/keuangan-dan-anggaran` |
| 6 | Website Keuangan/Anggaran | — | link | internal | PUBLIC | `/view/spbu-6504/keuangan-dan-anggaran` |
| 7 | SPI (Survei Penilaian Integritas) | — | link | internal | PUBLIC | `/view/spbu-6504/keuangan-dan-anggaran` |
| 8 | E-Monev Bappenas | — | link | public | PUBLIC | `/view/spbu-6504/keuangan-dan-anggaran` |

<details>
<summary>URL lengkap kategori ini</summary>

- **Pedoman Administrasi Keuangan** — https://drive.google.com/drive/folders/13or-wbduoZ9zGYm3vlkKUm_FYurdYL5W
- **Kartu Kendali SPM** — https://drive.google.com/drive/folders/1DQH3J9RcqHgS2RyYOCP8fJxp_Ey9tlpZ
- **SBM-SHKS** — https://drive.google.com/drive/folders/1jZRYRa_6ud2mwvBiHDO8Nl89poNj-enS
- **DIPA/POK** — https://drive.google.com/drive/folders/1s7ckoGHaN98_9L_OeZrLA6pmVV02nCZc
- **Digitalisasi SPM 2026** — https://docs.google.com/document/d/12bbR2RwrMi5kPfUhnjYRUd2JXVgfcBGI/edit?usp=drive_link
- **Website Keuangan/Anggaran** — https://drive.google.com/drive/folders/1JcqJzabXu1cmbvIki7cGtWlJOo5cTsvp
- **SPI (Survei Penilaian Integritas)** — https://drive.google.com/drive/folders/1PVzVhxG3hA2sXBL6olG0bOVDuyJxnLr_
- **E-Monev Bappenas** — https://e-monev.bappenas.go.id/portal/

</details>

---

## 3. Kearsipan

`kearsipan` · ikon `archive`

> Penomoran surat, tata naskah dinas, surat keputusan, surat masuk, dan pengelolaan arsip digital.

### Subkategori

| Urut | Nama | Slug | Deskripsi |
|------|------|------|-----------|
| 1 | Format Dokumen 2026 | `format-dokumen-2026` | Kumpulan template dokumen dinas BPS Kabupaten Nunukan: surat dinas, surat tugas, undangan, memorandum, nota dinas, SK, notula, dan KAK. |

### Konten

| # | Judul | Subkategori | Jenis | Akses | Status tautan | Sumber |
|---|-------|-------------|-------|-------|---------------|--------|
| 1 | Penomoran 2026 | — | link | internal | PUBLIC | `/view/spbu-6504/kearsipan` |
| 2 | Tata Naskah Dinas | — | link | internal | PUBLIC | `/view/spbu-6504/kearsipan` |
| 3 | SK KPA | — | link | internal | PUBLIC | `/view/spbu-6504/kearsipan` |
| 4 | SK Kepala | — | link | internal | PUBLIC | `/view/spbu-6504/kearsipan` |
| 5 | Surat Masuk | — | link | internal | PUBLIC | `/view/spbu-6504/kearsipan` |
| 6 | Srikandi | — | link | public | PUBLIC | `/view/spbu-6504/kearsipan` |
| 7 | Surat Dinas Daerah Internal BPS | format-dokumen-2026 | link | internal | PUBLIC | `/view/spbu-6504/kearsipan/format-dokumen` |
| 8 | Surat Dinas Daerah Eksternal BPS | format-dokumen-2026 | link | internal | PUBLIC | `/view/spbu-6504/kearsipan/format-dokumen` |
| 9 | Surat Tugas Daerah | format-dokumen-2026 | link | internal | PUBLIC | `/view/spbu-6504/kearsipan/format-dokumen` |
| 10 | Undangan Internal/Eksternal Daerah | format-dokumen-2026 | link | internal | PUBLIC | `/view/spbu-6504/kearsipan/format-dokumen` |
| 11 | Memorandum | format-dokumen-2026 | link | internal | PUBLIC | `/view/spbu-6504/kearsipan/format-dokumen` |
| 12 | Nota Dinas | format-dokumen-2026 | link | internal | PUBLIC | `/view/spbu-6504/kearsipan/format-dokumen` |
| 13 | Surat Pengumuman | format-dokumen-2026 | link | internal | PUBLIC | `/view/spbu-6504/kearsipan/format-dokumen` |
| 14 | Template SK | format-dokumen-2026 | link | internal | PUBLIC | `/view/spbu-6504/kearsipan/format-dokumen` |
| 15 | Template Notula | format-dokumen-2026 | link | internal | PUBLIC | `/view/spbu-6504/kearsipan/format-dokumen` |
| 16 | Template KAK | format-dokumen-2026 | link | internal | PUBLIC | `/view/spbu-6504/kearsipan/format-dokumen` |

<details>
<summary>URL lengkap kategori ini</summary>

- **Penomoran 2026** — https://docs.google.com/document/d/1ue93Q0Lh_5DT0C_ACbEWpBeIrekeRltd/edit?usp=drive_link
- **Tata Naskah Dinas** — https://docs.google.com/spreadsheets/d/1YtRVh0DVxPxssoo42HaHpDJkO6EJko6X/edit?usp=drive_link
- **SK KPA** — https://drive.google.com/drive/folders/18Lp3E-Zv58K-deallbCpX8DLLAeOrgNm
- **SK Kepala** — https://drive.google.com/drive/folders/1T4Z0RM8MNFZp1pRPAP_BRacU6WED1dX7
- **Surat Masuk** — https://docs.google.com/document/d/1dngStS7Z8TNygEkNrexPECn4GTqVX1X2/edit?usp=drive_link
- **Srikandi** — https://srikandi.arsip.go.id/auth/login
- **Surat Dinas Daerah Internal BPS** — https://docs.google.com/document/d/10KfEumJuZhna7rFrYSVrAklsNkNatar4/edit?usp=drive_link
- **Surat Dinas Daerah Eksternal BPS** — https://docs.google.com/document/d/1DnAETg8DCuh9YdosA2BzYnmhyL0-DVNr/edit?usp=drive_link
- **Surat Tugas Daerah** — https://docs.google.com/document/d/1PD5lyY71bYBHj3aKe3ht8AxzyIknO2Ee/edit?usp=drive_link
- **Undangan Internal/Eksternal Daerah** — https://docs.google.com/document/d/1jj0V4qdfnYeR9LKibIJRhH47844xQPbo/edit?usp=drive_link
- **Memorandum** — https://docs.google.com/document/d/1fTPqmOphR5aVhnKe57UWndLYWZoWz2Z1/edit?usp=drive_link
- **Nota Dinas** — https://docs.google.com/document/d/13fx_XKG9yX7p0kVF9AnRC0z_qxzQGGrM/edit?usp=drive_link
- **Surat Pengumuman** — https://docs.google.com/document/d/1GOwWIiV7pzIjFZMqB74zfTduoz7kQ_Ck/edit?usp=drive_link
- **Template SK** — https://docs.google.com/document/d/1_X0MRxBMYBpoyiG0J0UVlJK4empeIe2X/edit?usp=drive_link
- **Template Notula** — https://docs.google.com/document/d/1hchlkQESk9WanMtkw4j4gxoJDv-I9AqboTak3P23kOQ/edit?usp=drive_link
- **Template KAK** — https://drive.google.com/drive/folders/1s_yQCbMjP9uMjlwn96sYDvV_1Xw5a2Ln

</details>

---

## 4. Kehumasan

`kehumasan` · ikon `megaphone`

> Pedoman dan SOP kehumasan, kanal media sosial resmi, matriks beban kerja Humpro, dan digitalisasi.

### Subkategori

| Urut | Nama | Slug | Deskripsi |
|------|------|------|-----------|
| 1 | Pedoman dan SOP | `pedoman-dan-sop` | Halaman ini berisi kumpulan pedoman dan Standar Operasional Prosedur (SOP) yang berlaku di BPS Kabupaten Nunukan. |
| 2 | Media Sosial | `media-sosial` | Daftar akun resmi media sosial BPS Kabupaten Nunukan sebagai sarana publikasi data, edukasi statistik, dan interaksi dengan masyarakat. |

### Konten

| # | Judul | Subkategori | Jenis | Akses | Status tautan | Sumber |
|---|-------|-------------|-------|-------|---------------|--------|
| 1 | Buku Pedoman Pengelolaan Media Sosial BPS | pedoman-dan-sop | link | public | PUBLIC | `/view/spbu-6504/kehumasan/pedoman-dan-sop` |
| 2 | SOP Kehumasan | pedoman-dan-sop | link | internal | PUBLIC | `/view/spbu-6504/kehumasan/pedoman-dan-sop` |
| 3 | Facebook BPS Kabupaten Nunukan | media-sosial | link | public | PUBLIC | `/view/spbu-6504/kehumasan/media-sosial` |
| 4 | Instagram BPS Kabupaten Nunukan | media-sosial | link | public | PUBLIC | `/view/spbu-6504/kehumasan/media-sosial` |
| 5 | TikTok BPS Kabupaten Nunukan | media-sosial | link | public | PUBLIC | `/view/spbu-6504/kehumasan/media-sosial` |
| 6 | YouTube BPS Kabupaten Nunukan | media-sosial | link | public | PUBLIC | `/view/spbu-6504/kehumasan/media-sosial` |
| 7 | WhatsApp VIRA | media-sosial | link | public | PUBLIC | `/view/spbu-6504/kehumasan/media-sosial` |
| 8 | Matriks Beban Kerja Humas & Protokoler | — | link | internal | PUBLIC | `/view/spbu-6504/kehumasan` |
| 9 | Digitalisasi Kehumasan | — | link | internal | PUBLIC | `/view/spbu-6504/kehumasan` |
| 10 | Tutorial SPBU | — | link | public | PUBLIC | `/view/spbu-6504/home` |
| 11 | Testimoni SPBU | — | link | public | PUBLIC | `/view/spbu-6504/home` |

<details>
<summary>URL lengkap kategori ini</summary>

- **Buku Pedoman Pengelolaan Media Sosial BPS** — http://s.bps.go.id/BukuMedsosBPS
- **SOP Kehumasan** — https://drive.google.com/drive/folders/10SdR3MfB2EiNCKOfkrr1RyiOUfFqMo34
- **Facebook BPS Kabupaten Nunukan** — https://www.facebook.com/bpsnunukan
- **Instagram BPS Kabupaten Nunukan** — https://www.instagram.com/bpskabnunukan/
- **TikTok BPS Kabupaten Nunukan** — https://www.tiktok.com/@bpskabnunukan
- **YouTube BPS Kabupaten Nunukan** — https://www.youtube.com/@bpskabnunukan
- **WhatsApp VIRA** — https://wa.me/6285117006504
- **Matriks Beban Kerja Humas & Protokoler** — https://docs.google.com/document/d/1cCfFAHjtg__CS6IzjRyA7FuXaCX8z9PH/edit?usp=drive_link
- **Digitalisasi Kehumasan** — https://drive.google.com/drive/folders/1R88xtIr78LTdKg4dB9JKMuvCtf69i9S_
- **Tutorial SPBU** — https://www.youtube.com/watch?v=uMezCynTrjo
- **Testimoni SPBU** — https://www.youtube.com/watch?v=IzV0ZER9ddc

</details>

---

## 5. Hukum dan Organisasi

`hukum-dan-organisasi` · ikon `scale`

> Kumpulan peraturan kepegawaian, keuangan, SAKIP, organisasi BPS, keputusan mitra statistik, dan peraturan lain.

### Konten

| # | Judul | Subkategori | Jenis | Akses | Status tautan | Sumber |
|---|-------|-------------|-------|-------|---------------|--------|
| 1 | Perpres Nomor 11 Tahun 2024 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 2 | Peraturan BKN Nomor 6 Tahun 2022 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 3 | Peraturan BPS Nomor 3 Tahun 2024 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 4 | Peraturan BPS Nomor 4 Tahun 2022 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 5 | PP Nomor 94 Tahun 2021 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 6 | Kepka Nomor 182 Tahun 2024 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 7 | Surat Edaran Kepala BKN Nomor 16 Tahun 2023 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 8 | Surat Edaran Kepala BPS No 2 Tahun 2024 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 9 | PMK Nomor 210 Tahun 2022 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 10 | PMK Nomor 62 Tahun 2023 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 11 | PMK Nomor 119 Tahun 2023 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 12 | Perka BPS Nomor 165 Tahun 2024 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 13 | Perka BPS Nomor 115 Tahun 2024 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 14 | Permen Nomor 53 Tahun 2014 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 15 | Peraturan Kepala BPS Nomor 3 Tahun 2022 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 16 | Perpres Nomor 86 Tahun 2007 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 17 | Peraturan BPS Nomor 7 Tahun 2020 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 18 | PP Nomor 51 Tahun 1999 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 19 | Perka BPS Nomor 5 Tahun 2023 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 20 | Kepka Mitra Statistik Tahun 2024 | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 21 | Folder Peraturan Kepegawaian | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 22 | Folder Peraturan Keuangan | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 23 | Folder Peraturan SAKIP | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 24 | Folder Peraturan Tentang Organisasi BPS | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 25 | Folder Kepka Mitra Statistik | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |
| 26 | Folder Peraturan Lain | — | link | public | PUBLIC | `/view/spbu-6504/hukum-dan-organisasi` |

<details>
<summary>URL lengkap kategori ini</summary>

- **Perpres Nomor 11 Tahun 2024** — https://drive.google.com/file/d/1QnSMYPHbzlEma1NfHgjSJm5AlP4WTvAv/view
- **Peraturan BKN Nomor 6 Tahun 2022** — https://drive.google.com/file/d/14CHQp5nPn8bv3RcrNByJQBYHDq-Fm1BX/view
- **Peraturan BPS Nomor 3 Tahun 2024** — https://drive.google.com/file/d/1Q_0LuXDkAr0l9ySI8Nw9Lbey1Sqzqyu_/view
- **Peraturan BPS Nomor 4 Tahun 2022** — https://drive.google.com/file/d/1kBkeOrVYbobTR_moPZJ6902uChByKCkl/view
- **PP Nomor 94 Tahun 2021** — https://drive.google.com/file/d/13JXsZ0ERFjxMiqWfNr8FDvSUkscZzLFW/view
- **Kepka Nomor 182 Tahun 2024** — https://drive.google.com/file/d/1QikynEFq0uoPllwmLGpnhC0-3NjIUAqj/view
- **Surat Edaran Kepala BKN Nomor 16 Tahun 2023** — https://drive.google.com/file/d/1I__7UjwY4qJ51NonQremYUiHWcvY2qLM/view
- **Surat Edaran Kepala BPS No 2 Tahun 2024** — https://drive.google.com/file/d/1DL6D22DMhWK78VoApg9ALXsufJBSXjmg/view
- **PMK Nomor 210 Tahun 2022** — https://drive.google.com/file/d/1qAc6fBUut_it6rVGkLgK4nD4O6Ka2vmt/view
- **PMK Nomor 62 Tahun 2023** — https://drive.google.com/file/d/1EremmUqeBSIqT41vQBA2Aiz_d7Vw4oZO/view
- **PMK Nomor 119 Tahun 2023** — https://drive.google.com/file/d/1T9OpuYiEwG8wdfLmmWIvWipGCUhDHYvZ/view
- **Perka BPS Nomor 165 Tahun 2024** — https://drive.google.com/file/d/1AGYp-b4iFRne4RhE3ZEx4B1PZBOAfB8R/view
- **Perka BPS Nomor 115 Tahun 2024** — https://drive.google.com/file/d/1JxSHOyrSIsoJoEuGIVGqjyfnEeNgom1D/view
- **Permen Nomor 53 Tahun 2014** — https://drive.google.com/file/d/1Kx9KAkqnhxls4HRMW3JK12tRq7mGleVq/view
- **Peraturan Kepala BPS Nomor 3 Tahun 2022** — https://drive.google.com/file/d/1XdUX31elUOiiRx7PWcvnL2nwm9d0z9oU/view
- **Perpres Nomor 86 Tahun 2007** — https://drive.google.com/file/d/1hW6eFGSPz9ZAvvQRCZ3Sw50ENB8j_1k2/view
- **Peraturan BPS Nomor 7 Tahun 2020** — https://drive.google.com/file/d/1-fc0xHAPZ2agqIpTw8K7OWckFg4-1Viw/view
- **PP Nomor 51 Tahun 1999** — https://drive.google.com/file/d/1P7XErHHLhXuDdXIR-cmFSFvr8k6EzAwB/view
- **Perka BPS Nomor 5 Tahun 2023** — https://drive.google.com/file/d/1Xawj8TYWv9ZmKcBbdroADuht1S-B5lIs/view
- **Kepka Mitra Statistik Tahun 2024** — https://drive.google.com/file/d/1CwKupn9CsaFGhvd77YljCi9A0OxgqU80/view
- **Folder Peraturan Kepegawaian** — https://drive.google.com/drive/folders/1v4Yq9ckG00HRshiz0wFeWLQpKJpKgiQB
- **Folder Peraturan Keuangan** — https://drive.google.com/drive/folders/1DMTnuvOKierlgobwMt-sCeL55S5K6Kd4
- **Folder Peraturan SAKIP** — https://drive.google.com/drive/folders/1rn2SLfMBGUI6CuwYChFNQ_zIRbsHFzBB
- **Folder Peraturan Tentang Organisasi BPS** — https://drive.google.com/drive/folders/1a2DjVxBkF07hiNzNHhB37BiVf8ieg9Wl
- **Folder Kepka Mitra Statistik** — https://drive.google.com/drive/folders/1zeyj6XXJonuWnmgCWQlboZJPdAdVfcZV
- **Folder Peraturan Lain** — https://drive.google.com/drive/folders/1FepgCmOkR05uhub22LiVG30e6kGZxDJN

</details>

---

## 6. Persediaan dan Barang Milik Negara (BMN)

`persediaan-dan-bmn` · ikon `package`

> Formulir persediaan, kartu kendali stok, daftar dan laporan BMN, serta dokumen pendukung pengelolaan aset.

### Konten

| # | Judul | Subkategori | Jenis | Akses | Status tautan | Sumber |
|---|-------|-------------|-------|-------|---------------|--------|
| 1 | Form Pengambilan Barang Persediaan | — | link | internal | PUBLIC | `/view/spbu-6504/persediaan-dan-bmn` |
| 2 | Persetujuan Pengambilan Barang Persediaan | — | link | internal | PUBLIC | `/view/spbu-6504/persediaan-dan-bmn` |
| 3 | Kartu Kendali Barang Persediaan (Update Stock) | — | link | internal | PUBLIC | `/view/spbu-6504/persediaan-dan-bmn` |
| 4 | Laporan Kondisi Barang | — | link | internal | PUBLIC | `/view/spbu-6504/persediaan-dan-bmn` |
| 5 | Daftar BMN | — | link | internal | PUBLIC | `/view/spbu-6504/persediaan-dan-bmn` |
| 6 | Laporan BMN | — | link | internal | PUBLIC | `/view/spbu-6504/persediaan-dan-bmn` |
| 7 | Laporan Persediaan | — | link | internal | PUBLIC | `/view/spbu-6504/persediaan-dan-bmn` |
| 8 | STNK dan BPKB | — | link | internal | PUBLIC | `/view/spbu-6504/persediaan-dan-bmn` |
| 9 | Risalah Lelang | — | link | internal | PUBLIC | `/view/spbu-6504/persediaan-dan-bmn` |
| 10 | Berita Acara Serah Terima | — | link | internal | PUBLIC | `/view/spbu-6504/persediaan-dan-bmn` |
| 11 | Sensus BMN 2025 | — | link | internal | PUBLIC | `/view/spbu-6504/persediaan-dan-bmn` |

<details>
<summary>URL lengkap kategori ini</summary>

- **Form Pengambilan Barang Persediaan** — http://s.bps.go.id/PengambiBarangPersediaan6504
- **Persetujuan Pengambilan Barang Persediaan** — http://s.bps.go.id/PersetujuanPengambilanBarang6504
- **Kartu Kendali Barang Persediaan (Update Stock)** — http://s.bps.go.id/KartuKendaliBarangPersediaan6504
- **Laporan Kondisi Barang** — http://s.bps.go.id/LaporanKondisiBarang6504
- **Daftar BMN** — http://s.bps.go.id/DaftarBMN6504
- **Laporan BMN** — http://s.bps.go.id/LaporanBMN6504
- **Laporan Persediaan** — http://s.bps.go.id/LaporanPersediaan6504
- **STNK dan BPKB** — http://s.bps.go.id/BPKB_STNK6504
- **Risalah Lelang** — http://s.bps.go.id/RisalahLelang6504
- **Berita Acara Serah Terima** — http://s.bps.go.id/BAST6504
- **Sensus BMN 2025** — http://s.bps.go.id/SensusBMN6504_2025

</details>

---

## 7. Perlengkapan dan Rumah Tangga

`perlengkapan-dan-rumah-tangga` · ikon `building-2`

> Formulir pengembangan kantor serta informasi pengelolaan pegawai outsourcing dan sarana prasarana.

### Subkategori

| Urut | Nama | Slug | Deskripsi |
|------|------|------|-----------|
| 1 | Tentang Pegawai Outsourcing | `tentang-pegawai-outsourcing` | Informasi mengenai status, tugas, dan pengelolaan pegawai outsourcing di BPS Kabupaten Nunukan. |

### Konten

| # | Judul | Subkategori | Jenis | Akses | Status tautan | Sumber |
|---|-------|-------------|-------|-------|---------------|--------|
| 1 | Form Saran Pengembangan Kantor | — | link | public | PUBLIC | `/view/spbu-6504/perlengkapan-dan-rumah-tangga` |
| 2 | Laporan Penyedia | tentang-pegawai-outsourcing | link | internal | PUBLIC | `/view/spbu-6504/perlengkapan-dan-rumah-tangga/tentang-pegawai-outsourching` |
| 3 | Database Pegawai (Outsourcing) | tentang-pegawai-outsourcing | link | internal | PUBLIC | `/view/spbu-6504/perlengkapan-dan-rumah-tangga/tentang-pegawai-outsourching` |
| 4 | Jadwal Satpam | tentang-pegawai-outsourcing | link | internal | PUBLIC | `/view/spbu-6504/perlengkapan-dan-rumah-tangga/tentang-pegawai-outsourching` |

<details>
<summary>URL lengkap kategori ini</summary>

- **Form Saran Pengembangan Kantor** — https://docs.google.com/forms/d/e/1FAIpQLSeQ6c1BJERMBtWTeN95pMr_ib3df8xb4SnHRoVFCmUPSiXO-Q/viewform
- **Laporan Penyedia** — https://drive.google.com/drive/folders/1uuonRv67PRFJBH6eUkiKFMalLiFFHdxW
- **Database Pegawai (Outsourcing)** — https://docs.google.com/spreadsheets/d/1nrCRdfQnosgluPnsi4_5CBCU8zIfNDQKW6k-GWcH3po/edit
- **Jadwal Satpam** — https://drive.google.com/drive/folders/1hVS8eSSiGxw6rriIUU99OpWGKidPTLJS

</details>

---

## 8. Masterlink

`masterlink` · ikon `link-2`

> Kumpulan tautan aplikasi kedinasan, database mitra statistik, bahan paparan pimpinan, dan program prioritas.

### Subkategori

| Urut | Nama | Slug | Deskripsi |
|------|------|------|-----------|
| 1 | Database Mitra 2026 dan Yang Terblacklist | `database-mitra-2026` | Database mitra statistik tahun 2026 yang tersedia beserta daftar mitra terblacklist. |
| 2 | Bahan Paparan Pimpinan | `bahan-paparan-pimpinan` | Kumpulan bahan paparan pimpinan BPS Kabupaten Nunukan terkait dinamika pembangunan, ketenagakerjaan, Sensus Ekonomi 2026, dan DTSEN. |
| 3 | Sensus Ekonomi 2026 | `sensus-ekonomi-2026` | Informasi pelaksanaan Sensus Ekonomi 2026 BPS Kabupaten Nunukan per bidang. |
| 4 | Inovasi | `inovasi` | Halaman inovasi BPS Kabupaten Nunukan. |

### Konten

| # | Judul | Subkategori | Jenis | Akses | Status tautan | Sumber |
|---|-------|-------------|-------|-------|---------------|--------|
| 1 | SPANINT Kemenkeu | — | link | public | PUBLIC | `/view/spbu-6504/masterlink` |
| 2 | SAKTI Kemenkeu | — | link | public | PUBLIC | `/view/spbu-6504/masterlink` |
| 3 | Monsakti | — | link | public | UNVERIFIED | `/view/spbu-6504/masterlink` |
| 4 | Satu DJA | — | link | public | PUBLIC | `/view/spbu-6504/masterlink` |
| 5 | Digit Kemenkeu (Gaji) | — | link | public | PUBLIC | `/view/spbu-6504/masterlink` |
| 6 | Backoffice BPS | — | link | public | UNVERIFIED | `/view/spbu-6504/masterlink` |
| 7 | SIMBARA | — | link | public | PUBLIC | `/view/spbu-6504/masterlink` |
| 8 | Monev BPS | — | link | public | UNVERIFIED | `/view/spbu-6504/masterlink` |
| 9 | Sinergi BPS | — | link | public | UNVERIFIED | `/view/spbu-6504/masterlink` |
| 10 | ESR Menpan RB | — | link | public | PUBLIC | `/view/spbu-6504/masterlink` |
| 11 | EPSS BPS | — | link | internal | PUBLIC | `/view/spbu-6504/masterlink` |
| 12 | Spreadsheet Masterlink 2 | — | link | internal | PUBLIC | `/view/spbu-6504/masterlink` |
| 13 | Spreadsheet Masterlink 3 | — | link | internal | PUBLIC | `/view/spbu-6504/masterlink` |
| 14 | RABU REBI | — | link | public | PUBLIC | `/view/spbu-6504/masterlink` |
| 15 | SPARTAN BPS Nunukan | — | link | public | PUBLIC | `/view/spbu-6504/masterlink` |
| 16 | LMS BPS Nunukan | — | link | public | PUBLIC | `/view/spbu-6504/masterlink` |
| 17 | WhatsApp VIRA | — | link | public | PUBLIC | `/view/spbu-6504/masterlink` |
| 18 | KIP App BPS | — | link | public | PUBLIC | `/view/spbu-6504/masterlink` |
| 19 | SIPECUT BPS | — | link | public | UNVERIFIED | `/view/spbu-6504/masterlink` |
| 20 | SIIMUT BPS | — | link | public | PUBLIC | `/view/spbu-6504/masterlink` |
| 21 | ASN Digital BKN | — | link | public | PUBLIC | `/view/spbu-6504/masterlink` |
| 22 | Jafung BPS (Ukom) | — | link | public | PUBLIC | `/view/spbu-6504/masterlink` |
| 23 | Zoom Rapat BPS Nunukan | — | link | internal | PUBLIC | `/view/spbu-6504/masterlink` |
| 24 | Database Mitra 2026 | database-mitra-2026 | link | internal | PUBLIC | `/view/spbu-6504/masterlink/database-mitra-2026-dan-yang-terblacklist` |
| 25 | Dinamika Pembangunan di Kabupaten Nunukan Tahun 2025 | bahan-paparan-pimpinan | link | public | PUBLIC | `/view/spbu-6504/bahan-paparan` |
| 26 | Kontribusi Tenaga Kerja terhadap Pertumbuhan Ekonomi Kabupaten Nunukan Tahun 2025 | bahan-paparan-pimpinan | link | public | PUBLIC | `/view/spbu-6504/bahan-paparan` |
| 27 | Langkah Strategis Pelaksanaan SE2026 BPS Kabupaten Nunukan | bahan-paparan-pimpinan | link | public | PUBLIC | `/view/spbu-6504/bahan-paparan` |
| 28 | Peran BPS Kabupaten Nunukan dalam Pemutakhiran DTSEN Tahun 2026 | bahan-paparan-pimpinan | link | public | PUBLIC | `/view/spbu-6504/bahan-paparan` |
| 29 | Perkembangan Harga Bulan Januari 2025 Kabupaten Nunukan | bahan-paparan-pimpinan | link | public | PUBLIC | `/view/spbu-6504/bahan-paparan` |
| 30 | Spreadsheet Sensus Ekonomi 2026 BPS Kabupaten Nunukan | sensus-ekonomi-2026 | link | internal | PUBLIC | `/view/spbu-6504/se2026` |
| 31 | Surat Dukungan Sensus Ekonomi oleh K/L/D/I di Kabupaten Nunukan | sensus-ekonomi-2026 | link | internal | PUBLIC | `/view/spbu-6504/se2026` |

<details>
<summary>URL lengkap kategori ini</summary>

- **SPANINT Kemenkeu** — https://spanint.kemenkeu.go.id/spanint/latest/app/
- **SAKTI Kemenkeu** — https://sakti.kemenkeu.go.id/
- **Monsakti** — https://monsakti.kemenkeu.go.id/
- **Satu DJA** — https://satudja.kemenkeu.go.id/login?q=0e8b2
- **Digit Kemenkeu (Gaji)** — https://digit.kemenkeu.go.id/oauth2?response_type=code&client_id=3b955a8f5d5d1d584fd31428d9df556d&redirect_uri=https://gaji.kemenkeu.go.id/ws-gaji/oauth2callback&state=12345
- **Backoffice BPS** — https://backoffice.bps.go.id/
- **SIMBARA** — https://sites.google.com/view/simbara/home
- **Monev BPS** — https://monev.bps.go.id/monevnew/index.php?r=site/login
- **Sinergi BPS** — https://sinergi.web.bps.go.id/
- **ESR Menpan RB** — https://esr.menpan.go.id/
- **EPSS BPS** — https://docs.google.com/spreadsheets/d/1CLWTOAQD_hJvhsmBWXERn_dXwSWeyqBs4cUGzD0hklc/edit
- **Spreadsheet Masterlink 2** — https://docs.google.com/spreadsheets/d/1lg6MZRKfLxEDOTSp8-7aDdsk_564OG1X1NUwFDTJjM4/edit
- **Spreadsheet Masterlink 3** — https://docs.google.com/spreadsheets/d/1VK2JCM8UV763IjLo1VrSivifz7EI3rs83gH2RUQQTBE/edit
- **RABU REBI** — https://s.id/raburebi
- **SPARTAN BPS Nunukan** — https://spartan.bpsnunukan.id/
- **LMS BPS Nunukan** — https://lms.bpsnunukan.id/
- **WhatsApp VIRA** — https://wa.me/6285117006504
- **KIP App BPS** — https://webapps.bps.go.id/kipapp/#/auth/login
- **SIPECUT BPS** — https://sipecut.bps.go.id/
- **SIIMUT BPS** — https://sdm.bps.go.id/siimut/web/
- **ASN Digital BKN** — https://asndigital.bkn.go.id/
- **Jafung BPS (Ukom)** — https://jafung.bps.go.id/ukom/site/index
- **Zoom Rapat BPS Nunukan** — https://us06web.zoom.us/j/4934731789?pwd=2bpLBMN7d6i9GKbzQUEJUWACdUKvEi.1
- **Database Mitra 2026** — https://docs.google.com/spreadsheets/d/1s22HyVspQ_yPUjMpg3JWPToveTfZWn7pHdfCqzGmEVk/edit
- **Dinamika Pembangunan di Kabupaten Nunukan Tahun 2025** — https://drive.google.com/file/d/1U7lf3wkYVpBRKkFVSPSC1N6uL6I_1-Xn/view
- **Kontribusi Tenaga Kerja terhadap Pertumbuhan Ekonomi Kabupaten Nunukan Tahun 2025** — https://drive.google.com/file/d/1v74JkJM0fNXeHlLK0o25NcD15C4kJy22/view
- **Langkah Strategis Pelaksanaan SE2026 BPS Kabupaten Nunukan** — https://drive.google.com/file/d/12_0nY_4FVBBfJmiHTPS8ZxIJcrpxFqZr/view
- **Peran BPS Kabupaten Nunukan dalam Pemutakhiran DTSEN Tahun 2026** — https://drive.google.com/file/d/1ymi8O5ma82Lgyy9dL845zgUJ6G3n-aPU/view
- **Perkembangan Harga Bulan Januari 2025 Kabupaten Nunukan** — https://drive.google.com/file/d/174murMApzz6NLKV8hy8NKAqffCbBhnEt/view
- **Spreadsheet Sensus Ekonomi 2026 BPS Kabupaten Nunukan** — https://docs.google.com/spreadsheets/d/10UMaBhRKmiVPX4Hn1SFZR4SCz8RHcE80KXKkj0RWYCM/edit
- **Surat Dukungan Sensus Ekonomi oleh K/L/D/I di Kabupaten Nunukan** — https://docs.google.com/folderview?id=1aWz4l9qjGDHSOIqVq3-3sDaQcA89PWZ1

</details>

---

## Temuan & Catatan Migrasi

- Halaman /inovasi tidak memiliki konten teks (hanya gambar yang tidak dapat diunduh) — perlu diisi admin.
- Halaman /se2026/bidang-administrasi-dan-hubungan-masyarakat tidak memiliki konten teks.
- Halaman /se2026/bidang-teknis-pendataan-dan-manajemen-lapangan, /se2026/bidang-pengolahan-teknologi-informasi-dan-diseminasi, /se2026/bidang-analisis-kualitas-data-dan-manajemen-risiko hanya berisi judul tanpa isi.
- Halaman /perlengkapan-dan-rumah-tangga/tentang-pegawai-outsourching hanya berisi judul.
- Halaman /kepegawaian/sapa-360/sertifikat menyebut 'masih belum tersedia' untuk sebagian sertifikat.
- Tautan '🔒 Arsip BMN dan Persediaan' pada kategori Persediaan dan BMN tidak memiliki URL tujuan.
- Beberapa folder Drive pada beranda lama memerlukan login Google (Pedoman Administrasi Keuangan, Kartu Kendali SPM, DIPA/POK, SPI, Surat Masuk); versi publik tersedia di halaman kategori.
- 5 tautan aplikasi eksternal tidak dapat diverifikasi otomatis (Monsakti, Backoffice BPS, Monev BPS, Sinergi BPS, SIPECUT) karena menolak koneksi otomatis — status ditandai UNVERIFIED.
- Logo BPS pada situs lama tidak dapat diunduh (403 Forbidden) sehingga aset logo perlu disiapkan manual oleh admin.
