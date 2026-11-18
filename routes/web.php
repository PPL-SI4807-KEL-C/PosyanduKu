<?php

use App\Http\Controllers\Admin\StandarAntropometriController;
use App\Http\Controllers\Kader\PemeriksaanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Area admin.
Route::prefix('admin')->name('admin.')->group(function () {
    // PBI-07 Kelola Standar Antropometri (PSKC-7)
    Route::get('antropometri/impor', [StandarAntropometriController::class, 'formImpor'])->name('antropometri.impor');
    Route::post('antropometri/impor', [StandarAntropometriController::class, 'impor'])->name('antropometri.proses-impor');
    Route::resource('antropometri', StandarAntropometriController::class)->parameters(['antropometri' => 'antropometri']);
});

// Area kader.
Route::prefix('kader')->name('kader.')->group(function () {
    // PBI-08 Kelola Pemeriksaan Bulanan (PSKC-8)
    Route::resource('pemeriksaan', PemeriksaanController::class);
});

// Area orang tua.
Route::prefix('orang-tua')->name('orang-tua.')->group(function () {
    // PBI-08 Riwayat pertumbuhan dan grafik anak
    Route::get('pemeriksaan', [PemeriksaanController::class, 'indexOrangTua'])->name('pemeriksaan.index');
});