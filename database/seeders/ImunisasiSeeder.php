<?php

namespace Database\Seeders;

use App\Models\Balita;
use App\Models\JenisVaksin;
use App\Models\Kader;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeder data contoh catatan imunisasi (PBI-11).
 * Memberikan riwayat imunisasi dasar untuk balita dummy.
 */
class ImunisasiSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $daftarBalita = Balita::all();
        $daftarVaksin = JenisVaksin::where('aktif', true)->orderBy('usia_pemberian_bulan')->get();
        $kader = Kader::first();

        if ($daftarBalita->isEmpty() || $daftarVaksin->isEmpty() || !$kader) {
            return;
        }

        $records = [];

        foreach ($daftarBalita as $balita) {
            // Hitung umur balita dalam bulan
            $umurBulan = (int) $balita->tgl_lahir->diffInMonths($now);

            // Berikan vaksin yang usianya <= umur balita saat ini
            foreach ($daftarVaksin as $vaksin) {
                if ($vaksin->usia_pemberian_bulan <= $umurBulan) {
                    $tglImunisasi = $balita->tgl_lahir->copy()->addMonths($vaksin->usia_pemberian_bulan);

                    // Pastikan tanggal tidak melebihi hari ini
                    if ($tglImunisasi->isFuture()) {
                        $tglImunisasi = $now->copy();
                    }

                    $records[] = [
                        'balita_id'       => $balita->id,
                        'jenis_vaksin_id' => $vaksin->id,
                        'kader_id'        => $kader->id,
                        'tanggal'         => $tglImunisasi->toDateString(),
                        'created_at'      => $now,
                        'updated_at'      => $now,
                    ];
                }
            }
        }

        if (!empty($records)) {
            DB::table('imunisasi')->insertOrIgnore($records);
        }
    }
}
