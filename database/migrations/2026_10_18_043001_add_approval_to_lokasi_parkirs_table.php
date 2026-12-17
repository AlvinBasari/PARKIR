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
            $table->enum('status_verifikasi', ['menunggu_persetujuan', 'disetujui', 'ditolak'])->default('disetujui')->after('is_active');
            $table->foreignId('staf_id')->nullable()->after('status_verifikasi')->constrained('users')->nullOnDelete();
            $table->string('foto_lokasi')->nullable()->after('staf_id');
            $table->double('lebar_jalan_meter')->nullable()->after('foto_lokasi');
            $table->enum('kondisi_lalu_lintas', ['lancar', 'padat_merayap', 'macet_total'])->default('padat_merayap')->after('lebar_jalan_meter');
            $table->text('catatan_verifikasi')->nullable()->after('kondisi_lalu_lintas');
            $table->timestamp('tanggal_verifikasi')->nullable()->after('catatan_verifikasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lokasi_parkirs', function (Blueprint $table) {
            $table->dropForeign(['staf_id']);
            $table->dropColumn([
                'status_verifikasi',
                'staf_id',
                'foto_lokasi',
                'lebar_jalan_meter',
                'kondisi_lalu_lintas',
                'catatan_verifikasi',
                'tanggal_verifikasi',
            ]);
        });
    }
};
