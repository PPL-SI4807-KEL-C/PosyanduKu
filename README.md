# Panduan Kerja Tim – PosyanduKu

Panduan ini berlaku untuk seluruh anggota Kelompok C (PPL-SI4807). Tujuannya agar riwayat commit mudah dibaca, setiap perubahan dapat ditelusuri ke PBI di Jira, dan dosen dapat melihat kontribusi tiap anggota.

Format yang dipakai mengikuti [Conventional Commits](https://www.conventionalcommits.org/), ditambah key issue Jira (`PSKC-xx`).

Isi panduan: commit message dan branch (bagian 1–9), pull request dan review (bagian 10), Jira (bagian 11), serta report di Slack (bagian 12). Untuk instalasi proyek dan database, lihat [SETUP.md](SETUP.md).

---

## 1. Format

```
<type>(<scope>): PSKC-<nomor> <subjek>

<body – opsional>

<footer – opsional>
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

---

## 7. Penamaan branch

```
<jenis>/PSKC-<nomor>-<deskripsi-singkat>
```

| Jenis | Contoh |
|---|---|
| `feature` | `feature/PSKC-8-pemeriksaan-bulanan` |
| `fix` | `fix/PSKC-14-batas-ubah-rsvp` |
| `test` | `test/PSKC-11-dusk-imunisasi` |
| `chore` | `chore/seeder-data-master` |

Aturan branch:

- `main` hanya berisi kode yang sudah lolos review dan uji Dusk.
- Satu branch untuk satu PBI; jangan mengerjakan dua PBI di branch yang sama.
- Gabungkan ke `main` melalui **pull request** yang direview minimal satu anggota lain.

Judul pull request mengikuti format commit:

```
feat(pemeriksaan): PSKC-8 kelola pemeriksaan bulanan
```

---

## 8. Checklist sebelum commit dan push

- [ ] Perubahan hanya berisi satu hal logis.
- [ ] Format `type(scope): PSKC-xx subjek` sudah benar.
- [ ] Tidak ada file sensitif (`.env`, kredensial) atau file sementara.
- [ ] Kode sudah dijalankan secara lokal tanpa error.
- [ ] Uji Laravel Dusk terkait sudah dijalankan dan lulus (`php artisan dusk`).
- [ ] Sudah `git pull` dari `main` dan konflik sudah diselesaikan.
- [ ] Tidak mengedit migration yang sudah ada di `main`; perubahan tabel dibuat dengan migration baru (lihat [SETUP.md](SETUP.md) bagian C).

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

## 10. Pull request dan review

### Aturan push

- **Dilarang** push langsung ke `main` dan **dilarang** `git push --force` ke `main`. Force push hanya boleh di branch milik sendiri.
- Push minimal **1× sehari** selama sedang mengerjakan task agar progres terlihat.

### Template deskripsi pull request

Judul pull request mengikuti format commit (bagian 7). Isi deskripsinya:

```markdown
## Jira
PSKC-8 – <link issue>

## Deskripsi
Apa yang dikerjakan dan mengapa.

## Perubahan
- Menambahkan ...
- Mengubah ...

## Perubahan database
- [ ] Tidak ada
- [ ] Migration baru: <nama file> → anggota lain perlu `php artisan migrate:fresh --seed`
- [ ] Seeder baru: <nama seeder>

## Cara testing
1. Login sebagai kader1@posyanduku.test
2. Buka menu ...
3. Hasil yang diharapkan ...

## Screenshot (jika ada perubahan tampilan)
```

### Review dan merge

1. Minimal **1 approval** dari anggota lain (bukan pembuat PR).
2. Reviewer menanggapi maksimal **1×24 jam** setelah diminta.
3. Merge dilakukan oleh **pembuat PR** setelah di-approve, menggunakan **Squash and Merge**.
4. Hapus branch setelah di-merge.
5. Jika PR berisi migration atau seeder baru, umumkan di Slack (bagian 12) agar anggota lain menjalankan `php artisan migrate:fresh --seed` setelah `git pull`.
6. Perubahan tabel master (`posyandu`, `kader`, `orang_tua`, `balita`) harus disepakati tim sebelum dikerjakan.

---

## 11. Ketentuan Jira

**Project key:** `PSKC`. PBI-01 s.d. PBI-21 tercatat sebagai PSKC-1 s.d. PSKC-21 (PIC per issue ada di bagian 3).

### Jenis issue

| Jenis | Dipakai untuk |
|---|---|
| **Epic** | Kelompok modul, misalnya "Pertumbuhan dan Rujukan" |
| **Story** | PBI (PSKC-1 s.d. PSKC-21) |
| **Task** | Pekerjaan non-PBI: autentikasi, layout, notifikasi, setup Dusk |
| **Sub-task** | Pecahan Story/Task: migration, controller, view, uji Dusk |
| **Bug** | Kesalahan yang ditemukan |

### Penulisan issue

- **Judul Story** memakai format user story: `Sebagai <admin/kader/orang tua>, saya ingin <tujuan> agar <manfaat>`.
- **Judul Task/Bug** singkat dan diawali kata kerja, misalnya `Pasang autentikasi dan middleware role`.
- **Deskripsi** wajib berisi penjelasan singkat dan **Acceptance Criteria**. Untuk Bug, tambahkan langkah reproduksi, hasil yang diharapkan, hasil aktual, akun yang dipakai, dan screenshot.

Contoh Acceptance Criteria (PSKC-8):

```
- Kader dapat mengisi berat, tinggi, dan lingkar kepala balita
- Z-score BB/U, TB/U, BB/TB dihitung otomatis dari standar antropometri
- Balita dengan TB/U < -2 SD ditandai berisiko stunting
- Koreksi data wajib mengisi alasan koreksi
```

### Field wajib

| Field | Ketentuan |
|---|---|
| Assignee | Sesuai PIC |
| Story Point | Diisi saat Sprint Planning (Fibonacci: 1, 2, 3, 5, 8, 13); issue 13 SP sebaiknya dipecah |
| Priority | Highest / High / Medium / Low |
| Epic Link | Story/Task wajib terhubung ke Epic |
| Sprint | Issue yang dikerjakan wajib masuk sprint aktif |

### Alur status

```
TO DO  →  IN PROGRESS  →  IN REVIEW  →  DONE
```

| Status | Kapan dipindahkan |
|---|---|
| To Do | Sudah masuk sprint, belum dikerjakan |
| In Progress | Saat mulai dikerjakan (bersamaan dengan membuat branch) |
| In Review | Saat PR dibuat dan menunggu review |
| Done | PR sudah di-merge ke `main` **dan** Acceptance Criteria terpenuhi |

- Update status secara **real-time**, jangan menumpuk di akhir sprint.
- Maksimal **2 issue** berstatus In Progress per orang.
- Jika terhambat, beri **flag** pada issue, tulis penyebabnya di komentar, lalu laporkan di Slack.
- Jangan memindahkan issue milik orang lain tanpa konfirmasi.

### Sprint

- **Sprint Planning**: pilih issue dari backlog dan beri story point.
- **Sprint Review**: demo hasil ke dosen.
- **Sprint Retrospective**: evaluasi hal yang sudah baik dan yang perlu diperbaiki.
- Issue yang belum selesai dipindah ke sprint berikutnya disertai alasannya.

---

## 12. Report di Slack

### Channel

| Channel | Fungsi |
|---|---|
| `#general` | Pengumuman umum dan sprint report |
| `#daily-standup` | Laporan harian setiap anggota |
| `#dev` | Diskusi teknis, bug, perubahan database |
| `#pull-request` | Permintaan review PR |

### Daily standup

Wajib setiap hari kerja di `#daily-standup`, paling lambat **pukul 21.00 WIB**. Cantumkan key Jira untuk setiap pekerjaan.

```
📅 Daily Report – <Hari, DD/MM/YYYY>
👤 Nama: <nama>

✅ Sudah dikerjakan:
- PSKC-8 form input pemeriksaan bulanan (selesai, PR dibuat)
- PSKC-9 halaman daftar rujukan (60%)

🔜 Rencana selanjutnya:
- PSKC-9 tanggapan rujukan oleh bidan
- Review PR PSKC-14 milik Firman

🚧 Kendala:
- PSKC-9 menunggu middleware role admin dari Radja
  (atau tulis "Tidak ada")
```

### Permintaan review PR

Di `#pull-request`, mention reviewer:

```
🔍 Request Review
PR       : feat(pemeriksaan): PSKC-8 kelola pemeriksaan bulanan
Link     : <link PR>
Reviewer : @nama
Database : ada migration baru (ya/tidak)
Catatan  : mohon dicek perhitungan z-score
```

Reviewer membalas di **thread** dengan ✅ jika approve, atau komentar jika perlu revisi.

### Pengumuman perubahan database

Di `#dev`, setiap kali migration atau seeder baru masuk ke `main`:

```
🗄️ Perubahan Database
PR    : fix(rujukan): PSKC-9 tambah kolom catatan
Tabel : rujukan
Aksi  : setelah git pull, jalankan php artisan migrate:fresh --seed
```

### Laporan bug

Di `#dev`, setelah membuat issue Bug di Jira:

```
🐞 Bug Report
Jira     : PSKC-xx
Akun     : kader1@posyanduku.test
Halaman  : Detail balita
Langkah  : 1. Login  2. Buka detail balita  3. ...
Expected : Grafik pertumbuhan tampil
Actual   : Grafik kosong, error di console
```

### Sprint report (oleh PM)

Di `#general` setiap akhir sprint:

```
📊 Sprint Report – Sprint <n> (<tgl mulai> – <tgl selesai>)
🎯 Sprint Goal : <tujuan sprint>
✅ Selesai      : <jumlah> issue (<total> SP)
⏳ Belum selesai: <jumlah> issue (dipindah ke sprint berikutnya)
🐞 Bug          : <jumlah>
Kendala        : ...
Rencana        : ...
```

### Etika komunikasi

1. Balas menggunakan **thread**.
2. `@channel` / `@here` hanya untuk hal penting.
3. Balas mention maksimal **1×24 jam**.
4. Pertanyaan teknis disertai key Jira, pesan error, dan screenshot.
5. Jangan membagikan password, token, atau isi `.env` di Slack.
6. Keputusan penting di Slack wajib dicatat di Jira (komentar issue).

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
