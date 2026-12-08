# Daftar PBI dan Tugas Non-PBI PosyanduKu

Sumber acuan isi setiap PBI. Kriteria penerimaan di sini sama dengan issue Jira (project **PSKC**). Jika berubah, perbarui Jira dan file ini dalam pull request yang sama, lalu catat alasannya di `docs/keputusan.md`.

Sprint 1: minggu 7 hingga 10 · Sprint 2: minggu 11 hingga 15 · Story point total: 86

## Ringkasan

| PBI | Jira | Fitur | PIC | Sprint | SP |
|---|---|---|---|---|---|
| PBI-01 | PSKC-1 | Kelola Data Posyandu | Ferrer Nafier | 1 | 3 |
| PBI-02 | PSKC-2 | Kelola Akun Kader | Ferrer Nafier | 1 | 5 |
| PBI-03 | PSKC-3 | Kelola Inventaris Alat | Ferrer Nafier | 2 | 3 |
| PBI-04 | PSKC-4 | Kelola dan Verifikasi Data Orang Tua/Wali | Muhammad Wildan Zuhdi Athallah | 1 | 5 |
| PBI-05 | PSKC-5 | Kelola Data Balita | Muhammad Wildan Zuhdi Athallah | 1 | 5 |
| PBI-06 | PSKC-6 | Kelola Data Kelahiran | Muhammad Wildan Zuhdi Athallah | 2 | 3 |
| PBI-07 | PSKC-7 | Kelola Standar Antropometri | Abdurrahman Musa | 1 | 5 |
| PBI-08 | PSKC-8 | Kelola Pemeriksaan Bulanan | Abdurrahman Musa | 1 | 8 |
| PBI-09 | PSKC-9 | Kelola Rujukan Balita | Abdurrahman Musa | 2 | 5 |
| PBI-10 | PSKC-10 | Kelola Jenis Vaksin | Muhammad Zaidan Nur Ihsan | 1 | 3 |
| PBI-11 | PSKC-11 | Kelola Catatan Imunisasi | Muhammad Zaidan Nur Ihsan | 1 | 5 |
| PBI-12 | PSKC-12 | Kelola Vitamin A dan Obat Cacing | Muhammad Zaidan Nur Ihsan | 2 | 3 |
| PBI-13 | PSKC-13 | Kelola Jadwal Kegiatan | Firman Zuhdi Affandi | 1 | 3 |
| PBI-14 | PSKC-14 | Kelola RSVP Kehadiran | Firman Zuhdi Affandi | 1 | 3 |
| PBI-15 | PSKC-15 | Kelola Daftar Hadir | Firman Zuhdi Affandi | 2 | 3 |
| PBI-16 | PSKC-16 | Kelola Laporan SKDN | Radja Ilham Al-Ghozali | 1 | 5 |
| PBI-17 | PSKC-17 | Kelola Kunjungan Rumah | Radja Ilham Al-Ghozali | 1 | 3 |
| PBI-18 | PSKC-18 | Kelola Konsultasi | Radja Ilham Al-Ghozali | 2 | 5 |
| PBI-19 | PSKC-19 | Kelola Artikel Edukasi | Muhamad Fadil | 1 | 3 |
| PBI-20 | PSKC-20 | Kelola Skrining Perkembangan Anak (KPSP) | Muhamad Fadil | 1 | 3 |
| PBI-21 | PSKC-21 | Kelola Pendataan PHBS Rumah Tangga | Muhamad Fadil | 2 | 5 |

## Rincian PBI

### PBI-01 Kelola Data Posyandu

- **Jira:** PSKC-1 (Epic PSKC-22) · **PIC:** Ferrer Nafier · **Sprint:** 1 · **SP:** 3
- **User story:** Sebagai admin, saya ingin mengelola data posyandu agar puskesmas memiliki daftar posyandu yang akurat.
- **Kriteria penerimaan:**
  - (C) Tambah posyandu; nama, alamat, dan wilayah wajib diisi; nama unik dalam satu wilayah.
  - (R) Daftar posyandu dengan pencarian nama dan pagination.
  - (U) Ubah data dan status aktif/nonaktif.
  - (D) Hapus dengan konfirmasi; posyandu yang sudah dipakai data lain hanya dapat dinonaktifkan.

