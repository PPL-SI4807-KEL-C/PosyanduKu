<?php

namespace App\Support;

use App\Models\InventarisAlat;
use App\Models\Posyandu;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Ringkasan untuk dashboard admin, kader, dan orang tua (FR-10, PSKC-35).
 *
 * Hanya membaca data tabel PBI lain (balita, pemeriksaan, jadwal_posyandu, rsvp, rujukan,
 * imunisasi, jenis_vaksin, konsultasi) lewat query builder, tanpa bergantung pada model
 * milik anggota lain. Inventaris alat (PBI-03) adalah milik sendiri sehingga memakai modelnya.
 */
class RingkasanDashboard
{
    /** Urutan tampil kategori status gizi di dashboard. */
    public const KATEGORI_GIZI = ['Gizi baik', 'Gizi kurang', 'Gizi buruk', 'Risiko gizi lebih', 'Gizi lebih', 'Belum dihitung'];

    /**
     * Ambil ringkasan untuk semua posyandu (admin) atau satu posyandu (kader).
     *
     * @return array{
     *     jumlah_balita: int,
     *     balita_baru_bulan_ini: int,
     *     jumlah_posyandu_aktif: int,
     *     jumlah_balita_diperiksa: int,
     *     jumlah_diperiksa_bulan_ini: int,
     *     jumlah_belum_diperiksa_bulan_ini: int,
     *     jumlah_berisiko_stunting: int,
     *     jumlah_gizi_kurang_buruk: int,
     *     status_gizi: list<array{status: string, jumlah: int, persen: float}>,
     *     jadwal_terdekat: list<object>,
     *     jumlah_jadwal_minggu_ini: int,
     *     jumlah_rujukan_aktif: int,
     *     tren_pemeriksaan: list<array{bulan: string, jumlah: int}>,
     *     jumlah_alat: int,
     *     jumlah_alat_perlu_perhatian: int
     * }
     */
    public function untuk(?int $posyanduId = null): array
    {
        $pemeriksaanTerbaru = $this->pemeriksaanTerbaru($posyanduId);
        $jumlahBalita = $this->jumlahBalitaAktif($posyanduId);
        $diperiksaBulanIni = $this->jumlahDiperiksaBulanIni($posyanduId);

        return [
            'jumlah_balita' => $jumlahBalita,
            'balita_baru_bulan_ini' => $this->jumlahBalitaAktif($posyanduId, Carbon::now()->startOfMonth()),
            'jumlah_posyandu_aktif' => Posyandu::query()
                ->where('status', Posyandu::STATUS_AKTIF)
                ->when($posyanduId, fn ($query) => $query->whereKey($posyanduId))
                ->count(),
            'jumlah_balita_diperiksa' => $pemeriksaanTerbaru->count(),
            'jumlah_diperiksa_bulan_ini' => $diperiksaBulanIni,
            'jumlah_belum_diperiksa_bulan_ini' => max(0, $jumlahBalita - $diperiksaBulanIni),
            'jumlah_berisiko_stunting' => $pemeriksaanTerbaru->where('berisiko_stunting', true)->count(),
            'jumlah_gizi_kurang_buruk' => $pemeriksaanTerbaru
                ->whereIn('kategori', ['Gizi kurang', 'Gizi buruk'])
                ->count(),
            'status_gizi' => $this->persentaseStatusGizi($pemeriksaanTerbaru),
            'jadwal_terdekat' => $this->jadwalTerdekat($posyanduId),
            'jumlah_jadwal_minggu_ini' => $this->queryJadwalMendatang($posyanduId)
                ->whereDate('j.tanggal', '<=', Carbon::today()->addDays(6))
                ->count(),
            'jumlah_rujukan_aktif' => DB::table('rujukan as r')
                ->join('balita as b', 'b.id', '=', 'r.balita_id')
                ->where('r.status', 'menunggu')
                ->when($posyanduId, fn ($query) => $query->where('b.posyandu_id', $posyanduId))
                ->count(),
            'tren_pemeriksaan' => $this->trenPemeriksaan($posyanduId),
            'jumlah_alat' => InventarisAlat::query()
                ->when($posyanduId, fn ($query) => $query->where('posyandu_id', $posyanduId))
                ->count(),
            'jumlah_alat_perlu_perhatian' => InventarisAlat::query()
                ->when($posyanduId, fn ($query) => $query->where('posyandu_id', $posyanduId))
                ->perluPerhatian()
                ->count(),
        ];
    }

