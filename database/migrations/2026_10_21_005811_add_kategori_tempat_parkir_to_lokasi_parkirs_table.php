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
        Schema::table('lokasi_parkirs', function (Blueprint $table) {
            $table->enum('kategori_tempat_parkir', ['tepi_jalan', 'dalam_gedung', 'pelataran_usaha'])
                ->default('tepi_jalan')
                ->after('nama_lokasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lokasi_parkirs', function (Blueprint $table) {
            $table->dropColumn('kategori_tempat_parkir');
        });
    }
};