### PBI-02 Kelola Akun Kader

- **Jira:** PSKC-2 (Epic PSKC-22) · **PIC:** Ferrer Nafier · **Sprint:** 1 · **SP:** 5
- **User story:** Sebagai admin, saya ingin mengelola akun kader agar setiap kader dapat bertugas di posyandunya.
- **Kriteria penerimaan:**
  - (C) Buat akun kader dengan email unik dan kata sandi ter-hash, terhubung ke satu posyandu.
  - (R) Daftar kader per posyandu.
  - (U) Ubah data, pindahkan posyandu, atau nonaktifkan; kader nonaktif tidak dapat login.
  - (D) Hapus dengan konfirmasi; kader yang sudah tercatat di data lain hanya dapat dinonaktifkan.

### PBI-03 Kelola Inventaris Alat

- **Jira:** PSKC-3 (Epic PSKC-22) · **PIC:** Ferrer Nafier · **Sprint:** 2 · **SP:** 3
- **User story:** Sebagai kader, saya ingin mengelola inventaris alat posyandu agar alat timbang dan ukur yang dipakai selalu layak.
- **Kriteria penerimaan:**
  - (C) Tambah alat dengan nama, jenis, jumlah, kondisi, dan tanggal kalibrasi terakhir.
  - (R) Daftar alat per posyandu; alat rusak atau kalibrasi lebih dari satu tahun ditandai; admin melihat semua posyandu.
  - (U) Ubah kondisi dan tanggal kalibrasi.
  - (D) Hapus dengan konfirmasi.

### PBI-04 Kelola dan Verifikasi Data Orang Tua/Wali

- **Jira:** PSKC-4 (Epic PSKC-23) · **PIC:** Muhammad Wildan Zuhdi Athallah · **Sprint:** 1 · **SP:** 5
- **User story:** Sebagai kader, saya ingin memverifikasi dan mengelola data orang tua/wali yang mendaftar agar hanya orang tua yang sah yang dapat mengakses data balita.
- **Kriteria penerimaan:**
  - (C) Kader melengkapi data keluarga (nama, telepon, alamat) untuk akun orang tua yang mendaftar lewat Register.
  - (R) Daftar orang tua di posyandu beserta status verifikasi (menunggu, terverifikasi, ditolak) dan pencarian.
  - (U) Kader memverifikasi atau menolak akun dengan alasan wajib, dan mengubah data; orang tua mengubah profil dan kontaknya sendiri; akun yang belum terverifikasi tidak dapat melihat data balita.
  - (D) Hapus dengan konfirmasi jika belum memiliki balita terdaftar.

### PBI-05 Kelola Data Balita

- **Jira:** PSKC-5 (Epic PSKC-23) · **PIC:** Muhammad Wildan Zuhdi Athallah · **Sprint:** 1 · **SP:** 5
- **User story:** Sebagai kader, saya ingin mengelola data balita agar setiap anak di wilayah posyandu terdata.
- **Kriteria penerimaan:**
  - (C) Nama, tanggal lahir, jenis kelamin, orang tua, dan posyandu wajib diisi; tanggal lahir tidak di masa depan dan umur maksimal 59 bulan.
  - (R) Daftar balita posyandu; orang tua hanya melihat anaknya.
  - (U) Ubah data dan arsipkan balita yang pindah atau berusia 5 tahun.
  - (D) Hapus data salah input dengan konfirmasi.

### PBI-06 Kelola Data Kelahiran

- **Jira:** PSKC-6 (Epic PSKC-23) · **PIC:** Muhammad Wildan Zuhdi Athallah · **Sprint:** 2 · **SP:** 3
- **User story:** Sebagai kader, saya ingin mengelola data kelahiran balita agar balita dengan riwayat lahir berisiko mudah dikenali.
- **Kriteria penerimaan:**
  - (C) Isi berat lahir, panjang lahir, usia kehamilan, dan tempat lahir; satu data per balita.
  - (R) Tampil di detail balita; berat lahir di bawah 2.500 gram ditandai BBLR.
  - (U) Ubah data kelahiran.
  - (D) Hapus dengan konfirmasi.

### PBI-07 Kelola Standar Antropometri