    /**
     * Ringkasan tumbuh kembang anak milik satu orang tua.
     *
     * @return array{
     *     anak: list<object>,
     *     pemeriksaan_terakhir: object|null,
     *     imunisasi_berikut: object|null,
     *     jumlah_konsultasi_menunggu: int,
     *     jadwal_terdekat: list<object>
     * }
     */
    public function untukOrangTua(int $orangTuaId, ?int $posyanduId): array
    {
        $anak = DB::table('balita')
            ->whereNull('deleted_at')
            ->where('status', 'aktif')
            ->where('orang_tua_id', $orangTuaId)
            ->orderBy('tgl_lahir')
            ->get(['id', 'nama', 'tgl_lahir', 'jenis_kelamin']);

        $pemeriksaanTerbaru = $this->pemeriksaanTerbaru(null, $anak->pluck('id')->all())->keyBy('balita_id');

        $anak = $anak->map(function (object $balita) use ($pemeriksaanTerbaru) {
            $balita->pemeriksaan = $pemeriksaanTerbaru->get($balita->id);

            return $balita;
        });

        return [
            'anak' => $anak->values()->all(),
            'pemeriksaan_terakhir' => $pemeriksaanTerbaru
                ->sortByDesc('tanggal')
                ->map(function (object $baris) use ($anak) {
                    $baris->nama = $anak->firstWhere('id', $baris->balita_id)?->nama;

                    return $baris;
                })
                ->first(),
            'imunisasi_berikut' => $this->imunisasiBerikut($anak),
            'jumlah_konsultasi_menunggu' => DB::table('konsultasi')
                ->where('orang_tua_id', $orangTuaId)
                ->where('status', 'menunggu')
                ->count(),
            'jadwal_terdekat' => $posyanduId ? $this->jadwalTerdekat($posyanduId) : [],
        ];
    }

    /**
     * Nama sapaan untuk judul dashboard: kata pertama nama, kecuali jika kata itu gelar
     * seperti "Ibu" atau "Bidan", maka gelar dan nama sesudahnya dipakai ("Ibu Siti").
     */
    public static function sapaan(string $nama): string
    {
        $kata = preg_split('/\s+/', trim($nama)) ?: [];
        $gelar = ['ibu', 'bu', 'bapak', 'pak', 'bidan', 'kader'];

        if (count($kata) > 1 && in_array(mb_strtolower($kata[0]), $gelar, true)) {
            return $kata[0].' '.$kata[1];
        }

        return $kata[0] ?? '';
    }

    /**
     * Kelompokkan teks status gizi hasil pemeriksaan ke satu kategori.
     *
     * Teks status gizi memuat beberapa indeks, misalnya "BB/U: Gizi baik; TB/U: Normal; BB/TB: Gizi baik".
     * Kategori diambil dari BB/TB lebih dulu, lalu BB/U, lalu teks utuh.
     */
    public static function kategoriGizi(?string $statusGizi): string
    {
        if (blank($statusGizi)) {
            return 'Belum dihitung';
        }

        $bagian = collect(explode(';', $statusGizi))->map(fn (string $teks) => trim($teks));
        $sumber = $bagian->first(fn (string $teks) => str_starts_with($teks, 'BB/TB'))
            ?? $bagian->first(fn (string $teks) => str_starts_with($teks, 'BB/U'))
            ?? $statusGizi;

        if (stripos($sumber, 'Risiko gizi lebih') !== false) {
            return 'Risiko gizi lebih';
        }

        if (preg_match('/Gizi (baik|kurang|buruk|lebih)/i', $sumber, $cocok) === 1) {
            return 'Gizi '.strtolower($cocok[1]);
        }

        return 'Belum dihitung';
    }

