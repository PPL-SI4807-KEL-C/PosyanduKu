<?php

namespace App\Models;

use Database\Factories\SkriningKpspFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Hasil skrining perkembangan anak (KPSP) (PBI-20, PSKC-20).
 *
 * Pengelompokan hasil berdasarkan jumlah jawaban "ya":
 *   9-10 → sesuai
 *   7-8  → meragukan
 *   ≤6   → penyimpangan
 *
 * Catatan: hasil bukan diagnosis medis.
 */
#[Table(name: 'skrining_kpsp')]
#[Fillable(['balita_id', 'kader_id', 'tanggal', 'kelompok_usia_bulan', 'jumlah_ya', 'hasil', 'catatan'])]
class SkriningKpsp extends Model
{
    /** @use HasFactory<SkriningKpspFactory> */
    use HasFactory;

    public const HASIL_SESUAI = 'sesuai';

    public const HASIL_MERAGUKAN = 'meragukan';

    public const HASIL_PENYIMPANGAN = 'penyimpangan';

    /**
     * Kelompok usia KPSP yang valid (bulan).
     *
     * @var list<int>
     */
    public const KELOMPOK_USIA = [3, 6, 9, 12, 15, 18, 21, 24, 30, 36, 42, 48, 54, 60, 66, 72];

    /** @var array<string, string> */
    public const HASIL_LABEL = [
        self::HASIL_SESUAI       => 'Sesuai',
        self::HASIL_MERAGUKAN    => 'Meragukan',
        self::HASIL_PENYIMPANGAN => 'Penyimpangan',
    ];

    /**
     * Hitung hasil KPSP dari jumlah jawaban "ya".
     */
    public static function hitungHasil(int $jumlahYa): string
    {
        if ($jumlahYa >= 9) {
            return self::HASIL_SESUAI;
        }

        if ($jumlahYa >= 7) {
            return self::HASIL_MERAGUKAN;
        }

        return self::HASIL_PENYIMPANGAN;
    }

    public function labelHasil(): string
    {
        return self::HASIL_LABEL[$this->hasil] ?? $this->hasil;
    }

    /**
     * Filter skrining per balita.
     *
     * @param Builder<SkriningKpsp> $query
     */
    public function scopeUntukBalita(Builder $query, int $balitaId): void
    {
        $query->where('balita_id', $balitaId);
    }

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
