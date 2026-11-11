<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Akun kader posyandu (PBI-02, PSKC-2).
 *
 * Model stub – dibutuhkan oleh banyak PBI (03, 08, 09, 11, 12, 15, 16, 17, 20)
 * sebagai target relasi BelongsTo. PIC PBI-02 (Ferrer) melengkapi konstanta,
 * factory, scope, dan relasi sesuai kebutuhan fiturnya.
 */
#[Table(name: 'kader')]
class Kader extends Model
{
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
}
