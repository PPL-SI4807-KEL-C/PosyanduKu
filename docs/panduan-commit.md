# Panduan Commit dan Pull Request PosyanduKu

Panduan ini berlaku untuk seluruh anggota Kelompok C (PPL-SI4807). Tujuannya agar riwayat commit mudah dibaca, setiap perubahan dapat ditelusuri ke PBI di Jira, dan dosen dapat melihat kontribusi tiap anggota.

Format yang dipakai mengikuti [Conventional Commits](https://www.conventionalcommits.org/), ditambah key issue Jira (`PSKC-xx`).

---

## 1. Format

```
<type>(<scope>): PSKC-<nomor> <subjek>

<body, opsional>

<footer, opsional>
```

Contoh paling sederhana:

```
feat(pemeriksaan): PSKC-8 tambah perhitungan z-score BB/U
```

| Bagian | Wajib | Keterangan |
|---|---|---|
| `type` | Ya | Jenis perubahan (lihat bagian 2) |
| `scope` | Ya | Modul yang diubah (lihat bagian 3) |
| `PSKC-<nomor>` | Ya* | Key issue Jira agar commit tertaut ke PBI/Task |
| `subjek` | Ya | Ringkasan perubahan, maksimal 72 karakter |
| `body` | Tidak | Penjelasan *mengapa* perubahan dibuat |
| `footer` | Tidak | Catatan breaking change atau referensi issue lain |

\* Boleh dikosongkan hanya untuk perubahan yang benar-benar tidak terkait issue, misalnya memperbarui `.gitignore`.

---

## 2. Type

| Type | Dipakai untuk | Contoh |
|---|---|---|
| `feat` | Fitur atau bagian fitur baru (termasuk migration dan model baru) | `feat(balita): PSKC-5 tambah form pendaftaran balita` |
| `fix` | Perbaikan bug | `fix(rsvp): PSKC-14 perbaiki batas ubah RSVP H-1` |
| `test` | Menambah atau memperbaiki uji Laravel Dusk | `test(imunisasi): PSKC-11 tambah skenario Dusk catat vaksin` |
| `refactor` | Merapikan kode tanpa mengubah perilaku | `refactor(skdn): PSKC-16 pindahkan validasi ke FormRequest` |
| `style` | Tampilan/format kode tanpa mengubah logika (CSS, indentasi) | `style(artikel): PSKC-19 rapikan tata letak kartu artikel` |
| `docs` | Dokumentasi (README, komentar, panduan) | `docs: perbarui panduan instalasi` |
| `chore` | Pekerjaan pendukung: konfigurasi, dependensi, seeder | `chore(seeder): tambah data dummy posyandu` |
| `perf` | Peningkatan performa | `perf(dashboard): kurangi query dengan eager loading` |
| `revert` | Membatalkan commit sebelumnya | `revert: feat(kpsp): PSKC-20 tambah filter usia` |

---

## 3. Scope

Gunakan scope sesuai modul yang diubah. Satu commit sebaiknya hanya menyentuh satu scope.

| Scope | Issue Jira | PIC |
|---|---|---|
| `posyandu` | PSKC-1 | Ferrer |
| `kader` | PSKC-2 | Ferrer |
| `inventaris` | PSKC-3 | Ferrer |
| `orangtua` | PSKC-4 | Wildan |
| `balita` | PSKC-5 | Wildan |
| `kelahiran` | PSKC-6 | Wildan |
| `antropometri` | PSKC-7 | Abdurrahman |
| `pemeriksaan` | PSKC-8 | Abdurrahman |
| `rujukan` | PSKC-9 | Abdurrahman |
| `vaksin` | PSKC-10 | Zaidan |
| `imunisasi` | PSKC-11 | Zaidan |
| `suplementasi` | PSKC-12 | Zaidan |
| `jadwal` | PSKC-13 | Firman |
| `rsvp` | PSKC-14 | Firman |
| `kehadiran` | PSKC-15 | Firman |
| `skdn` | PSKC-16 | Radja |
| `kunjungan` | PSKC-17 | Radja |
| `konsultasi` | PSKC-18 | Radja |
| `artikel` | PSKC-19 | Fadil |
| `kpsp` | PSKC-20 | Fadil |
| `phbs` | PSKC-21 | Fadil |

Scope untuk fitur non-PBI dan pekerjaan bersama:

| Scope | Dipakai untuk |
|---|---|
| `auth` | Register, login, logout, middleware role |
| `notifikasi` | Notifikasi dalam aplikasi dan scheduler |
| `dashboard` | Dashboard admin dan kader |
| `layout` | Layout Blade, navigasi, komponen bersama |
| `seeder` | Seeder dan factory data contoh |
| `dusk` | Konfigurasi Laravel Dusk |
| `config` | File konfigurasi, `.env.example`, deployment |

---

## 4. Aturan menulis subjek

1. **Bahasa Indonesia, kalimat perintah**: awali dengan kata kerja dasar, misalnya *tambah*, *ubah*, *hapus*, *perbaiki*, *rapikan*.
2. **Huruf kecil** di awal subjek dan **tanpa titik** di akhir.
3. **Maksimal 72 karakter** (termasuk type, scope, dan key Jira).
4. **Spesifik**: sebutkan apa yang berubah, bukan sekadar "update" atau "fix bug".
5. **Satu commit = satu perubahan logis**. Jika subjek butuh kata "dan" untuk dua hal berbeda, pecah menjadi dua commit.

| ❌ Kurang tepat | ✅ Lebih baik |
|---|---|
| `update` | `feat(jadwal): PSKC-13 tambah validasi tanggal tidak boleh lampau` |
| `fix bug` | `fix(pemeriksaan): PSKC-8 perbaiki umur bulan salah hitung saat akhir bulan` |
| `Menambahkan CRUD balita.` | `feat(balita): PSKC-5 tambah fitur ubah dan arsip balita` |
| `feat: PSKC-11 tambah imunisasi dan perbaiki layout dashboard` | Pecah menjadi `feat(imunisasi): PSKC-11 …` dan `style(dashboard): …` |
| `wip` / `asdf` / `final fix 2` | Jangan di-commit ke branch bersama; rapikan dulu dengan `git commit --amend` atau squash |

---

## 5. Body dan footer (opsional)

Tulis body jika perubahan perlu penjelasan, terutama **mengapa** perubahan dibuat. Pisahkan dari subjek dengan satu baris kosong dan batasi tiap baris sekitar 72 karakter.

```
fix(skdn): PSKC-16 tolak laporan jika nilai N melebihi D

Sebelumnya validasi hanya membandingkan K dan D terhadap S, sehingga
laporan dengan N lebih besar dari D tetap bisa dikirim. Validasi
sekarang mengikuti kriteria penerimaan PBI-16.
```

Gunakan footer untuk perubahan yang merusak kompatibilitas atau merujuk issue lain:

```
feat(balita): PSKC-5 ubah kolom status menjadi enum aktif/arsip

BREAKING CHANGE: jalankan ulang migrate:fresh --seed karena struktur
tabel balita berubah.
Refs: PSKC-6
```

---

## 6. Integrasi dengan Jira

Setelah integrasi **GitHub for Jira** aktif, commit yang memuat key `PSKC-xx` otomatis muncul di panel *Development* pada issue tersebut.

Jira juga mendukung **Smart Commits** untuk menambah komentar atau mencatat waktu langsung dari commit. Syaratnya, email Git harus sama dengan email akun Jira.

```
feat(rujukan): PSKC-9 tambah aksi tanggapi rujukan #comment siap direview
test(rujukan): PSKC-9 tambah uji Dusk tolak rujukan #time 2h
```

Atur email Git sesuai akun Jira:

```bash
git config user.email "email-akun-jira@contoh.com"
```

### Status issue berpindah otomatis

Project PSKC memakai Jira Automation yang membaca key `PSKC-xx` dari commit dan pull request:

| Kejadian di GitHub | Syarat status | Status berpindah ke |
|---|---|---|
| Commit dengan key `PSKC-xx` di-push | To Do | In Progress |
| Pull request dengan key `PSKC-xx` dibuat | In Progress | In Review |
| Pull request tersebut di-merge ke `main` | In Review | Done |

Karena itu, status issue tidak perlu dipindahkan manual. Yang wajib dijaga hanyalah key Jira yang benar di setiap commit dan judul pull request.

---

## 7. Branch dan pull request

Setiap anggota memakai **satu branch pribadi** untuk semua fiturnya (keputusan K-16 dan K-17): **`NamaPendek_Branch`**, misalnya `Ferrer_Branch` atau `Radja_Branch`. Tidak perlu membuat branch baru untuk setiap fitur. Karena nama branch tidak memuat key Jira, key Jira **wajib** ada di setiap commit dan judul pull request agar pekerjaan tetap tertaut ke issue dan status Jira berpindah otomatis.

Alur kerja satu PBI:

1. `git checkout NamaPendek_Branch` lalu `git pull origin main`.
2. Kerjakan PBI; setiap commit memuat key PBI tersebut, misalnya `feat(jadwal): PSKC-13 tambah validasi tanggal`.
3. Setelah PBI selesai dan uji Dusk lulus, buat **satu pull request untuk PBI itu** dari branch pribadi ke `main`.
4. Setelah pull request di-merge, jalankan lagi `git pull origin main` sebelum mulai PBI berikutnya.

Aturan branch dan pull request:

- `main` hanya berisi kode yang sudah lolos review dan GitHub Actions.
- **Satu pull request berisi tepat satu PBI** atau satu tugas non-PBI.
- **Judul pull request hanya memuat satu key Jira.** Jira menautkan pull request ke semua key di judul dan commit-commitnya; jika satu pull request memuat PSKC-13 dan PSKC-14, kedua issue akan ikut berpindah status bersamaan.
- Jangan mencampur commit dua PBI sebelum PBI pertama di-merge. Jika terpaksa mengerjakan dua PBI bersamaan, selesaikan dan ajukan pull request PBI pertama lebih dulu.
- Pull request ke `main` direview minimal satu anggota lain.

Judul pull request mengikuti format commit dan dicek otomatis oleh GitHub Actions:

```
feat(pemeriksaan): PSKC-8 kelola pemeriksaan bulanan
```

---

## 8. Checklist sebelum commit dan push

- [ ] Perubahan hanya berisi satu hal logis.
- [ ] Format `type(scope): PSKC-xx subjek` sudah benar.
- [ ] Key `PSKC-xx` di commit sesuai PBI yang sedang dikerjakan (bukan PBI lain).
- [ ] Tidak ada file sensitif (`.env`, kredensial) atau file sementara.
- [ ] Kode sudah dijalankan secara lokal tanpa error dan `vendor/bin/pint` sudah dijalankan.
- [ ] Uji Laravel Dusk terkait sudah dijalankan dan lulus (`docker compose exec app php artisan dusk`).
- [ ] Sudah `git pull` dari `main` dan konflik sudah diselesaikan.

---

## 9. Template commit (opsional)

Buat file `.gitmessage` di root project:

```
# <type>(<scope>): PSKC-<nomor> <subjek, maks 72 karakter>
#
# type : feat | fix | test | refactor | style | docs | chore | perf | revert
# scope: posyandu | kader | balita | pemeriksaan | ... (lihat README)
#
# Body (opsional): jelaskan MENGAPA perubahan dibuat.
#
# Footer (opsional):
# BREAKING CHANGE: ...
# Refs: PSKC-xx
```

Aktifkan sebagai template default:

```bash
git config commit.template .gitmessage
```

Setelah itu, perintah `git commit` (tanpa `-m`) akan membuka editor dengan template di atas.

---

## Ringkasan cepat

```
feat(scope): PSKC-xx tambah ...       → fitur baru
fix(scope): PSKC-xx perbaiki ...      → perbaikan bug
test(scope): PSKC-xx tambah uji ...   → uji Laravel Dusk
refactor(scope): PSKC-xx rapikan ...  → rapikan kode
chore(scope): ...                     → konfigurasi, seeder, dependensi
docs: ...                             → dokumentasi
```
