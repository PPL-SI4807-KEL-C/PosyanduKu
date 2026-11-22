<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanSkdn extends Model
{
    protected $table = 'laporan_skdn';

    protected $fillable = [
        'posyandu_id',
        'kader_id',
        'bulan',
        'tahun',
        's',
        'k',
        'd',
        'n',
        'status',
        'catatan_admin',
        'diverifikasi_oleh',
    ];

    protected function casts(): array
    {
        return [
            'bulan' => 'integer',
            'tahun' => 'integer',
            's' => 'integer',
            'k' => 'integer',
            'd' => 'integer',
            'n' => 'integer',
        ];
    }

    // ─── Nama bulan ──────────────────────────────────────────────

    public const NAMA_BULAN = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April',   5 => 'Mei',      6 => 'Juni',
        7 => 'Juli',    8 => 'Agustus',  9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function getNamaBulanAttribute(): string
    {
        return self::NAMA_BULAN[$this->bulan] ?? '-';
    }

    public function getPeriodeAttribute(): string
    {
        return $this->nama_bulan.' '.$this->tahun;
    }

    /**
     * Persentase D/S (partisipasi penimbangan), null jika S = 0.
     */
    public function persenDS(): ?float
    {
        return $this->s > 0 ? round($this->d / $this->s * 100, 1) : null;
    }

    /**
     * Persentase N/D (balita naik berat badan), null jika D = 0.
     */
    public function persenND(): ?float
    {
        return $this->d > 0 ? round($this->n / $this->d * 100, 1) : null;
    }

    // ─── Relasi ──────────────────────────────────────────────────

    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
    }

    public function kader(): BelongsTo
    {
        return $this->belongsTo(Kader::class);
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    // ─── Status helpers ──────────────────────────────────────────

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isDikirim(): bool
    {
        return $this->status === 'dikirim';
    }

    public function isDiverifikasi(): bool
    {
        return $this->status === 'diverifikasi';
    }

    public function isDikembalikan(): bool
    {
        return $this->status === 'dikembalikan';
    }

    /**
     * Apakah laporan masih bisa diedit oleh kader.
     */
    public function bisaDiedit(): bool
    {
        return in_array($this->status, ['draft', 'dikembalikan']);
    }

    /**
     * Apakah laporan bisa dikirim oleh kader.
     */
    public function bisaDikirim(): bool
    {
        return in_array($this->status, ['draft', 'dikembalikan']);
    }

    /**
     * Apakah laporan bisa diverifikasi oleh admin.
     */
    public function bisaDiverifikasi(): bool
    {
        return $this->status === 'dikirim';
    }
}
