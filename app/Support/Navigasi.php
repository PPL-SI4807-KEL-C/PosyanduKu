<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Route;

/**
 * Menu navigasi per role untuk layout bersama (PSKC-32).
 *
 * Setiap PIC menambahkan menu fiturnya di MENU sesuai role pemakainya. Menu hanya
 * tampil jika route-nya sudah terdaftar, jadi menu fitur yang belum selesai tidak
 * menghasilkan tautan rusak.
 */
class Navigasi
{
    public const ROLE_ADMIN = 'admin';

    public const ROLE_KADER = 'kader';

    public const ROLE_ORANG_TUA = 'orang_tua';

    /**
     * Daftar menu per role.
     *
     * @var array<string, list<array{label: string, route: string, aktif: string}>>
     */
    public const MENU = [
        self::ROLE_ADMIN => [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'aktif' => 'dashboard'],
            ['label' => 'Posyandu', 'route' => 'admin.posyandu.index', 'aktif' => 'admin.posyandu.*'],
        ],
        self::ROLE_KADER => [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'aktif' => 'dashboard'],
            ['label' => 'Skrining KPSP', 'route' => 'kader.skrining-kpsp.index', 'aktif' => 'kader.skrining-kpsp.*'],
            ['label' => 'Kelola Artikel', 'route' => 'kader.artikel.index', 'aktif' => 'kader.artikel.*'],
        ],
        self::ROLE_ORANG_TUA => [
            ['label' => 'Artikel', 'route' => 'kader.artikel.publik', 'aktif' => 'kader.artikel.publik'],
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
     * @return list<array{label: string, url: string, aktif: string}>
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
            if (! Route::has($item['route']) || isset($hasil[$item['route']])) {
                continue;
            }

            $hasil[$item['route']] = [
                'label' => $item['label'],
                'url' => route($item['route']),
                'aktif' => $item['aktif'],
            ];
        }

        return array_values($hasil);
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
