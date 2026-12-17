<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Route;

/**
 * Menu navigasi per role untuk layout bersama (PSKC-32).
 *
 * Setiap fitur sudah punya menu. Selama route milik PIC belum terdaftar, menu membuka
 * halaman "fitur sedang dikembangkan" (route fitur.segera). Setelah PIC menambahkan
 * route dengan nama yang sama seperti di MENU, menu otomatis mengarah ke halaman asli.
 * Jika PIC memakai nama route lain, ubah kolom 'route' (dan 'aktif') di sini.
 */
class Navigasi
{
    public const ROLE_ADMIN = 'admin';

    public const ROLE_KADER = 'kader';

    public const ROLE_ORANG_TUA = 'orang_tua';

    public const ROUTE_SEGERA = 'fitur.segera';

    /**
     * Daftar menu per role.
     *
     * @var array<string, list<array{label: string, route: string, aktif: string, pbi: string, pic: string}>>
     */
    public const MENU = [
        self::ROLE_ADMIN => [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'aktif' => 'dashboard', 'pbi' => 'Non-PBI (FR-10)', 'pic' => 'Ferrer'],
            ['label' => 'Posyandu', 'route' => 'admin.posyandu.index', 'aktif' => 'admin.posyandu.*', 'pbi' => 'PBI-01', 'pic' => 'Ferrer'],
            ['label' => 'Akun Kader', 'route' => 'admin.kader.index', 'aktif' => 'admin.kader.*', 'pbi' => 'PBI-02', 'pic' => 'Ferrer'],
            ['label' => 'Inventaris Alat', 'route' => 'admin.inventaris.index', 'aktif' => 'admin.inventaris.*', 'pbi' => 'PBI-03', 'pic' => 'Ferrer'],
            ['label' => 'Standar Antropometri', 'route' => 'admin.antropometri.index', 'aktif' => 'admin.antropometri.*', 'pbi' => 'PBI-07', 'pic' => 'Abdurrahman'],
            ['label' => 'Rujukan', 'route' => 'admin.rujukan.index', 'aktif' => 'admin.rujukan.*', 'pbi' => 'PBI-09', 'pic' => 'Abdurrahman'],
            ['label' => 'Jenis Vaksin', 'route' => 'admin.jenis-vaksin.index', 'aktif' => 'admin.jenis-vaksin.*', 'pbi' => 'PBI-10', 'pic' => 'Zaidan'],
            ['label' => 'Laporan SKDN', 'route' => 'admin.skdn.index', 'aktif' => 'admin.skdn.*', 'pbi' => 'PBI-16', 'pic' => 'Radja'],
            ['label' => 'Konsultasi', 'route' => 'admin.konsultasi.index', 'aktif' => 'admin.konsultasi.*', 'pbi' => 'PBI-18', 'pic' => 'Radja'],
            ['label' => 'Artikel', 'route' => 'kader.artikel.index', 'aktif' => 'kader.artikel.*', 'pbi' => 'PBI-19', 'pic' => 'Fadil'],
        ],
        self::ROLE_KADER => [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'aktif' => 'dashboard', 'pbi' => 'Non-PBI (FR-10)', 'pic' => 'Ferrer'],
            ['label' => 'Orang Tua', 'route' => 'kader.orang-tua.index', 'aktif' => 'kader.orang-tua.*', 'pbi' => 'PBI-04', 'pic' => 'Wildan'],
            ['label' => 'Balita', 'route' => 'kader.balita.index', 'aktif' => 'kader.balita.*', 'pbi' => 'PBI-05', 'pic' => 'Wildan'],
            ['label' => 'Data Kelahiran', 'route' => 'kader.kelahiran.index', 'aktif' => 'kader.kelahiran.*', 'pbi' => 'PBI-06', 'pic' => 'Wildan'],
            ['label' => 'Pemeriksaan', 'route' => 'kader.pemeriksaan.index', 'aktif' => 'kader.pemeriksaan.*', 'pbi' => 'PBI-08', 'pic' => 'Abdurrahman'],
            ['label' => 'Rujukan', 'route' => 'kader.rujukan.index', 'aktif' => 'kader.rujukan.*', 'pbi' => 'PBI-09', 'pic' => 'Abdurrahman'],
            ['label' => 'Imunisasi', 'route' => 'kader.imunisasi.index', 'aktif' => 'kader.imunisasi.*', 'pbi' => 'PBI-11', 'pic' => 'Zaidan'],
            ['label' => 'Vitamin A & Obat Cacing', 'route' => 'kader.suplementasi.index', 'aktif' => 'kader.suplementasi.*', 'pbi' => 'PBI-12', 'pic' => 'Zaidan'],
            ['label' => 'Jadwal Kegiatan', 'route' => 'kader.jadwal.index', 'aktif' => 'kader.jadwal.*', 'pbi' => 'PBI-13', 'pic' => 'Firman'],
            ['label' => 'Rekap RSVP', 'route' => 'kader.rsvp.index', 'aktif' => 'kader.rsvp.*', 'pbi' => 'PBI-14', 'pic' => 'Firman'],
            ['label' => 'Daftar Hadir', 'route' => 'kader.daftar-hadir.index', 'aktif' => 'kader.daftar-hadir.*', 'pbi' => 'PBI-15', 'pic' => 'Firman'],
            ['label' => 'Laporan SKDN', 'route' => 'kader.skdn.index', 'aktif' => 'kader.skdn.*', 'pbi' => 'PBI-16', 'pic' => 'Radja'],
            ['label' => 'Kunjungan Rumah', 'route' => 'kader.kunjungan.index', 'aktif' => 'kader.kunjungan.*', 'pbi' => 'PBI-17', 'pic' => 'Radja'],
            ['label' => 'Kelola Artikel', 'route' => 'kader.artikel.index', 'aktif' => 'kader.artikel.*', 'pbi' => 'PBI-19', 'pic' => 'Fadil'],
            ['label' => 'Skrining KPSP', 'route' => 'kader.skrining-kpsp.index', 'aktif' => 'kader.skrining-kpsp.*', 'pbi' => 'PBI-20', 'pic' => 'Fadil'],
            ['label' => 'Pendataan PHBS', 'route' => 'kader.phbs.index', 'aktif' => 'kader.phbs.*', 'pbi' => 'PBI-21', 'pic' => 'Fadil'],
            ['label' => 'Inventaris Alat', 'route' => 'kader.inventaris.index', 'aktif' => 'kader.inventaris.*', 'pbi' => 'PBI-03', 'pic' => 'Ferrer'],
        ],
        self::ROLE_ORANG_TUA => [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'aktif' => 'dashboard', 'pbi' => 'Non-PBI (FR-10)', 'pic' => 'Ferrer'],
            ['label' => 'Anak Saya', 'route' => 'orang-tua.balita.index', 'aktif' => 'orang-tua.balita.*', 'pbi' => 'PBI-05', 'pic' => 'Wildan'],
            ['label' => 'Pertumbuhan', 'route' => 'orang-tua.pemeriksaan.index', 'aktif' => 'orang-tua.pemeriksaan.*', 'pbi' => 'PBI-08', 'pic' => 'Abdurrahman'],
            ['label' => 'Imunisasi', 'route' => 'orang-tua.imunisasi.index', 'aktif' => 'orang-tua.imunisasi.*', 'pbi' => 'PBI-11', 'pic' => 'Zaidan'],
            ['label' => 'Vitamin A & Obat Cacing', 'route' => 'orang-tua.suplementasi.index', 'aktif' => 'orang-tua.suplementasi.*', 'pbi' => 'PBI-12', 'pic' => 'Zaidan'],
            ['label' => 'Perkembangan (KPSP)', 'route' => 'orang-tua.skrining-kpsp.index', 'aktif' => 'orang-tua.skrining-kpsp.*', 'pbi' => 'PBI-20', 'pic' => 'Fadil'],
            ['label' => 'Jadwal & RSVP', 'route' => 'orang-tua.rsvp.index', 'aktif' => 'orang-tua.rsvp.*', 'pbi' => 'PBI-14', 'pic' => 'Firman'],
            ['label' => 'Riwayat Hadir', 'route' => 'orang-tua.daftar-hadir.index', 'aktif' => 'orang-tua.daftar-hadir.*', 'pbi' => 'PBI-15', 'pic' => 'Firman'],
            ['label' => 'Rujukan', 'route' => 'orang-tua.rujukan.index', 'aktif' => 'orang-tua.rujukan.*', 'pbi' => 'PBI-09', 'pic' => 'Abdurrahman'],
            ['label' => 'Tanya Bidan', 'route' => 'orang-tua.konsultasi.index', 'aktif' => 'orang-tua.konsultasi.*', 'pbi' => 'PBI-18', 'pic' => 'Radja'],
            ['label' => 'Artikel', 'route' => 'kader.artikel.publik', 'aktif' => 'kader.artikel.publik', 'pbi' => 'PBI-19', 'pic' => 'Fadil'],
            ['label' => 'Profil', 'route' => 'orang-tua.profil.edit', 'aktif' => 'orang-tua.profil.*', 'pbi' => 'PBI-04', 'pic' => 'Wildan'],
        ],
    ];

    /**
     * Label role untuk ditampilkan di header.
     *
     * @var array<string, string>
     */
    public const LABEL_ROLE = [
        self::ROLE_ADMIN => 'Admin',
        self::ROLE_KADER => 'Kader',
        self::ROLE_ORANG_TUA => 'Orang Tua',
    ];

    /**
     * Menu yang ditampilkan untuk pengguna.
     *
     * Selama fitur autentikasi (FR-08, PSKC-30) belum ada, tamu melihat gabungan menu
     * semua role agar setiap fitur tetap dapat dibuka saat pengembangan.
     *
     * @return list<array{label: string, url: string, aktif: bool, tersedia: bool}>
     */
    public static function untuk(?User $user): array
    {
        if ($user !== null) {
            $menu = self::MENU[$user->role] ?? [];
        } elseif (! self::autentikasiTersedia()) {
            $menu = array_merge(...array_values(self::MENU));
        } else {
            $menu = [];
        }

        $hasil = [];

        foreach ($menu as $item) {
            if (isset($hasil[$item['route']])) {
                continue;
            }

            $tersedia = Route::has($item['route']);

            $hasil[$item['route']] = [
                'label' => $item['label'],
                'url' => $tersedia ? route($item['route']) : route(self::ROUTE_SEGERA, $item['route']),
                'aktif' => $tersedia
                    ? request()->routeIs($item['aktif'])
                    : request()->routeIs(self::ROUTE_SEGERA) && request()->route('fitur') === $item['route'],
                'tersedia' => $tersedia,
            ];
        }

        return array_values($hasil);
    }

    /**
     * Cari menu berdasarkan nama route-nya, untuk halaman "fitur sedang dikembangkan".
     *
     * @return array{label: string, route: string, aktif: string, pbi: string, pic: string}|null
     */
    public static function cariMenu(string $route): ?array
    {
        foreach (self::MENU as $menu) {
            foreach ($menu as $item) {
                if ($item['route'] === $route) {
                    return $item;
                }
            }
        }

        return null;
    }

    public static function labelRole(?User $user): ?string
    {
        return $user === null ? null : (self::LABEL_ROLE[$user->role] ?? null);
    }

    /**
     * Fitur login sudah dipasang jika route login terdaftar.
     */
    public static function autentikasiTersedia(): bool
    {
        return Route::has('login');
    }
}
