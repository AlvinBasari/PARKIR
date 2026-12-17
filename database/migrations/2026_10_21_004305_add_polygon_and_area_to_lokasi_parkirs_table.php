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
            $table->double('luas_area_meter')->nullable()->after('lebar_jalan_meter');
            $table->longText('polygon_koordinat')->nullable()->after('luas_area_meter');
            $table->string('metode_survei', 50)->default('manual')->after('polygon_koordinat'); // 'manual', 'polygon_gps', 'single_gps'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lokasi_parkirs', function (Blueprint $table) {
            $table->dropColumn(['luas_area_meter', 'polygon_koordinat', 'metode_survei']);
        });
    }
};
