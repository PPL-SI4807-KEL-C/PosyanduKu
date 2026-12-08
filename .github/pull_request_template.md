<!-- Judul PR: type(scope): PSKC-xx ringkasan   contoh: feat(pemeriksaan): PSKC-8 kelola pemeriksaan bulanan -->

## Issue Jira
<!-- Tepat satu key. Satu PR = satu PBI agar status Jira berpindah dengan benar. -->
PSKC-

## Ringkasan perubahan
- 

## Cara menguji
1. `docker compose exec app php artisan migrate:fresh --seed`
2. Login sebagai: <!-- admin / kader / orang tua -->
3. 

## Checklist Definition of Done
- [ ] Keempat operasi CRUD berjalan sesuai kriteria penerimaan di Jira dan `docs/pbi.md`
- [ ] Validasi input dan pembatasan akses per role berjalan
- [ ] Skenario uji Laravel Dusk untuk setiap operasi CRUD ditambahkan dan lulus
- [ ] Hanya mengubah tabel, model, dan halaman milik PBI sendiri
- [ ] PR ini hanya berisi commit untuk satu PBI dan judulnya memuat satu key Jira
- [ ] Tidak mengedit migration yang sudah ada di `main` (perubahan struktur memakai migration baru)
- [ ] Model menulis `protected $table`
- [ ] `vendor/bin/pint` sudah dijalankan
- [ ] Keputusan baru (jika ada) dicatat di `docs/keputusan.md`

## Tangkapan layar (opsional)