- **Jira:** PSKC-7 (Epic PSKC-24) · **PIC:** Abdurrahman Musa · **Sprint:** 1 · **SP:** 5
- **User story:** Sebagai admin, saya ingin mengelola tabel standar antropometri agar perhitungan status gizi mengacu pada standar resmi.
- **Kriteria penerimaan:**
  - (C) Tambah baris acuan (indeks, jenis kelamin, umur atau panjang/tinggi, nilai −3 SD s.d. +3 SD) secara manual atau impor CSV.
  - (R) Daftar acuan per indeks dan jenis kelamin.
  - (U) Ubah baris dengan validasi nilai SD berurutan naik.
  - (D) Hapus baris dengan konfirmasi.

### PBI-08 Kelola Pemeriksaan Bulanan

- **Jira:** PSKC-8 (Epic PSKC-24) · **PIC:** Abdurrahman Musa · **Sprint:** 1 · **SP:** 8
- **User story:** Sebagai kader, saya ingin mengelola data pemeriksaan bulanan agar pertumbuhan dan status gizi balita terpantau.
- **Kriteria penerimaan:**
  - (C) Input berat, tinggi, dan lingkar kepala; umur dihitung otomatis; status gizi BB/U, TB/U, dan BB/TB dihitung dari tabel PBI-07; TB/U di bawah −2 SD ditandai berisiko stunting.
  - (R) Riwayat per balita beserta grafik berat dan tinggi; orang tua melihat milik anaknya dengan catatan bukan diagnosis medis.
  - (U) Koreksi dengan alasan; status gizi dihitung ulang.
  - (D) Hapus dengan konfirmasi dan alasan wajib; data disembunyikan (soft delete) dan alasannya tersimpan di kolom `alasan_hapus`.

### PBI-09 Kelola Rujukan Balita

- **Jira:** PSKC-9 (Epic PSKC-24) · **PIC:** Abdurrahman Musa · **Sprint:** 2 · **SP:** 5
- **User story:** Sebagai kader, saya ingin mengelola rujukan balita berisiko agar segera ditangani bidan.
- **Kriteria penerimaan:**
  - (C) Buat rujukan dari pemeriksaan berisiko dengan alasan wajib; satu rujukan menunggu per balita.
  - (R) Kader melihat rujukan posyandunya, bidan melihat semua, orang tua melihat milik anaknya.
  - (U) Kader mengubah selama menunggu; bidan menerima dengan tanggal penanganan atau menolak dengan catatan.
  - (D) Kader membatalkan selama status menunggu.

### PBI-10 Kelola Jenis Vaksin

- **Jira:** PSKC-10 (Epic PSKC-25) · **PIC:** Muhammad Zaidan Nur Ihsan · **Sprint:** 1 · **SP:** 3
- **User story:** Sebagai admin, saya ingin mengelola master jenis vaksin agar jadwal imunisasi dapat dihitung sistem.
- **Kriteria penerimaan:**
  - (C) Tambah vaksin dengan nama, dosis ke-, dan usia pemberian (bulan).
  - (R) Daftar vaksin urut usia pemberian.
  - (U) Ubah data atau nonaktifkan.
  - (D) Hapus jika belum dipakai di catatan imunisasi.

### PBI-11 Kelola Catatan Imunisasi

- **Jira:** PSKC-11 (Epic PSKC-25) · **PIC:** Muhammad Zaidan Nur Ihsan · **Sprint:** 1 · **SP:** 5
- **User story:** Sebagai kader, saya ingin mengelola catatan imunisasi balita agar kelengkapan imunisasinya terpantau.
- **Kriteria penerimaan:**
  - (C) Catat vaksin dari master aktif; tanggal tidak di masa depan; vaksin yang sama tidak dapat dicatat dua kali.
  - (R) Riwayat per balita dengan status setiap vaksin (sudah, akan datang, terlambat) dan jadwal berikutnya; orang tua melihat milik anaknya.
  - (U) Koreksi tanggal atau jenis vaksin.
  - (D) Hapus data salah input dengan konfirmasi.

### PBI-12 Kelola Vitamin A dan Obat Cacing

