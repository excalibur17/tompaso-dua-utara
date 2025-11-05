<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations (Membuat tabel profil_desa dengan semua kolom).
     */
    public function up(): void
    {
        Schema::create('profil_desa', function (Blueprint $table) {
            $table->id();
            
            // --- KOLOM SEJARAH & VISI MISI ---
            $table->longText('sejarah_singkat')->nullable(); // Wajib untuk RichEditor
            $table->string('tahun_berdiri')->nullable();
            $table->longText('visi')->nullable();
            $table->longText('misi')->nullable(); // Wajib untuk RichEditor
            
            // --- KOLOM GEOGRAFIS ---
            $table->float('luas_wilayah')->nullable(); // Dalam hektar
            $table->integer('ketinggian_mdpl')->nullable();
            
            // --- KOLOM BATAS WILAYAH ---
            $table->text('batas_wilayah_utara')->nullable();
            $table->text('batas_wilayah_selatan')->nullable();
            $table->text('batas_wilayah_timur')->nullable();
            $table->text('batas_wilayah_barat')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations (Menghapus tabel).
     */
    public function down(): void
    {
        Schema::dropIfExists('profil_desa');
    }
};