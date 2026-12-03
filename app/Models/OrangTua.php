<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Data profil orang tua / wali balita (PBI-04, PSKC-4).
 */
class OrangTua extends Model
{
    use HasFactory;

    protected $table = 'orang_tua';

    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_TERVERIFIKASI = 'terverifikasi';

    public const STATUS_DITOLAK = 'ditolak';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'posyandu_id',
        'alamat',
        'telepon',
        'status_verifikasi',
        'alasan_penolakan',
        'diverifikasi_oleh',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo<Posyandu, $this>
     */
    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class, 'posyandu_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    /**
     * @return HasMany<Balita, $this>
     */
    public function balita(): HasMany
    {
        return $this->hasMany(Balita::class, 'orang_tua_id');
    }

    /**
     * @return HasMany<Rsvp, $this>
     */
    public function rsvp(): HasMany
    {
        return $this->hasMany(Rsvp::class, 'orang_tua_id');
    }

    /** @return HasMany<PendataanPhbs, $this> */
    public function pendataanPhbs(): HasMany
    {
        return $this->hasMany(PendataanPhbs::class, 'orang_tua_id');
    }

    public function isTerverifikasi(): bool
    {
        return $this->status_verifikasi === self::STATUS_TERVERIFIKASI;
    }

    public function isMenunggu(): bool
    {
        return $this->status_verifikasi === self::STATUS_MENUNGGU;
    }

    public function isDitolak(): bool
    {
        return $this->status_verifikasi === self::STATUS_DITOLAK;
    }

    public function scopeDiPosyandu(Builder $query, int $posyanduId): Builder
    {
        return $query->where('orang_tua.posyandu_id', $posyanduId);
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        if (in_array($status, [self::STATUS_MENUNGGU, self::STATUS_TERVERIFIKASI, self::STATUS_DITOLAK], true)) {
            $query->where('orang_tua.status_verifikasi', $status);
        }

        return $query;
    }

    public function scopeCari(Builder $query, string $kata): Builder
    {
        if ($kata === '') {
            return $query;
        }

        return $query->where(function (Builder $sub) use ($kata) {
            $sub->whereHas('user', function (Builder $userQuery) use ($kata) {
                $userQuery->where('name', 'like', "%{$kata}%")
                    ->orWhere('email', 'like', "%{$kata}%");
            })->orWhere('orang_tua.telepon', 'like', "%{$kata}%");
        });
    }
}
