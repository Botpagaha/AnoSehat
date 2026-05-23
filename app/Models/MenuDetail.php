<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_id',
        'makanan_id',
        'porsi',
        'satuan',
        'kalori_porsi',
        'protein_porsi',
        'karbohidrat_porsi',
        'lemak_porsi',
        'serat_porsi',
    ];

    protected $casts = [
        'porsi'             => 'float',
        'kalori_porsi'      => 'float',
        'protein_porsi'     => 'float',
        'karbohidrat_porsi' => 'float',
        'lemak_porsi'       => 'float',
        'serat_porsi'       => 'float',
    ];

    // ─── Boot — hitung gizi otomatis ───────────────────────

    protected static function booted(): void
    {
        // Saat detail disimpan: hitung nilai gizi porsi otomatis
        static::saving(function (MenuDetail $detail) {
            $makanan = Makanan::find($detail->makanan_id);
            if ($makanan) {
                $rasio = $detail->porsi / 100;
                $detail->kalori_porsi      = round($makanan->kalori      * $rasio, 2);
                $detail->protein_porsi     = round($makanan->protein     * $rasio, 2);
                $detail->karbohidrat_porsi = round($makanan->karbohidrat * $rasio, 2);
                $detail->lemak_porsi       = round($makanan->lemak       * $rasio, 2);
                $detail->serat_porsi       = round($makanan->serat       * $rasio, 2);
            }
        });

        // Setelah disimpan atau dihapus: update total gizi di tabel menus
        static::saved(function (MenuDetail $detail) {
            $detail->menu->hitungUlangTotal();
        });

        static::deleted(function (MenuDetail $detail) {
            $detail->menu->hitungUlangTotal();
        });
    }

    // ─── Relasi ────────────────────────────────────────────

    /**
     * Detail ini milik satu menu
     */
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    /**
     * Detail ini merujuk ke satu makanan
     */
    public function makanan()
    {
        return $this->belongsTo(Makanan::class);
    }
}
