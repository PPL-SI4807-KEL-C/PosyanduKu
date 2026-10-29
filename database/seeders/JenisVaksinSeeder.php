<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Master jenis vaksin (PBI-10), satu baris per dosis.
 * Berisi imunisasi rutin dasar dan lanjutan baduta. Cocokkan kembali dengan
 * jadwal imunisasi Kemenkes terbaru (mis. PCV, rotavirus, IPV dosis 2) sebelum dipakai.
 */
class JenisVaksinSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $vaksin = [
            // [nama, dosis ke-, usia pemberian (bulan)]
            ['Hepatitis B (HB0)', 1, 0],
            ['BCG', 1, 1],
            ['Polio tetes (OPV)', 1, 1],
            ['DPT-HB-Hib', 1, 2],
            ['Polio tetes (OPV)', 2, 2],
            ['DPT-HB-Hib', 2, 3],
            ['Polio tetes (OPV)', 3, 3],
            ['DPT-HB-Hib', 3, 4],
            ['Polio tetes (OPV)', 4, 4],
            ['Polio suntik (IPV)', 1, 4],
            ['Campak-Rubela (MR)', 1, 9],
            ['DPT-HB-Hib lanjutan', 1, 18],
            ['Campak-Rubela (MR) lanjutan', 1, 18],
        ];

        DB::table('jenis_vaksin')->insert(array_map(fn ($v) => [
            'nama' => $v[0], 'dosis_ke' => $v[1], 'usia_pemberian_bulan' => $v[2],
            'aktif' => true, 'created_at' => $now, 'updated_at' => $now,
        ], $vaksin));
    }
}
