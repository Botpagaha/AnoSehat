<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_kesehatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->integer('usia');                                              // tahun
            $table->float('berat_badan');                                        // kg
            $table->float('tinggi_badan');                                       // cm
            $table->enum('jenis_kelamin', ['laki-laki', 'perempuan']);

            // Tingkat aktivitas fisik harian
            $table->enum('aktivitas', [
                'rendah',        // tidak olahraga / kerja duduk
                'sedang',        // olahraga ringan 1-3x seminggu
                'tinggi',        // olahraga sedang 3-5x seminggu
                'sangat_tinggi', // olahraga berat / kerja fisik
            ]);

            // Tujuan diet
            $table->enum('tujuan', [
                'turun_berat',  // defisit kalori -500 kkal
                'jaga_berat',   // kalori sesuai TDEE
                'naik_berat',   // surplus kalori +300 kkal
            ]);

            // Hasil kalkulasi BMR + TDEE, disimpan agar tidak hitung ulang
            $table->float('kebutuhan_kalori')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_kesehatan');
    }
};
