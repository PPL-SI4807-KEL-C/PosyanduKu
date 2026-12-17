# Panduan Kerja Tim – PosyanduKu

Panduan ini berlaku untuk seluruh anggota Kelompok C (PPL-SI4807). Tujuannya agar riwayat commit mudah dibaca, setiap perubahan dapat ditelusuri ke PBI di Jira, dan dosen dapat melihat kontribusi tiap anggota.

Format yang dipakai mengikuti [Conventional Commits](https://www.conventionalcommits.org/), ditambah key issue Jira (`PSKC-xx`).

Isi panduan: commit message dan branch (bagian 1–9), pull request dan review (bagian 10), Jira (bagian 11), report di Slack (bagian 12), serta layout dan komponen tampilan (bagian 13). Untuk instalasi proyek dan database, lihat [SETUP.md](SETUP.md); panduan lengkap Docker ada di [docker/README.md](docker/README.md).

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

Pembagian PBI, PIC, dan sprint mengikuti Proposal V03.

| Scope | Issue Jira | PBI | PIC | Sprint |
|---|---|---|---|---|
| `posyandu` | PSKC-1 | PBI-01 Kelola Data Posyandu | Ferrer | 1 |
| `kader` | PSKC-2 | PBI-02 Kelola Akun Kader | Ferrer | 1 |
| `inventaris` | PSKC-3 | PBI-03 Kelola Inventaris Alat | Ferrer | 2 |
| `orangtua` | PSKC-4 | PBI-04 Kelola dan Verifikasi Data Orang Tua/Wali | Wildan | 1 |
| `balita` | PSKC-5 | PBI-05 Kelola Data Balita | Wildan | 1 |
| `kelahiran` | PSKC-6 | PBI-06 Kelola Data Kelahiran | Wildan | 2 |
| `antropometri` | PSKC-7 | PBI-07 Kelola Standar Antropometri | Abdurrahman | 1 |
| `pemeriksaan` | PSKC-8 | PBI-08 Kelola Pemeriksaan Bulanan | Abdurrahman | 1 |
| `rujukan` | PSKC-9 | PBI-09 Kelola Rujukan Balita | Abdurrahman | 2 |
| `vaksin` | PSKC-10 | PBI-10 Kelola Jenis Vaksin | Zaidan | 1 |
| `imunisasi` | PSKC-11 | PBI-11 Kelola Catatan Imunisasi | Zaidan | 1 |
| `suplementasi` | PSKC-12 | PBI-12 Kelola Vitamin A dan Obat Cacing | Zaidan | 2 |
| `jadwal` | PSKC-13 | PBI-13 Kelola Jadwal Kegiatan | Firman | 1 |
| `rsvp` | PSKC-14 | PBI-14 Kelola RSVP Kehadiran | Firman | 1 |
| `kehadiran` | PSKC-15 | PBI-15 Kelola Daftar Hadir | Firman | 2 |
| `skdn` | PSKC-16 | PBI-16 Kelola Laporan SKDN | Radja | 1 |
| `kunjungan` | PSKC-17 | PBI-17 Kelola Kunjungan Rumah | Radja | 1 |
| `konsultasi` | PSKC-18 | PBI-18 Kelola Konsultasi | Radja | 2 |
| `artikel` | PSKC-19 | PBI-19 Kelola Artikel Edukasi | Fadil | 1 |
| `kpsp` | PSKC-20 | PBI-20 Kelola Skrining Perkembangan Anak (KPSP) | Fadil | 1 |
| `phbs` | PSKC-21 | PBI-21 Kelola Pendataan PHBS Rumah Tangga | Fadil | 2 |

Scope untuk fitur non-PBI dan pekerjaan bersama:

| Scope | Dipakai untuk | PIC |
|---|---|---|
| `auth` | Register akun orang tua (menunggu verifikasi kader), login, logout, middleware role (FR-08) | Radja |
| `notifikasi` | Notifikasi dalam aplikasi dan scheduler (FR-09) | Zaidan |
| `dashboard` | Dashboard admin dan kader (FR-10) | Ferrer |
| `layout` | Layout Blade, navigasi, komponen bersama | Ferrer |
| `seeder` | Seeder dan factory data contoh | PIC modul terkait |
| `dusk` | Konfigurasi Laravel Dusk | Firman |
| `config` | File konfigurasi, Docker, `.env.example`, deployment | Ferrer (PM) |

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

Setiap anggota bekerja di **satu branch pribadi** dengan format:

```
<NamaPendek>_Branch
```

Contoh: `Ferrer_Branch`.

Aturan branch:

- `NamaPendek` adalah nama panggilan anggota, diawali huruf kapital, tanpa spasi. Nama yang sudah dipakai tidak diganti lagi.
- Buat branch pribadi dari `main`, lalu publish ke GitHub:
  ```bash
  git checkout main
  git pull origin main
  git checkout -b Ferrer_Branch
  git push -u origin Ferrer_Branch
  ```
- Hanya pemilik yang boleh push ke branch pribadinya. Jangan push ke branch milik anggota lain.
- `main` hanya berisi kode yang sudah lolos review dan uji Dusk. Perubahan masuk ke `main` hanya melalui **pull request** dari branch pribadi yang direview minimal satu anggota lain.
- Kerjakan satu PBI sampai selesai lalu buat PR sebelum memulai PBI berikutnya, agar satu PR berisi satu PBI.
- Sebelum mulai bekerja dan setiap kali ada PR lain yang di-merge, samakan branch pribadi dengan `main`:
  ```bash
  git checkout Ferrer_Branch
  git pull origin main
  ```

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
- [ ] Uji Laravel Dusk terkait sudah dijalankan dan lulus.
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
- [ ] Migration baru: <nama file> → anggota lain perlu `docker compose exec app php artisan migrate:fresh --seed`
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
3. Merge dilakukan oleh **pembuat PR** setelah di-approve, menggunakan **Create a merge commit** (bukan squash), agar branch pribadi tetap dapat dipakai untuk PBI berikutnya tanpa konflik riwayat.
4. **Jangan hapus** branch pribadi setelah di-merge; samakan kembali dengan `main` (bagian 7).
5. Jika PR berisi migration atau seeder baru, umumkan di Slack (bagian 12) agar anggota lain menjalankan `docker compose exec app php artisan migrate:fresh --seed` setelah `git pull origin main`.
6. Perubahan tabel master (`posyandu`, `kader`, `orang_tua`, `balita`) harus disepakati tim sebelum dikerjakan.

---

## 11. Ketentuan Jira

**Project key:** `PSKC`. PBI-01 s.d. PBI-21 tercatat sebagai PSKC-1 s.d. PSKC-21 (PIC per issue ada di bagian 3).

### Jenis issue

| Jenis | Dipakai untuk |
|---|---|
| **Epic** | Kebutuhan fungsional FR-01 s.d. FR-07 di proposal (lihat tabel Epic di bawah) |
| **Story** | PBI (PSKC-1 s.d. PSKC-21) |
| **Task** | Pekerjaan non-PBI: autentikasi (FR-08), notifikasi (FR-09), dashboard (FR-10), layout, setup Dusk |
| **Sub-task** | Pecahan Story/Task: migration, controller, view, uji Dusk |
| **Bug** | Kesalahan yang ditemukan |

### Epic

Setiap Epic mewakili satu kebutuhan fungsional (FR) di proposal. Key dan nama di bawah sama dengan yang ada di Jira:

| Key Epic | Epic | Story di dalamnya | PIC |
|---|---|---|---|
| PSKC-22 | FR-01 Manajemen Posyandu, Kader, dan Inventaris | PSKC-1, PSKC-2, PSKC-3 | Ferrer |
| PSKC-23 | FR-02 Data Orang Tua, Balita, dan Kelahiran | PSKC-4, PSKC-5, PSKC-6 | Wildan |
| PSKC-24 | FR-03 Pemantauan Pertumbuhan dan Rujukan | PSKC-7, PSKC-8, PSKC-9 | Abdurrahman |
| PSKC-25 | FR-04 Imunisasi dan Suplementasi | PSKC-10, PSKC-11, PSKC-12 | Zaidan |
| PSKC-26 | FR-05 Jadwal Kegiatan dan Kehadiran | PSKC-13, PSKC-14, PSKC-15 | Firman |
| PSKC-27 | FR-06 Pelaporan, Kunjungan Rumah, dan Konsultasi | PSKC-16, PSKC-17, PSKC-18 | Radja |
| PSKC-28 | FR-07 Edukasi, Perkembangan Anak, dan PHBS | PSKC-19, PSKC-20, PSKC-21 | Fadil |

Pekerjaan non-PBI dicatat sebagai **Task** tanpa Epic, misalnya **PSKC-29** (persiapan: setup Docker, Laravel Boost, dan dokumentasi tim). Key Jira yang dipakai di commit adalah key Story atau Task, bukan key Epic.

### Penulisan issue

- **Judul Story** memakai format user story: `Sebagai <admin/kader/orang tua>, saya ingin <tujuan> agar <manfaat>`.
- **Judul Task/Bug** singkat dan diawali kata kerja, misalnya `Pasang autentikasi dan middleware role`.
- **Deskripsi** wajib berisi penjelasan singkat dan **Acceptance Criteria**. Untuk Story, salin user story dan kriteria penerimaan (C/R/U/D) dari tabel PBI di proposal. Untuk Bug, tambahkan langkah reproduksi, hasil yang diharapkan, hasil aktual, akun yang dipakai, dan screenshot.

Contoh Story PSKC-8 sesuai proposal:

```
Sebagai kader, saya ingin mengelola data pemeriksaan bulanan agar
pertumbuhan dan status gizi balita terpantau.

Acceptance Criteria:
(C) Input berat, tinggi, dan lingkar kepala; umur dihitung otomatis; status gizi
    BB/U, TB/U, dan BB/TB dihitung dari tabel PBI-07; TB/U di bawah -2 SD
    ditandai berisiko stunting.
(R) Riwayat per balita beserta grafik berat dan tinggi; orang tua melihat milik
    anaknya dengan catatan bukan diagnosis medis.
(U) Koreksi dengan alasan; status gizi dihitung ulang.
(D) Hapus dengan konfirmasi dan alasan.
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
| In Progress | Saat mulai dikerjakan di branch pribadi |
| In Review | Saat PR dibuat dan menunggu review |
| Done | PR sudah di-merge ke `main`, Acceptance Criteria terpenuhi, **dan** ada minimal satu skenario uji Laravel Dusk yang lulus (NFR-08) |

- Update status secara **real-time**, jangan menumpuk di akhir sprint.
- Maksimal **2 issue** berstatus In Progress per orang.
- Jika terhambat, beri **flag** pada issue, tulis penyebabnya di komentar, lalu laporkan di Slack.
- Jangan memindahkan issue milik orang lain tanpa konfirmasi.

### Sprint

Jadwal sprint mengikuti proposal:

| Sprint | Periode | Fokus | Isi |
|---|---|---|---|
| Persiapan | Sebelum minggu 7 | ERD final, setup repository dan Laravel, layout, seeder data master, setup Laravel Dusk | Autentikasi dan hak akses (non-PBI) |
| Sprint 1 | Minggu 7 s.d. 10 | Data master dan transaksi dasar | PBI-01, 02, 04, 05, 07, 08, 10, 11, 13, 14, 16, 17, 19, 20 (14 PBI) |
| Sprint 2 | Minggu 11 s.d. 15 | Tindak lanjut layanan, integrasi, dan demo | PBI-03, 06, 09, 12, 15, 18, 21 (7 PBI); dashboard dan notifikasi (non-PBI) |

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
Aksi  : setelah git pull origin main, jalankan docker compose exec app php artisan migrate:fresh --seed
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

## 13. Layout dan komponen tampilan

Semua halaman memakai layout dan komponen bersama (PSKC-32). Jangan membuat layout sendiri.

### Memakai layout

```blade
@extends('layouts.app')

@section('title', 'Data Pemeriksaan')

@section('content')
    <x-judul-halaman judul="Data Pemeriksaan" subjudul="Riwayat pemeriksaan bulanan balita." />
    ...
@endsection
```

Layout sudah menampilkan header, menu sesuai role, footer, serta pesan sukses dan gagal. Dari controller, cukup kirim pesan lewat session:

```php
return redirect()->route('kader.pemeriksaan.index')->with('sukses', 'Pemeriksaan berhasil disimpan.');
return back()->with('gagal', 'Data tidak dapat dihapus.');
```

### Menambahkan menu fitur

Menu setiap PBI sudah terdaftar di `app/Support/Navigasi.php` (konstanta `MENU`), lengkap dengan nama route yang disarankan. Selama route itu belum ada, menu membuka halaman "Fitur sedang dikembangkan".

1. Beri nama route fitur Anda **sama** dengan kolom `route` di `MENU`, misalnya `kader.pemeriksaan.index`. Menu otomatis mengarah ke halaman Anda.
2. Jika memakai nama route lain, ubah kolom `route` dan `aktif` milik fitur Anda di `MENU` dalam pull request yang sama.
3. Kolom `aktif` adalah pola nama route yang membuat menu ditandai aktif, misalnya `kader.pemeriksaan.*`.

### Komponen

| Komponen | Kegunaan | Contoh |
|---|---|---|
| `<x-tombol>` | Tombol atau tautan bergaya tombol. `varian`: `primer`, `sekunder`, `bahaya`. `ukuran`: `normal`, `kecil` | `<x-tombol :href="route('kader.balita.create')">Tambah</x-tombol>` |
| `<x-input>` | Input berlabel; nilai `old()` dan pesan galat validasi otomatis | `<x-input name="nama" label="Nama balita" :value="$balita?->nama" required />` |
| `<x-tabel>` | Tabel dengan pesan data kosong dan pagination otomatis | lihat contoh di bawah |
| `<x-hapus>` | Tombol hapus dengan dialog konfirmasi, form `DELETE`, dan CSRF | `<x-hapus :action="route('kader.balita.destroy', $item)" :nama="$item->nama" />` |
| `<x-alert>` | Kotak pesan. `jenis`: `sukses`, `gagal`, `info` | `<x-alert jenis="info">Data belum diverifikasi.</x-alert>` |
| `<x-kartu>` | Kotak konten berjudul | `<x-kartu judul="Riwayat">...</x-kartu>` |
| `<x-catatan-medis>` | Catatan wajib "bukan diagnosis medis" untuk hasil status gizi dan skrining | `<x-catatan-medis />` |
| `<x-judul-halaman>` | Judul halaman beserta keterangan singkat | `<x-judul-halaman judul="Data Balita" subjudul="Balita di posyandu Anda." />` |
| `<x-kolom-cari>` | Kolom pencarian berikon untuk baris alat di atas tabel (nama input `cari`) | `<x-kolom-cari :value="$cari" placeholder="Cari nama balita" />` |
| `<x-pilihan>` | Select berlabel; gaya dan pesan galat sama dengan `<x-input>` | `<x-pilihan name="status" label="Status">...option...</x-pilihan>` |
| `<x-ikon>` | Ikon garis (gaya Lucide), mis. `kalender`, `cari`, `tambah`, `kotak` | `<x-ikon nama="tambah" class="size-4" />` |
| `<x-kartu-angka>` | Kartu satu angka ringkasan (dashboard) | `<x-kartu-angka label="Total balita" :nilai="$jumlah" keterangan="+6 bulan ini" />` |
| `<x-batang-gizi>` | Batang persentase status gizi (dashboard) | `<x-batang-gizi :status-gizi="$ringkasan['status_gizi']" />` |
| `<x-agenda-terdekat>` | Daftar kegiatan posyandu terdekat (dashboard) | `<x-agenda-terdekat :agenda="$ringkasan['jadwal_terdekat']" />` |

### Pola halaman daftar dan form

Halaman daftar mengikuti desain Figma: judul, lalu satu baris alat (cari dan filter di kiri, tombol tambah di kanan), lalu tabel.

```blade
<x-judul-halaman judul="Data Balita" subjudul="Balita yang terdaftar di posyandu Anda." />

<div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <form method="GET" action="{{ route('kader.balita.index') }}" class="flex flex-1 flex-wrap items-center gap-2">
        <x-kolom-cari :value="$cari" placeholder="Cari nama balita" />
        <x-tombol varian="sekunder">Cari</x-tombol>
    </form>

    <x-tombol :href="route('kader.balita.create')">
        <x-ikon nama="tambah" class="size-4" />
        Tambah Balita
    </x-tombol>
</div>
```

Form tambah dan ubah memakai kartu `max-w-3xl` dengan isian dua kolom di desktop: bungkus isian dengan `<div class="grid gap-x-5 gap-y-4 sm:grid-cols-2">`. Contoh lengkap ada di `resources/views/admin/kader/_form.blade.php`.

Contoh `<x-tabel>` dengan `<x-hapus>` (lengkapnya di `resources/views/admin/posyandu/index.blade.php`):

```blade
<x-tabel :data="$balita" :kolom="['Nama', 'Tanggal lahir', ['label' => 'Orang tua', 'kelas' => 'hidden md:table-cell'], '']"
         kosong="Belum ada data balita.">
    @foreach ($balita as $item)
        <tr>
            <td class="px-4 py-2">{{ $item->nama }}</td>
            <td class="px-4 py-2">{{ $item->tgl_lahir }}</td>
            <td class="hidden px-4 py-2 md:table-cell">{{ $item->orangTua->user->name }}</td>
            <td class="px-4 py-2">
                <div class="flex justify-end gap-2">
                    <x-tombol :href="route('kader.balita.edit', $item)" varian="sekunder" ukuran="kecil">Ubah</x-tombol>
                    <x-hapus :action="route('kader.balita.destroy', $item)" :nama="$item->nama" />
                </div>
            </td>
        </tr>
    @endforeach
</x-tabel>
```

- `:data` boleh berupa paginator (`->paginate(10)`) atau koleksi biasa. Pagination hanya tampil jika data berupa paginator.
- Judul kolom kosong (`''`) dipakai untuk kolom aksi.
- Jika penghapusan butuh isian tambahan, misalnya alasan hapus wajib di PBI-08, taruh inputnya di dalam `<x-hapus>`:

  ```blade
  <x-hapus :action="route('kader.pemeriksaan.destroy', $item)" :nama="'pemeriksaan '.$item->tanggal">
      <x-input name="alasan_hapus" label="Alasan hapus" required />
  </x-hapus>
  ```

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
