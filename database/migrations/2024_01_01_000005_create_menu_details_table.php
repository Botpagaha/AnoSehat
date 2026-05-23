<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel pivot antara menus dan makanans
        // Menyimpan berapa porsi tiap bahan dalam satu menu
        Schema::create('menu_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('menu_id')
                  ->constrained('menus')
                  ->onDelete('cascade');

            $table->foreignId('makanan_id')
                  ->constrained('makanans')
                  ->onDelete('cascade');

            $table->float('porsi');               // jumlah porsi, misal: 150
            $table->string('satuan')->default('gram'); // gram / buah / sendok

            // Nilai gizi bahan ini dalam porsi tersebut
            // = (nilai_per_100g / 100) * porsi
            // Disimpan agar query SAW tidak berat
            $table->float('kalori_porsi')->default(0);
            $table->float('protein_porsi')->default(0);
            $table->float('karbohidrat_porsi')->default(0);
            $table->float('lemak_porsi')->default(0);
            $table->float('serat_porsi')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_details');
    }
};
