<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations (Menambahkan kolom foto perangkat desa ke tabel profil_desa).
     */
    public function up(): void
    {
        Schema::table('profil_desa', function (Blueprint $table) {
            // LEVEL ATAS
            $table->string('foto_hukum_tua')->nullable();
            $table->string('foto_sekretaris_desa')->nullable();
            $table->string('foto_bpd')->nullable();
            
            // KASIE
            $table->string('foto_kasie_pemerintahan')->nullable();
            $table->string('foto_kasie_pembangunan')->nullable();
            
            // KAUR
            $table->string('foto_kaur_keuangan')->nullable();
            $table->string('foto_kaur_umum')->nullable();
            
            // KEPALA JAGA
            $table->string('foto_kepala_jaga_1')->nullable();
            $table->string('foto_kepala_jaga_2')->nullable();
            $table->string('foto_kepala_jaga_3')->nullable();
            
            // MEWETENG JAGA
            $table->string('foto_meweteng_jaga_1')->nullable();
            $table->string('foto_meweteng_jaga_2')->nullable();
            $table->string('foto_meweteng_jaga_3')->nullable();
        });
    }

    /**
     * Reverse the migrations (Menghapus kolom jika rollback).
     */
    public function down(): void
    {
        Schema::table('profil_desa', function (Blueprint $table) {
            $table->dropColumn([
                'foto_hukum_tua', 'foto_sekretaris_desa', 'foto_bpd',
                'foto_kasie_pemerintahan', 'foto_kasie_pembangunan',
                'foto_kaur_keuangan', 'foto_kaur_umum',
                'foto_kepala_jaga_1', 'foto_kepala_jaga_2', 'foto_kepala_jaga_3',
                'foto_meweteng_jaga_1', 'foto_meweteng_jaga_2', 'foto_meweteng_jaga_3',
            ]);
        });
    }
};