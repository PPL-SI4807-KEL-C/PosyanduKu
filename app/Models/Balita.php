<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Balita extends Model
{
    use SoftDeletes;

    protected $table = 'balita';

    protected $fillable = [
        'orang_tua_id',
        'posyandu_id',
        'nama',
        'tgl_lahir',
        'jenis_kelamin',
        'status',
        'alasan_arsip',
    ];

    protected function casts(): array
    {
        return [
            'tgl_lahir' => 'date',
        ];
    }

    public function orangTua(): BelongsTo
    {
        return $this->belongsTo(OrangTua::class);
    }

    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
    }

    public function kunjunganRumah(): HasMany
    {
        return $this->hasMany(KunjunganRumah::class);
    }
}

