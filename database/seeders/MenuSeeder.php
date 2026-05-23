<?php

namespace Database\Seeders;

use App\Models\Makanan;
use App\Models\Menu;
use App\Models\MenuDetail;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua makanan agar mudah dicari by nama
        $makanan = Makanan::all()->keyBy('nama');

        // ── Menu 1: Sarapan Sehat ─────────────────────────
        $menu1 = Menu::create([
            'nama_menu'   => 'Sarapan Sehat Bergizi',
            'waktu_makan' => 'sarapan',
            'deskripsi'   => 'Kombinasi oatmeal, telur, dan buah untuk energi pagi hari',
        ]);
        MenuDetail::create(['menu_id' => $menu1->id, 'makanan_id' => $makanan['Oatmeal']->id,    'porsi' => 80,  'satuan' => 'gram']);
        MenuDetail::create(['menu_id' => $menu1->id, 'makanan_id' => $makanan['Telur Ayam']->id, 'porsi' => 100, 'satuan' => 'gram']);
        MenuDetail::create(['menu_id' => $menu1->id, 'makanan_id' => $makanan['Pisang']->id,     'porsi' => 100, 'satuan' => 'gram']);

        // ── Menu 2: Makan Siang Diet ──────────────────────
        $menu2 = Menu::create([
            'nama_menu'   => 'Makan Siang Diet Seimbang',
            'waktu_makan' => 'makan_siang',
            'deskripsi'   => 'Nasi merah, ayam panggang, dan sayuran hijau',
        ]);
        MenuDetail::create(['menu_id' => $menu2->id, 'makanan_id' => $makanan['Nasi Merah']->id,           'porsi' => 150, 'satuan' => 'gram']);
        MenuDetail::create(['menu_id' => $menu2->id, 'makanan_id' => $makanan['Ayam Dada (tanpa kulit)']->id, 'porsi' => 120, 'satuan' => 'gram']);
        MenuDetail::create(['menu_id' => $menu2->id, 'makanan_id' => $makanan['Brokoli']->id,              'porsi' => 100, 'satuan' => 'gram']);
        MenuDetail::create(['menu_id' => $menu2->id, 'makanan_id' => $makanan['Wortel']->id,               'porsi' => 50,  'satuan' => 'gram']);

        // ── Menu 3: Makan Malam Ringan ────────────────────
        $menu3 = Menu::create([
            'nama_menu'   => 'Makan Malam Ringan',
            'waktu_makan' => 'makan_malam',
            'deskripsi'   => 'Ikan tuna, tahu, dan sayuran — rendah kalori untuk malam hari',
        ]);
        MenuDetail::create(['menu_id' => $menu3->id, 'makanan_id' => $makanan['Ikan Tuna Rebus']->id, 'porsi' => 100, 'satuan' => 'gram']);
        MenuDetail::create(['menu_id' => $menu3->id, 'makanan_id' => $makanan['Tahu']->id,            'porsi' => 150, 'satuan' => 'gram']);
        MenuDetail::create(['menu_id' => $menu3->id, 'makanan_id' => $makanan['Bayam']->id,           'porsi' => 100, 'satuan' => 'gram']);
        MenuDetail::create(['menu_id' => $menu3->id, 'makanan_id' => $makanan['Kentang Rebus']->id,   'porsi' => 100, 'satuan' => 'gram']);

        // ── Menu 4: Menu Tinggi Protein ───────────────────
        $menu4 = Menu::create([
            'nama_menu'   => 'Menu Tinggi Protein',
            'waktu_makan' => 'makan_siang',
            'deskripsi'   => 'Cocok untuk yang ingin membentuk otot atau naik berat badan',
        ]);
        MenuDetail::create(['menu_id' => $menu4->id, 'makanan_id' => $makanan['Nasi Putih']->id,          'porsi' => 200, 'satuan' => 'gram']);
        MenuDetail::create(['menu_id' => $menu4->id, 'makanan_id' => $makanan['Ayam Dada (tanpa kulit)']->id, 'porsi' => 150, 'satuan' => 'gram']);
        MenuDetail::create(['menu_id' => $menu4->id, 'makanan_id' => $makanan['Telur Ayam']->id,          'porsi' => 100, 'satuan' => 'gram']);
        MenuDetail::create(['menu_id' => $menu4->id, 'makanan_id' => $makanan['Tempe']->id,               'porsi' => 100, 'satuan' => 'gram']);

        // ── Menu 5: Menu Vegetarian ───────────────────────
        $menu5 = Menu::create([
            'nama_menu'   => 'Menu Vegetarian Seimbang',
            'waktu_makan' => 'semua',
            'deskripsi'   => 'Bebas daging, tetap bergizi dengan tempe, tahu, dan sayuran',
        ]);
        MenuDetail::create(['menu_id' => $menu5->id, 'makanan_id' => $makanan['Nasi Merah']->id,  'porsi' => 150, 'satuan' => 'gram']);
        MenuDetail::create(['menu_id' => $menu5->id, 'makanan_id' => $makanan['Tempe']->id,       'porsi' => 100, 'satuan' => 'gram']);
        MenuDetail::create(['menu_id' => $menu5->id, 'makanan_id' => $makanan['Tahu']->id,        'porsi' => 100, 'satuan' => 'gram']);
        MenuDetail::create(['menu_id' => $menu5->id, 'makanan_id' => $makanan['Kangkung Rebus']->id,'porsi'=> 100, 'satuan' => 'gram']);
        MenuDetail::create(['menu_id' => $menu5->id, 'makanan_id' => $makanan['Wortel']->id,      'porsi' => 50,  'satuan' => 'gram']);

        // ── Menu 6: Snack Sehat ───────────────────────────
        $menu6 = Menu::create([
            'nama_menu'   => 'Snack Sehat Sore',
            'waktu_makan' => 'snack',
            'deskripsi'   => 'Camilan bergizi untuk menahan lapar di antara makan besar',
        ]);
        MenuDetail::create(['menu_id' => $menu6->id, 'makanan_id' => $makanan['Apel']->id,          'porsi' => 150, 'satuan' => 'gram']);
        MenuDetail::create(['menu_id' => $menu6->id, 'makanan_id' => $makanan['Kacang Almond']->id,  'porsi' => 30,  'satuan' => 'gram']);
        MenuDetail::create(['menu_id' => $menu6->id, 'makanan_id' => $makanan['Alpukat']->id,        'porsi' => 80,  'satuan' => 'gram']);
    }
}
