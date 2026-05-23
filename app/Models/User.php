<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // ─── Helpers ───────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    // ─── Relasi ────────────────────────────────────────────

    /**
     * Satu user punya satu profil kesehatan
     */
    public function profil()
    {
        return $this->hasOne(ProfilKesehatan::class);
    }

    /**
     * Satu user bisa dapat banyak rekomendasi menu
     */
    public function rekomendasi()
    {
        return $this->hasMany(Rekomendasi::class);
    }
}
