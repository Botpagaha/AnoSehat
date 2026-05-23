<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('nama_menu');

            // Cocok untuk waktu makan apa
            $table->enum('waktu_makan', [
                'sarapan',
                'makan_siang',
                'makan_malam',
                'snack',
                'semua', // bisa kapan saja
            ])->default('semua');

            // Total nilai gizi — dihitung otomatis dari menu_details
            // Disimpan di sini agar tidak query ulang saat algoritma SAW
            $table->float('total_kalori')->default(0);
            $table->float('total_protein')->default(0);
            $table->float('total_karbohidrat')->default(0);
            $table->float('total_lemak')->default(0);
            $table->float('total_serat')->default(0);

            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
