<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Data daftar hadir balita pada kegiatan posyandu (PBI-15, PSKC-15).
 */
class DaftarHadir extends Model
{
    use HasFactory;

    protected $table = 'daftar_hadir';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'jadwal_id',
        'balita_id',
        'kader_id',
        'hadir',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'hadir' => 'boolean',
        ];
    }

    /**
     * Relasi ke jadwal posyandu.
     *
     * @return BelongsTo<JadwalPosyandu, $this>
     */
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(JadwalPosyandu::class, 'jadwal_id');
    }

    /**
     * Relasi ke data balita.
     *
     * @return BelongsTo<Balita, $this>
     */
    public function balita(): BelongsTo
    {
        return $this->belongsTo(Balita::class, 'balita_id')->withTrashed();
    }

    /**
     * Relasi ke kader pencatat kehadiran.
     *
     * @return BelongsTo<Kader, $this>
     */
    public function kader(): BelongsTo
    {
        return $this->belongsTo(Kader::class, 'kader_id');
    }

    public function labelStatus(): string
    {
        return $this->hadir ? 'Hadir' : 'Tidak Hadir';
    }

    /**
     * Scope untuk kehadiran berstatus hadir.
     *
     * @param  Builder<DaftarHadir>  $query
     */
    public function scopeHadir(Builder $query): void
    {
        $query->where('hadir', true);
    }

    /**
     * Scope untuk kehadiran berstatus tidak hadir.
     *
     * @param  Builder<DaftarHadir>  $query
     */
    public function scopeTidakHadir(Builder $query): void
    {
        $query->where('hadir', false);
    }

    /**
     * Scope untuk memfilter daftar hadir pada jadwal tertentu.
     *
     * @param  Builder<DaftarHadir>  $query
     */
    public function scopeUntukJadwal(Builder $query, int $jadwalId): void
    {
        $query->where('jadwal_id', $jadwalId);
    }

    /**
     * Scope untuk memfilter daftar hadir milik sekumpulan balita.
     *
     * @param  Builder<DaftarHadir>  $query
     * @param  array<int, int>|iterable<int, int>  $balitaIds
     */
    public function scopeUntukBalitaIds(Builder $query, iterable $balitaIds): void
    {
        $query->whereIn('balita_id', $balitaIds);
    }
}
