<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KunjunganRumahController;
use App\Http\Controllers\LaporanSkdnController;
use Illuminate\Support\Facades\Route;

// ─── Halaman publik ──────────────────────────────────────────
Route::get('/', fn () => view('landing'))->name('home');

// ─── Auth (guest only) ──────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// ─── Logout (auth only) ─────────────────────────────────────
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ─── Dashboard (auth only) ──────────────────────────────────
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// ─── Contoh route dengan middleware role ─────────────────────
// Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
//     // route khusus admin
// });
//
// Route::middleware(['auth', 'role:orang_tua'])->prefix('orangtua')->group(function () {
//     // route khusus orang tua
// });

// ─── PSKC-16 Laporan SKDN (admin & kader) ───────────────────
Route::middleware(['auth', 'role:admin,kader'])->group(function () {
    Route::resource('skdn', LaporanSkdnController::class)
        ->parameter('skdn', 'laporan_skdn');

    Route::patch('/skdn/{laporan_skdn}/kirim', [LaporanSkdnController::class, 'kirim'])
        ->name('skdn.kirim');
});

// Aksi verifikasi hanya untuk admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::patch('/skdn/{laporan_skdn}/verifikasi', [LaporanSkdnController::class, 'verifikasi'])
        ->name('skdn.verifikasi');
    Route::patch('/skdn/{laporan_skdn}/kembalikan', [LaporanSkdnController::class, 'kembalikan'])
        ->name('skdn.kembalikan');
});

// ─── PSKC-17 Kunjungan Rumah (admin & kader) ────────────────
Route::middleware(['auth', 'role:admin,kader'])->group(function () {
    Route::resource('kunjungan', KunjunganRumahController::class)
        ->parameter('kunjungan', 'kunjungan');
});
