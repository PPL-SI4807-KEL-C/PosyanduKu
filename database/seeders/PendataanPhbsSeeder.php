<?php

namespace Database\Seeders;

use App\Models\PendataanPhbs;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PendataanPhbsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kader = DB::table('kader')->join('posyandu', 'posyandu.id', '=', 'kader.posyandu_id')->first();
        if ($kader === null) {
            return;
        }

        $keluarga = DB::table('orang_tua')
            ->where('posyandu_id', $kader->posyandu_id)
            ->first();
        if ($keluarga === null) {
            return;
        }

        if (PendataanPhbs::where('orang_tua_id', $keluarga->id)->where('bulan', 11)->where('tahun', 2026)->exists()) {
            return;
        }

        PendataanPhbs::create([
            'orang_tua_id' => $keluarga->id,
            'kader_id' => $kader->id,
            'bulan' => 11,
            'tahun' => 2026,
            'persalinan_nakes' => true,
            'asi_eksklusif' => true,
            'timbang_balita' => true,
            'air_bersih' => true,
            'cuci_tangan' => true,
            'jamban_sehat' => false,
            'berantas_jentik' => false,
            'makan_sayur_buah' => true,
            'aktivitas_fisik' => false,
            'tidak_merokok' => false,
            'jumlah_terpenuhi' => 6,
        ]);
    }
}
