<?php

namespace App\Models;

<<<<<<< HEAD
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
=======
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrangTua extends Model
{
    protected $table = 'orang_tua';

>>>>>>> Radja_Branch
    protected $fillable = [
        'user_id',
        'posyandu_id',
        'alamat',
        'telepon',
        'status_verifikasi',
        'alasan_penolakan',
        'diverifikasi_oleh',
    ];

<<<<<<< HEAD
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
}
=======
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
    }
}

>>>>>>> Radja_Branch
