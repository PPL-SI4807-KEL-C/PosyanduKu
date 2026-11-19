<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisVaksin extends Model
{
    protected $table = 'jenis_vaksin';

    protected $fillable = [
        'nama',
        'dosis_ke',
        'usia_pemberian_bulan',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function imunisasi(): HasMany
    {
        return $this->hasMany(Imunisasi::class);
    }
}
