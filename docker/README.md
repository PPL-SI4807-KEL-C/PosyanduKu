# Panduan Docker – PosyanduKu

Panduan ini menjelaskan cara memakai Docker untuk menjalankan PosyanduKu: isi setiap container, perintah yang sering dipakai, cara mengakses database, dan solusi masalah umum. Untuk langkah setup pertama kali, lihat [SETUP.md](../SETUP.md).

---

## 1. Gambaran umum

```
 Laptop                                   Docker
 ─────────────────────────────           ─────────────────────────────────────
 Browser ── http://localhost:8000  ───▶  app        (PHP 8.4, php artisan serve)
                                                │
 HeidiSQL/Workbench ── 127.0.0.1:3307 ──▶  db         (MySQL 8.0)  ◀── volume db-data
                                                ▲
 Browser ── http://localhost:8080  ───▶  phpmyadmin ┘

 npm run dev (Vite, port 5173) berjalan langsung di laptop
```

| Service | Image | Fungsi | Port di laptop |
|---|---|---|---|
| `app` | `posyanduku-app` (dibangun dari `docker/php/Dockerfile`) | Menjalankan Laravel, Artisan, dan Composer | `8000` |
| `db` | `mysql:8.0` | Database `posyanduku` | `3307` |
| `phpmyadmin` | `phpmyadmin:5` | Melihat dan mengelola isi database lewat browser | `8080` |
| `selenium` | `selenium/standalone-chrome:latest` | Menjalankan headless Chrome untuk pengujian Laravel Dusk | `4444` |

Folder proyek di laptop di-*mount* ke `/var/www/html` di container `app`, sehingga setiap perubahan kode langsung terbaca tanpa build ulang.

Data MySQL disimpan di volume Docker `db-data`, sehingga data **tidak hilang** saat container dimatikan atau di-restart.

---

## 2. File Docker di repository

| File | Isi |
|---|---|
| `compose.yaml` | Definisi ketiga service, port, volume, dan healthcheck MySQL |
| `docker/php/Dockerfile` | Image PHP 8.4 + ekstensi `pdo_mysql`, `zip`, `gd`, `intl`, `bcmath`, `exif`, dan Composer |
| `docker/php/php.ini` | Zona waktu `Asia/Jakarta`, `memory_limit`, batas ukuran upload |

---

## 3. Konfigurasi `.env`

Nilai berikut sudah ada di `.env.example`. Jangan diubah kecuali ada alasan khusus.

```env
DB_CONNECTION=mysql
DB_HOST=db              # nama service MySQL di compose.yaml, bukan 127.0.0.1
DB_PORT=3306            # port di dalam jaringan Docker
DB_DATABASE=posyanduku
DB_USERNAME=posyanduku
DB_PASSWORD=secret
```

Variabel opsional untuk mengganti port di laptop jika bentrok dengan aplikasi lain:

| Variabel | Default | Dipakai oleh |
|---|---|---|
| `APP_PORT` | `8000` | Aplikasi Laravel |
| `FORWARD_DB_PORT` | `3307` | MySQL |
| `FORWARD_PMA_PORT` | `8080` | phpMyAdmin |
| `FORWARD_SELENIUM_PORT` | `4444` | Selenium / Headless Chrome |

Setelah mengubah `.env`, jalankan `docker compose up -d` agar port baru dipakai, lalu `docker compose exec app php artisan config:clear`.

> `DB_USERNAME` dan `DB_PASSWORD` hanya dipakai MySQL saat volume `db-data` **pertama kali** dibuat. Jika diganti setelahnya, hapus volume dengan `docker compose down -v` lalu jalankan migrate ulang.

---

## 4. Perintah yang sering dipakai

Semua perintah dijalankan dari folder root proyek (folder yang berisi `compose.yaml`).

### Menyalakan dan mematikan

| Kebutuhan | Perintah |
|---|---|
| Menyalakan semua container | `docker compose up -d` |
| Menyalakan sekaligus build ulang image | `docker compose up -d --build` |
| Mematikan container (data tetap ada) | `docker compose down` |
| Restart satu service | `docker compose restart app` |
| Melihat status container | `docker compose ps` |
| Melihat log aplikasi (keluar: `Ctrl+C`) | `docker compose logs -f app` |
| Melihat log MySQL | `docker compose logs -f db` |

### Laravel

Artisan dan Composer **selalu** dijalankan di dalam container `app`:

```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan migrate:fresh --seed
docker compose exec app php artisan make:model Pemeriksaan
docker compose exec app php artisan route:list
docker compose exec app php artisan test
docker compose exec app composer install
docker compose exec app composer require nama/paket
```

Masuk ke shell container agar tidak perlu mengetik `docker compose exec app` berulang kali:

```bash
docker compose exec app bash
# di dalam container:
php artisan migrate:fresh --seed
exit
```

Menjalankan Laravel Scheduler untuk pengingat notifikasi imunisasi (TR-07), di terminal terpisah:

