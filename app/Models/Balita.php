<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Data balita yang terdaftar di posyandu (PBI-05, PSKC-5).
 *
 * Model stub – dibutuhkan oleh banyak PBI (08, 09, 11, 12, 14, 15, 17, 20)
 * sebagai target relasi BelongsTo. PIC PBI-05 (Wildan) melengkapi konstanta,
 * factory, scope, dan relasi sesuai kebutuhan fiturnya.
 */
#[Table(name: 'balita')]
class Balita extends Model
{
    use SoftDeletes;

    protected $table = 'balita';

    public const STATUS_AKTIF = 'aktif';

    public const STATUS_ARSIP = 'arsip';

    /** @var list<string> */
    protected $fillable = [
        'orang_tua_id',
        'posyandu_id',
        'nama',
        'tgl_lahir',
        'jenis_kelamin',
        'status',
        'alasan_arsip',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tgl_lahir' => 'date',
        ];
    }

    public function getTanggalLahirAttribute(): mixed
    {
        return $this->tgl_lahir;
    }

    /**
     * @return BelongsTo<OrangTua, $this>
     */
    public function orangTua(): BelongsTo
    {
        return $this->belongsTo(OrangTua::class, 'orang_tua_id');
    }

    /**
     * @return BelongsTo<Posyandu, $this>
     */
    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class, 'posyandu_id');
    }

    /**
     * @return HasMany<Rsvp, $this>
     */
    public function rsvp(): HasMany
    {
        return $this->hasMany(Rsvp::class, 'balita_id');
    }

    /**
     * @return HasMany<Imunisasi, $this>
     */
    public function imunisasi(): HasMany
    {
        return $this->hasMany(Imunisasi::class, 'balita_id');
    }

    /**
     * @return HasMany<KunjunganRumah, $this>
     */
    public function kunjunganRumah(): HasMany
    {
        return $this->hasMany(KunjunganRumah::class, 'balita_id');
    }
}