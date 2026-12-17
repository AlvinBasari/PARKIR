<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aduan_masyarakats', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket', 30)->unique();
            $table->foreignId('lokasi_id')->nullable()->constrained('lokasi_parkirs')->nullOnDelete();
            $table->string('nama_pelapor', 120)->nullable();
            $table->string('kontak_pelapor', 60)->nullable();
            $table->enum('kategori_aduan', [
                'pungli_tarif',
                'parkir_liar',
                'kemacetan',
                'jukir_tidak_resmi',
                'meluber_fasum',
            ])->default('parkir_liar');
            $table->string('nama_lokasi_baru')->nullable();
            $table->text('alamat_kejadian')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('deskripsi');
            $table->string('foto_bukti')->nullable();
            $table->enum('status', ['masuk', 'diproses', 'selesai', 'ditolak'])->default('masuk');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aduan_masyarakats');
    }
};
