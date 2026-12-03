<?php

namespace Database\Seeders;

use App\Models\Balita;
use App\Models\Konsultasi;
use App\Models\OrangTua;
use Illuminate\Database\Seeder;

class KonsultasiSeeder extends Seeder
{
    public function run(): void
    {
        $ibuSiti = OrangTua::whereHas('user', fn ($query) => $query->where('email', 'ortu1@posyanduku.test'))->first();
        $ibuRina = OrangTua::whereHas('user', fn ($query) => $query->where('email', 'ortu2@posyanduku.test'))->first();
        $aqila = Balita::where('nama', 'Aqila Putri')->first();
        $citra = Balita::where('nama', 'Citra Lestari')->first();

        if ($ibuSiti && $aqila) {
            Konsultasi::firstOrCreate(
                ['orang_tua_id' => $ibuSiti->id, 'balita_id' => $aqila->id, 'judul' => 'Nafsu makan anak menurun'],
                [
                    'pertanyaan' => 'Dua hari ini Aqila kurang makan dan lebih sering rewel. Apakah perlu dibawa untuk pemeriksaan?',
                    'status' => Konsultasi::STATUS_MENUNGGU,
                ]
            );
        }

        if ($ibuRina && $citra) {
            Konsultasi::firstOrCreate(
                ['orang_tua_id' => $ibuRina->id, 'balita_id' => $citra->id, 'judul' => 'Kapan imunisasi berikutnya'],
                [
                    'pertanyaan' => 'Mohon informasi jadwal imunisasi lanjutan untuk Citra pada bulan ini.',
                    'status' => Konsultasi::STATUS_MENUNGGU,
                ]
            );
        }
    }
}
