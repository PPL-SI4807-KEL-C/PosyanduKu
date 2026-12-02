<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Jadwal kegiatan posyandu (PBI-13, PSKC-13).
 */
class JadwalPosyandu extends Model
{
    use HasFactory;

    protected $table = 'jadwal_posyandu';

    public const STATUS_DIJADWALKAN = 'dijadwalkan';

    public const STATUS_DIBATALKAN = 'dibatalkan';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'posyandu_id',
        'tanggal',
        'jam',
        'lokasi',
        'kegiatan',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    /**
     * Relasi ke posyandu penyelenggara kegiatan.
     *
     * @return BelongsTo<Posyandu, $this>
     */
    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class, 'posyandu_id');
    }

    /**
     * Relasi ke konfirmasi kehadiran (RSVP) balita.
     *
     * @return HasMany<Rsvp, $this>
     */
    public function rsvp(): HasMany
    {
        return $this->hasMany(Rsvp::class, 'jadwal_id');
    }

    /**
     * Relasi ke catatan daftar hadir balita.
     *
     * @return HasMany<DaftarHadir, $this>
     */
    public function daftarHadir(): HasMany
    {
        return $this->hasMany(DaftarHadir::class, 'jadwal_id');
    }

    public function isDijadwalkan(): bool
    {
        return $this->status === self::STATUS_DIJADWALKAN;
    }

    public function isDibatalkan(): bool
    {
        return $this->status === self::STATUS_DIBATALKAN;
    }

    /**
     * Cek apakah kegiatan sudah lewat (selesai).
     */
    public function isSelesai(): bool
    {
        $waktuKegiatan = Carbon::parse($this->tanggal->format('Y-m-d').' '.$this->jam);

        return $waktuKegiatan->isPast();
    }

    /**
     * Jadwal hanya bisa diedit/dijadwalkan ulang jika belum dibatalkan dan belum selesai.
     */
    public function isBisaDiedit(): bool
    {
        return $this->isDijadwalkan() && ! $this->isSelesai();
    }

    /**
     * Deskripsi kegiatan posyandu.
     */
    public function getDeskripsiKegiatanAttribute(): string
    {
        return (string) $this->kegiatan;
    }

    /**
     * Format jam tampilan (HH:MM).
     */
    public function getJamFormattedAttribute(): string
    {
        return substr($this->jam, 0, 5);
    }

    /**
     * Scope untuk memfilter jadwal milik posyandu tertentu.
     *
     * @param  Builder<JadwalPosyandu>  $query
     */
    public function scopeUntukPosyandu(Builder $query, int $posyanduId): void
    {
        $query->where('posyandu_id', $posyanduId);
    }

    /**
     * Scope untuk memfilter berdasarkan status.
     *
     * @param  Builder<JadwalPosyandu>  $query
     */
    public function scopeStatus(Builder $query, ?string $status): void
    {
        if (filled($status)) {
            $query->where('status', $status);
        }
    }

    /**
     * Scope untuk jadwal mendatang (hari ini ke depan dan berstatus dijadwalkan).
     *
     * @param  Builder<JadwalPosyandu>  $query
     */
    public function scopeMendatang(Builder $query): void
    {
        $query->where('status', self::STATUS_DIJADWALKAN)
            ->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')
            ->orderBy('jam');
    }
}
