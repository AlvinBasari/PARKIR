<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LokasiParkirController;
use App\Http\Controllers\JukirController;
use App\Http\Controllers\SetoranController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MapMonitorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return app(\App\Http\Controllers\DashboardController::class)->admin();
    }
    return app(\App\Http\Controllers\DashboardController::class)->staf();
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('lokasi', LokasiParkirController::class)->parameters(['lokasi' => 'lokasiParkir']);
    Route::get('jukir/{jukir}/print-card', [JukirController::class, 'printCard'])->name('jukir.print-card');
    Route::resource('jukir', JukirController::class);
    Route::resource('setoran', SetoranController::class);
    Route::get('/map-monitor', [MapMonitorController::class, 'index'])->name('map.monitor');
    // Kelola Akun (Hanya Super Admin)
    // Proteksi role dilakukan di UserController __construct
    Route::resource('users', \App\Http\Controllers\UserController::class);
});

require __DIR__.'/auth.php';
