# Setup PosyanduKu dengan Docker

Panduan ini membawa setiap anggota dari nol sampai aplikasi dan database PosyanduKu berjalan di laptop masing-masing. PHP, Composer, dan MySQL **tidak perlu** dipasang di laptop karena semuanya berjalan di dalam container Docker.

| Container | Isi | Alamat dari laptop |
|---|---|---|
| `app` | PHP 8.4 + Composer, menjalankan `php artisan serve` | http://localhost:8000 |
| `db` | MySQL 8.0, database `posyanduku` | `127.0.0.1:3307` (user `posyanduku`, password `secret`) |
| `phpmyadmin` | phpMyAdmin untuk melihat isi database | http://localhost:8080 |

File terkait: `compose.yaml`, `docker/php/Dockerfile`, `docker/php/php.ini`, dan skema SQL di `docs/posyanduku_erd.sql`. Penjelasan lengkap tentang Docker (perintah, akses database, backup, troubleshooting) ada di [docker/README.md](docker/README.md).

---

## 0. Prasyarat

| Perangkat | Keterangan |
|---|---|
| Docker Desktop | https://www.docker.com/products/docker-desktop (Windows: aktifkan WSL 2 saat instalasi) |
| Git | https://git-scm.com |
| Node.js LTS + npm | Untuk build aset (Vite) |

Cek cepat:

```bash
docker --version
docker compose version
git --version
node -v
```

Pastikan Docker Desktop sudah **berjalan** (ikon paus di taskbar) sebelum menjalankan perintah `docker compose`.

> Jika Laragon/XAMPP juga terpasang, tidak masalah: MySQL Docker memakai port **3307**, jadi tidak bentrok dengan MySQL Laragon di port 3306. Port 8000 dan 8080 tetap harus kosong.

---

## 1. Setup pertama kali

```bash
git clone https://github.com/PPL-SI4807-KEL-C/PosyanduKu.git
cd PosyanduKu
cp .env.example .env          # Windows CMD: copy .env.example .env
```

Jalankan container (build pertama butuh beberapa menit):

```bash
docker compose up -d --build
```

Pasang dependency dan siapkan aplikasi **di dalam container**:

```bash
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate:fresh --seed
```

Pasang dan jalankan aset frontend **di laptop** (terminal terpisah, biarkan berjalan):

```bash
npm install
npm run dev
```

Buka http://localhost:8000.

Hasil yang diharapkan setelah `migrate:fresh --seed`: 22 tabel PosyanduKu ditambah tabel bawaan Laravel, dengan data contoh 2 posyandu, 6 akun, 5 balita, dan 13 jenis vaksin.

### Branch pribadi

Setiap anggota bekerja di branch `<NamaPendek>_Branch` (lihat README bagian 7):

```bash
git checkout -b Ferrer_Branch
git push -u origin Ferrer_Branch
```

---

## 2. Perintah sehari-hari

| Kebutuhan | Perintah |
|---|---|
| Menyalakan semua container | `docker compose up -d` |
| Mematikan container (data database tetap tersimpan) | `docker compose down` |
| Melihat status container | `docker compose ps` |
| Melihat log aplikasi | `docker compose logs -f app` |
| Menjalankan Artisan | `docker compose exec app php artisan <perintah>` |
| Menjalankan Composer | `docker compose exec app composer <perintah>` |
| Reset database + data contoh | `docker compose exec app php artisan migrate:fresh --seed` |
| Menjalankan test | `docker compose exec app php artisan test` |
| Menjalankan uji browser (Laravel Dusk) | `docker compose exec app php artisan dusk` (alamat Selenium dan aplikasi sudah diatur di `compose.yaml`) |
| Menjalankan satu file uji Dusk | `docker compose exec app php artisan dusk tests/Browser/KelolaPosyanduTest.php` |
| Menjalankan uji Dusk beberapa kelas | `docker compose exec app php artisan dusk --filter "KelolaPosyanduTest\|KelolaKaderTest"` |
| Membangun ulang CSS/JS setelah mengubah view atau `app.css` | `npm run build` (atau `npm run dev` selama mengembangkan) |
| Membersihkan cache route, config, dan view | `docker compose exec app php artisan optimize:clear` |
| Masuk ke shell container | `docker compose exec app bash` |
| Masuk ke MySQL | `docker compose exec db mysql -uposyanduku -psecret posyanduku` |

Setelah `git pull origin main` yang membawa migration atau seeder baru, jalankan:

```bash
docker compose exec app php artisan migrate:fresh --seed
```

Jika `Dockerfile` atau `compose.yaml` berubah, build ulang:

```bash
docker compose up -d --build
```

