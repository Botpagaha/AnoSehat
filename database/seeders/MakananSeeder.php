<?php

namespace Database\Seeders;

use App\Models\Makanan;
use Illuminate\Database\Seeder;

class MakananSeeder extends Seeder
{
    public function run(): void
    {
        // Semua nilai gizi per 100 gram
        $data = [

            // ── Karbohidrat ───────────────────────────────
            [
                'nama'        => 'Nasi Putih',
                'kategori'    => 'karbohidrat',
                'kalori'      => 175,
                'protein'     => 3.0,
                'karbohidrat' => 39.8,
                'lemak'       => 0.3,
                'serat'       => 0.3,
                'keterangan'  => 'Sumber karbohidrat utama',
            ],
            [
                'nama'        => 'Nasi Merah',
                'kategori'    => 'karbohidrat',
                'kalori'      => 149,
                'protein'     => 2.7,
                'karbohidrat' => 32.5,
                'lemak'       => 0.9,
                'serat'       => 1.8,
                'keterangan'  => 'Lebih tinggi serat dari nasi putih',
            ],
            [
                'nama'        => 'Ubi Jalar',
                'kategori'    => 'karbohidrat',
                'kalori'      => 86,
                'protein'     => 1.6,
                'karbohidrat' => 20.1,
                'lemak'       => 0.1,
                'serat'       => 3.0,
                'keterangan'  => 'Indeks glikemik rendah, kaya serat',
            ],
            [
                'nama'        => 'Kentang Rebus',
                'kategori'    => 'karbohidrat',
                'kalori'      => 77,
                'protein'     => 2.0,
                'karbohidrat' => 17.5,
                'lemak'       => 0.1,
                'serat'       => 2.2,
                'keterangan'  => 'Sumber kalium dan vitamin C',
            ],
            [
                'nama'        => 'Oatmeal',
                'kategori'    => 'karbohidrat',
                'kalori'      => 389,
                'protein'     => 16.9,
                'karbohidrat' => 66.3,
                'lemak'       => 6.9,
                'serat'       => 10.6,
                'keterangan'  => 'Sarapan sehat, tinggi serat larut',
            ],

            // ── Protein ───────────────────────────────────
            [
                'nama'        => 'Ayam Dada (tanpa kulit)',
                'kategori'    => 'protein',
                'kalori'      => 165,
                'protein'     => 31.0,
                'karbohidrat' => 0.0,
                'lemak'       => 3.6,
                'serat'       => 0.0,
                'keterangan'  => 'Protein tinggi, lemak rendah',
            ],
            [
                'nama'        => 'Ikan Salmon',
                'kategori'    => 'protein',
                'kalori'      => 208,
                'protein'     => 20.4,
                'karbohidrat' => 0.0,
                'lemak'       => 13.4,
                'serat'       => 0.0,
                'keterangan'  => 'Kaya omega-3 dan protein',
            ],
            [
                'nama'        => 'Telur Ayam',
                'kategori'    => 'protein',
                'kalori'      => 155,
                'protein'     => 12.6,
                'karbohidrat' => 1.1,
                'lemak'       => 10.6,
                'serat'       => 0.0,
                'keterangan'  => 'Sumber protein lengkap',
            ],
            [
                'nama'        => 'Tahu',
                'kategori'    => 'protein',
                'kalori'      => 76,
                'protein'     => 8.0,
                'karbohidrat' => 1.9,
                'lemak'       => 4.2,
                'serat'       => 0.3,
                'keterangan'  => 'Protein nabati, rendah kalori',
            ],
            [
                'nama'        => 'Tempe',
                'kategori'    => 'protein',
                'kalori'      => 193,
                'protein'     => 18.5,
                'karbohidrat' => 9.4,
                'lemak'       => 10.8,
                'serat'       => 1.4,
                'keterangan'  => 'Probiotik alami, protein tinggi',
            ],
            [
                'nama'        => 'Ikan Tuna Rebus',
                'kategori'    => 'protein',
                'kalori'      => 132,
                'protein'     => 28.0,
                'karbohidrat' => 0.0,
                'lemak'       => 1.0,
                'serat'       => 0.0,
                'keterangan'  => 'Sangat rendah lemak, protein tinggi',
            ],

            // ── Sayuran ───────────────────────────────────
            [
                'nama'        => 'Bayam',
                'kategori'    => 'sayuran',
                'kalori'      => 23,
                'protein'     => 2.9,
                'karbohidrat' => 3.6,
                'lemak'       => 0.4,
                'serat'       => 2.2,
                'keterangan'  => 'Tinggi zat besi dan vitamin K',
            ],
            [
                'nama'        => 'Brokoli',
                'kategori'    => 'sayuran',
                'kalori'      => 34,
                'protein'     => 2.8,
                'karbohidrat' => 6.6,
                'lemak'       => 0.4,
                'serat'       => 2.6,
                'keterangan'  => 'Antioksidan tinggi, vitamin C',
            ],
            [
                'nama'        => 'Wortel',
                'kategori'    => 'sayuran',
                'kalori'      => 41,
                'protein'     => 0.9,
                'karbohidrat' => 9.6,
                'lemak'       => 0.2,
                'serat'       => 2.8,
                'keterangan'  => 'Kaya beta-karoten (vitamin A)',
            ],
            [
                'nama'        => 'Kangkung Rebus',
                'kategori'    => 'sayuran',
                'kalori'      => 19,
                'protein'     => 2.6,
                'karbohidrat' => 3.1,
                'lemak'       => 0.2,
                'serat'       => 2.0,
                'keterangan'  => 'Sayuran lokal, rendah kalori',
            ],

            // ── Buah ──────────────────────────────────────
            [
                'nama'        => 'Pisang',
                'kategori'    => 'buah',
                'kalori'      => 89,
                'protein'     => 1.1,
                'karbohidrat' => 23.0,
                'lemak'       => 0.3,
                'serat'       => 2.6,
                'keterangan'  => 'Kaya kalium, energi cepat',
            ],
            [
                'nama'        => 'Apel',
                'kategori'    => 'buah',
                'kalori'      => 52,
                'protein'     => 0.3,
                'karbohidrat' => 14.0,
                'lemak'       => 0.2,
                'serat'       => 2.4,
                'keterangan'  => 'Rendah kalori, serat tinggi',
            ],
            [
                'nama'        => 'Pepaya',
                'kategori'    => 'buah',
                'kalori'      => 43,
                'protein'     => 0.5,
                'karbohidrat' => 11.0,
                'lemak'       => 0.3,
                'serat'       => 1.7,
                'keterangan'  => 'Enzim papain untuk pencernaan',
            ],

            // ── Lemak Sehat ───────────────────────────────
            [
                'nama'        => 'Alpukat',
                'kategori'    => 'lemak_sehat',
                'kalori'      => 160,
                'protein'     => 2.0,
                'karbohidrat' => 8.5,
                'lemak'       => 14.7,
                'serat'       => 6.7,
                'keterangan'  => 'Lemak tak jenuh, serat tinggi',
            ],
            [
                'nama'        => 'Kacang Almond',
                'kategori'    => 'lemak_sehat',
                'kalori'      => 579,
                'protein'     => 21.2,
                'karbohidrat' => 21.6,
                'lemak'       => 49.9,
                'serat'       => 12.5,
                'keterangan'  => 'Snack sehat, kaya vitamin E',
            ],
        ];

        foreach ($data as $item) {
            Makanan::create($item);
        }
    }
}
