<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekomendasis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->foreignId('menu_id')
                  ->constrained('menus')
                  ->onDelete('cascade');

            // Hasil perhitungan algoritma SAW (0.0000 - 1.0000)
            $table->decimal('skor_saw', 8, 4);

            // Peringkat hasil SAW (1 = terbaik)
            $table->integer('peringkat')->default(1);

            $table->date('tanggal');
            $table->enum('waktu_makan', [
                'sarapan',
                'makan_siang',
                'makan_malam',
                'snack',
            ]);

            // Mencegah duplikasi rekomendasi di hari & waktu yang sama
            $table->unique(['user_id', 'menu_id', 'tanggal', 'waktu_makan']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekomendasis');
    }
};
