<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Tabel standar antropometri acuan WHO / Permenkes No. 2 Tahun 2020 (PBI-07, PSKC-7).
 *
 * Indeks yang didukung: BB/U, TB/U, BB/TB.
 * Setiap baris menyimpan nilai −3 SD s.d. +3 SD untuk kombinasi
 * (indeks, jenis_kelamin, umur_bulan) atau (indeks, jenis_kelamin, tinggi_cm).
 */
#[Table(name: 'standar_antropometri')]
#[Fillable([
    'indeks', 'jenis_kelamin', 'umur_bulan', 'tinggi_cm',
    'sd_min3', 'sd_min2', 'sd_min1', 'median', 'sd_plus1', 'sd_plus2', 'sd_plus3',
])]
class StandarAntropometri extends Model
{
    protected $table = 'standar_antropometri';

    /** @var list<string> */
    public const INDEKS = ['BB/U', 'TB/U', 'BB/TB'];

    /** @var list<string> */
    public const JENIS_KELAMIN = ['L', 'P'];

    /** @var list<string> */
    public const KOLOM_SD = ['sd_min3', 'sd_min2', 'sd_min1', 'median', 'sd_plus1', 'sd_plus2', 'sd_plus3'];

    /** @var array<string, string> */
    public const LABEL_INDEKS = [
        'BB/U' => 'Berat Badan menurut Umur',
        'TB/U' => 'Tinggi Badan menurut Umur',
        'BB/TB' => 'Berat Badan menurut Tinggi Badan',
    ];

    /** @var array<string, string> */
    public const LABEL_JK = [
        'L' => 'Laki-laki',
        'P' => 'Perempuan',
    ];

    /**
     * Label SD yang lebih mudah dibaca.
     *
     * @var array<string, string>
     */
    public const LABEL_SD = [
        'sd_min3' => '−3 SD',
        'sd_min2' => '−2 SD',
        'sd_min1' => '−1 SD',
        'median' => 'Median',
        'sd_plus1' => '+1 SD',
        'sd_plus2' => '+2 SD',
        'sd_plus3' => '+3 SD',
    ];

    public function labelIndeks(): string
    {
        return self::LABEL_INDEKS[$this->indeks] ?? $this->indeks;
    }

    public function labelJenisKelamin(): string
    {
        return self::LABEL_JK[$this->jenis_kelamin] ?? $this->jenis_kelamin;
    }

    /**
     * Validasi bahwa nilai SD berurutan naik (sd_min3 < sd_min2 < … < sd_plus3).
     */
    public static function sdBerurutan(array $data): bool
    {
        $sebelum = null;

        foreach (self::KOLOM_SD as $kolom) {
            $nilai = (float) ($data[$kolom] ?? 0);

            if ($sebelum !== null && $nilai <= $sebelum) {
                return false;
            }

            $sebelum = $nilai;
        }

        return true;
    }

    /**
     * Cari baris acuan untuk perhitungan z-score.
     */
    public static function cariAcuan(string $indeks, string $jk, ?int $umurBulan = null, ?float $tinggiCm = null): ?self
    {
        $query = self::query()
            ->where('indeks', $indeks)
            ->where('jenis_kelamin', $jk);

        if ($indeks === 'BB/TB') {
            // Cari tinggi terdekat
            $query->whereNotNull('tinggi_cm')
                ->orderByRaw('ABS(tinggi_cm - ?) ASC', [$tinggiCm])
                ->limit(1);
        } else {
            $query->where('umur_bulan', $umurBulan);
        }

        return $query->first();
    }

    /**
     * Hitung z-score berdasarkan nilai pengukuran dan baris acuan ini.
     */
    public function hitungZScore(float $nilai): float
    {
        $median = (float) $this->median;

        if ($nilai >= $median) {
            $sd = (float) $this->sd_plus1 - $median;
        } else {
            $sd = $median - (float) $this->sd_min1;
        }

        if ($sd == 0) {
            return 0;
        }

        return round(($nilai - $median) / $sd, 2);
    }

    // -----------------------------------------------------------------------
    // Scope
    // -----------------------------------------------------------------------

    /**
     * @param  Builder<StandarAntropometri>  $query
     */
    public function scopeUntukIndeks(Builder $query, string $indeks): void
    {
        $query->where('indeks', $indeks);
    }

    /**
     * @param  Builder<StandarAntropometri>  $query
     */
    public function scopeUntukJenisKelamin(Builder $query, string $jk): void
    {
        $query->where('jenis_kelamin', $jk);
    }
}
