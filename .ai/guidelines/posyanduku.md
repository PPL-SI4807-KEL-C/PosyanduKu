# Pedoman Proyek PosyanduKu

Pedoman ini berlaku untuk seluruh anggota Kelompok C (PPL-SI4807) dan untuk asisten AI yang dipakai di repository ini. Jika ada konflik dengan kebiasaan umum Laravel, ikuti pedoman ini. Rincian PBI ada di `docs/pbi.md` dan riwayat keputusan di `docs/keputusan.md`.

## Konteks produk

- PosyanduKu adalah aplikasi web pemantauan gizi dan imunisasi balita (SDG 3, target 3.2).
- Role: `admin` (bidan/puskesmas), `kader` (kader posyandu), `orang_tua` (orang tua/wali).
- Stack: PHP + Laravel (MVC), Blade, MySQL 8, Chart.js, DomPDF, Laravel Scheduler, Laravel Dusk. Pengembangan memakai Docker; demo di Railway.
- Bahasa antarmuka, pesan validasi, dan komentar kode: Bahasa Indonesia.

## Aturan PBI (dari dosen, tidak boleh dilanggar)

1. Satu PBI = satu fitur dengan **CRUD penuh** (tambah, lihat, ubah, hapus) untuk satu entitas data.
2. **Independen**: PBI tidak boleh sekadar menampilkan data hasil PBI anggota lain. Relasi ke data master memakai **seeder bersama**, bukan menunggu fitur anggota lain.
3. Satu PBI hanya punya **satu tujuan bisnis** dan berkerumitan menengah.
4. Fitur wajib **non-PBI**: landing page, register, login, logout, notifikasi, dan dashboard.

## Kepemilikan kode

Kerjakan hanya tabel, model, controller, view, dan test milik PBI sendiri. Jangan mengubah file milik PBI lain tanpa persetujuan PIC-nya.

| PIC | PBI | Tabel |
|---|---|---|
| Ferrer | PBI-01, 02, 03 | `posyandu`, `kader`, `inventaris_alat` |
| Wildan | PBI-04, 05, 06 | `orang_tua`, `balita`, `data_kelahiran` |
| Abdurrahman | PBI-07, 08, 09 | `standar_antropometri`, `pemeriksaan`, `rujukan` |
| Zaidan | PBI-10, 11, 12 | `jenis_vaksin`, `imunisasi`, `suplementasi` |
| Firman | PBI-13, 14, 15 | `jadwal_posyandu`, `rsvp`, `daftar_hadir` |
| Radja | PBI-16, 17, 18 | `laporan_skdn`, `kunjungan_rumah`, `konsultasi` |
| Fadil | PBI-19, 20, 21 | `artikel`, `skrining_kpsp`, `pendataan_phbs` |
| Radja (non-PBI) | Landing page, auth | `users` |
| Zaidan (non-PBI) | Notifikasi | `notifikasi` |
| Ferrer (non-PBI) | Dashboard, layout | Tidak ada |

## Konvensi basis data

- Nama tabel memakai **bahasa Indonesia bentuk tunggal** (`balita`, bukan `balitas`). Setiap Model **wajib** menulis `protected $table = '...';`.
- Kolom akun memakai `users.name` (bukan `nama`) agar kompatibel dengan auth Laravel.
- **Jangan mengedit migration yang sudah masuk `main`.** Perubahan struktur dibuat dengan migration baru: `php artisan make:migration add_kolom_to_tabel_table --table=tabel`.
- Tabel master `posyandu`, `kader`, `orang_tua`, dan `balita` **dibekukan**; perubahan strukturnya harus disepakati tim lebih dulu.
- Data contoh tambahan untuk PBI ditulis di seeder terpisah (mis. `PemeriksaanSeeder`) lalu didaftarkan di `DatabaseSeeder`. Gunakan data dummy, bukan data warga.
- Soft delete dipakai untuk `balita` dan `pemeriksaan`.
- Skema acuan: `docs/posyanduku_erd.sql`.

## Konvensi kode

- Validasi input memakai Form Request; pesan galat dalam Bahasa Indonesia.
- Hak akses per role memakai middleware dan policy. Orang tua hanya boleh melihat data anaknya; kader hanya data posyandunya.
- Gunakan layout dan komponen Blade bersama (PSKC-32); jangan membuat layout sendiri.
- Hasil status gizi selalu disertai catatan bahwa itu bukan diagnosis medis.
- Rapikan kode dengan Laravel Pint sebelum commit: `vendor/bin/pint`.

## Git, Jira, dan pull request

- Setiap anggota memakai satu branch pribadi `NamaPendek_Branch` (mis. `Ferrer_Branch`) untuk semua fiturnya; jangan membuat branch per fitur. Selalu `git pull origin main` sebelum mulai bekerja dan setelah pull request di-merge.
- Format commit: `type(scope): PSKC-xx subjek`, contoh `feat(pemeriksaan): PSKC-8 tambah perhitungan z-score`. Panduan lengkap di `docs/panduan-commit.md`.
- Satu pull request berisi tepat satu PBI, dan judulnya memakai format yang sama dengan tepat satu key Jira. Status Jira berpindah otomatis dari key ini (commit: In Progress, PR dibuat: In Review, PR di-merge: Done).
- Pull request ke `main` direview minimal satu anggota lain dan harus lulus GitHub Actions.

## Definition of Done

Sebuah PBI selesai jika:
1. Keempat operasi CRUD berjalan sesuai kriteria penerimaan di `docs/pbi.md` dan issue Jira-nya.
2. Validasi input dan pembatasan akses per role berjalan.
3. Ada skenario uji Laravel Dusk untuk setiap operasi CRUD dan semuanya lulus.
4. Pull request sudah direview dan di-merge tanpa membuat test anggota lain gagal.

## Perintah sehari-hari (Docker)

```bash
docker compose up -d                                     # app :8000, MySQL :3307, phpMyAdmin :8080
docker compose exec app php artisan migrate:fresh --seed # reset database + data contoh
docker compose exec app php artisan test                 # unit dan feature test
docker compose exec app php artisan dusk                 # uji browser (setelah PSKC-33)
docker compose exec app vendor/bin/pint                  # rapikan gaya kode
```
