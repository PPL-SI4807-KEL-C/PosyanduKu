<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Konsultasi extends Model
{
    protected $table = 'konsultasi';

    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DIJAWAB = 'dijawab';

    public const STATUS_DITUTUP = 'ditutup';

    protected $fillable = [
        'orang_tua_id',
        'balita_id',
        'judul',
        'pertanyaan',
        'jawaban',
        'status',
        'dijawab_oleh',
    ];

    public function orangTua(): BelongsTo
    {
        return $this->belongsTo(OrangTua::class, 'orang_tua_id');
    }

    public function balita(): BelongsTo
    {
        return $this->belongsTo(Balita::class, 'balita_id');
    }

    public function bidan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dijawab_oleh');
    }

    public function isBelumDijawab(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    public function labelStatus(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'Menunggu',
            self::STATUS_DIJAWAB => 'Dijawab',
            self::STATUS_DITUTUP => 'Ditutup',
            default => ucfirst($this->status),
        };
    }
    //
}
