# Catatan Keputusan Tim PosyanduKu

Setiap keputusan yang mengubah cakupan, aturan, atau struktur proyek dicatat di sini melalui pull request. Keputusan yang hanya disampaikan di chat atau rapat belum dianggap berlaku sampai tercatat di file ini.

Format: tanggal · keputusan · alasan · dampak.

| No | Tanggal | Keputusan | Alasan | Dampak |
|---|---|---|---|---|
| K-01 | 2026-10-07 | Topik PosyanduKu: pemantauan gizi dan imunisasi balita | Masalah stunting dan imunisasi nyata di Indonesia | Seluruh proposal |
| K-02 | 2026-10-15 | Fokus pada SDG 3, target 3.2 | Sesuai SDG yang ditetapkan untuk kelas | Proposal 1.1 |
| K-03 | 2026-10-15 | Laravel wajib; MySQL sebagai basis data; Laravel Dusk untuk pengujian | Laravel ditetapkan dosen; Dusk dipilih tim | TR-01, TR-03, TR-05 |
| K-04 | 2026-10-15 | Aturan PBI: minimal 3 PBI per anggota untuk 2 sprint, berkerumitan menengah, satu tujuan bisnis, CRUD penuh, independen | Ketentuan dan klarifikasi dosen | Seluruh PBI |
| K-05 | 2026-10-15 | Landing page, register, login, logout, notifikasi, dan dashboard adalah fitur wajib non-PBI | Klarifikasi dosen | FR-08 s.d. FR-10, Epic PSKC-31 |
| K-06 | 2026-10-15 | Sprint 1 minggu 7 hingga 10, Sprint 2 minggu 11 hingga 15; pola 2 PBI di Sprint 1 dan 1 PBI di Sprint 2 | Jadwal dari dosen; data master selesai lebih dulu | Proposal 5.1, Jira |
| K-07 | 2026-10-23 | PBI-04 menjadi "Kelola dan Verifikasi Data Orang Tua/Wali"; akun orang tua dibuat lewat Register | Menghindari kemiripan dengan PBI-02 (akun kader) | PBI-04, FR-02, FR-08, tabel `orang_tua` |
| K-08 | 2026-10-23 | PBI-20 diganti KPSP, PBI-21 diganti PHBS; kelas ibu balita dihapus | Kelas ibu balita mirip PBI-13 dan PBI-14 milik anggota lain | PBI-20, PBI-21, FR-07 |
| K-09 | 2026-10-23 | Tujuan PBI-17 dibatasi pada balita tidak hadir dan edukasi di rumah | Memperjelas perbedaan dengan rujukan (PBI-09) | PBI-17 |
| K-10 | 2026-10-29 | Nama tabel bahasa Indonesia bentuk tunggal; setiap Model menulis `protected $table` | Konsistensi dengan ERD | Semua Model |
| K-11 | 2026-10-29 | Kolom akun tetap `users.name` | Kompatibel dengan auth Laravel dan `UserFactory` | Tabel `users` |
| K-12 | 2026-10-29 | Tabel master `posyandu`, `kader`, `orang_tua`, `balita` dibekukan setelah persiapan; data contoh memakai seeder bersama | Agar setiap PBI dapat dikerjakan independen | Migration dan seeder |
| K-13 | 2026-10-30 | Pengembangan memakai Docker (PHP 8.4, MySQL 8.0, phpMyAdmin) | Lingkungan yang sama di setiap laptop | TR-10, SETUP.md |
| K-14 | 2026-10-30 | Penghapusan pemeriksaan wajib beralasan dan disimpan di kolom `alasan_hapus` | Jejak audit untuk data kesehatan | PBI-08, tabel `pemeriksaan` |
| K-15 | 2026-10-30 | Landing page, login, dan register menjadi tugas non-PBI Radja (PSKC-30) | Satu PIC untuk seluruh alur autentikasi | FR-08, Jira |
| K-16 | 2026-10-30 | Branch kerja memakai `NamaPendek_Branch`; key Jira wajib ada di commit dan judul pull request | Mengikuti aturan repository yang sudah berjalan, tetap tertaut ke Jira | README, panduan commit |
| K-17 | 2026-12-08 | Setiap anggota memakai satu branch pribadi untuk semua fiturnya (tanpa branch per fitur); satu pull request berisi tepat satu PBI dengan satu key Jira di judulnya; status Jira dipindahkan otomatis oleh Jira Automation | Menyederhanakan alur branch dan menjaga status Jira selalu sesuai progres | Panduan commit, template PR, Jira Automation |
| K-18 | 2026-12-28 | Notifikasi (PSKC-34) tidak dikerjakan; merevisi K-05: notifikasi adalah contoh fitur dari dosen, bukan fitur wajib | Pertimbangan urgensi dan waktu pengerjaan | FR-09, PSKC-34, laporan akhir |
