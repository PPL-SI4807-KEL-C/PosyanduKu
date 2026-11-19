<?php

namespace Database\Seeders;

use App\Models\Kader;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaporanSkdnSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $melati = Posyandu::where('nama', 'like', '%Melati%')->first();
        $mawar = Posyandu::where('nama', 'like', '%Mawar%')->first();
        $admin = User::where('role', 'admin')->first();

        $kaderMelati = $melati ? Kader::where('posyandu_id', $melati->id)->first() : null;
        $kaderMawar = $mawar ? Kader::where('posyandu_id', $mawar->id)->first() : null;

        if (! $melati || ! $kaderMelati) {
            return;
        }

        $laporan = [
            [
                'posyandu_id'        => $melati->id,
                'kader_id'           => $kaderMelati->id,
                'bulan'              => 8,
                'tahun'              => 2026,
                's'                  => 45,
                'k'                  => 42,
                'd'                  => 40,
                'n'                  => 32,
                'status'             => 'diverifikasi',
                'catatan_admin'      => 'Laporan lengkap dan sesuai target.',
                'diverifikasi_oleh'  => $admin?->id,
                'created_at'         => $now->copy()->subMonths(2),
                'updated_at'         => $now->copy()->subMonths(2),
            ],
            [
                'posyandu_id'        => $melati->id,
                'kader_id'           => $kaderMelati->id,
                'bulan'              => 9,
                'tahun'              => 2026,
                's'                  => 48,
                'k'                  => 45,
                'd'                  => 42,
                'n'                  => 35,
                'status'             => 'dikirim',
                'catatan_admin'      => null,
                'diverifikasi_oleh'  => null,
                'created_at'         => $now->copy()->subMonths(1),
                'updated_at'         => $now->copy()->subMonths(1),
            ],
            [
                'posyandu_id'        => $melati->id,
                'kader_id'           => $kaderMelati->id,
                'bulan'              => 10,
                'tahun'              => 2026,
                's'                  => 50,
                'k'                  => 46,
                'd'                  => 43,
                'n'                  => 30,
                'status'             => 'draft',
                'catatan_admin'      => null,
                'diverifikasi_oleh'  => null,
                'created_at'         => $now,
                'updated_at'         => $now,
            ],
        ];

        if ($mawar && $kaderMawar) {
            $laporan[] = [
                'posyandu_id'        => $mawar->id,
                'kader_id'           => $kaderMawar->id,
                'bulan'              => 9,
                'tahun'              => 2026,
                's'                  => 38,
                'k'                  => 35,
                'd'                  => 32,
                'n'                  => 25,
                'status'             => 'dikembalikan',
                'catatan_admin'      => 'Mohon dicek kembali data kehadiran penimbangan balita.',
                'diverifikasi_oleh'  => $admin?->id,
                'created_at'         => $now->copy()->subWeeks(2),
                'updated_at'         => $now->copy()->subDays(5),
            ];
        }

        foreach ($laporan as $data) {
            DB::table('laporan_skdn')->updateOrInsert(
                [
                    'posyandu_id' => $data['posyandu_id'],
                    'bulan'       => $data['bulan'],
                    'tahun'       => $data['tahun'],
                ],
                $data
            );
        }
    }
}

