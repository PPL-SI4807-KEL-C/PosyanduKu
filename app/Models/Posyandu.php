<?php

namespace App\Models;

use Database\Factories\PosyanduFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * Posyandu binaan puskesmas (PBI-01, PSKC-1).
 */
#[Fillable(['nama', 'alamat', 'wilayah', 'status'])]
class Posyandu extends Model
{
    /** @use HasFactory<PosyanduFactory> */
    use HasFactory;

    protected $table = 'posyandu';

    public const STATUS_AKTIF = 'aktif';

    public const STATUS_NONAKTIF = 'nonaktif';

    /**
     * Tabel lain yang menyimpan posyandu_id. Posyandu yang sudah dipakai
     * salah satu tabel ini tidak boleh dihapus, hanya dinonaktifkan.
     *
     * @var list<string>
     */
    public const TABEL_PEMAKAI = [
        'kader',
        'orang_tua',
        'balita',
        'inventaris_alat',
        'jadwal_posyandu',
        'laporan_skdn',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => self::STATUS_AKTIF,
    ];

    public function isAktif(): bool
    {
        return $this->status === self::STATUS_AKTIF;
    }

    /**
     * Cek apakah posyandu sudah dipakai data lain (kader, orang tua, balita, dll.).
     */
    public function isDipakai(): bool
    {
        foreach (self::TABEL_PEMAKAI as $tabel) {
            if (DB::table($tabel)->where('posyandu_id', $this->getKey())->exists()) {
                return true;
            }
        }

        return false;
    }

    /**
     * Filter posyandu berdasarkan potongan nama.
     *
     * @param  Builder<Posyandu>  $query
     */
    public function scopeCariNama(Builder $query, ?string $nama): void
    {
        if (filled($nama)) {
            $query->where('nama', 'like', '%'.$nama.'%');
        }
    }

    /**
     * @return HasMany<Kader, $this>
     */
    public function kader(): HasMany
    {
        return $this->hasMany(Kader::class, 'posyandu_id');
    }

    /**
     * @return HasMany<Balita, $this>
     */
    public function balita(): HasMany
    {
        return $this->hasMany(Balita::class, 'posyandu_id');
    }

    /**
     * @return HasMany<InventarisAlat, $this>
     */
    public function inventarisAlat(): HasMany
    {
        return $this->hasMany(InventarisAlat::class, 'posyandu_id');
    }

    /**
     * @return HasMany<JadwalPosyandu, $this>
     */
    public function jadwalPosyandu(): HasMany
    {
        return $this->hasMany(JadwalPosyandu::class, 'posyandu_id');
    }
}
