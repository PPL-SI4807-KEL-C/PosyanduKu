<?php

namespace App\Models;

use Database\Factories\KaderFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * Akun kader posyandu (PBI-02, PSKC-2).
 *
 * Data login (nama, email, kata sandi, status aktif) disimpan di tabel users dengan
 * role "kader"; tabel kader menyimpan posyandu tempat bertugas dan nomor telepon.
 */
class Kader extends Model
{
    /** @use HasFactory<KaderFactory> */
    use HasFactory;

    public const ROLE = 'kader';

    /**
     * Tabel yang mencatat kader lewat kolom kader_id. Kader yang sudah tercatat di salah
     * satu tabel ini tidak boleh dihapus, hanya dinonaktifkan.
     *
     * @var list<string>
     */
    public const TABEL_PENCATAT = [
        'pemeriksaan',
        'rujukan',
        'imunisasi',
        'suplementasi',
        'daftar_hadir',
        'laporan_skdn',
        'kunjungan_rumah',
        'skrining_kpsp',
        'pendataan_phbs',
    ];

    /**
     * Kolom yang mencatat akun kader lewat users.id.
     *
     * @var array<string, string>
     */
    public const KOLOM_PENGGUNA = [
        'artikel' => 'penulis_id',
        'orang_tua' => 'diverifikasi_oleh',
    ];

    protected $table = 'kader';

    /** @var list<string> */
    protected $fillable = [
        'user_id',
        'posyandu_id',
        'telepon',
    ];

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Posyandu, $this> */
    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
    }

    /** @return HasMany<Imunisasi, $this> */
    public function imunisasi(): HasMany
    {
        return $this->hasMany(Imunisasi::class);
    }

    /** @return HasMany<Suplementasi, $this> */
    public function suplementasi(): HasMany
    {
        return $this->hasMany(Suplementasi::class);
    }

    /** @return HasMany<DaftarHadir, $this> */
    public function daftarHadir(): HasMany
    {
        return $this->hasMany(DaftarHadir::class, 'kader_id');
    }

    public function isAktif(): bool
    {
        return (bool) $this->user?->aktif;
    }

    /**
     * Cek apakah kader sudah tercatat di data lain (pemeriksaan, imunisasi, artikel, dll.).
     */
    public function isDipakai(): bool
    {
        foreach (self::TABEL_PENCATAT as $tabel) {
            if (DB::table($tabel)->where('kader_id', $this->getKey())->exists()) {
                return true;
            }
        }

        foreach (self::KOLOM_PENGGUNA as $tabel => $kolom) {
            if (DB::table($tabel)->where($kolom, $this->user_id)->exists()) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  Builder<Kader>  $query
     */
    public function scopeDiPosyandu(Builder $query, ?int $posyanduId): void
    {
        if ($posyanduId) {
            $query->where('posyandu_id', $posyanduId);
        }
    }

    /**
     * Cari berdasarkan potongan nama atau email akun.
     *
     * @param  Builder<Kader>  $query
     */
    public function scopeCari(Builder $query, ?string $kataKunci): void
    {
        if (filled($kataKunci)) {
            $query->whereHas('user', fn (Builder $user) => $user
                ->where('name', 'like', '%'.$kataKunci.'%')
                ->orWhere('email', 'like', '%'.$kataKunci.'%'));
        }
    }
}
