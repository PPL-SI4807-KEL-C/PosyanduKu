<?php

namespace App\Models;

use Database\Factories\ArtikelFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Artikel edukasi kesehatan anak (PBI-19, PSKC-19).
 *
 * Status: draft → ditulis admin/kader, tersimpan belum terbit.
 *         terbit → sudah dipublikasikan oleh admin, dapat dibaca orang tua.
 *         arsip  → diarsipkan oleh admin, tidak muncul di daftar publik.
 */
#[Table(name: 'artikel')]
#[Fillable(['penulis_id', 'judul', 'isi', 'gambar', 'kategori', 'status'])]
class Artikel extends Model
{
    /** @use HasFactory<ArtikelFactory> */
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_TERBIT = 'terbit';

    public const STATUS_ARSIP = 'arsip';

    /** @var list<string> */
    public const KATEGORI_LIST = ['gizi', 'mpasi', 'kebersihan', 'pengasuhan', 'imunisasi'];

    /** @var array<string, string> */
    public const KATEGORI_LABEL = [
        'gizi' => 'Gizi',
        'mpasi' => 'MPASI',
        'kebersihan' => 'Kebersihan',
        'pengasuhan' => 'Pengasuhan',
        'imunisasi' => 'Imunisasi',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => self::STATUS_DRAFT,
    ];

    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function isTerbit(): bool
    {
        return $this->status === self::STATUS_TERBIT;
    }

    public function labelKategori(): string
    {
        return self::KATEGORI_LABEL[$this->kategori] ?? $this->kategori;
    }

    /**
     * Filter artikel berdasarkan kategori.
     *
     * @param  Builder<Artikel>  $query
     */
    public function scopeKategori(Builder $query, ?string $kategori): void
    {
        if (filled($kategori) && array_key_exists($kategori, self::KATEGORI_LABEL)) {
            $query->where('kategori', $kategori);
        }
    }

    /**
     * Filter artikel yang sudah terbit (untuk orang tua).
     *
     * @param  Builder<Artikel>  $query
     */
    public function scopeTerbit(Builder $query): void
    {
        $query->where('status', self::STATUS_TERBIT);
    }

    /** @return BelongsTo<User, $this> */
    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penulis_id');
    }
}
