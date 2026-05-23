<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Makanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'kategori',
        'kalori',
        'protein',
        'karbohidrat',
        'lemak',
        'serat',
        'keterangan',
    ];

    protected $casts = [
        'kalori'      => 'float',
        'protein'     => 'float',
        'karbohidrat' => 'float',
        'lemak'       => 'float',
        'serat'       => 'float',
    ];

    // ─── Helper ────────────────────────────────────────────

    /**
     * Hitung nilai gizi berdasarkan porsi (gram) tertentu
     * Nilai di database per 100 gram
     */
    public function giziPerPorsi(float $porsiGram): array
    {
        $rasio = $porsiGram / 100;

        return [
            'kalori'      => round($this->kalori      * $rasio, 2),
            'protein'     => round($this->protein     * $rasio, 2),
            'karbohidrat' => round($this->karbohidrat * $rasio, 2),
            'lemak'       => round($this->lemak       * $rasio, 2),
            'serat'       => round($this->serat       * $rasio, 2),
        ];
    }

    // ─── Relasi ────────────────────────────────────────────

    /**
     * Satu makanan bisa masuk ke banyak menu (lewat menu_details)
     */
    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'menu_details')
                    ->withPivot('porsi', 'satuan',
                                'kalori_porsi', 'protein_porsi',
                                'karbohidrat_porsi', 'lemak_porsi', 'serat_porsi')
                    ->withTimestamps();
    }

    /**
     * Detail langsung dari tabel pivot
     */
    public function menuDetails()
    {
        return $this->hasMany(MenuDetail::class);
    }
}
