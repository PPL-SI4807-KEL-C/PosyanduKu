<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KunjunganRumah extends Model
{
    protected $table = 'kunjungan_rumah';

    protected $fillable = [
        'balita_id',
        'kader_id',
        'tanggal',
        'tujuan',
        'hasil',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    // ─── Label tujuan ────────────────────────────────────────────

    public const TUJUAN_LABEL = [
        'tidak_hadir' => 'Tidak Hadir Penimbangan',
        'edukasi'     => 'Edukasi Kesehatan',
    ];

    public function getLabelTujuanAttribute(): string
    {
        return self::TUJUAN_LABEL[$this->tujuan] ?? $this->tujuan;
    }

    // ─── Relasi ──────────────────────────────────────────────────

    public function balita(): BelongsTo
    {
        return $this->belongsTo(Balita::class);
    }

    public function kader(): BelongsTo
    {
        return $this->belongsTo(Kader::class);
    }
}

