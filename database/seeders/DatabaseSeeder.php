<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting — sesuai relasi foreign key
        $this->call([
            UserSeeder::class,    // users + profil_kesehatan
            MakananSeeder::class, // makanans
            MenuSeeder::class,    // menus + menu_details (total gizi otomatis terhitung)
        ]);

        $this->command->info('✓ Seeder selesai!');
        $this->command->table(
            ['Tabel', 'Jumlah Data'],
            [
                ['users',             \App\Models\User::count()],
                ['profil_kesehatan',  \App\Models\ProfilKesehatan::count()],
                ['makanans',          \App\Models\Makanan::count()],
                ['menus',             \App\Models\Menu::count()],
                ['menu_details',      \App\Models\MenuDetail::count()],
            ]
        );
    }
}
