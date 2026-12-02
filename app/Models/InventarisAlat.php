<?php

namespace App\Models;

use Database\Factories\InventarisAlatFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Inventaris alat timbang dan ukur milik posyandu (PBI-03, PSKC-3).
 *
 * Alat ditandai "perlu perhatian" jika kondisinya rusak atau kalibrasi terakhirnya
 * lebih dari satu tahun lalu (atau belum pernah dikalibrasi).
 */
#[Fillable(['posyandu_id', 'nama', 'jenis', 'jumlah', 'kondisi', 'tanggal_kalibrasi'])]
class InventarisAlat extends Model
{
    /** @use HasFactory<InventarisAlatFactory> */
    use HasFactory;

    protected $table = 'inventaris_alat';

    public const KONDISI_BAIK = 'baik';

    public const KONDISI_RUSAK = 'rusak';

    /** @var list<string> */
    public const KONDISI = [self::KONDISI_BAIK, self::KONDISI_RUSAK];

    /**
     * Contoh jenis alat posyandu untuk saran isian (pengguna tetap boleh mengetik jenis lain).
     *
     * @var list<string>
     */
    public const SARAN_JENIS = [
        'Timbangan bayi',
        'Timbangan dacin',
        'Timbangan injak',
        'Alat ukur panjang badan',
        'Microtoise',
        'Pita LILA',
        'Pita lingkar kepala',
    ];

    /** Batas umur kalibrasi sebelum alat ditandai perlu dikalibrasi ulang. */
    public const BATAS_KALIBRASI_TAHUN = 1;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'jumlah' => 1,
        'kondisi' => self::KONDISI_BAIK,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'tanggal_kalibrasi' => 'date',
        ];
    }

    /**
     * Tanggal kalibrasi tertua yang masih dianggap berlaku.
     */
    public static function batasKalibrasi(): Carbon
    {
        return Carbon::today()->subYears(self::BATAS_KALIBRASI_TAHUN);
    }

    public function isRusak(): bool
    {
        return $this->kondisi === self::KONDISI_RUSAK;
    }

    /**
     * Kalibrasi lebih dari satu tahun lalu atau belum pernah dicatat.
     */
    public function isPerluKalibrasi(): bool
    {
        return $this->tanggal_kalibrasi === null || $this->tanggal_kalibrasi->lt(self::batasKalibrasi());
    }

    public function isPerluPerhatian(): bool
    {
        return $this->isRusak() || $this->isPerluKalibrasi();
    }

    /**
     * Alat yang rusak atau perlu dikalibrasi ulang.
     *
     * @param  Builder<InventarisAlat>  $query
     */
    public function scopePerluPerhatian(Builder $query): void
    {
        $query->where(function (Builder $sub) {
            $sub->where('kondisi', self::KONDISI_RUSAK)
                ->orWhereNull('tanggal_kalibrasi')
                ->orWhereDate('tanggal_kalibrasi', '<', self::batasKalibrasi());
        });
    }

    /**
     * Filter alat berdasarkan potongan nama atau jenis.
     *
     * @param  Builder<InventarisAlat>  $query
     */
    public function scopeCari(Builder $query, ?string $kataKunci): void
    {
        if (filled($kataKunci)) {
            $query->where(function (Builder $sub) use ($kataKunci) {
                $sub->where('nama', 'like', '%'.$kataKunci.'%')
                    ->orWhere('jenis', 'like', '%'.$kataKunci.'%');
            });
        }
    }

    /**
     * @return BelongsTo<Posyandu, $this>
     */
    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class, 'posyandu_id');
    }
}
