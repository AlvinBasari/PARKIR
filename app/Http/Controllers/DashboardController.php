<?php

namespace App\Http\Controllers;

use App\Models\Jukir;
use App\Models\LokasiParkir;
use App\Models\Setoran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function admin()
    {
        // Kartu Statistik Utama
        $stats = [
            'total_jukir'           => Jukir::count(),
            'jukir_aktif'           => Jukir::where('status', 'aktif')->count(),
            'jukir_mitra'           => Jukir::where('status', 'mitra_resmi')->count(),
            'total_lokasi'          => LokasiParkir::where('is_active', true)->count(),
            'total_setoran'         => Setoran::sum('jumlah'),
            'setoran_bulan_ini'     => Setoran::whereMonth('tanggal_setoran', now()->month)
                                          ->whereYear('tanggal_setoran', now()->year)
                                          ->sum('jumlah'),
            'total_staf'            => User::where('role', 'staf')->count(),
            'pending_approvals'     => LokasiParkir::where('status_verifikasi', 'menunggu_persetujuan')->count(),
            'spk_penertiban'        => LokasiParkir::where('rekomendasi_topsis', 'penertiban_segera')->count(),
            'spk_pengawasan'        => LokasiParkir::where('rekomendasi_topsis', 'pengawasan_berkala')->count(),
            'spk_mitra'             => LokasiParkir::where('rekomendasi_topsis', 'rekomendasi_mitra')->count(),
            'buffer_violations'     => LokasiParkir::where('is_violating_buffer', true)->count(),
            'lokasi_gis_mapped'     => LokasiParkir::whereNotNull('latitude')->whereNotNull('longitude')->count(),
        ];

        // Data Grafik: setoran 6 bulan terakhir (Kompatibel MySQL/MariaDB cPanel & SQLite lokal)
        $bulanExpr = DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', tanggal_setoran)"
            : "DATE_FORMAT(tanggal_setoran, '%Y-%m')";

        $setoranBulanan = Setoran::select(
                DB::raw("{$bulanExpr} as bulan"),
                DB::raw('SUM(jumlah) as total')
            )
            ->where('tanggal_setoran', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // Distribusi status jukir
        $statusJukir = Jukir::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        // Top 5 lokasi berdasarkan setoran
        $topLokasi = Setoran::select('lokasi_id', DB::raw('SUM(jumlah) as total'))
            ->with('lokasiParkir')
            ->groupBy('lokasi_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Top SPK TOPSIS (Prioritas Penertiban Teratas)
        $topSpkPenertiban = LokasiParkir::with('fasilitasTerdekat')
            ->where('is_active', true)
            ->whereNotNull('skor_topsis')
            ->orderBy('ranking_topsis')
            ->limit(4)
            ->get();

        // Setoran terbaru
        $setoranTerbaru = Setoran::with(['jukir', 'lokasiParkir', 'staf'])
            ->latest('tanggal_setoran')
            ->limit(6)
            ->get();

        // Pengajuan lokasi menunggu persetujuan
        $pendingLokasis = LokasiParkir::with('staf')
            ->where('status_verifikasi', 'menunggu_persetujuan')
            ->latest()
            ->limit(3)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'setoranBulanan',
            'statusJukir',
            'topLokasi',
            'topSpkPenertiban',
            'setoranTerbaru',
            'pendingLokasis'
        ));
    }

    public function staf()
    {
        $myJukirs  = Jukir::where('staf_id', auth()->id())->count();
        $mySetoran = Setoran::where('staf_id', auth()->id())->sum('jumlah');
        $mySetoranBulanIni = Setoran::where('staf_id', auth()->id())
            ->whereMonth('tanggal_setoran', now()->month)
            ->sum('jumlah');

        $setoranTerbaru = Setoran::where('staf_id', auth()->id())
            ->with(['jukir', 'lokasiParkir'])
            ->latest('tanggal_setoran')
            ->limit(5)
            ->get();

        return view('staf.dashboard', compact('myJukirs', 'mySetoran', 'mySetoranBulanIni', 'setoranTerbaru'));
    }
}
