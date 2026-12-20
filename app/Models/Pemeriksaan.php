<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Pemeriksaan bulanan balita (PBI-08, PSKC-8).
 *
 * Status gizi dihitung otomatis dari tabel standar antropometri (PBI-07).
 * TB/U di bawah −2 SD ditandai berisiko stunting.
 *
 * Catatan: hasil status gizi bukan diagnosis medis.
 *
 * Soft delete: data yang dihapus disembunyikan dan alasannya tersimpan di kolom `alasan_hapus`.
 */
#[Table(name: 'pemeriksaan')]
#[Fillable([
    'balita_id', 'kader_id', 'tanggal', 'umur_bulan',
    'berat', 'tinggi', 'lingkar_kepala',
    'z_bbu', 'z_tbu', 'z_bbtb', 'status_gizi', 'berisiko_stunting',
    'alasan_koreksi', 'alasan_hapus',
])]
class Pemeriksaan extends Model
{
    use SoftDeletes;

    protected $table = 'pemeriksaan';

    /** @var array<string, string> */
    protected $casts = [
        'tanggal' => 'date',
        'berat' => 'decimal:2',
        'tinggi' => 'decimal:2',
        'lingkar_kepala' => 'decimal:2',
        'z_bbu' => 'decimal:2',
        'z_tbu' => 'decimal:2',
        'z_bbtb' => 'decimal:2',
        'berisiko_stunting' => 'boolean',
    ];

    /**
     * Hitung umur dalam bulan dari tanggal lahir balita dan tanggal pemeriksaan.
     */
    public static function hitungUmurBulan(\DateTimeInterface $tglLahir, \DateTimeInterface $tglPeriksa): int
    {
        return (int) $tglLahir->diff($tglPeriksa)->format('%m')
            + (int) $tglLahir->diff($tglPeriksa)->format('%y') * 12;
    }

    /**
     * Hitung status gizi berdasarkan standar antropometri.
     *
     * @return array{z_bbu: float|null, z_tbu: float|null, z_bbtb: float|null, status_gizi: string, berisiko_stunting: bool}
     */
    public static function hitungStatusGizi(
        string $jenisKelamin,
        int $umurBulan,
        float $berat,
        float $tinggi,
    ): array {
        $zBbu = null;
        $zTbu = null;
        $zBbtb = null;

        // BB/U
        $acuanBbu = StandarAntropometri::cariAcuan('BB/U', $jenisKelamin, $umurBulan);
        if ($acuanBbu) {
            $zBbu = $acuanBbu->hitungZScore($berat);
        }

        // TB/U
        $acuanTbu = StandarAntropometri::cariAcuan('TB/U', $jenisKelamin, $umurBulan);
        if ($acuanTbu) {
            $zTbu = $acuanTbu->hitungZScore($tinggi);
        }

        // BB/TB
        $acuanBbtb = StandarAntropometri::cariAcuan('BB/TB', $jenisKelamin, tinggiCm: $tinggi);
        if ($acuanBbtb) {
            $zBbtb = $acuanBbtb->hitungZScore($berat);
        }

        $status = array_filter([
            self::statusBbu($zBbu),
            self::statusTbu($zTbu),
            self::statusBbtb($zBbtb),
        ]);

        $berisiko = $zTbu !== null && $zTbu < -2;

        return [
            'z_bbu' => $zBbu,
            'z_tbu' => $zTbu,
            'z_bbtb' => $zBbtb,
            'status_gizi' => implode('; ', $status) ?: 'Belum dapat dihitung',
            'berisiko_stunting' => $berisiko,
        ];
    }

    private static function statusBbu(?float $zScore): ?string
    {
        if ($zScore === null) {
            return null;
        }

        return match (true) {
            $zScore < -3 => 'BB/U: Gizi buruk',
            $zScore < -2 => 'BB/U: Gizi kurang',
            $zScore <= 1 => 'BB/U: Gizi baik',
            default => 'BB/U: Risiko gizi lebih',
        };
    }

    private static function statusTbu(?float $zScore): ?string
    {
        if ($zScore === null) {
            return null;
        }

        return match (true) {
            $zScore < -3 => 'TB/U: Sangat pendek',
            $zScore < -2 => 'TB/U: Pendek',
            $zScore <= 3 => 'TB/U: Normal',
            default => 'TB/U: Tinggi',
        };
    }

    private static function statusBbtb(?float $zScore): ?string
    {
        if ($zScore === null) {
            return null;
        }

        return match (true) {
            $zScore < -3 => 'BB/TB: Gizi buruk',
            $zScore < -2 => 'BB/TB: Gizi kurang',
            $zScore <= 1 => 'BB/TB: Gizi baik',
            $zScore <= 2 => 'BB/TB: Risiko gizi lebih',
            default => 'BB/TB: Gizi lebih',
        };
    }

    // -----------------------------------------------------------------------
    // Scope
    // -----------------------------------------------------------------------

    /**
     * @param  Builder<Pemeriksaan>  $query
     */
    public function scopeUntukBalita(Builder $query, int $balitaId): void
    {
        $query->where('balita_id', $balitaId);
    }

    // -----------------------------------------------------------------------
    // Relasi
    // -----------------------------------------------------------------------

    /** @return BelongsTo<Balita, $this> */
    public function balita(): BelongsTo
    {
        return $this->belongsTo(Balita::class);
    }

    /** @return BelongsTo<Kader, $this> */
    public function kader(): BelongsTo
    {
        return $this->belongsTo(Kader::class);
    }
}
