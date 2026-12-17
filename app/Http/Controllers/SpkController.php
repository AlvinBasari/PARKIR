<?php

namespace App\Http\Controllers;

use App\Models\AhpComparison;
use App\Models\Kriteria;
use App\Models\LokasiParkir;
use App\Services\AhpService;
use App\Services\SpatialService;
use App\Services\TopsisService;
use Illuminate\Http\Request;

class SpkController extends Controller
{
    protected AhpService $ahpService;
    protected TopsisService $topsisService;

    public function __construct(AhpService $ahpService, TopsisService $topsisService)
    {
        $this->ahpService = $ahpService;
        $this->topsisService = $topsisService;
    }

    private function ensureAdmin(): void
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Akses Sistem Pendukung Keputusan (SPK) hanya untuk Admin.');
        }
    }

    /**
     * Halaman Dashboard Hasil Perangkingan TOPSIS
     */
    public function index()
    {
        $this->ensureAdmin();
        $kriterias = Kriteria::orderBy('urutan')->get();
        $lokasis = LokasiParkir::with('fasilitasTerdekat')
            ->where('is_active', true)
            ->whereNotNull('skor_topsis')
            ->orderBy('ranking_topsis')
            ->get();

        $stats = [
            'total_dianalisis' => $lokasis->count(),
            'prioritas_1' => $lokasis->where('rekomendasi_topsis', 'penertiban_segera')->count(),
            'prioritas_2' => $lokasis->where('rekomendasi_topsis', 'pengawasan_berkala')->count(),
            'prioritas_3' => $lokasis->where('rekomendasi_topsis', 'rekomendasi_mitra')->count(),
            'melanggar_buffer' => $lokasis->where('is_violating_buffer', true)->count(),
        ];

        return view('spk.index', compact('lokasis', 'kriterias', 'stats'));
    }

    /**
     * Halaman Matriks Perbandingan Berpasangan & Konsistensi AHP
     */
    public function ahp()
    {
        $this->ensureAdmin();
        $ahpResult = $this->ahpService->calculate();
        $kriterias = Kriteria::orderBy('urutan')->get();

        return view('spk.ahp', compact('ahpResult', 'kriterias'));
    }

    /**
     * Menyimpan perubahan nilai matriks AHP dari kuesioner pakar
     */
    public function updateAhp(Request $request)
    {
        $this->ensureAdmin();
        $comparisons = $request->input('comparisons', []);

        foreach ($comparisons as $key => $nilai) {
            [$id1, $id2] = explode('_', $key);
            if ($id1 != $id2) {
                AhpComparison::updateOrCreate(
                    ['kriteria_1_id' => $id1, 'kriteria_2_id' => $id2],
                    ['nilai' => (float) $nilai]
                );
            }
        }

        // Hitung ulang bobot AHP & ranking TOPSIS
        $this->ahpService->calculate();
        $this->topsisService->calculate();

        return redirect()->route('spk.ahp')->with('success', 'Matriks AHP berhasil diperbarui dan bobot kriteria telah dikalkulasi ulang.');
    }

    /**
     * Menjalankan ulang sinkronisasi spasial & perhitungan TOPSIS
     */
    public function recalculate()
    {
        $this->ensureAdmin();
        SpatialService::syncAllLocations();
        $this->ahpService->calculate();
        $this->topsisService->calculate();

        return redirect()->route('spk.index')->with('success', 'Analisis Spasial & Perhitungan TOPSIS berhasil dieksekusi ulang.');
    }
}
