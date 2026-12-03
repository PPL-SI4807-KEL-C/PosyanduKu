<?php

use App\Http\Controllers\Admin\InventarisAlatController as AdminInventarisAlatController;
use App\Http\Controllers\Admin\KaderController;
use App\Http\Controllers\Admin\PosyanduController;
use App\Http\Controllers\Admin\StandarAntropometriController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FiturSegeraController;
use App\Http\Controllers\ImunisasiController;
use App\Http\Controllers\JenisVaksinController;
use App\Http\Controllers\Kader\ArtikelController;
use App\Http\Controllers\Kader\BalitaController as KaderBalitaController;
use App\Http\Controllers\Kader\DaftarHadirController as KaderDaftarHadirController;
use App\Http\Controllers\Kader\DataKelahiranController;
use App\Http\Controllers\Kader\InventarisAlatController as KaderInventarisAlatController;
use App\Http\Controllers\Kader\JadwalPosyanduController;
use App\Http\Controllers\Kader\OrangTuaController;
use App\Http\Controllers\Kader\PemeriksaanController;
use App\Http\Controllers\Kader\PendataanPhbsController;
use App\Http\Controllers\Kader\RekapRsvpController;
use App\Http\Controllers\Kader\SkriningKpspController;
use App\Http\Controllers\Kader\SuplementasiController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\KunjunganRumahController;
use App\Http\Controllers\LaporanSkdnController;
use App\Http\Controllers\OrangTua\BalitaController as OrangTuaBalitaController;
use App\Http\Controllers\OrangTua\DaftarHadirController as OrangTuaDaftarHadirController;
use App\Http\Controllers\OrangTua\KonsultasiController as OrangTuaKonsultasiController;
use App\Http\Controllers\OrangTua\ProfilController;
use App\Http\Controllers\OrangTua\RsvpController;
use App\Http\Controllers\RujukanController;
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
Route::get('/dashboard', DashboardController::class)
    ->middleware('auth')
    ->name('dashboard');

// Halaman sementara untuk menu yang fiturnya belum dibuat PIC (PSKC-32).
Route::get('segera/{fitur}', FiturSegeraController::class)->name('fitur.segera');

// Rute umum PBI-10 dan PBI-11 (dipakai view & test). Wajib login sesuai role (NFR-02).
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('vaksin', JenisVaksinController::class);
    Route::patch('vaksin/{vaksin}/toggle', [JenisVaksinController::class, 'toggle'])->name('vaksin.toggle');
});

Route::middleware(['auth', 'role:kader'])->group(function () {
    Route::resource('imunisasi', ImunisasiController::class);
});

// PBI-19 Kelola artikel oleh admin/kader, dan baca artikel terbit oleh semua role.
Route::name('kader.')->middleware(['auth', 'role:admin,kader'])->group(function () {
    Route::resource('artikel', ArtikelController::class)->except('show');
});

Route::middleware(['auth', 'role:admin,kader,orang_tua'])->group(function () {
    Route::get('artikel/publik', [ArtikelController::class, 'daftarPublik'])->name('kader.artikel.publik');
    Route::get('artikel/{artikel}', [ArtikelController::class, 'show'])->name('kader.artikel.show');
});

// ─── PSKC-16 & PSKC-17 (Routes global untuk admin & kader) ──
Route::middleware(['auth', 'role:admin,kader'])->group(function () {
    Route::resource('skdn', LaporanSkdnController::class)
        ->parameter('skdn', 'laporan_skdn');
    Route::patch('/skdn/{laporan_skdn}/kirim', [LaporanSkdnController::class, 'kirim'])
        ->name('skdn.kirim');
    Route::patch('/skdn/{laporan_skdn}/verifikasi', [LaporanSkdnController::class, 'verifikasi'])
        ->name('skdn.verifikasi');
    Route::patch('/skdn/{laporan_skdn}/kembalikan', [LaporanSkdnController::class, 'kembalikan'])
        ->name('skdn.kembalikan');
    Route::get('/skdn/{laporan_skdn}/pdf', [LaporanSkdnController::class, 'unduhPdf'])
        ->name('skdn.pdf');

    Route::resource('kunjungan', KunjunganRumahController::class)
        ->parameter('kunjungan', 'kunjungan');
});

