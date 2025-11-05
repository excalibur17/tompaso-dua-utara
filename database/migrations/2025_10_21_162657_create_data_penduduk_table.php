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
        Schema::create('data_penduduk', function (Blueprint $table) {
            $table->id();
            
            // Kolom yang ditambahkan untuk memperbaiki error
            $table->year('tahun_data')->unique(); // Tahun data (e.g., 2024), harus unik
            $table->integer('total_penduduk')->default(0);
            $table->integer('kepala_keluarga')->default(0);
            $table->integer('pria')->default(0);
            $table->integer('wanita')->default(0);
            // Kolom JSON untuk data rinci (pekerjaan, pendidikan, dll)
            $table->json('data_rinci')->nullable(); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_penduduk');
    }
};