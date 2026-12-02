<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Data riwayat kelahiran balita (PBI-06, PSKC-6).
 */
class DataKelahiran extends Model
{
    use HasFactory;

    protected $table = 'data_kelahiran';

    public const BATAS_BBLR_GRAM = 2500;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'balita_id',
        'berat_lahir_gram',
        'panjang_lahir_cm',
        'usia_kehamilan_minggu',
        'tempat_lahir',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'berat_lahir_gram' => 'integer',
            'panjang_lahir_cm' => 'decimal:1',
            'usia_kehamilan_minggu' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Balita, $this>
     */
    public function balita(): BelongsTo
    {
        return $this->belongsTo(Balita::class, 'balita_id');
    }

    public function isBBLR(): bool
    {
        return (int) $this->berat_lahir_gram < self::BATAS_BBLR_GRAM;
    }
}
