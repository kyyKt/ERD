<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',        // 'admin' | 'petugas' | 'anggota'
        'no_anggota',
        'phone',
        'address',
        'avatar',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    // ── Relationships ──────────────────────────────────────────

    /**
     * Peminjaman yang dilakukan oleh user ini.
     */
    public function peminjaman()
    {
        return $this->hasMany(Baru::class, 'user_id');
    }

    // ── Scopes ────────────────────────────────────────────────

    public function scopeAnggota($query)
    {
        return $query->where('role', 'anggota');
    }

    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    // ── Helpers ───────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPetugas(): bool
    {
        return $this->role === 'petugas';
    }

    public function isAnggota(): bool
    {
        return $this->role === 'anggota';
    }
}