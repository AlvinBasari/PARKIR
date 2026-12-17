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
        $query = Setoran::with(['jukir', 'lokasiParkir', 'staf']);

        // Pencarian multi-field
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('catatan', 'like', "%{$search}%")
                  ->orWhereHas('jukir', function($jq) use ($search) {
                      $jq->where('nama_lengkap', 'like', "%{$search}%")
                         ->orWhere('kode_jukir', 'like', "%{$search}%")
                         ->orWhere('nik', 'like', "%{$search}%");
                  })
                  ->orWhereHas('lokasiParkir', function($lq) use ($search) {
                      $lq->where('nama_lokasi', 'like', "%{$search}%")
                         ->orWhere('alamat', 'like', "%{$search}%")
                         ->orWhere('kecamatan', 'like', "%{$search}%");
                  });
            });
        }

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
            $query->whereDate('tanggal_setoran', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_setoran', '<=', $request->sampai);
        }

        // Pengurutan (Sorting)
        $sort = $request->input('sort', 'latest');
        if ($sort === 'oldest') {
            $query->orderBy('tanggal_setoran', 'asc');
        } elseif ($sort === 'nominal_desc') {
            $query->orderByDesc('jumlah');
        } elseif ($sort === 'nominal_asc') {
            $query->orderBy('jumlah', 'asc');
        } else {
            $query->latest('tanggal_setoran');
        }

        // Total akumulasi berdasarkan filter aktif (sebelum paginasi)
        $total = (clone $query)->sum('jumlah');

        // Paginasi Dinamis (default 5 agar interaktif dan navigasi halaman aktif)
        $perPage = (int) $request->input('per_page', 5);
        if (!in_array($perPage, [5, 10, 25, 50])) {
            $perPage = 5;
        }

        $setorans = $query->paginate($perPage)->withQueryString();
        $jukirs   = Jukir::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        $lokasis  = LokasiParkir::where('is_active', true)->orderBy('nama_lokasi')->get();

        // Statistics Data
        $stats = [
            'total_keseluruhan' => Setoran::sum('jumlah'),
            'total_bulan_ini'   => Setoran::whereMonth('tanggal_setoran', date('m'))->whereYear('tanggal_setoran', date('Y'))->sum('jumlah'),
            'total_transaksi'   => Setoran::count(),
            'rata_rata'         => Setoran::average('jumlah') ?? 0,
            'setoran_tertinggi' => Setoran::max('jumlah') ?? 0,
            'jukir_aktif_setor' => Setoran::distinct('jukir_id')->count('jukir_id'),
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

        // Chart 2: Top 5 Lokasi Penghasil Retribusi
        $topLokasi = Setoran::select('lokasi_id', \DB::raw('SUM(jumlah) as total_nominal'), \DB::raw('COUNT(*) as total_transaksi'))
                            ->with('lokasiParkir')
                            ->groupBy('lokasi_id')
                            ->orderByDesc('total_nominal')
                            ->limit(5)
                            ->get();

        $chartLokasiLabels = $topLokasi->map(function($t) {
            return \Illuminate\Support\Str::limit($t->lokasiParkir->nama_lokasi ?? 'Lokasi #' . $t->lokasi_id, 18);
        })->toArray();
        $chartLokasiData = $topLokasi->pluck('total_nominal')->toArray();

        // Distribusi Periode (sebagai data pendukung)
        $distribusiPeriode = Setoran::toBase()
                                    ->select('periode', \DB::raw('COUNT(*) as total'))
                                    ->groupBy('periode')
                                    ->get();
            
        $chartPeriodeLabels = $distribusiPeriode->pluck('periode')->map(fn($p) => ucfirst($p))->toArray();
        $chartPeriodeData = $distribusiPeriode->pluck('total')->toArray();

        return view('setoran.index', compact(
            'setorans', 'jukirs', 'lokasis', 'total', 
            'stats', 'chartTrendLabels', 'chartTrendData', 
            'chartLokasiLabels', 'chartLokasiData',
            'chartPeriodeLabels', 'chartPeriodeData',
            'topLokasi'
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
