<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('potensi_desa', function (Blueprint $table) {
            $table->id();
            
            // --- INI ADALAH KOLOM YANG DITAMBAHKAN ---
            $table->string('jenis_potensi'); // cth: 'Pertanian', 'Ekowisata', 'UMKM'
            $table->string('nama_potensi');  // cth: 'Luas Lahan', 'Irigasi', 'Akses'
            $table->text('keterangan');      // cth: '± 128 Hektar (Sawah & Perkebunan)'
            // ------------------------------------------

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('potensi_desa');
    }
};