<?php

namespace App\Http\Controllers;

use App\Models\Setoran;
use App\Models\Jukir;
use App\Models\LokasiParkir;
use App\Http\Requests\StoreSetoranRequest;
use App\Http\Requests\UpdateSetoranRequest;
use Illuminate\Http\Request;

class SetoranController extends Controller
{
    public function index(Request $request)
    {
        $query = Setoran::with(['jukir', 'lokasiParkir', 'staf'])->latest('tanggal_setoran');

        if ($request->filled('jukir_id')) {
            $query->where('jukir_id', $request->jukir_id);
        }
        if ($request->filled('lokasi_id')) {
            $query->where('lokasi_id', $request->lokasi_id);
        }
        if ($request->filled('periode')) {
            $query->where('periode', $request->periode);
        }
        if ($request->filled('dari')) {
            $query->where('tanggal_setoran', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->where('tanggal_setoran', '<=', $request->sampai);
        }

        $setorans = $query->paginate(15);
        $jukirs   = Jukir::where('status', 'aktif')->get();
        $lokasis  = LokasiParkir::where('is_active', true)->get();
        $total    = $query->sum('jumlah');

        // Statistics Data
        $stats = [
            'total_keseluruhan' => Setoran::sum('jumlah'),
            'total_bulan_ini'   => Setoran::whereMonth('tanggal_setoran', date('m'))->whereYear('tanggal_setoran', date('Y'))->sum('jumlah'),
            'total_transaksi'   => Setoran::count(),
            'rata_rata'         => Setoran::average('jumlah') ?? 0,
        ];

        // Chart 1: Trend Setoran 6 Bulan Terakhir
        $setoran6Bulan = Setoran::where('tanggal_setoran', '>=', now()->subMonths(5)->startOfMonth())
                                ->get()
                                ->groupBy(function($val) {
                                    return \Carbon\Carbon::parse($val->tanggal_setoran)->format('Y-m');
                                });
        
        $chartTrendLabels = [];
        $chartTrendData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $key = $month->format('Y-m');
            $chartTrendLabels[] = $month->translatedFormat('M Y');
            $chartTrendData[] = isset($setoran6Bulan[$key]) ? $setoran6Bulan[$key]->sum('jumlah') : 0;
        }

        // Chart 2: Distribusi Periode
        $distribusiPeriode = Setoran::toBase()
                                    ->select('periode', \DB::raw('COUNT(*) as total'))
                                    ->groupBy('periode')
                                    ->get();
            
        $chartPeriodeLabels = $distribusiPeriode->pluck('periode')->map(fn($p) => ucfirst($p))->toArray();
        $chartPeriodeData = $distribusiPeriode->pluck('total')->toArray();

        return view('setoran.index', compact(
            'setorans', 'jukirs', 'lokasis', 'total', 
            'stats', 'chartTrendLabels', 'chartTrendData', 
            'chartPeriodeLabels', 'chartPeriodeData'
        ));
    }

    public function create()
    {
        $jukirs  = Jukir::where('status', 'aktif')->with('lokasiParkir')->get();
        $lokasis = LokasiParkir::where('is_active', true)->get();
        return view('setoran.create', compact('jukirs', 'lokasis'));
    }

    public function store(StoreSetoranRequest $request)
    {
        $data = $request->validated();
        $data['staf_id'] = auth()->id();
        Setoran::create($data);
        return redirect()->route('setoran.index')->with('success', 'Setoran berhasil dicatat.');
    }

    public function show(Setoran $setoran)
    {
        $setoran->load(['jukir', 'lokasiParkir', 'staf']);
        return view('setoran.show', compact('setoran'));
    }

    public function edit(Setoran $setoran)
    {
        $jukirs  = Jukir::where('status', 'aktif')->with('lokasiParkir')->get();
        $lokasis = LokasiParkir::where('is_active', true)->get();
        return view('setoran.edit', compact('setoran', 'jukirs', 'lokasis'));
    }

    public function update(UpdateSetoranRequest $request, Setoran $setoran)
    {
        $setoran->update($request->validated());
        return redirect()->route('setoran.index')->with('success', 'Data setoran berhasil diperbarui.');
    }

    public function destroy(Setoran $setoran)
    {
        $setoran->delete();
        return redirect()->route('setoran.index')->with('success', 'Data setoran berhasil dihapus.');
    }
}
