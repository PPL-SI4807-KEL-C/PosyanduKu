<laravel-boost-guidelines>
=== .ai/posyanduku rules ===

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

=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.4. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>
