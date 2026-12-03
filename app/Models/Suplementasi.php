<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Suplementasi extends Model
{
    protected $table = 'suplementasi';

    public const JENIS_VITAMIN_A_BIRU = 'vitamin_a_biru';

    public const JENIS_VITAMIN_A_MERAH = 'vitamin_a_merah';

    public const JENIS_OBAT_CACING = 'obat_cacing';

    public const JENIS_LABEL = [
        self::JENIS_VITAMIN_A_BIRU => 'Vitamin A Biru',
        self::JENIS_VITAMIN_A_MERAH => 'Vitamin A Merah',
        self::JENIS_OBAT_CACING => 'Obat Cacing',
    ];

    protected $fillable = [
        'balita_id',
        'kader_id',
        'jenis',
        'tanggal',
        'dosis',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function getLabelJenisAttribute(): string
    {
        return self::JENIS_LABEL[$this->jenis] ?? $this->jenis;
    }

    public function balita(): BelongsTo
    {
        return $this->belongsTo(Balita::class);
    }

    public function kader(): BelongsTo
    {
        return $this->belongsTo(Kader::class);
    }
}
