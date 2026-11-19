<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Imunisasi extends Model
{
    protected $table = 'imunisasi';

    protected $fillable = [
        'balita_id',
        'jenis_vaksin_id',
        'kader_id',
        'tanggal',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function balita(): BelongsTo
    {
        return $this->belongsTo(Balita::class);
    }

    public function jenisVaksin(): BelongsTo
    {
        return $this->belongsTo(JenisVaksin::class);
    }

    public function kader(): BelongsTo
    {
        return $this->belongsTo(Kader::class);
    }
}
