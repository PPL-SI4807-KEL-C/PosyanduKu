<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Data master bersama agar setiap PBI dapat dikerjakan secara independen.
 * Login semua akun contoh: kata sandi "password".
 */
class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $password = Hash::make('password');

        // Posyandu (PBI-01)
        $melati = DB::table('posyandu')->insertGetId([
            'nama' => 'Posyandu Melati 01', 'alamat' => 'Balai Warga RW 01',
            'wilayah' => 'Kelurahan Sukamaju', 'status' => 'aktif',
            'created_at' => $now, 'updated_at' => $now,
        ]);
        $mawar = DB::table('posyandu')->insertGetId([
            'nama' => 'Posyandu Mawar 02', 'alamat' => 'Balai Warga RW 02',
            'wilayah' => 'Kelurahan Sukamaju', 'status' => 'aktif',
            'created_at' => $now, 'updated_at' => $now,
        ]);

        $akun = fn (string $nama, string $email, string $role) => DB::table('users')->insertGetId([
            'name' => $nama, 'email' => $email, 'password' => $password, 'role' => $role,
            'aktif' => true, 'email_verified_at' => $now, 'created_at' => $now, 'updated_at' => $now,
        ]);

        // Admin / bidan puskesmas
        $akun('Bidan Puskesmas', 'admin@posyanduku.test', 'admin');

        // Kader (PBI-02)
        $kader = [];
        foreach ([
            ['Kader Melati', 'kader1@posyanduku.test', $melati, '081200000001'],
            ['Kader Mawar', 'kader2@posyanduku.test', $mawar, '081200000002'],
        ] as [$nama, $email, $posyandu, $telepon]) {
            $userId = $akun($nama, $email, 'kader');
            $kader[$posyandu] = $userId;
            DB::table('kader')->insert([
                'user_id' => $userId, 'posyandu_id' => $posyandu, 'telepon' => $telepon,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // Orang tua terverifikasi (PBI-04)
        $orangTua = [];
        foreach ([
            ['Ibu Siti', 'ortu1@posyanduku.test', $melati, '081300000001'],
            ['Ibu Rina', 'ortu2@posyanduku.test', $melati, '081300000002'],
            ['Ibu Dewi', 'ortu3@posyanduku.test', $mawar, '081300000003'],
        ] as [$nama, $email, $posyandu, $telepon]) {
            $userId = $akun($nama, $email, 'orang_tua');
            $orangTua[$email] = DB::table('orang_tua')->insertGetId([
                'user_id' => $userId, 'posyandu_id' => $posyandu,
                'alamat' => 'Jl. Contoh No. ' . (count($orangTua) + 1), 'telepon' => $telepon,
                'status_verifikasi' => 'terverifikasi', 'diverifikasi_oleh' => $kader[$posyandu],
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // Balita (PBI-05) - tanggal lahir relatif terhadap hari ini agar umur tetap 0-59 bulan
        foreach ([
            ['Aqila Putri', 'P', 24, 'ortu1@posyanduku.test', $melati],
            ['Bima Saputra', 'L', 8, 'ortu1@posyanduku.test', $melati],
            ['Citra Lestari', 'P', 36, 'ortu2@posyanduku.test', $melati],
            ['Dafa Pratama', 'L', 14, 'ortu3@posyanduku.test', $mawar],
            ['Eka Ramadhani', 'P', 4, 'ortu3@posyanduku.test', $mawar],
        ] as [$nama, $jk, $umurBulan, $emailOrtu, $posyandu]) {
            DB::table('balita')->insert([
                'orang_tua_id' => $orangTua[$emailOrtu], 'posyandu_id' => $posyandu,
                'nama' => $nama, 'tgl_lahir' => $now->copy()->subMonths($umurBulan)->toDateString(),
                'jenis_kelamin' => $jk, 'status' => 'aktif',
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }
}
