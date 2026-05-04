<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
$j = App\Models\Jukir::create([
    'nama_lengkap' => 'test_foto',
    'nik' => '1111222233334444',
    'no_hp' => '081234567890',
    'alamat' => 'Test',
    'lokasi_id' => 1,
    'staf_id' => 1,
    'status' => 'aktif',
    'foto' => 'foto-jukir/AhCnVkSV7DrI63B9B9NDgOzi2fKLbaOs6AfXcWQj.png'
]);
echo json_encode($j);
