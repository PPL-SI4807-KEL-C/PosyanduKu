<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Data balita yang terdaftar di posyandu (PBI-05, PSKC-5).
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
     * @return HasOne<DataKelahiran, $this>
     */
    public function dataKelahiran(): HasOne
    {
        return $this->hasOne(DataKelahiran::class, 'balita_id');
    }

    /**
     * @return HasMany<Pemeriksaan, $this>
     */
    public function pemeriksaan(): HasMany
    {
        return $this->hasMany(Pemeriksaan::class, 'balita_id');
    }

    /**
     * @return HasMany<Rsvp, $this>
     */
    public function rsvp(): HasMany
    {
        return $this->hasMany(Rsvp::class, 'balita_id');
    }

    /**
     * @return HasMany<DaftarHadir, $this>
     */
    public function daftarHadir(): HasMany
    {
        return $this->hasMany(DaftarHadir::class, 'balita_id');
    }

    /**
     * @return HasMany<Imunisasi, $this>
     */
    public function imunisasi(): HasMany
    {
        return $this->hasMany(Imunisasi::class, 'balita_id');
    }

    /**
     * @return HasMany<Suplementasi, $this>
     */
    public function suplementasi(): HasMany
    {
        return $this->hasMany(Suplementasi::class, 'balita_id');
    }

    /**
     * @return HasMany<KunjunganRumah, $this>
     */
    public function kunjunganRumah(): HasMany
    {
        return $this->hasMany(KunjunganRumah::class, 'balita_id');
    }

    public function hitungUmurBulan(): int
    {
        return (int) $this->tgl_lahir->diffInMonths(now());
    }

    public function isAktif(): bool
    {
        return $this->status === self::STATUS_AKTIF;
    }

    public function isArsip(): bool
    {
        return $this->status === self::STATUS_ARSIP;
    }

    public function labelJenisKelamin(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function scopeDiPosyandu(Builder $query, int $posyanduId): Builder
    {
        return $query->where('balita.posyandu_id', $posyanduId);
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        if (in_array($status, [self::STATUS_AKTIF, self::STATUS_ARSIP], true)) {
            $query->where('balita.status', $status);
        }

        return $query;
    }

    public function scopeCari(Builder $query, string $kata): Builder
    {
        if ($kata === '') {
            return $query;
        }

        return $query->where(function (Builder $sub) use ($kata) {
            $sub->where('balita.nama', 'like', "%{$kata}%")
                ->orWhereHas('orangTua.user', function (Builder $userQuery) use ($kata) {
                    $userQuery->where('name', 'like', "%{$kata}%");
                });
        });
    }
}