> **Hapus seluruh data database** hanya jika benar-benar perlu: `docker compose down -v` menghapus volume `db-data`, lalu jalankan ulang langkah migrate di atas.

### Akun contoh

Semua akun memakai kata sandi `password`. Uji Dusk juga memakai akun-akun ini, jadi jalankan `migrate:fresh --seed` sebelum `php artisan dusk`.

| Role | Email |
|---|---|
| Admin (bidan) | admin@posyanduku.test |
| Kader Posyandu Melati 01 | kader1@posyanduku.test |
| Kader Posyandu Mawar 02 | kader2@posyanduku.test |
| Orang tua | ortu1@posyanduku.test, ortu2@posyanduku.test, ortu3@posyanduku.test |

---

## 3. Aturan kerja dengan database

1. **Migration yang sudah di-merge ke `main` tidak boleh diedit.** Untuk mengubah tabel, buat migration baru:

   ```bash
   docker compose exec app php artisan make:migration add_catatan_to_rujukan_table --table=rujukan
   ```

2. **Tabel master (`posyandu`, `kader`, `orang_tua`, `balita`) dibekukan** setelah masa persiapan. Perubahannya harus disepakati tim karena dipakai semua PBI.
3. **Setiap PIC membuat Model untuk tabelnya sendiri.** Nama tabel memakai bentuk tunggal bahasa Indonesia, sedangkan Laravel menebak nama jamak bahasa Inggris (`posyandus`). Karena itu **wajib** menulis `$table`:

   ```php
   // app/Models/Pemeriksaan.php
   namespace App\Models;

   use Illuminate\Database\Eloquent\Model;
   use Illuminate\Database\Eloquent\SoftDeletes;

   class Pemeriksaan extends Model
   {
       use SoftDeletes;

       protected $table = 'pemeriksaan';

       protected $fillable = [
           'balita_id', 'kader_id', 'tanggal', 'umur_bulan', 'berat', 'tinggi',
           'lingkar_kepala', 'z_bbu', 'z_tbu', 'z_bbtb', 'status_gizi',
           'berisiko_stunting', 'alasan_koreksi',
       ];

       public function balita()
       {
           return $this->belongsTo(Balita::class);
       }
   }
   ```

   Buat dengan `docker compose exec app php artisan make:model Pemeriksaan` (tanpa `-m`, karena migration-nya sudah ada).

4. **Data contoh tambahan** untuk PBI masing-masing ditulis di seeder terpisah (mis. `PemeriksaanSeeder`) lalu didaftarkan di `DatabaseSeeder`.
5. Jika skema berubah, perbarui juga `docs/posyanduku_erd.sql` agar ERD tetap sama dengan migration.

### Pemetaan tabel ke PBI (Proposal V03)

| Tabel | PBI Sprint 1 | PBI Sprint 2 | PIC |
|---|---|---|---|
| `posyandu`, `kader`, `inventaris_alat` | PBI-01, PBI-02 | PBI-03 | Ferrer |
| `orang_tua`, `balita`, `data_kelahiran` | PBI-04, PBI-05 | PBI-06 | Wildan |
| `standar_antropometri`, `pemeriksaan`, `rujukan` | PBI-07, PBI-08 | PBI-09 | Abdurrahman |
| `jenis_vaksin`, `imunisasi`, `suplementasi` | PBI-10, PBI-11 | PBI-12 | Zaidan |
| `jadwal_posyandu`, `rsvp`, `daftar_hadir` | PBI-13, PBI-14 | PBI-15 | Firman |
| `laporan_skdn`, `kunjungan_rumah`, `konsultasi` | PBI-16, PBI-17 | PBI-18 | Radja |
| `artikel`, `skrining_kpsp`, `pendataan_phbs` | PBI-19, PBI-20 | PBI-21 | Fadil |
| `users` (autentikasi, FR-08) | Persiapan | – | Radja |
| `notifikasi` (FR-09) | – | Non-PBI | Zaidan |
| Dashboard (FR-10, tanpa tabel sendiri) | – | Non-PBI | Ferrer |

---

## 4. Persiapan sebelum Sprint 1 (sebelum minggu 7)

Daftar persiapan mengikuti jadwal pengembangan di proposal.

| Pekerjaan | PIC | Status |
|---|---|---|
| ERD final (`docs/posyanduku_erd.sql`, sesuai class diagram Proposal V03) | Ferrer | Selesai |
| Setup repository, Laravel, dan Docker | Ferrer | Selesai |
| Seeder data master (posyandu, akun, orang tua, balita, jenis vaksin) | Ferrer | Selesai |
| Autentikasi dan hak akses (FR-08): register orang tua (memilih posyandu, membuat baris `orang_tua` berstatus `menunggu`), login, logout, middleware role; orang tua belum terverifikasi tidak dapat melihat data balita (PBI-04) | Radja | Selesai |
| Layout Blade dan navigasi per role | Ferrer | Selesai |
| Setup Laravel Dusk di Docker (container Selenium/Chrome) | Firman | Selesai (dijalankan lokal; belum ada job Dusk di GitHub Actions) |

