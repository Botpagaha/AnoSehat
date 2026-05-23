<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_menu',
        'waktu_makan',
        'total_kalori',
        'total_protein',
        'total_karbohidrat',
        'total_lemak',
        'total_serat',
        'deskripsi',
    ];

    protected $casts = [
        'total_kalori'      => 'float',
        'total_protein'     => 'float',
        'total_karbohidrat' => 'float',
        'total_lemak'       => 'float',
        'total_serat'       => 'float',
    ];

    // ─── Helper ────────────────────────────────────────────

    /**
     * Hitung ulang total gizi dari semua bahan di menu_details,
     * lalu simpan ke kolom total_* di tabel menus.
     * Dipanggil setiap kali menu_detail ditambah/diubah/dihapus.
     */
    public function hitungUlangTotal(): void
    {
        $this->loadMissing('details');

        $this->update([
            'total_kalori'      => round($this->details->sum('kalori_porsi'), 2),
            'total_protein'     => round($this->details->sum('protein_porsi'), 2),
            'total_karbohidrat' => round($this->details->sum('karbohidrat_porsi'), 2),
            'total_lemak'       => round($this->details->sum('lemak_porsi'), 2),
            'total_serat'       => round($this->details->sum('serat_porsi'), 2),
        ]);
    }

    // ─── Relasi ────────────────────────────────────────────

    /**
     * Satu menu punya banyak baris detail bahan makanan
     */
    public function details()
    {
        return $this->hasMany(MenuDetail::class);
    }

    /**
     * Daftar makanan dalam menu ini (lewat pivot menu_details)
     */
    public function makanans()
    {
        return $this->belongsToMany(Makanan::class, 'menu_details')
                    ->withPivot('porsi', 'satuan',
                                'kalori_porsi', 'protein_porsi',
                                'karbohidrat_porsi', 'lemak_porsi', 'serat_porsi')
                    ->withTimestamps();
    }

    /**
     * Satu menu bisa muncul di banyak rekomendasi
     */
    public function rekomendasi()
    {
        return $this->hasMany(Rekomendasi::class);
    }
}
