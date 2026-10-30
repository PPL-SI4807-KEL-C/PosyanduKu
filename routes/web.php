<?php

use App\Http\Controllers\Admin\PosyanduController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Area admin (bidan/puskesmas).
// TODO: tambahkan middleware auth + role admin setelah autentikasi (FR-08) selesai.
Route::prefix('admin')->name('admin.')->group(function () {
    // PBI-01 Kelola Data Posyandu (PSKC-1)
    Route::resource('posyandu', PosyanduController::class)->except('show');
});
