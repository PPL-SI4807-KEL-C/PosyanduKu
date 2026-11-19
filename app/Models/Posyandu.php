<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Posyandu extends Model
{
    protected $table = 'posyandu';

    protected $fillable = [
        'nama',
        'alamat',
        'wilayah',
        'status',
    ];

    public function kader(): HasMany
    {
        return $this->hasMany(Kader::class);
    }

    public function balita(): HasMany
    {
        return $this->hasMany(Balita::class);
    }
}