```bash
docker compose exec app php artisan schedule:work
```

> Jangan menjalankan `php artisan` langsung di laptop. `.env` mengarah ke host `db` yang hanya dikenal di dalam jaringan Docker, sehingga perintah akan gagal terhubung ke database.

### Frontend

Vite dijalankan di laptop, bukan di container:

```bash
npm install
npm run dev
```

---

## 5. Mengakses database

| Cara | Detail |
|---|---|
| phpMyAdmin | Buka http://localhost:8080 (otomatis login sebagai `posyanduku`) |
| HeidiSQL / MySQL Workbench / DBeaver | Host `127.0.0.1`, port `3307`, user `posyanduku`, password `secret`, database `posyanduku` |
| Terminal MySQL | `docker compose exec db mysql -uposyanduku -psecret posyanduku` |
| Login sebagai root | `docker compose exec db mysql -uroot -psecret` |

### Backup dan restore

Backup database ke file:

```bash
docker compose exec -T db mysqldump --no-tablespaces -uposyanduku -psecret posyanduku > backup.sql
```

Restore dari file:

```bash
docker compose exec -T db mysql -uposyanduku -psecret posyanduku < backup.sql
```

Jangan commit file backup ke repository.

---

## 6. Reset dan pembersihan

| Kebutuhan | Perintah | Dampak |
|---|---|---|
| Reset isi database ke data contoh | `docker compose exec app php artisan migrate:fresh --seed` | Semua data lokal diganti data contoh |
| Hapus container dan **seluruh data MySQL** | `docker compose down -v` | Volume `db-data` terhapus; jalankan `up -d` dan migrate ulang |
| Build ulang image `app` dari nol | `docker compose build --no-cache app` | Dibutuhkan jika `Dockerfile` berubah tapi hasilnya tidak terbaca |
| Bersihkan image dan cache build yang tidak terpakai | `docker system prune` | Membebaskan ruang disk; image yang sedang dipakai tidak terhapus |

---

## 7. Kapan perlu build ulang?

| Perubahan | Yang perlu dilakukan |
|---|---|
| Kode PHP, Blade, route, config | Tidak perlu apa-apa (langsung terbaca) |
| `.env` | `docker compose exec app php artisan config:clear` |
| `composer.json` / `composer.lock` (setelah `git pull`) | `docker compose exec app composer install` |
| Migration atau seeder baru (setelah `git pull`) | `docker compose exec app php artisan migrate:fresh --seed` |
| `docker/php/Dockerfile` atau `docker/php/php.ini` | `docker compose up -d --build` |
| `compose.yaml` | `docker compose up -d` |

---

## 8. Tips untuk Windows

- Pastikan Docker Desktop memakai **WSL 2** (Settings → General → *Use the WSL 2 based engine*).
- Akses file dari folder Windows (`C:\...`) ke container cukup lambat. Jika aplikasi terasa berat, pindahkan proyek ke dalam WSL, misalnya `\\wsl$\Ubuntu\home\<user>\PosyanduKu`, lalu jalankan perintah dari terminal Ubuntu.
- Jika Laragon/XAMPP juga terpasang, MySQL Docker tetap aman karena memakai port 3307. Matikan Apache/Nginx Laragon jika port 8000 atau 8080 bentrok.
- Gunakan Git Bash, PowerShell, atau terminal Ubuntu (WSL). Semua perintah `docker compose` di panduan ini berjalan sama di ketiganya.

---

## 9. Masalah yang sering muncul

| Pesan / gejala | Penyebab dan solusi |
|---|---|
| `Cannot connect to the Docker daemon` / `error during connect` | Docker Desktop belum berjalan. Buka Docker Desktop dan tunggu sampai statusnya *running* |
| `Bind for 0.0.0.0:8000 failed: port is already allocated` | Port dipakai aplikasi lain. Matikan aplikasi tersebut atau ganti `APP_PORT` di `.env` |
| `dependency failed to start: container posyanduku-db-1 is unhealthy` | MySQL gagal start. Lihat `docker compose logs db`; jika volume rusak, `docker compose down -v` lalu `up -d` |
| `SQLSTATE[HY000] [2002] Connection refused` | Container `db` belum siap. Tunggu beberapa detik, cek `docker compose ps` |
| `getaddrinfo for db failed` | Artisan dijalankan di laptop. Gunakan `docker compose exec app php artisan ...` |
| `SQLSTATE[HY000] [1045] Access denied` | Kredensial `.env` berbeda dengan saat volume dibuat. Samakan, atau `docker compose down -v` |
| `Failed to open stream: vendor/autoload.php` | `docker compose exec app composer install` |
| `The stream or file "storage/logs/laravel.log" could not be opened` | Izin folder. Jalankan `docker compose exec app chmod -R 777 storage bootstrap/cache` |
| `Unable to locate file in Vite manifest` | Jalankan `npm run dev` di laptop |
| Perubahan kode tidak muncul | Bersihkan cache: `docker compose exec app php artisan optimize:clear` |
