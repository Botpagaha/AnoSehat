<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilKesehatan extends Model
{
    use HasFactory;

    protected $table = 'profil_kesehatan';

    protected $fillable = [
        'user_id',
        'usia',
        'berat_badan',
        'tinggi_badan',
        'jenis_kelamin',
        'aktivitas',
        'tujuan',
        'kebutuhan_kalori',
    ];

    protected $casts = [
        'berat_badan'      => 'float',
        'tinggi_badan'     => 'float',
        'kebutuhan_kalori' => 'float',
    ];

    // ─── Kalkulasi BMR + TDEE ──────────────────────────────

    /**
     * Hitung kebutuhan kalori harian menggunakan rumus Mifflin-St Jeor.
     * Dipanggil otomatis saat profil disimpan.
     */
    public function hitungKebutuhanKalori(): float
    {
        // BMR — Basal Metabolic Rate
        if ($this->jenis_kelamin === 'laki-laki') {
            $bmr = (10 * $this->berat_badan)
                 + (6.25 * $this->tinggi_badan)
                 - (5 * $this->usia)
                 + 5;
        } else {
            $bmr = (10 * $this->berat_badan)
                 + (6.25 * $this->tinggi_badan)
                 - (5 * $this->usia)
                 - 161;
        }

        // TDEE — Total Daily Energy Expenditure (BMR × faktor aktivitas)
        $faktorAktivitas = match ($this->aktivitas) {
            'rendah'        => 1.2,
            'sedang'        => 1.375,
            'tinggi'        => 1.55,
            'sangat_tinggi' => 1.725,
            default         => 1.2,
        };

        $tdee = $bmr * $faktorAktivitas;

        // Sesuaikan dengan tujuan diet
        $kebutuhan = match ($this->tujuan) {
            'turun_berat' => $tdee - 500, // defisit kalori
            'naik_berat'  => $tdee + 300, // surplus kalori
            default       => $tdee,       // jaga berat badan
        };

        return round($kebutuhan, 2);
    }

    /**
     * Hitung IMT (Indeks Massa Tubuh) untuk tampilan dashboard
     */
    public function hitungIMT(): float
    {
        $tinggMeter = $this->tinggi_badan / 100;
        return round($this->berat_badan / ($tinggMeter * $tinggMeter), 2);
    }

    /**
     * Kategori IMT: Kurus / Normal / Gemuk / Obesitas
     */
    public function kategoriIMT(): string
    {
        $imt = $this->hitungIMT();
        return match (true) {
            $imt < 18.5 => 'Kurus',
            $imt < 25.0 => 'Normal',
            $imt < 30.0 => 'Gemuk',
            default     => 'Obesitas',
        };
    }

    // ─── Relasi ────────────────────────────────────────────

    /**
     * Profil kesehatan milik satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
