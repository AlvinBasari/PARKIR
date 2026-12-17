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
            $table->string('sumber_data')->default('survei_lapangan')->after('is_active');
            // Status verifikasi diperluas: 'draft_laporan', 'ditugaskan', 'menunggu_persetujuan', 'disetujui', 'ditolak'
            // Gunakan string jika enum sebelumnya terbatas, atau ubah tipe
            $table->string('status_alur')->default('disetujui')->after('sumber_data');
            $table->json('draf_polygon_koordinat')->nullable()->after('polygon_koordinat');
            $table->text('instruksi_verifikasi')->nullable()->after('draf_polygon_koordinat');
            $table->timestamp('tanggal_penugasan')->nullable()->after('instruksi_verifikasi');
        });
    }

    public function down(): void
    {
        Schema::table('lokasi_parkirs', function (Blueprint $table) {
            $table->dropColumn([
                'sumber_data',
                'status_alur',
                'draf_polygon_koordinat',
                'instruksi_verifikasi',
                'tanggal_penugasan'
            ]);
        });
    }
};
