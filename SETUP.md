# Setup Awal PosyanduKu (sampai Database)

Panduan ini membawa tim dari nol sampai database PosyanduKu siap dipakai di laptop masing-masing. Bagian A cukup dikerjakan **sekali oleh PM**, bagian B dikerjakan **setiap anggota**.

Isi paket ini:

```
posyanduku-setup/
├── SETUP.md                      ← panduan ini
├── posyanduku_erd.sql            ← skema SQL (untuk ERD di MySQL Workbench)
└── database/
    ├── migrations/               ← 23 migration (users + 22 tabel PosyanduKu)
    └── seeders/                  ← data contoh bersama
```

---

## 0. Prasyarat (semua anggota)

| Perangkat | Keterangan |
|---|---|
| PHP | Versi yang diminta Laravel terbaru (cek https://laravel.com/docs). PHP 8.3 umumnya aman |
| Composer | https://getcomposer.org |
| MySQL 8 / MariaDB | Lewat Laragon, XAMPP, atau instalasi langsung |
| Node.js LTS + npm | Untuk build aset (Vite) |
| Git | Untuk repository bersama |
| Google Chrome | Dibutuhkan Laravel Dusk |

Cek cepat:

```bash
php -v
composer -V
mysql --version
node -v
git --version
```

Pastikan ekstensi PHP `pdo_mysql`, `mbstring`, `openssl`, `xml`, `curl`, `zip`, dan `fileinfo` aktif (di Laragon/XAMPP biasanya sudah aktif).

---

## A. Setup proyek (sekali, oleh PM)

### A1. Buat repository

1. Buat repository **private** di GitHub, misalnya `posyanduku`.
2. Undang keenam anggota sebagai collaborator.
3. Setelah push pertama (langkah A7), aktifkan proteksi branch `main`: wajib lewat pull request dan minimal 1 approval.

### A2. Buat proyek Laravel

```bash
composer create-project laravel/laravel posyanduku
cd posyanduku
```

### A3. Konfigurasi `.env`

Buka `.env` lalu sesuaikan:

```env
APP_NAME=PosyanduKu
APP_URL=http://localhost:8000
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=posyanduku
DB_USERNAME=root
DB_PASSWORD=
```

Lakukan perubahan yang sama di `.env.example` (tanpa kata sandi), karena file ini yang akan dipakai anggota lain.

Atur zona waktu di `config/app.php`:

```php
'timezone' => 'Asia/Jakarta',
```

### A4. Buat database

Lewat terminal MySQL atau phpMyAdmin:

```sql
CREATE DATABASE posyanduku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### A5. Pasang migration dan seeder

1. **Ganti** isi file bawaan `database/migrations/0001_01_01_000000_create_users_table.php` dengan file bernama sama dari paket ini (menambah kolom `role` dan `aktif`).
2. **Salin** 22 file `2026_10_29_*.php` ke `database/migrations/`.
3. **Ganti** `database/seeders/DatabaseSeeder.php` dan salin `MasterDataSeeder.php` serta `JenisVaksinSeeder.php` ke `database/seeders/`.

Jangan hapus migration bawaan lain (`cache`, `jobs`).

### A6. Jalankan migration dan seeder

```bash
php artisan migrate:fresh --seed
```

Periksa hasilnya:

```bash
php artisan db:show          # daftar tabel dan jumlah baris
php artisan db:table balita  # struktur satu tabel
```

Hasil yang diharapkan: tabel bawaan Laravel ditambah 22 tabel PosyanduKu, dengan data contoh 2 posyandu, 6 akun, 5 balita, dan 13 jenis vaksin.

### A7. Commit pertama

```bash
git init
git add .
git commit -m "chore: inisialisasi proyek laravel posyanduku"
git branch -M main
git remote add origin https://github.com/<akun>/posyanduku.git
git push -u origin main
```

Lalu commit perubahan database secara terpisah agar riwayatnya rapi (lihat README panduan commit):

```bash
git checkout -b chore/setup-database
git add database/ .env.example config/app.php
git commit -m "chore(seeder): tambah migration dan seeder data master"
git push -u origin chore/setup-database
```

Buat pull request ke `main` dan minta satu anggota mereview.

---

## B. Setup di laptop setiap anggota

```bash
git clone https://github.com/<akun>/posyanduku.git
cd posyanduku
composer install
npm install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
```

1. Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `.env` dengan MySQL di laptop sendiri.
2. Buat database `posyanduku` (langkah A4).
3. Jalankan:

```bash
php artisan migrate --seed
npm run dev                 # biarkan berjalan di terminal terpisah
php artisan serve
```

Buka http://localhost:8000.

### Akun contoh

Semua akun memakai kata sandi `password`. Akun ini baru dapat dipakai login setelah fitur autentikasi (non-PBI) dipasang.

| Role | Email |
|---|---|
| Admin (bidan) | admin@posyanduku.test |
| Kader Posyandu Melati 01 | kader1@posyanduku.test |
| Kader Posyandu Mawar 02 | kader2@posyanduku.test |
| Orang tua | ortu1@posyanduku.test, ortu2@posyanduku.test, ortu3@posyanduku.test |

---

## C. Aturan kerja dengan database

1. **Migration yang sudah di-push ke `main` tidak boleh diedit.** Untuk mengubah tabel, buat migration baru:

   ```bash
   php artisan make:migration add_catatan_to_rujukan_table --table=rujukan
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

   Buat dengan perintah `php artisan make:model Pemeriksaan` (tanpa `-m`, karena migration-nya sudah ada).

4. **Data contoh tambahan** untuk PBI masing-masing ditulis di seeder terpisah (mis. `PemeriksaanSeeder`) lalu didaftarkan di `DatabaseSeeder`.
5. Jika ada yang mengubah migration atau seeder, anggota lain cukup menjalankan `php artisan migrate:fresh --seed` setelah `git pull` (semua data lokal akan direset).

### Pemetaan tabel ke PBI

| Tabel | PBI | PIC |
|---|---|---|
| `posyandu`, `kader`, `inventaris_alat` | PBI-01–03 | Ferrer |
| `orang_tua`, `balita`, `data_kelahiran` | PBI-04–06 | Wildan |
| `standar_antropometri`, `pemeriksaan`, `rujukan` | PBI-07–09 | Abdurrahman |
| `jenis_vaksin`, `imunisasi`, `suplementasi` | PBI-10–12 | Zaidan |
| `jadwal_posyandu`, `rsvp`, `daftar_hadir` | PBI-13–15 | Firman |
| `laporan_skdn`, `kunjungan_rumah`, `konsultasi` | PBI-16–18 | Radja |
| `artikel`, `skrining_kpsp`, `pendataan_phbs` | PBI-19–21 | Fadil |
| `users`, `notifikasi` | Non-PBI | Radja, Zaidan |

---

## D. Langkah persiapan berikutnya

Setelah database siap, sisa pekerjaan masa persiapan:

| Pekerjaan | PIC |
|---|---|
| Autentikasi (register, login, logout) dan middleware role; saat register, buat baris `orang_tua` berstatus `menunggu` | Radja |
| Layout Blade dan navigasi per role | Ferrer |
| Laravel Dusk: `composer require laravel/dusk --dev` lalu `php artisan dusk:install`; gunakan database uji terpisah (mis. `posyanduku_test`) di `.env.dusk.local` | Firman |

---

## E. Masalah yang sering muncul

| Pesan | Penyebab dan solusi |
|---|---|
| `SQLSTATE[HY000] [2002] Connection refused` | MySQL belum berjalan. Nyalakan lewat Laragon/XAMPP |
| `SQLSTATE[HY000] [1045] Access denied` | `DB_USERNAME` atau `DB_PASSWORD` di `.env` salah |
| `SQLSTATE[HY000] [1049] Unknown database` | Database `posyanduku` belum dibuat (langkah A4) |
| `Specified key was too long` | MySQL lama. Tambahkan `Schema::defaultStringLength(191);` di `AppServiceProvider::boot()` |
| `Base table or view already exists` | Gunakan `php artisan migrate:fresh --seed` |
| `Table 'posyanduku.posyandus' doesn't exist` | Model belum menulis `protected $table = 'posyandu';` |
| Perubahan `.env` tidak terbaca | Jalankan `php artisan config:clear` |
