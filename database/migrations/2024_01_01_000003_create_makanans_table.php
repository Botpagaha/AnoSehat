<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('makanans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');

            // Kategori bahan makanan
            $table->enum('kategori', [
                'karbohidrat', // nasi, roti, kentang
                'protein',     // ayam, ikan, telur, tahu, tempe
                'sayuran',     // bayam, brokoli, wortel
                'buah',        // pisang, apel, jeruk
                'lemak_sehat', // alpukat, kacang-kacangan
                'lainnya',
            ]);

            // Nilai gizi per 100 gram
            $table->float('kalori');      // kkal
            $table->float('protein');     // gram
            $table->float('karbohidrat'); // gram
            $table->float('lemak');       // gram
            $table->float('serat')->default(0); // gram

            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('makanans');
    }
};
