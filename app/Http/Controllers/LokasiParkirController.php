<?php

namespace App\Http\Controllers;

use App\Models\AduanMasyarakat;
use App\Models\FasilitasPublik;
use App\Models\LokasiParkir;
use App\Http\Requests\StoreLokasiParkirRequest;
use App\Http\Requests\UpdateLokasiParkirRequest;

class LokasiParkirController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $query = LokasiParkir::with(['jukirs', 'fasilitasTerdekat', 'staf']);
        
        // Pencarian multi-field (nama lokasi, alamat, kecamatan, kelurahan)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_lokasi', 'like', "%{$search}%")
                  ->orWhere('kecamatan', 'like', "%{$search}%")
                  ->orWhere('kelurahan', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        // Filter Status Verifikasi
        if ($request->filled('status_verifikasi')) {
            $query->where('status_verifikasi', $request->status_verifikasi);
        }

        // Filter Kecamatan
        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }

        // Filter Zona Buffer Fasilitas Publik
        if ($request->filled('buffer')) {
            if ($request->buffer === 'violating') {
                $query->where('is_violating_buffer', true);
            } elseif ($request->buffer === 'safe') {
                $query->where('is_violating_buffer', false);
            }
        }

        // Filter Jenis Kendaraan
        if ($request->filled('jenis_kendaraan')) {
            $query->where('jenis_kendaraan', $request->jenis_kendaraan);
        }

        // Filter Status Operasional
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active === '1');
        }

        // Pengurutan (Sorting)
        $sort = $request->input('sort', 'latest');
        if ($sort === 'spk') {
            $query->orderByRaw('ranking_topsis IS NULL, ranking_topsis ASC');
        } elseif ($sort === 'kapasitas') {
            $query->orderByDesc('kapasitas');
        } elseif ($sort === 'nama') {
            $query->orderBy('nama_lokasi', 'asc');
        } else {
            $query->latest();
        }

        // Paginasi dinamis (default 5 data per halaman agar pagination aktif dan mudah dinavigasi)
        $perPage = (int) $request->input('per_page', 5);
        if (!in_array($perPage, [5, 10, 25, 50])) {
            $perPage = 5;
        }

        $lokasis = $query->paginate($perPage)->withQueryString();

        // Chart Statistics Data & Comprehensive KPIs
        $stats = [
            'total'             => LokasiParkir::count(),
            'aktif'             => LokasiParkir::where('is_active', true)->count(),
            'nonaktif'          => LokasiParkir::where('is_active', false)->count(),
            'disetujui'         => LokasiParkir::where('status_verifikasi', 'disetujui')->count(),
            'pending'           => LokasiParkir::where('status_verifikasi', 'menunggu_persetujuan')->count(),
            'ditolak'           => LokasiParkir::where('status_verifikasi', 'ditolak')->count(),
            'buffer_violations' => LokasiParkir::where('is_violating_buffer', true)->count(),
            'gis_mapped'        => LokasiParkir::whereNotNull('latitude')->whereNotNull('longitude')->count(),
            'total_kapasitas'   => LokasiParkir::sum('kapasitas'),
        ];

        // List Kecamatan untuk filter dropdown
        $listKecamatan = LokasiParkir::whereNotNull('kecamatan')
            ->where('kecamatan', '!=', '')
            ->where('kecamatan', '!=', 'x')
            ->distinct()
            ->orderBy('kecamatan')
            ->pluck('kecamatan');

        $chartKecamatan = LokasiParkir::select('kecamatan', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->whereNotNull('kecamatan')
            ->where('kecamatan', '!=', 'x')
            ->groupBy('kecamatan')
            ->pluck('total', 'kecamatan')
            ->toArray();

        $chartKendaraan = LokasiParkir::select('jenis_kendaraan', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('jenis_kendaraan')
            ->pluck('total', 'jenis_kendaraan')
            ->toArray();

        // Data Fasilitas Umum untuk tab Fasum (Zona Buffer)
        $fasumQuery = FasilitasPublik::withCount('lokasiParkirs');
        if ($request->filled('fasum_search')) {
            $fs = $request->fasum_search;
            $fasumQuery->where(function($q) use ($fs) {
                $q->where('nama_fasilitas', 'like', "%{$fs}%")
                  ->orWhere('alamat', 'like', "%{$fs}%")
                  ->orWhere('kecamatan', 'like', "%{$fs}%");
            });
        }
        if ($request->filled('fasum_kategori')) {
            $fasumQuery->where('kategori', $request->fasum_kategori);
        }
        $fasilitasPubliks = $fasumQuery->orderBy('nama_fasilitas')->get();
        $totalFasum = FasilitasPublik::count();

        // Data Aduan Masyarakat untuk tab Aduan Warga
        $aduans = AduanMasyarakat::with('lokasiParkir')->latest()->get();
        $totalAduanMasuk = AduanMasyarakat::where('status', 'masuk')->count();
        $activeTab = $request->input('tab', 'parkir');

        return view('lokasi.index', compact(
            'lokasis', 'stats', 'chartKecamatan', 'chartKendaraan', 'listKecamatan',
            'fasilitasPubliks', 'totalFasum', 'aduans', 'totalAduanMasuk', 'activeTab'
        ));
    }

    public function create()
    {
        return view('lokasi.create');
    }

    public function store(StoreLokasiParkirRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');
        LokasiParkir::create($data);
        return redirect()->route('lokasi.index')->with('success', 'Lokasi parkir berhasil ditambahkan.');
    }

    public function show(LokasiParkir $lokasiParkir)
    {
        $lokasiParkir->load(['jukirs', 'fasilitasTerdekat', 'staf', 'setorans.jukir']);
        return view('lokasi.show', compact('lokasiParkir'));
    }

    public function edit(LokasiParkir $lokasiParkir)
    {
        return view('lokasi.edit', compact('lokasiParkir'));
    }

    public function update(UpdateLokasiParkirRequest $request, LokasiParkir $lokasiParkir)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');
        $lokasiParkir->update($data);
        return redirect()->route('lokasi.index')->with('success', 'Data lokasi parkir berhasil diperbarui.');
    }

    public function destroy(LokasiParkir $lokasiParkir)
    {
        $lokasiParkir->update(['is_active' => !$lokasiParkir->is_active]);
        return redirect()->route('lokasi.index')->with('success', 'Status lokasi parkir berhasil diubah.');
    }

    /**
     * Supervisi Admin: Menampilkan daftar usulan lokasi dari staf lapangan
     */
    public function approvals()
    {
        $pendingLokasis = LokasiParkir::with(['staf', 'fasilitasTerdekat'])
            ->where('status_verifikasi', 'menunggu_persetujuan')
            ->latest()
            ->paginate(10);

        return view('lokasi.approvals', compact('pendingLokasis'));
    }

    /**
     * Supervisi Admin: ACC / Setujui usulan lokasi dari staf
     */
    public function approve($id)
    {
        $lokasi = LokasiParkir::findOrFail($id);
        $lokasi->update([
            'status_verifikasi' => 'disetujui',
            'status_alur' => 'disetujui',
            'is_active' => true,
            'tanggal_verifikasi' => now(),
        ]);

        // Sinkronisasi spasial dan hitung ulang SPK TOPSIS secara otomatis
        \App\Services\SpatialService::syncProximityAndBuffer($lokasi);
        (new \App\Services\TopsisService())->calculate();

        return redirect()->route('lokasi.approvals')->with('success', "Lokasi '{$lokasi->nama_lokasi}' berhasil disetujui (ACC) dan telah aktif di Peta GIS & SPK.");
    }

    /**
     * Supervisi Admin: Tolak usulan lokasi dari staf
     */
    public function reject(\Illuminate\Http\Request $request, $id)
    {
        $lokasi = LokasiParkir::findOrFail($id);
        $lokasi->update([
            'status_verifikasi' => 'ditolak',
            'status_alur' => 'ditolak',
            'is_active' => false,
            'catatan_verifikasi' => $request->input('catatan', 'Data survei tidak memenuhi kriteria regulasi Dishub.'),
            'tanggal_verifikasi' => now(),
        ]);

        return redirect()->route('lokasi.approvals')->with('success', "Pengajuan lokasi '{$lokasi->nama_lokasi}' telah ditolak.");
    }
}