// ─── Area admin (bidan/puskesmas) ───────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    // PBI-01 Kelola Data Posyandu (PSKC-1)
    Route::resource('posyandu', PosyanduController::class)->except('show');

    // PBI-02 Kelola Akun Kader (PSKC-2)
    Route::resource('kader', KaderController::class)->except('show');

    // PBI-03 Kelola Inventaris Alat (PSKC-3) - admin melihat alat semua posyandu
    Route::get('inventaris', [AdminInventarisAlatController::class, 'index'])->name('inventaris.index');

    // PBI-07 Kelola Standar Antropometri (PSKC-7)
    Route::get('antropometri/impor', [StandarAntropometriController::class, 'formImpor'])->name('antropometri.impor');
    Route::post('antropometri/impor', [StandarAntropometriController::class, 'impor'])->name('antropometri.proses-impor');
    Route::resource('antropometri', StandarAntropometriController::class)->parameters(['antropometri' => 'antropometri']);

    // PBI-09 Kelola Rujukan Balita (PSKC-9)
    Route::resource('rujukan', RujukanController::class)->only(['index', 'show']);
    Route::patch('rujukan/{rujukan}/terima', [RujukanController::class, 'terima'])->name('rujukan.terima');
    Route::patch('rujukan/{rujukan}/tolak', [RujukanController::class, 'tolak'])->name('rujukan.tolak');

    // PBI-10 Kelola Jenis Vaksin (PSKC-10) untuk menu Navigasi Admin
    Route::patch('jenis-vaksin/{vaksin}/toggle', [JenisVaksinController::class, 'toggle'])->name('jenis-vaksin.toggle');
    Route::resource('jenis-vaksin', JenisVaksinController::class)->parameters(['jenis-vaksin' => 'vaksin']);

    // PBI-16 Kelola Laporan SKDN (Admin: lihat & verifikasi)
    Route::resource('skdn', LaporanSkdnController::class)
        ->parameter('skdn', 'laporan_skdn')
        ->only(['index', 'show']);

    // PBI-18 Kelola Konsultasi (Admin/Bidan)
    Route::get('konsultasi', [KonsultasiController::class, 'index'])->name('konsultasi.index');
    Route::get('konsultasi/{konsultasi}', [KonsultasiController::class, 'show'])->name('konsultasi.show');
    Route::patch('konsultasi/{konsultasi}/jawab', [KonsultasiController::class, 'jawab'])->name('konsultasi.jawab');
});

// ─── Area kader ─────────────────────────────────────────────
Route::prefix('kader')->name('kader.')->middleware(['auth', 'role:kader'])->group(function () {
    // PBI-03 Kelola Inventaris Alat (PSKC-3)
    Route::resource('inventaris', KaderInventarisAlatController::class)
        ->parameters(['inventaris' => 'inventaris'])
        ->except('show');

    // PBI-04 Kelola dan Verifikasi Data Orang Tua/Wali (PSKC-4)
    Route::resource('orang-tua', OrangTuaController::class)->parameters(['orang-tua' => 'orang_tua'])->except(['create', 'store']);
    Route::patch('orang-tua/{orang_tua}/verifikasi', [OrangTuaController::class, 'verifikasi'])->name('orang-tua.verifikasi');
    Route::patch('orang-tua/{orang_tua}/tolak', [OrangTuaController::class, 'tolak'])->name('orang-tua.tolak');

    // PBI-05 Kelola Data Balita (PSKC-5)
    Route::resource('balita', KaderBalitaController::class)->parameters(['balita' => 'balita']);

    // PBI-06 Kelola Data Kelahiran (PSKC-6)
    Route::resource('kelahiran', DataKelahiranController::class)->parameters(['kelahiran' => 'kelahiran'])->except(['show']);

    // PBI-08 Kelola Pemeriksaan Bulanan (PSKC-8)
    Route::resource('pemeriksaan', PemeriksaanController::class);

    // PBI-09 Kelola Rujukan Balita (PSKC-9)
    Route::resource('rujukan', RujukanController::class);

    // PBI-11 Kelola Catatan Imunisasi (PSKC-11) untuk menu Navigasi Kader
    Route::resource('imunisasi', ImunisasiController::class);

    // PBI-12 Kelola Vitamin A dan Obat Cacing (PSKC-12)
    Route::resource('suplementasi', SuplementasiController::class);

    // PBI-13 Kelola Jadwal Kegiatan (PSKC-13)
    Route::resource('jadwal', JadwalPosyanduController::class);

    // PBI-14 Kelola RSVP Kehadiran (PSKC-14) - Rekap RSVP oleh kader
    Route::get('rsvp', [RekapRsvpController::class, 'index'])->name('rsvp.index');
    Route::get('rsvp/{jadwal}', [RekapRsvpController::class, 'show'])->name('rsvp.show');

    // PBI-15 Kelola Daftar Hadir Kegiatan (PSKC-15)
    Route::get('daftar-hadir', [KaderDaftarHadirController::class, 'index'])->name('daftar-hadir.index');
    Route::get('daftar-hadir/create', [KaderDaftarHadirController::class, 'create'])->name('daftar-hadir.create');
    Route::post('daftar-hadir', [KaderDaftarHadirController::class, 'store'])->name('daftar-hadir.store');
    Route::get('daftar-hadir/jadwal/{jadwal}', [KaderDaftarHadirController::class, 'show'])->name('daftar-hadir.show');
    Route::get('daftar-hadir/{daftar_hadir}/edit', [KaderDaftarHadirController::class, 'edit'])->name('daftar-hadir.edit');
    Route::put('daftar-hadir/{daftar_hadir}', [KaderDaftarHadirController::class, 'update'])->name('daftar-hadir.update');
    Route::delete('daftar-hadir/{daftar_hadir}', [KaderDaftarHadirController::class, 'destroy'])->name('daftar-hadir.destroy');

    // PBI-16 Kelola Laporan SKDN (Kader)
    Route::resource('skdn', LaporanSkdnController::class)
        ->parameter('skdn', 'laporan_skdn');

    // PBI-17 Kelola Kunjungan Rumah (Kader)
    Route::resource('kunjungan', KunjunganRumahController::class)
        ->parameter('kunjungan', 'kunjungan');

    // PBI-20 Kelola Skrining Perkembangan Anak / KPSP (PSKC-20)
    Route::resource('skrining-kpsp', SkriningKpspController::class)->parameters(['skrining-kpsp' => 'skriningKpsp']);

    // PBI-21 Kelola Pendataan PHBS Rumah Tangga (PSKC-21)
    Route::resource('phbs', PendataanPhbsController::class)->parameters(['phbs' => 'pendataanPhbs']);
});

