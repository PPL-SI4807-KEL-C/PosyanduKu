<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Data RSVP konfirmasi kehadiran balita pada jadwal posyandu (PBI-14, PSKC-14).
 */
class Rsvp extends Model
{
    use HasFactory;

    protected $table = 'rsvp';

    public const STATUS_HADIR = 'hadir';

    public const STATUS_TIDAK_HADIR = 'tidak_hadir';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'jadwal_id',
        'balita_id',
        'orang_tua_id',
        'status',
        'catatan',
    ];

    /**
     * Relasi ke jadwal posyandu yang dikonfirmasi.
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
     * Relasi ke data orang tua yang melakukan RSVP.
     *
     * @return BelongsTo<OrangTua, $this>
     */
    public function orangTua(): BelongsTo
    {
        return $this->belongsTo(OrangTua::class, 'orang_tua_id');
    }

    public function isHadir(): bool
    {
        return $this->status === self::STATUS_HADIR;
    }

    public function isTidakHadir(): bool
    {
        return $this->status === self::STATUS_TIDAK_HADIR;
    }

    public function labelStatus(): string
    {
        return $this->isHadir() ? 'Hadir' : 'Tidak Hadir';
    }

    /**
     * Konfirmasi RSVP hanya bisa diubah atau dibatalkan maksimal H-1 sebelum tanggal kegiatan.
     * Jika hari H atau kegiatan sudah lewat / dibatalkan, tidak dapat diubah/dibatalkan lagi.
     */
    public function isBisaDiubahAtauDibatalkan(): bool
    {
        if (! $this->relationLoaded('jadwal')) {
            $this->load('jadwal');
        }

        if (! $this->jadwal || ! $this->jadwal->isDijadwalkan()) {
            return false;
        }

        // today < jadwal->tanggal berarti hari ini paling lambat H-1 (sehari sebelum hari H)
        return today()->lt($this->jadwal->tanggal);
    }

    /**
     * Scope untuk memfilter RSVP milik orang tua tertentu.
     *
     * @param  Builder<Rsvp>  $query
     */
    public function scopeUntukOrangTua(Builder $query, int $orangTuaId): void
    {
        $query->where('orang_tua_id', $orangTuaId);
    }

    /**
     * Scope untuk memfilter RSVP pada jadwal posyandu tertentu.
     *
     * @param  Builder<Rsvp>  $query
     */
    public function scopeUntukJadwal(Builder $query, int $jadwalId): void
    {
        $query->where('jadwal_id', $jadwalId);
    }

    /**
     * Scope untuk status hadir.
     *
     * @param  Builder<Rsvp>  $query
     */
    public function scopeHadir(Builder $query): void
    {
        $query->where('status', self::STATUS_HADIR);
    }

    /**
     * Scope untuk status tidak hadir.
     *
     * @param  Builder<Rsvp>  $query
     */
    public function scopeTidakHadir(Builder $query): void
    {
        $query->where('status', self::STATUS_TIDAK_HADIR);
    }
}
