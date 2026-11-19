<?php

use App\Http\Controllers\Admin\KaderController;
use App\Http\Controllers\Admin\PosyanduController;
use App\Http\Controllers\Admin\StandarAntropometriController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FiturSegeraController;
use App\Http\Controllers\ImunisasiController;
use App\Http\Controllers\JenisVaksinController;
use App\Http\Controllers\Kader\ArtikelController;
use App\Http\Controllers\Kader\JadwalPosyanduController;
use App\Http\Controllers\Kader\PemeriksaanController;
use App\Http\Controllers\Kader\RekapRsvpController;
use App\Http\Controllers\Kader\SkriningKpspController;
use App\Http\Controllers\OrangTua\RsvpController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard admin dan kader (FR-10, PSKC-35).
// TODO: tambahkan middleware auth setelah autentikasi (FR-08) selesai.
Route::get('dashboard', DashboardController::class)->name('dashboard');

// Halaman sementara untuk menu yang fiturnya belum dibuat PIC (PSKC-32).
Route::get('segera/{fitur}', FiturSegeraController::class)->name('fitur.segera');

// Rute umum PBI-10 dan PBI-11 (kompatibel langsung dengan view & test)
Route::resource('vaksin', JenisVaksinController::class);
Route::patch('vaksin/{vaksin}/toggle', [JenisVaksinController::class, 'toggle'])->name('vaksin.toggle');
Route::resource('imunisasi', ImunisasiController::class);

// Area admin (bidan/puskesmas).
// TODO: tambahkan middleware auth setelah autentikasi (FR-08) selesai.
Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
    // PBI-01 Kelola Data Posyandu (PSKC-1)
    Route::resource('posyandu', PosyanduController::class)->except('show');

    // PBI-02 Kelola Akun Kader (PSKC-2)
    Route::resource('kader', KaderController::class)->except('show');

    // PBI-07 Kelola Standar Antropometri (PSKC-7)
    Route::get('antropometri/impor', [StandarAntropometriController::class, 'formImpor'])->name('antropometri.impor');
    Route::post('antropometri/impor', [StandarAntropometriController::class, 'impor'])->name('antropometri.proses-impor');
    Route::resource('antropometri', StandarAntropometriController::class)->parameters(['antropometri' => 'antropometri']);

    // PBI-10 Kelola Jenis Vaksin (PSKC-10) untuk menu Navigasi Admin
    Route::patch('jenis-vaksin/{vaksin}/toggle', [JenisVaksinController::class, 'toggle'])->name('jenis-vaksin.toggle');
    Route::resource('jenis-vaksin', JenisVaksinController::class)->parameters(['jenis-vaksin' => 'vaksin']);
});

// Area kader.
Route::prefix('kader')->name('kader.')->middleware('role:kader')->group(function () {
    // PBI-08 Kelola Pemeriksaan Bulanan (PSKC-8)
    Route::resource('pemeriksaan', PemeriksaanController::class);

    // PBI-11 Kelola Catatan Imunisasi (PSKC-11) untuk menu Navigasi Kader
    Route::resource('imunisasi', ImunisasiController::class);

    // PBI-13 Kelola Jadwal Kegiatan (PSKC-13)
    Route::resource('jadwal', JadwalPosyanduController::class);

    // PBI-14 Kelola RSVP Kehadiran (PSKC-14) - Rekap RSVP oleh kader
    Route::get('rsvp', [RekapRsvpController::class, 'index'])->name('rsvp.index');
    Route::get('rsvp/{jadwal}', [RekapRsvpController::class, 'show'])->name('rsvp.show');

    // PBI-19 Kelola Artikel Edukasi (PSKC-19)
    Route::get('artikel/publik', [ArtikelController::class, 'daftarPublik'])->name('artikel.publik');
    Route::resource('artikel', ArtikelController::class);

    // PBI-20 Kelola Skrining Perkembangan Anak / KPSP (PSKC-20)
    Route::resource('skrining-kpsp', SkriningKpspController::class)->parameters(['skrining-kpsp' => 'skriningKpsp']);
});

// Area orang tua.
Route::prefix('orang-tua')->name('orang-tua.')->middleware('role:orang_tua')->group(function () {
    // PBI-08 Riwayat pertumbuhan dan grafik anak
    Route::get('pemeriksaan', [PemeriksaanController::class, 'indexOrangTua'])->name('pemeriksaan.index');

    // PBI-11 Riwayat Imunisasi Anak untuk menu Navigasi Ortu
    Route::get('imunisasi', [ImunisasiController::class, 'index'])->name('imunisasi.index');
    Route::get('imunisasi/{imunisasi}', [ImunisasiController::class, 'show'])->name('imunisasi.show');

    // PBI-13 Kelola Jadwal Kegiatan (PSKC-13) - Tampilan jadwal ringkas untuk orang tua
    Route::get('jadwal', [JadwalPosyanduController::class, 'indexOrangTua'])->name('jadwal.index');

    // PBI-14 Kelola RSVP Kehadiran (PSKC-14) - CRUD RSVP oleh orang tua
    Route::resource('rsvp', RsvpController::class)->except('show');
});