// ─── Area orang tua ─────────────────────────────────────────
Route::prefix('orang-tua')->name('orang-tua.')->middleware(['auth', 'role:orang_tua'])->group(function () {
    // PBI-04 Kelola Profil Orang Tua/Wali (PSKC-4)
    Route::get('profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('profil', [ProfilController::class, 'update'])->name('profil.update');

    // PBI-05 Lihat Data Balita Anak Sendiri (PSKC-5)
    Route::get('balita', [OrangTuaBalitaController::class, 'index'])->name('balita.index');
    Route::get('balita/{balita}', [OrangTuaBalitaController::class, 'show'])->name('balita.show');

    // PBI-08 Riwayat pertumbuhan dan grafik anak
    Route::get('pemeriksaan', [PemeriksaanController::class, 'indexOrangTua'])->name('pemeriksaan.index');

    // PBI-09 Riwayat rujukan anak sendiri
    Route::get('rujukan', [RujukanController::class, 'indexOrangTua'])->name('rujukan.index');
    Route::get('rujukan/{rujukan}', [RujukanController::class, 'showOrangTua'])->name('rujukan.show');

    // PBI-11 Riwayat Imunisasi Anak untuk menu Navigasi Ortu
    Route::get('imunisasi', [ImunisasiController::class, 'index'])->name('imunisasi.index');
    Route::get('imunisasi/{imunisasi}', [ImunisasiController::class, 'show'])->name('imunisasi.show');

    // PBI-12 Riwayat Vitamin A dan Obat Cacing Anak
    Route::get('suplementasi', [SuplementasiController::class, 'indexOrangTua'])->name('suplementasi.index');

    // PBI-13 Kelola Jadwal Kegiatan (PSKC-13) - Tampilan jadwal ringkas untuk orang tua
    Route::get('jadwal', [JadwalPosyanduController::class, 'indexOrangTua'])->name('jadwal.index');

    // PBI-14 Kelola RSVP Kehadiran (PSKC-14) - CRUD RSVP oleh orang tua
    Route::resource('rsvp', RsvpController::class)->except('show');

    // PBI-15 Riwayat Daftar Hadir Kegiatan Anak (PSKC-15)
    Route::get('daftar-hadir', [OrangTuaDaftarHadirController::class, 'index'])->name('daftar-hadir.index');

    // PBI-20 Riwayat skrining KPSP anak sendiri (PSKC-20)
    Route::get('skrining-kpsp', [SkriningKpspController::class, 'indexOrangTua'])->name('skrining-kpsp.index');

    // PBI-18 Kelola Konsultasi (Orang Tua)
    Route::resource('konsultasi', OrangTuaKonsultasiController::class);
});