---

## 5. Masalah yang sering muncul

| Pesan | Penyebab dan solusi |
|---|---|
| `Cannot connect to the Docker daemon` / `error during connect` | Docker Desktop belum berjalan. Buka Docker Desktop dan tunggu sampai statusnya *running* |
| `Bind for 0.0.0.0:8000 failed: port is already allocated` | Port dipakai aplikasi lain (mis. `php artisan serve` di laptop). Matikan aplikasi itu, atau ubah `APP_PORT` / `FORWARD_DB_PORT` / `FORWARD_PMA_PORT` di `.env` |
| `SQLSTATE[HY000] [2002] Connection refused` | Container `db` belum siap atau mati. Cek `docker compose ps`, lalu `docker compose up -d` |
| `SQLSTATE[HY000] [2002] php_network_getaddresses: getaddrinfo for db failed` | Artisan dijalankan di laptop, bukan di container. Gunakan `docker compose exec app php artisan ...` |
| `SQLSTATE[HY000] [1045] Access denied` | `DB_USERNAME`/`DB_PASSWORD` di `.env` berbeda dengan saat volume database pertama dibuat. Samakan, atau reset dengan `docker compose down -v` |
| `Failed to open stream: vendor/autoload.php` | Jalankan `docker compose exec app composer install` |
| `Table 'posyanduku.posyandus' doesn't exist` | Model belum menulis `protected $table = 'posyandu';` |
| `Unable to locate file in Vite manifest` | Jalankan `npm run dev` di laptop |
| Perubahan `.env` tidak terbaca | `docker compose exec app php artisan config:clear` |
| Aplikasi terasa lambat di Windows | Simpan folder proyek di dalam WSL (mis. `\\wsl$\Ubuntu\home\<user>\PosyanduKu`) agar akses file container lebih cepat |
| Route atau view baru tidak muncul, atau test gagal dengan `Route [...] not defined` | Cache lama dari `php artisan optimize` masih aktif. Jalankan `docker compose exec app php artisan optimize:clear` |
| Tampilan tidak berubah setelah mengubah kelas Tailwind | Aset belum dibangun ulang. Jalankan `npm run build` atau biarkan `npm run dev` berjalan |
| Uji Dusk gagal acak dengan `StaleElementReferenceException` | Test membaca halaman sebelum halaman baru selesai dimuat. Setelah `press()` atau `clickLink()`, tunggu dulu dengan `waitForText('...')` atau `waitUntil(...)` sebelum `assertSee` |
| Uji Dusk gagal dengan `Invalid path to Chromedriver` | Container `app` dibuat sebelum `compose.yaml` memuat `DUSK_DRIVER_URL`. Jalankan `docker compose up -d` agar container dibuat ulang, lalu ulangi perintah Dusk |
| Uji Dusk gagal dengan `Timeout when executing request` | Container Selenium baru menyala atau kehabisan memori. Ulangi; jika berulang, `docker compose restart selenium` |

---

## 6. Deploy dan demo (Railway)

Aplikasi demo di Railway dibangun dari `Dockerfile` di root proyek: aset Vite dibangun di tahap `node`, lalu container PHP menjalankan `storage:link`, `migrate --force`, dan `php artisan serve` pada port `$PORT`. Setiap push ke `main` membangun ulang image secara otomatis.

Variabel lingkungan minimal di Railway:

| Variabel | Nilai |
|---|---|
| `APP_KEY` | hasil `php artisan key:generate --show` |
| `APP_URL` | URL publik Railway |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | dari layanan MySQL Railway |

Data contoh untuk demo diisi sekali lewat Railway shell: `php artisan db:seed --force`. Jangan memakai data warga sungguhan.

Persiapan sebelum demo atau Sprint Review:

1. `git pull origin main`, lalu `docker compose exec app composer install` dan `npm run build`.
2. `docker compose exec app php artisan migrate:fresh --seed` agar data contoh bersih.
3. `docker compose exec app php artisan test`, lalu jalankan uji Dusk (perintah di bagian 2).
4. Buka halaman demo sekali sebelum presentasi (dashboard tiap role) agar view sudah terkompilasi.
5. Setel zoom browser ke 100% (`Ctrl + 0`); tampilan dirancang untuk zoom normal.
