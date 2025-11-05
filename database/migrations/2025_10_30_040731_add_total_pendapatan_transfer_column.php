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
        // Menambahkan kolom baru ke tabel 'apbdes'
        Schema::table('apbdes', function (Blueprint $table) {
            $table->bigInteger('total_pendapatan_transfer')->default(0)->after('silpa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Menghapus kolom jika rollback
        Schema::table('apbdes', function (Blueprint $table) {
            $table->dropColumn('total_pendapatan_transfer');
        });
    }
};