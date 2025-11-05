<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations (Menambahkan kolom nama perangkat desa ke tabel profil_desa).
     */
    public function up(): void
    {
        Schema::table('profil_desa', function (Blueprint $table) {
            // LEVEL ATAS
            $table->string('nama_hukum_tua')->nullable();
            $table->string('nama_sekretaris_desa')->nullable();
            $table->string('nama_bpd')->nullable();
            
            // KASIE
            $table->string('nama_kasie_pemerintahan')->nullable();
            $table->string('nama_kasie_pembangunan')->nullable();
            
            // KAUR
            $table->string('nama_kaur_keuangan')->nullable();
            $table->string('nama_kaur_umum')->nullable();
            
            // KEPALA JAGA
            $table->string('nama_kepala_jaga_1')->nullable();
            $table->string('nama_kepala_jaga_2')->nullable();
            $table->string('nama_kepala_jaga_3')->nullable();
            
            // MEWETENG JAGA
            $table->string('nama_meweteng_jaga_1')->nullable();
            $table->string('nama_meweteng_jaga_2')->nullable();
            $table->string('nama_meweteng_jaga_3')->nullable();
        });
    }

    /**
     * Reverse the migrations (Menghapus kolom jika rollback).
     */
    public function down(): void
    {
        Schema::table('profil_desa', function (Blueprint $table) {
            $table->dropColumn([
                'nama_hukum_tua', 'nama_sekretaris_desa', 'nama_bpd',
                'nama_kasie_pemerintahan', 'nama_kasie_pembangunan',
                'nama_kaur_keuangan', 'nama_kaur_umum',
                'nama_kepala_jaga_1', 'nama_kepala_jaga_2', 'nama_kepala_jaga_3',
                'nama_meweteng_jaga_1', 'nama_meweteng_jaga_2', 'nama_meweteng_jaga_3',
            ]);
        });
    }
};