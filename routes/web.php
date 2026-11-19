<?php

use App\Http\Controllers\JenisVaksinController;
use App\Http\Controllers\ImunisasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// PBI-10: Kelola Jenis Vaksin (admin only)
// TODO: Tambahkan middleware(['auth']) dan cek role admin setelah fitur auth dipasang
Route::resource('vaksin', JenisVaksinController::class);
Route::patch('vaksin/{vaksin}/toggle', [JenisVaksinController::class, 'toggle'])->name('vaksin.toggle');

// PBI-11: Kelola Catatan Imunisasi (kader + orang tua lihat)
// TODO: Tambahkan middleware(['auth']) dan cek role kader/orang_tua setelah fitur auth dipasang
Route::resource('imunisasi', ImunisasiController::class);
