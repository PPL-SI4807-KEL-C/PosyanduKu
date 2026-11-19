<?php

namespace Database\Seeders;

use App\Models\Balita;
use App\Models\Kader;
use App\Models\KunjunganRumah;
use Illuminate\Database\Seeder;

class KunjunganRumahSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $kaderMelati = Kader::whereHas('user', function ($q) {
            $q->where('email', 'kader1@posyanduku.test');
        })->first();

        $kaderMawar = Kader::whereHas('user', function ($q) {
            $q->where('email', 'kader2@posyanduku.test');
        })->first();

        $balitaAqila = Balita::where('nama', 'Aqila Putri')->first();
        $balitaBima = Balita::where('nama', 'Bima Saputra')->first();
        $balitaDafa = Balita::where('nama', 'Dafa Pratama')->first();

        $data = [];

        if ($kaderMelati && $balitaAqila) {
            $data[] = [
                'balita_id'  => $balitaAqila->id,
                'kader_id'   => $kaderMelati->id,
                'tanggal'    => $now->copy()->subDays(10)->toDateString(),
                'tujuan'     => 'tidak_hadir',
                'hasil'      => 'Kunjungan dilakukan karena balita tidak hadir penimbangan 2 bulan berturut-turut. Orang tua menjelaskan balita sempat demam. Diberikan edukasi mengenai pentingnya pemantauan tumbuh kembang bulanan dan orang tua berkomitmen hadir pada jadwal posyandu berikutnya.',
                'created_at' => $now->copy()->subDays(10),
                'updated_at' => $now->copy()->subDays(10),
            ];
        }

        if ($kaderMelati && $balitaBima) {
            $data[] = [
                'balita_id'  => $balitaBima->id,
                'kader_id'   => $kaderMelati->id,
                'tanggal'    => $now->copy()->subDays(4)->toDateString(),
                'tujuan'     => 'edukasi',
                'hasil'      => 'Edukasi pemberian MPASI bergizi seimbang dan higienitas sanitasi lingkungan rumah. Ibu balita menyambut baik dan memahami porsi makan yang dianjurkan.',
                'created_at' => $now->copy()->subDays(4),
                'updated_at' => $now->copy()->subDays(4),
            ];
        }

        if ($kaderMawar && $balitaDafa) {
            $data[] = [
                'balita_id'  => $balitaDafa->id,
                'kader_id'   => $kaderMawar->id,
                'tanggal'    => $now->copy()->subDays(2)->toDateString(),
                'tujuan'     => 'tidak_hadir',
                'hasil'      => 'Balita tidak hadir pada hari buka posyandu karena orang tua ada keperluan keluarga di luar kota. Kondisi balita sehat dan telah dijadwalkan penimbangan susulan.',
                'created_at' => $now->copy()->subDays(2),
                'updated_at' => $now->copy()->subDays(2),
            ];
        }

        foreach ($data as $item) {
            KunjunganRumah::firstOrCreate(
                [
                    'balita_id' => $item['balita_id'],
                    'tanggal'   => $item['tanggal'],
                    'tujuan'    => $item['tujuan'],
                ],
                $item
            );
        }
    }
}

