<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rekomendasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'menu_id',
        'skor_saw',
        'peringkat',
        'tanggal',
        'waktu_makan',
    ];

    protected $casts = [
        'skor_saw' => 'float',
        'tanggal'  => 'date',
    ];

    // ─── Relasi ────────────────────────────────────────────

    /**
     * Rekomendasi ini milik satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Rekomendasi ini merujuk ke satu menu
     */
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    // ─── Scope (filter cepat) ──────────────────────────────

    /**
     * Filter rekomendasi hari ini
     * Contoh: Rekomendasi::hari_ini()->get()
     */
    public function scopeHariIni($query)
    {
        return $query->whereDate('tanggal', today());
    }

    /**
     * Filter berdasarkan waktu makan
     * Contoh: Rekomendasi::waktu('sarapan')->get()
     */
    public function scopeWaktu($query, string $waktu)
    {
        return $query->where('waktu_makan', $waktu);
    }
}
