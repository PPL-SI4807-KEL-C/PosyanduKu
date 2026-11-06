<?php

use App\Http\Controllers\Admin\PosyanduController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FiturSegeraController;
use App\Http\Controllers\Kader\ArtikelController;
use App\Http\Controllers\Kader\SkriningKpspController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard admin dan kader (FR-10, PSKC-35).
// TODO: tambahkan middleware auth setelah autentikasi (FR-08) selesai.
Route::get('dashboard', DashboardController::class)->name('dashboard');

// Halaman sementara untuk menu yang fiturnya belum dibuat PIC (PSKC-32).
Route::get('segera/{fitur}', FiturSegeraController::class)->name('fitur.segera');

// Area admin (bidan/puskesmas).
// TODO: tambahkan middleware auth + role admin setelah autentikasi (FR-08) selesai.
Route::prefix('admin')->name('admin.')->group(function () {
    // PBI-01 Kelola Data Posyandu (PSKC-1)
    Route::resource('posyandu', PosyanduController::class)->except('show');
});

// Area kader.
// TODO: tambahkan middleware auth + role kader setelah autentikasi (FR-08) selesai.
Route::prefix('kader')->name('kader.')->group(function () {
    // PBI-19 Kelola Artikel Edukasi (PSKC-19)
    Route::get('artikel/publik', [ArtikelController::class, 'daftarPublik'])->name('artikel.publik');
    Route::resource('artikel', ArtikelController::class);

    // PBI-20 Kelola Skrining Perkembangan Anak / KPSP (PSKC-20)
    Route::resource('skrining-kpsp', SkriningKpspController::class)->parameters(['skrining-kpsp' => 'skriningKpsp']);
});