- **Jira:** PSKC-12 (Epic PSKC-25) · **PIC:** Muhammad Zaidan Nur Ihsan · **Sprint:** 2 · **SP:** 3
- **User story:** Sebagai kader, saya ingin mengelola catatan pemberian vitamin A dan obat cacing agar cakupan suplementasi balita tercatat.
- **Kriteria penerimaan:**
  - (C) Catat jenis, tanggal, dan dosis; vitamin A biru untuk usia 6 hingga 11 bulan dan merah untuk 12 hingga 59 bulan.
  - (R) Riwayat per balita dan rekap per periode; orang tua melihat milik anaknya.
  - (U) Koreksi data.
  - (D) Hapus data salah input dengan konfirmasi.

### PBI-13 Kelola Jadwal Kegiatan

- **Jira:** PSKC-13 (Epic PSKC-26) · **PIC:** Firman Zuhdi Affandi · **Sprint:** 1 · **SP:** 3
- **User story:** Sebagai kader, saya ingin mengelola jadwal kegiatan posyandu agar orang tua tahu waktu dan tempatnya.
- **Kriteria penerimaan:**
  - (C) Tambah jadwal dengan tanggal (tidak lampau), jam, lokasi, dan kegiatan.
  - (R) Daftar jadwal; orang tua melihat jadwal posyandu anaknya.
  - (U) Ubah atau jadwalkan ulang.
  - (D) Batalkan atau hapus dengan konfirmasi.

### PBI-14 Kelola RSVP Kehadiran

- **Jira:** PSKC-14 (Epic PSKC-26) · **PIC:** Firman Zuhdi Affandi · **Sprint:** 1 · **SP:** 3
- **User story:** Sebagai orang tua, saya ingin mengelola konfirmasi kehadiran (RSVP) agar kader dapat memperkirakan jumlah peserta.
- **Kriteria penerimaan:**
  - (C) Pilih jadwal dan anak, lalu isi hadir atau tidak hadir beserta catatan.
  - (R) Orang tua melihat RSVP miliknya; kader melihat rekap per jadwal.
  - (U) Ubah sampai sehari sebelum kegiatan.
  - (D) Batalkan sampai sehari sebelum kegiatan.

### PBI-15 Kelola Daftar Hadir

- **Jira:** PSKC-15 (Epic PSKC-26) · **PIC:** Firman Zuhdi Affandi · **Sprint:** 2 · **SP:** 3
- **User story:** Sebagai kader, saya ingin mengelola daftar hadir kegiatan agar tercatat balita yang datang.
- **Kriteria penerimaan:**
  - (C) Catat kehadiran balita pada jadwal di hari kegiatan atau sesudahnya.
  - (R) Daftar hadir per jadwal beserta jumlah hadir dan perbandingan dengan RSVP.
  - (U) Koreksi status hadir.
  - (D) Hapus data salah input.

### PBI-16 Kelola Laporan SKDN

- **Jira:** PSKC-16 (Epic PSKC-27) · **PIC:** Radja Ilham Al-Ghozali · **Sprint:** 1 · **SP:** 5
- **User story:** Sebagai kader, saya ingin mengelola laporan SKDN bulanan agar puskesmas menerima rekap tanpa kertas.
- **Kriteria penerimaan:**
  - (C) Isi jumlah S, K, D, dan N per periode dengan validasi K ≤ S, D ≤ S, dan N ≤ D; satu laporan per posyandu per periode.
  - (R) Daftar laporan beserta persentase D/S dan N/D; laporan terverifikasi dapat diunduh dalam PDF.
  - (U) Kader mengubah selama draft atau dikembalikan; admin memverifikasi atau mengembalikan dengan catatan.
  - (D) Hapus selama masih draft.

### PBI-17 Kelola Kunjungan Rumah

- **Jira:** PSKC-17 (Epic PSKC-27) · **PIC:** Radja Ilham Al-Ghozali · **Sprint:** 1 · **SP:** 3
- **User story:** Sebagai kader, saya ingin mengelola catatan kunjungan rumah agar tindak lanjut balita yang tidak hadir atau memerlukan edukasi di rumah tercatat.
- **Kriteria penerimaan:**
  - (C) Catat balita, tanggal, tujuan kunjungan (balita tidak hadir atau edukasi di rumah), dan hasil; penanganan medis tetap melalui rujukan (PBI-09).
  - (R) Riwayat kunjungan per balita dan per kader.
  - (U) Ubah catatan.
  - (D) Hapus dengan konfirmasi.

