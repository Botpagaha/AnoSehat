<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfilKesehatan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin ──────────────────────────────────────────
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@sistem.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // ── User Demo 1 — Laki-laki ingin turun berat ─────
        $user1 = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@gmail.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        $profil1 = ProfilKesehatan::create([
            'user_id'       => $user1->id,
            'usia'          => 28,
            'berat_badan'   => 80,
            'tinggi_badan'  => 172,
            'jenis_kelamin' => 'laki-laki',
            'aktivitas'     => 'sedang',
            'tujuan'        => 'turun_berat',
        ]);
        $profil1->kebutuhan_kalori = $profil1->hitungKebutuhanKalori();
        $profil1->save();

        // ── User Demo 2 — Perempuan ingin jaga berat ──────
        $user2 = User::create([
            'name'     => 'Siti Rahayu',
            'email'    => 'siti@gmail.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        $profil2 = ProfilKesehatan::create([
            'user_id'       => $user2->id,
            'usia'          => 24,
            'berat_badan'   => 55,
            'tinggi_badan'  => 160,
            'jenis_kelamin' => 'perempuan',
            'aktivitas'     => 'rendah',
            'tujuan'        => 'jaga_berat',
        ]);
        $profil2->kebutuhan_kalori = $profil2->hitungKebutuhanKalori();
        $profil2->save();
    }
}
