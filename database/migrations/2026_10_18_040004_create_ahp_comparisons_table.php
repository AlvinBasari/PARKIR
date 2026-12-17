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
        Schema::create('ahp_comparisons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kriteria_1_id')->constrained('kriterias')->cascadeOnDelete();
            $table->foreignId('kriteria_2_id')->constrained('kriterias')->cascadeOnDelete();
            $table->double('nilai')->default(1.0); // Skala Saaty 1 - 9 (atau 1/2, 1/3, dst)
            $table->timestamps();

            $table->unique(['kriteria_1_id', 'kriteria_2_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ahp_comparisons');
    }
};
