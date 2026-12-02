<?php

namespace App\Support;

use App\Models\InventarisAlat;
use App\Models\Posyandu;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Ringkasan untuk dashboard admin dan kader (FR-10, PSKC-35).
 *
 * Hanya membaca data tabel PBI lain (balita, pemeriksaan, jadwal_posyandu) lewat
 * query builder, tanpa bergantung pada model milik anggota lain. Inventaris alat
 * (PBI-03) adalah milik sendiri sehingga memakai modelnya langsung.
 */
class RingkasanDashboard
{
    /**
     * Ambil ringkasan untuk semua posyandu (admin) atau satu posyandu (kader).
     *
     * @return array{
     *     jumlah_balita: int,
     *     jumlah_posyandu_aktif: int,
     *     jumlah_balita_diperiksa: int,
     *     jumlah_berisiko_stunting: int,
     *     status_gizi: list<array{status: string, jumlah: int, persen: float}>,
     *     jadwal_terdekat: list<object>,
     *     jumlah_alat: int,
     *     jumlah_alat_perlu_perhatian: int
     * }
     */
    public function untuk(?int $posyanduId = null): array
    {
        $pemeriksaanTerbaru = $this->pemeriksaanTerbaru($posyanduId);
        $jumlahDiperiksa = $pemeriksaanTerbaru->count();

        return [
            'jumlah_balita' => $this->jumlahBalitaAktif($posyanduId),
            'jumlah_posyandu_aktif' => Posyandu::query()
                ->where('status', Posyandu::STATUS_AKTIF)
                ->when($posyanduId, fn ($query) => $query->whereKey($posyanduId))
                ->count(),
            'jumlah_balita_diperiksa' => $jumlahDiperiksa,
            'jumlah_berisiko_stunting' => $pemeriksaanTerbaru->where('berisiko_stunting', true)->count(),
            'status_gizi' => $pemeriksaanTerbaru
                ->groupBy(fn (object $baris) => $baris->status_gizi ?: 'Belum dihitung')
                ->map(fn ($kelompok, string $status) => [
                    'status' => $status,
                    'jumlah' => $kelompok->count(),
                    'persen' => round($kelompok->count() / $jumlahDiperiksa * 100, 1),
                ])
                ->sortByDesc('jumlah')
                ->values()
                ->all(),
            'jadwal_terdekat' => $this->jadwalTerdekat($posyanduId),
            'jumlah_alat' => InventarisAlat::query()
                ->when($posyanduId, fn ($query) => $query->where('posyandu_id', $posyanduId))
                ->count(),
            'jumlah_alat_perlu_perhatian' => InventarisAlat::query()
                ->when($posyanduId, fn ($query) => $query->where('posyandu_id', $posyanduId))
                ->perluPerhatian()
                ->count(),
        ];
    }

    private function jumlahBalitaAktif(?int $posyanduId): int
    {
        return DB::table('balita')
            ->whereNull('deleted_at')
            ->where('status', 'aktif')
            ->when($posyanduId, fn ($query) => $query->where('posyandu_id', $posyanduId))
            ->count();
    }

    /**
     * Pemeriksaan terakhir setiap balita aktif, sebagai dasar persentase status gizi.
     *
     * @return Collection<int, object>
     */
    private function pemeriksaanTerbaru(?int $posyanduId): Collection
    {
        return DB::table('pemeriksaan as p')
            ->join('balita as b', 'b.id', '=', 'p.balita_id')
            ->whereNull('p.deleted_at')
            ->whereNull('b.deleted_at')
            ->where('b.status', 'aktif')
            ->when($posyanduId, fn ($query) => $query->where('b.posyandu_id', $posyanduId))
            ->whereRaw('p.id = (select p2.id from pemeriksaan p2 where p2.balita_id = p.balita_id and p2.deleted_at is null order by p2.tanggal desc, p2.id desc limit 1)')
            ->get(['p.status_gizi', 'p.berisiko_stunting'])
            ->map(function (object $baris) {
                $baris->berisiko_stunting = (bool) $baris->berisiko_stunting;

                return $baris;
            });
    }

    /**
     * Lima jadwal kegiatan terdekat yang belum lewat dan tidak dibatalkan.
     *
     * @return list<object>
     */
    private function jadwalTerdekat(?int $posyanduId): array
    {
        return DB::table('jadwal_posyandu as j')
            ->join('posyandu as p', 'p.id', '=', 'j.posyandu_id')
            ->where('j.status', 'dijadwalkan')
            ->whereDate('j.tanggal', '>=', Carbon::today())
            ->when($posyanduId, fn ($query) => $query->where('j.posyandu_id', $posyanduId))
            ->orderBy('j.tanggal')
            ->orderBy('j.jam')
            ->limit(5)
            ->get(['j.tanggal', 'j.jam', 'j.lokasi', 'j.kegiatan', 'p.nama as posyandu'])
            ->all();
    }
}