    private function jumlahBalitaAktif(?int $posyanduId, ?Carbon $sejak = null): int
    {
        return DB::table('balita')
            ->whereNull('deleted_at')
            ->where('status', 'aktif')
            ->when($posyanduId, fn ($query) => $query->where('posyandu_id', $posyanduId))
            ->when($sejak, fn ($query) => $query->where('created_at', '>=', $sejak))
            ->count();
    }

    /**
     * Jumlah balita aktif yang sudah diperiksa sedikitnya sekali pada bulan berjalan.
     */
    private function jumlahDiperiksaBulanIni(?int $posyanduId): int
    {
        return DB::table('pemeriksaan as p')
            ->join('balita as b', 'b.id', '=', 'p.balita_id')
            ->whereNull('p.deleted_at')
            ->whereNull('b.deleted_at')
            ->where('b.status', 'aktif')
            ->whereBetween('p.tanggal', [Carbon::now()->startOfMonth()->toDateString(), Carbon::now()->endOfMonth()->toDateString()])
            ->when($posyanduId, fn ($query) => $query->where('b.posyandu_id', $posyanduId))
            ->distinct()
            ->count('p.balita_id');
    }

    /**
     * Pemeriksaan terakhir setiap balita aktif, sebagai dasar persentase status gizi.
     *
     * @param  list<int>|null  $balitaIds
     * @return Collection<int, object>
     */
    private function pemeriksaanTerbaru(?int $posyanduId, ?array $balitaIds = null): Collection
    {
        if ($balitaIds === []) {
            return collect();
        }

        return DB::table('pemeriksaan as p')
            ->join('balita as b', 'b.id', '=', 'p.balita_id')
            ->whereNull('p.deleted_at')
            ->whereNull('b.deleted_at')
            ->where('b.status', 'aktif')
            ->when($posyanduId, fn ($query) => $query->where('b.posyandu_id', $posyanduId))
            ->when($balitaIds !== null, fn ($query) => $query->whereIn('b.id', $balitaIds))
            ->whereRaw('p.id = (select p2.id from pemeriksaan p2 where p2.balita_id = p.balita_id and p2.deleted_at is null order by p2.tanggal desc, p2.id desc limit 1)')
            ->get(['p.balita_id', 'p.tanggal', 'p.status_gizi', 'p.berisiko_stunting'])
            ->map(function (object $baris) {
                $baris->berisiko_stunting = (bool) $baris->berisiko_stunting;
                $baris->kategori = self::kategoriGizi($baris->status_gizi);

                return $baris;
            });
    }

    /**
     * @param  Collection<int, object>  $pemeriksaanTerbaru
     * @return list<array{status: string, jumlah: int, persen: float}>
     */
    private function persentaseStatusGizi(Collection $pemeriksaanTerbaru): array
    {
        $total = $pemeriksaanTerbaru->count();

        return $pemeriksaanTerbaru
            ->groupBy('kategori')
            ->map(fn (Collection $kelompok, string $kategori) => [
                'status' => $kategori,
                'jumlah' => $kelompok->count(),
                'persen' => round($kelompok->count() / $total * 100, 1),
            ])
            ->sortBy(fn (array $baris) => array_search($baris['status'], self::KATEGORI_GIZI, true))
            ->values()
            ->all();
    }

