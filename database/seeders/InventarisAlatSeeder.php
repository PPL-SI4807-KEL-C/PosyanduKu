<?php

namespace Database\Seeders;

use App\Models\InventarisAlat;
use App\Models\Posyandu;
use Illuminate\Database\Seeder;

/**
 * Data contoh inventaris alat untuk PBI-03 (PSKC-3). Data dummy, bukan data posyandu asli.
 *
 * Tiap posyandu mendapat alat dalam kondisi baik, satu alat rusak, dan satu alat
 * yang kalibrasinya lebih dari setahun agar penanda "perlu perhatian" terlihat.
 */
class InventarisAlatSeeder extends Seeder
{
    public function run(): void
    {
        $alatContoh = [
            ['Dacin 25 kg', 'Timbangan dacin', 2, InventarisAlat::KONDISI_BAIK, 3],
            ['Timbangan bayi digital', 'Timbangan bayi', 1, InventarisAlat::KONDISI_RUSAK, 5],
            ['Microtoise 2 m', 'Microtoise', 1, InventarisAlat::KONDISI_BAIK, 14],
            ['Infantometer kayu', 'Alat ukur panjang badan', 1, InventarisAlat::KONDISI_BAIK, 2],
            ['Pita LILA', 'Pita LILA', 10, InventarisAlat::KONDISI_BAIK, null],
        ];

        foreach (Posyandu::query()->orderBy('id')->get() as $posyandu) {
            foreach ($alatContoh as [$nama, $jenis, $jumlah, $kondisi, $bulanSejakKalibrasi]) {
                InventarisAlat::create([
                    'posyandu_id' => $posyandu->id,
                    'nama' => $nama,
                    'jenis' => $jenis,
                    'jumlah' => $jumlah,
                    'kondisi' => $kondisi,
                    'tanggal_kalibrasi' => $bulanSejakKalibrasi === null
                        ? null
                        : now()->subMonths($bulanSejakKalibrasi)->toDateString(),
                ]);
            }
        }
    }
}
