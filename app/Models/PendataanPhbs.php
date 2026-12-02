<?php

namespace App\Models;

use Database\Factories\PendataanPhbsFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendataanPhbs extends Model
{
    /** @use HasFactory<PendataanPhbsFactory> */
    use HasFactory;

    protected $table = 'pendataan_phbs';

    /** @var array<string, string> */
    public const INDIKATOR = [
        'persalinan_nakes' => 'Persalinan ditolong tenaga kesehatan',
        'asi_eksklusif' => 'Memberikan ASI eksklusif',
        'timbang_balita' => 'Menimbang balita secara rutin',
        'air_bersih' => 'Menggunakan air bersih',
        'cuci_tangan' => 'Cuci tangan dengan sabun',
        'jamban_sehat' => 'Menggunakan jamban sehat',
        'berantas_jentik' => 'Memberantas jentik nyamuk',
        'makan_sayur_buah' => 'Makan sayur dan buah',
        'aktivitas_fisik' => 'Melakukan aktivitas fisik',
        'tidak_merokok' => 'Tidak merokok di rumah',
    ];

    /** @var list<string> */
    protected $fillable = [
        'orang_tua_id',
        'kader_id',
        'bulan',
        'tahun',
        'persalinan_nakes',
        'asi_eksklusif',
        'timbang_balita',
        'air_bersih',
        'cuci_tangan',
        'jamban_sehat',
        'berantas_jentik',
        'makan_sayur_buah',
        'aktivitas_fisik',
        'tidak_merokok',
        'jumlah_terpenuhi',
    ];

    /** @var array<string, string> */
    protected function casts(): array
    {
        $casts = ['bulan' => 'integer', 'tahun' => 'integer', 'jumlah_terpenuhi' => 'integer'];
        foreach (array_keys(self::INDIKATOR) as $indikator) {
            $casts[$indikator] = 'boolean';
        }

        return $casts;
    }

    public function hitungJumlahTerpenuhi(): int
    {
        return collect(array_keys(self::INDIKATOR))
            ->filter(fn (string $indikator): bool => (bool) $this->{$indikator})
            ->count();
    }

    /** @return list<string> */
    public function indikatorBelumTerpenuhi(): array
    {
        return collect(self::INDIKATOR)
            ->reject(fn (string $label, string $indikator): bool => (bool) $this->{$indikator})
            ->values()
            ->all();
    }

    /** @return BelongsTo<OrangTua, $this> */
    public function orangTua(): BelongsTo
    {
        return $this->belongsTo(OrangTua::class, 'orang_tua_id');
    }

    /** @return BelongsTo<Kader, $this> */
    public function kader(): BelongsTo
    {
        return $this->belongsTo(Kader::class);
    }
}