### PBI-18 Kelola Konsultasi

- **Jira:** PSKC-18 (Epic PSKC-27) · **PIC:** Radja Ilham Al-Ghozali · **Sprint:** 2 · **SP:** 5
- **User story:** Sebagai orang tua, saya ingin mengajukan pertanyaan kepada bidan agar dapat berkonsultasi tentang anak saya.
- **Kriteria penerimaan:**
  - (C) Orang tua membuat pertanyaan dengan judul, isi, dan anak terkait.
  - (R) Orang tua melihat pertanyaan miliknya; bidan melihat semua.
  - (U) Orang tua mengubah selama belum dijawab; bidan menjawab dan menutup pertanyaan.
  - (D) Orang tua menghapus selama belum dijawab.

### PBI-19 Kelola Artikel Edukasi

- **Jira:** PSKC-19 (Epic PSKC-28) · **PIC:** Muhamad Fadil · **Sprint:** 1 · **SP:** 3
- **User story:** Sebagai admin atau kader, saya ingin mengelola artikel edukasi agar orang tua mendapat informasi kesehatan anak.
- **Kriteria penerimaan:**
  - (C) Tulis artikel dengan judul, isi, dan kategori; tersimpan sebagai draft.
  - (R) Orang tua membaca artikel terbit dan memfilter per kategori.
  - (U) Ubah isi; admin mempublikasikan atau mengarsipkan.
  - (D) Hapus draft dengan konfirmasi.

### PBI-20 Kelola Skrining Perkembangan Anak (KPSP)

- **Jira:** PSKC-20 (Epic PSKC-28) · **PIC:** Muhamad Fadil · **Sprint:** 1 · **SP:** 3
- **User story:** Sebagai kader, saya ingin mencatat hasil skrining perkembangan anak (KPSP) agar keterlambatan perkembangan dapat terdeteksi sejak dini.
- **Kriteria penerimaan:**
  - (C) Catat tanggal, kelompok usia KPSP, dan jumlah jawaban “ya”; sistem mengelompokkan hasil: 9 hingga 10 sesuai, 7 hingga 8 meragukan, ≤6 penyimpangan.
  - (R) Riwayat skrining per balita; orang tua melihat milik anaknya dengan catatan bukan diagnosis medis.
  - (U) Koreksi data; hasil dikelompokkan ulang otomatis.
  - (D) Hapus data salah input dengan konfirmasi.

### PBI-21 Kelola Pendataan PHBS Rumah Tangga

- **Jira:** PSKC-21 (Epic PSKC-28) · **PIC:** Muhamad Fadil · **Sprint:** 2 · **SP:** 5
- **User story:** Sebagai kader, saya ingin mendata penerapan PHBS rumah tangga keluarga balita agar keluarga yang perlu pendampingan kebersihan dan sanitasi dapat diketahui.
- **Kriteria penerimaan:**
  - (C) Isi checklist 10 indikator PHBS untuk satu keluarga per periode; sistem menghitung jumlah indikator yang terpenuhi dan menandai keluarga yang belum memenuhi seluruh indikator.
  - (R) Daftar keluarga per posyandu beserta indikator yang belum terpenuhi.
  - (U) Ubah hasil pendataan.
  - (D) Hapus dengan konfirmasi.

## Tugas non-PBI (Epic PSKC-31)

Wajib ada, tidak dihitung sebagai PBI.

| Jira | Tugas | PIC | Jadwal |
|---|---|---|---|
| PSKC-29 | Setup Docker, Laravel Boost, dan dokumentasi tim | Ferrer Nafier | Persiapan (selesai) |
| PSKC-30 | Landing page, login, dan register | Radja Ilham Al-Ghozali | Persiapan |
| PSKC-32 | Layout Blade dan navigasi per role | Ferrer Nafier | Persiapan |
| PSKC-33 | Setup Laravel Dusk | Firman Zuhdi Affandi | Persiapan |
| PSKC-34 | Notifikasi dalam aplikasi | Muhammad Zaidan Nur Ihsan | Sprint 2, integrasi minggu 14 |
| PSKC-35 | Dashboard admin dan kader | Ferrer Nafier | Sprint 2, integrasi minggu 14 |