    /**
     * Jumlah pemeriksaan per bulan selama enam bulan terakhir (termasuk bulan berjalan).
     *
     * @return list<array{bulan: string, jumlah: int}>
     */
    private function trenPemeriksaan(?int $posyanduId): array
    {
        $awal = Carbon::now()->startOfMonth()->subMonths(5);

        $perBulan = DB::table('pemeriksaan as p')
            ->join('balita as b', 'b.id', '=', 'p.balita_id')
            ->whereNull('p.deleted_at')
            ->whereNull('b.deleted_at')
            ->where('p.tanggal', '>=', $awal->toDateString())
            ->when($posyanduId, fn ($query) => $query->where('b.posyandu_id', $posyanduId))
            ->pluck('p.tanggal')
            ->countBy(fn ($tanggal) => Carbon::parse($tanggal)->format('Y-m'));

        return collect(range(0, 5))
            ->map(function (int $geser) use ($awal, $perBulan) {
                $bulan = $awal->copy()->addMonths($geser);

                return [
                    'bulan' => $bulan->translatedFormat('M Y'),
                    'jumlah' => (int) ($perBulan[$bulan->format('Y-m')] ?? 0),
                ];
            })
            ->all();
    }

    /**
     * Imunisasi berikutnya untuk anak-anak orang tua: jadwal yang terlambat lebih dulu,
     * lalu jadwal terdekat yang akan datang. Null jika semua vaksin aktif sudah diberikan.
     *
     * @param  Collection<int, object>  $anak
     */
    private function imunisasiBerikut(Collection $anak): ?object
    {
        if ($anak->isEmpty()) {
            return null;
        }

        $vaksinAktif = DB::table('jenis_vaksin')->where('aktif', true)->get(['id', 'nama', 'dosis_ke', 'usia_pemberian_bulan']);
        $sudahDiberikan = DB::table('imunisasi')
            ->whereIn('balita_id', $anak->pluck('id'))
            ->get(['balita_id', 'jenis_vaksin_id'])
            ->map(fn (object $baris) => $baris->balita_id.'-'.$baris->jenis_vaksin_id)
            ->flip();

        $hariIni = Carbon::today();

        $kandidat = $anak->flatMap(fn (object $balita) => $vaksinAktif
            ->reject(fn (object $vaksin) => $sudahDiberikan->has($balita->id.'-'.$vaksin->id))
            ->map(function (object $vaksin) use ($balita, $hariIni) {
                $tanggal = Carbon::parse($balita->tgl_lahir)->addMonths($vaksin->usia_pemberian_bulan);

                return (object) [
                    'nama_balita' => $balita->nama,
                    'vaksin' => $vaksin->nama.($vaksin->dosis_ke > 1 ? ' (dosis '.$vaksin->dosis_ke.')' : ''),
                    'tanggal' => $tanggal,
                    'terlambat' => $tanggal->lt($hariIni),
                ];
            }));

        return $kandidat->where('terlambat', true)->sortBy('tanggal')->first()
            ?? $kandidat->sortBy('tanggal')->first();
    }

    private function queryJadwalMendatang(?int $posyanduId): Builder
    {
        return DB::table('jadwal_posyandu as j')
            ->where('j.status', 'dijadwalkan')
            ->whereDate('j.tanggal', '>=', Carbon::today())
            ->when($posyanduId, fn ($query) => $query->where('j.posyandu_id', $posyanduId));
    }

    /**
     * Lima jadwal kegiatan terdekat yang belum lewat dan tidak dibatalkan,
     * beserta jumlah balita yang sudah mengonfirmasi hadir (RSVP).
     *
     * @return list<object>
     */
    private function jadwalTerdekat(?int $posyanduId): array
    {
        return $this->queryJadwalMendatang($posyanduId)
            ->join('posyandu as p', 'p.id', '=', 'j.posyandu_id')
            ->orderBy('j.tanggal')
            ->orderBy('j.jam')
            ->limit(5)
            ->select(['j.tanggal', 'j.jam', 'j.lokasi', 'j.kegiatan', 'p.nama as posyandu'])
            ->selectSub(
                DB::table('rsvp')->whereColumn('rsvp.jadwal_id', 'j.id')->where('rsvp.status', 'hadir')->selectRaw('count(*)'),
                'jumlah_hadir'
            )
            ->get()
            ->all();
    }
}
