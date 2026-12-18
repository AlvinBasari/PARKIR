<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LokasiParkirController;
use App\Http\Controllers\JukirController;
use App\Http\Controllers\SetoranController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MapMonitorController;
use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

// Portal Publik Masyarakat (Tanpa Login)
Route::get('/', [PublicPortalController::class, 'index'])->name('public.portal');
Route::post('/aduan-masyarakat', [PublicPortalController::class, 'storeAduan'])->name('public.aduan.store');
Route::get('/api/public/cek-jukir', [PublicPortalController::class, 'cekJukir'])->name('public.cek-jukir');

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return app(\App\Http\Controllers\DashboardController::class)->admin();
    }
    return app(\App\Http\Controllers\StafLapanganController::class)->dashboard();
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Supervisi Admin: Persetujuan Pengajuan Lokasi Parkir dari Staf
    Route::get('/lokasi/approvals', [\App\Http\Controllers\LokasiParkirController::class, 'approvals'])->name('lokasi.approvals');
    Route::post('/lokasi/{id}/approve', [\App\Http\Controllers\LokasiParkirController::class, 'approve'])->name('lokasi.approve');
    Route::post('/lokasi/{id}/reject', [\App\Http\Controllers\LokasiParkirController::class, 'reject'])->name('lokasi.reject');

    Route::resource('lokasi', LokasiParkirController::class)->parameters(['lokasi' => 'lokasiParkir']);

    // Kelola Fasilitas Umum (Zona Buffer) oleh Admin
    Route::post('/fasilitas-publik', [\App\Http\Controllers\FasilitasPublikController::class, 'store'])->name('fasum.store');
    Route::put('/fasilitas-publik/{fasilitasPublik}', [\App\Http\Controllers\FasilitasPublikController::class, 'update'])->name('fasum.update');
    Route::delete('/fasilitas-publik/{fasilitasPublik}', [\App\Http\Controllers\FasilitasPublikController::class, 'destroy'])->name('fasum.destroy');

    // Moderasi Aduan Masyarakat oleh Admin
    Route::patch('/aduan-masyarakat/{aduan}/status', [PublicPortalController::class, 'updateStatusAduan'])->name('aduan.update-status');
    Route::delete('/aduan-masyarakat/{aduan}', [PublicPortalController::class, 'destroyAduan'])->name('aduan.destroy');

    // PWA Mobile Khusus Staf Lapangan
    Route::get('/staf/dashboard', [\App\Http\Controllers\StafLapanganController::class, 'dashboard'])->name('staf.dashboard');
    Route::get('/staf/survei-lokasi', [\App\Http\Controllers\StafLapanganController::class, 'surveiForm'])->name('staf.survei.create');
    Route::post('/staf/survei-lokasi', [\App\Http\Controllers\StafLapanganController::class, 'storeSurvei'])->name('staf.survei.store');
    Route::post('/staf/survei-fasum', [\App\Http\Controllers\StafLapanganController::class, 'storeFasum'])->name('staf.fasum.store');
    Route::get('/staf/scanner', [\App\Http\Controllers\StafLapanganController::class, 'scanner'])->name('staf.scanner');
    Route::get('/staf/jukir-lookup/{kode}', [\App\Http\Controllers\StafLapanganController::class, 'jukirLookup'])->name('staf.jukir.lookup');
    Route::get('/staf/tarik-setoran', [\App\Http\Controllers\StafLapanganController::class, 'tarikSetoranForm'])->name('staf.tarik-setoran');
    Route::post('/staf/tarik-setoran', [\App\Http\Controllers\StafLapanganController::class, 'storeSetoran'])->name('staf.tarik-setoran.store');

    Route::get('jukir/{jukir}/print-card', [JukirController::class, 'printCard'])->name('jukir.print-card');
    Route::resource('jukir', JukirController::class);
    Route::resource('setoran', SetoranController::class);
    Route::get('/map-monitor', [MapMonitorController::class, 'index'])->name('map.monitor');
    Route::get('/pemetaan-awal', [MapMonitorController::class, 'kepler'])->name('map.kepler');
    Route::redirect('/map-kepler', '/pemetaan-awal', 301);
    Route::post('/pemetaan-awal/import', [MapMonitorController::class, 'importLaporan'])->name('map.kepler.import');
    Route::post('/pemetaan-awal/import-batch', [MapMonitorController::class, 'importBatch'])->name('map.kepler.import-batch');
    Route::post('/pemetaan-awal/save-custom-corridor', [MapMonitorController::class, 'saveCustomCorridor'])->name('map.kepler.save-custom-corridor');
    Route::post('/pemetaan-awal/{id}/delete-corridor', [MapMonitorController::class, 'deleteCorridor'])->name('map.kepler.delete-corridor');
    Route::post('/pemetaan-awal/{id}/delete-draft', [MapMonitorController::class, 'deleteDraft'])->name('map.kepler.delete-draft');
    Route::post('/pemetaan-awal/{id}/assign', [MapMonitorController::class, 'assignDraft'])->name('map.kepler.assign');
    
    // Modul SPK (AHP & TOPSIS)
    Route::get('/spk', [\App\Http\Controllers\SpkController::class, 'index'])->name('spk.index');
    Route::get('/spk/ahp', [\App\Http\Controllers\SpkController::class, 'ahp'])->name('spk.ahp');
    Route::post('/spk/ahp', [\App\Http\Controllers\SpkController::class, 'updateAhp'])->name('spk.ahp.update');
    Route::post('/spk/recalculate', [\App\Http\Controllers\SpkController::class, 'recalculate'])->name('spk.recalculate');

    // Kelola Akun (Hanya Super Admin)
    // Proteksi role dilakukan di UserController __construct
    Route::resource('users', \App\Http\Controllers\UserController::class);
});

require __DIR__.'/auth.php';
