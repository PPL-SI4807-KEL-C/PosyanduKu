<?php

namespace Database\Seeders;

use App\Models\Balita;
use App\Models\Kader;
use App\Models\Pemeriksaan;
use Illuminate\Database\Seeder;

/**
 * Seeder data contoh pemeriksaan bulanan (PBI-08).
 */
class PemeriksaanSeeder extends Seeder
{
    public function run(): void
    {
        $kader = Kader::first();
        if (! $kader) {
            return;
        }

        $balitaList = Balita::all();

        foreach ($balitaList as $balita) {
            // Buat 3 bulan riwayat pemeriksaan
            for ($i = 2; $i >= 0; $i--) {
                $tanggal = today()->subMonths($i)->startOfMonth()->addDays(10);
                $umurBulan = Pemeriksaan::hitungUmurBulan(
                    new \DateTime($balita->tgl_lahir),
                    new \DateTime($tanggal->toDateString())
                );

                // Perkiraan berat dan tinggi sesuai usia
                $berat = 3.5 + ($umurBulan * 0.4) + (rand(-3, 3) * 0.1);
                $tinggi = 50.0 + ($umurBulan * 1.5) + (rand(-5, 5) * 0.1);

                $statusGizi = Pemeriksaan::hitungStatusGizi(
                    $balita->jenis_kelamin,
                    $umurBulan,
                    $berat,
                    $tinggi
                );

                Pemeriksaan::create([
                    'balita_id' => $balita->id,
                    'kader_id' => $kader->id,
                    'tanggal' => $tanggal->toDateString(),
                    'umur_bulan' => $umurBulan,
                    'berat' => $berat,
                    'tinggi' => $tinggi,
                    'lingkar_kepala' => 35.0 + ($umurBulan * 0.5),
                    ...$statusGizi,
                ]);
            }
        }
    }
}
