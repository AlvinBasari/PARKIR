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
        Schema::create('setorans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jukir_id')->constrained('jukirs');
            $table->foreignId('lokasi_id')->constrained('lokasi_parkirs');
            $table->foreignId('staf_id')->constrained('users');
            $table->decimal('jumlah', 12, 2);
            $table->date('tanggal_setoran');
            $table->enum('periode', ['harian', 'mingguan', 'bulanan']);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setorans');
    }
};
