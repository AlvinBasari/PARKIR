<?php

namespace App\Http\Controllers;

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
        $query = LokasiParkir::query();
        
        if ($request->filled('search')) {
            $query->where('nama_lokasi', 'like', '%' . $request->search . '%')
                  ->orWhere('kecamatan', 'like', '%' . $request->search . '%');
        }

        $lokasis = $query->paginate(10);

        // Chart Statistics Data
        $stats = [
            'total' => \App\Models\LokasiParkir::count(),
            'aktif' => \App\Models\LokasiParkir::where('is_active', true)->count(),
            'nonaktif' => \App\Models\LokasiParkir::where('is_active', false)->count(),
        ];

        $chartKecamatan = \App\Models\LokasiParkir::select('kecamatan', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('kecamatan')
            ->pluck('total', 'kecamatan')
            ->toArray();

        $chartKendaraan = \App\Models\LokasiParkir::select('jenis_kendaraan', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('jenis_kendaraan')
            ->pluck('total', 'jenis_kendaraan')
            ->toArray();

        return view('lokasi.index', compact('lokasis', 'stats', 'chartKecamatan', 'chartKendaraan'));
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
}
