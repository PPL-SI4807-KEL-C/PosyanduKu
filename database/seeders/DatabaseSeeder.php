<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seeder bersama untuk masa persiapan.
     * Semua data adalah data contoh (dummy), bukan data warga.
     */
    public function run(): void
    {
        $this->call([

            MasterDataSeeder::class,   // posyandu, akun, kader, orang tua, balita
            JenisVaksinSeeder::class,  // master vaksin untuk PBI-10
            ImunisasiSeeder::class,    // catatan imunisasi contoh untuk PBI-11
            ArtikelSeeder::class,      // artikel edukasi untuk PBI-19
            LaporanSkdnSeeder::class,      // data contoh laporan SKDN (PBI-16)
            KunjunganRumahSeeder::class,   // data contoh kunjungan rumah (PBI-17)

            MasterDataSeeder::class,       // posyandu, akun, kader, orang tua, balita
            JenisVaksinSeeder::class,      // master vaksin untuk PBI-10/11
            ImunisasiSeeder::class,        // catatan imunisasi contoh untuk PBI-11
            ArtikelSeeder::class,          // artikel edukasi untuk PBI-19
            LaporanSkdnSeeder::class,      // data contoh laporan SKDN (PBI-16)
            KunjunganRumahSeeder::class,   // data contoh kunjungan rumah (PBI-17)
        ]);
    }
}
