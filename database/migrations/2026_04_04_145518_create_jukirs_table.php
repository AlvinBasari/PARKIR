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
        Schema::create('jukirs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('nik', 16);
            $table->string('no_hp', 15);
            $table->text('alamat');
            $table->foreignId('lokasi_id')->constrained('lokasi_parkirs');
            $table->string('foto')->nullable();
            $table->enum('status', ['aktif', 'tidak_aktif', 'prospek_mitra', 'mitra_resmi']);
            $table->foreignId('staf_id')->constrained('users');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jukirs');
    }
};
