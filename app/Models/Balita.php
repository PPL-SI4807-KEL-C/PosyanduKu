<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Data balita yang terdaftar di posyandu (PBI-05, PSKC-5).
 *
 * Model stub – dibutuhkan oleh banyak PBI (08, 09, 11, 12, 14, 15, 17, 20)
 * sebagai target relasi BelongsTo. PIC PBI-05 (Wildan) melengkapi konstanta,
 * factory, scope, dan relasi sesuai kebutuhan fiturnya.
 */
#[Table(name: 'balita')]
class Balita extends Model
{
    use SoftDeletes;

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
}
