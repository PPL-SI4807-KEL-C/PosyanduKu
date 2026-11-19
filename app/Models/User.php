<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'aktif'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'aktif' => 'boolean',
        ];
    }

<<<<<<< HEAD
    /**
     * @return HasOne<Kader, $this>
     */
=======
    // ─── Helpers role ────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isKader(): bool
    {
        return $this->role === 'kader';
    }

    public function isOrangTua(): bool
    {
        return $this->role === 'orang_tua';
    }

    /**
     * Cek apakah user memiliki salah satu dari role yang diberikan.
     *
     * @param  string  ...$roles
     */
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    // ─── Relasi ──────────────────────────────────────────────────

>>>>>>> Radja_Branch
    public function kader(): HasOne
    {
        return $this->hasOne(Kader::class);
    }

<<<<<<< HEAD
    /**
     * @return HasOne<OrangTua, $this>
     */
=======
>>>>>>> Radja_Branch
    public function orangTua(): HasOne
    {
        return $this->hasOne(OrangTua::class);
    }
}
