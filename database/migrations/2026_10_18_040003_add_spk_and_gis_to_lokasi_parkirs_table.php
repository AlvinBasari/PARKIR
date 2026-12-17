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
            $table->enum('kelas_jalan', ['arteri', 'kolektor', 'lingkungan'])->default('kolektor')->after('jenis_kendaraan');
            $table->double('jarak_fasum_meter')->nullable()->after('longitude');
            $table->foreignId('fasilitas_terdekat_id')->nullable()->after('jarak_fasum_meter')->constrained('fasilitas_publiks')->nullOnDelete();
            $table->integer('tingkat_aduan')->default(1)->after('fasilitas_terdekat_id'); // Skala 1 (Sangat Jarang) - 5 (Sangat Sering)
            $table->decimal('potensi_retribusi_harian', 12, 2)->nullable()->after('tingkat_aduan');
            $table->boolean('is_violating_buffer')->default(false)->after('potensi_retribusi_harian');
            
            // Kolom Hasil Perhitungan TOPSIS
            $table->double('skor_topsis')->nullable()->after('is_violating_buffer'); // Nilai preferensi V_i
            $table->integer('ranking_topsis')->nullable()->after('skor_topsis');
            $table->enum('rekomendasi_topsis', ['penertiban_segera', 'pengawasan_berkala', 'rekomendasi_mitra'])->nullable()->after('ranking_topsis');
            $table->text('catatan_rekomendasi')->nullable()->after('rekomendasi_topsis');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lokasi_parkirs', function (Blueprint $table) {
            $table->dropForeign(['fasilitas_terdekat_id']);
            $table->dropColumn([
                'kelas_jalan',
                'jarak_fasum_meter',
                'fasilitas_terdekat_id',
                'tingkat_aduan',
                'potensi_retribusi_harian',
                'is_violating_buffer',
                'skor_topsis',
                'ranking_topsis',
                'rekomendasi_topsis',
                'catatan_rekomendasi',
            ]);
        });
    }
};
