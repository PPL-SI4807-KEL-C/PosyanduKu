# Naskah Demo Sprint Review – PosyanduKu

Naskah ini dipakai saat Sprint Review di depan dosen. Total durasi sekitar 15 menit. Setiap PIC mendemokan PBI miliknya sendiri, mengikuti urutan alur kerja posyandu: data master, kegiatan bulanan, lalu pemantauan oleh orang tua.

Persiapan teknis ada di `SETUP.md` bagian 6. Semua akun memakai kata sandi `password`.

## Urutan demo

| Menit | Pembicara | Akun | Yang ditunjukkan |
|---|---|---|---|
| 0–1 | Ferrer (PM) | – | Landing page, tujuan produk (SDG 3.2), tiga role, dan alur Scrum (Jira, satu branch per anggota, CI) |
| 1–3 | Ferrer | `admin@posyanduku.test` | Dashboard admin; PBI-01 tambah, cari, ubah, nonaktifkan posyandu; PBI-02 buat akun kader, filter per posyandu |
| 3–4 | Ferrer | `kader1@posyanduku.test` | Dashboard kader; PBI-03 inventaris alat, filter "perlu perhatian" |
| 4–6 | Wildan | `kader1@posyanduku.test` | PBI-04 verifikasi orang tua, PBI-05 data balita, PBI-06 data kelahiran |
| 6–8 | Abdurrahman | `kader1@posyanduku.test` | PBI-07 standar antropometri, PBI-08 pemeriksaan dan z-score, PBI-09 rujukan; tunjukkan catatan "bukan diagnosis medis" |
| 8–9 | Zaidan | `kader1@posyanduku.test` | PBI-10 jenis vaksin, PBI-11 imunisasi, PBI-12 suplementasi |
| 9–10 | Firman | `kader1@posyanduku.test` | PBI-13 jadwal kegiatan, PBI-15 daftar hadir |
| 10–11 | Radja | `admin@posyanduku.test` | PBI-16 laporan SKDN (unduh PDF), PBI-17 kunjungan rumah |
| 11–13 | Fadil, Radja, Firman | `ortu1@posyanduku.test` | Dashboard orang tua, PBI-14 RSVP jadwal, PBI-18 konsultasi, PBI-20 skrining KPSP, PBI-19 artikel; PBI-21 pendataan PHBS oleh kader |
| 13–15 | Ferrer | – | Hasil uji (`php artisan test` dan Laravel Dusk), Definition of Done, rencana sprint berikutnya, tanya jawab |

## Poin yang perlu disebut

- Setiap PBI memiliki CRUD penuh untuk satu entitas dan diuji dengan Laravel Dusk.
- Hak akses per role: kader hanya melihat data posyandunya, dan orang tua hanya melihat data anaknya. Tunjukkan dengan login sebagai `kader2@posyanduku.test` bahwa data Posyandu Melati tidak terlihat.
- Data yang dipakai adalah data contoh dari seeder, bukan data warga.

## Jika terjadi kendala saat demo

| Kendala | Tindakan cepat |
|---|---|
| Halaman 500 atau data hilang | `docker compose exec app php artisan migrate:fresh --seed`, lalu login ulang |
| Tampilan tanpa gaya (CSS tidak termuat) | `npm run build`, lalu muat ulang halaman |
| Route baru tidak ditemukan | `docker compose exec app php artisan optimize:clear` |
| Docker tidak menyala | Pakai aplikasi demo di Railway sebagai cadangan |
