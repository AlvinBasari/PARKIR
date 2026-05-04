<?php

namespace App\Http\Controllers;

use App\Models\Jukir;
use App\Models\LokasiParkir;
use App\Http\Requests\StoreJukirRequest;
use App\Http\Requests\UpdateJukirRequest;
use Illuminate\Http\Request;

class JukirController extends Controller
{
    public function index(Request $request)
    {
        $query = Jukir::with(['lokasiParkir', 'staf']);

        if ($request->filled('search')) {
            $query->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nik', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('lokasi_id')) {
            $query->where('lokasi_id', $request->lokasi_id);
        }

        $jukirs  = $query->latest()->paginate(10);
        $lokasis = LokasiParkir::where('is_active', true)->get();

        // Statistik
        $stats = [
            'total' => Jukir::count(),
            'aktif' => Jukir::where('status', 'aktif')->count(),
            'tidak_aktif' => Jukir::where('status', 'tidak_aktif')->count(),
            'prospek_mitra' => Jukir::where('status', 'prospek_mitra')->count(),
            'mitra_resmi' => Jukir::where('status', 'mitra_resmi')->count(),
        ];

        // Chart 1: Status Jukir (Aktif vs Tidak Aktif vs Prospek vs Mitra Resmi)
        $chartStatus = [
            'labels' => ['Aktif', 'Tidak Aktif', 'Prospek Mitra', 'Mitra Resmi'],
            'data' => [$stats['aktif'], $stats['tidak_aktif'], $stats['prospek_mitra'], $stats['mitra_resmi']]
        ];

        // Chart 2: Top 5 Lokasi Parkir dengan Jukir Terbanyak
        $topLokasi = Jukir::with('lokasiParkir')
            ->selectRaw('lokasi_id, count(*) as total')
            ->groupBy('lokasi_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(function ($j) {
                return [
                    'nama_lokasi' => $j->lokasiParkir ? $j->lokasiParkir->nama_lokasi : 'Tidak Diketahui',
                    'count' => $j->total
                ];
            });

        $chartLokasi = [
            'labels' => $topLokasi->pluck('nama_lokasi')->toArray(),
            'data' => $topLokasi->pluck('count')->toArray()
        ];

        return view('jukir.index', compact('jukirs', 'lokasis', 'stats', 'chartStatus', 'chartLokasi'));
    }

    public function create()
    {
        $lokasis = LokasiParkir::where('is_active', true)->get();
        $stafs = \App\Models\User::whereIn('role', ['admin', 'staf'])->get();
        return view('jukir.create', compact('lokasis', 'stafs'));
    }

    public function store(StoreJukirRequest $request)
    {
        $data = $request->validated();
        
        do {
            $kode = 'JKR-' . strtoupper(\Illuminate\Support\Str::random(6));
        } while (Jukir::where('kode_jukir', $kode)->exists());
        
        $data['kode_jukir'] = $kode;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-jukir', 'public');
        }

        Jukir::create($data);
        return redirect()->route('jukir.index')->with('success', 'Data jukir berhasil ditambahkan.');
    }

    public function show(Jukir $jukir)
    {
        $jukir->load(['lokasiParkir', 'staf', 'setorans']);
        return view('jukir.show', compact('jukir'));
    }

    public function edit(Jukir $jukir)
    {
        $lokasis = LokasiParkir::where('is_active', true)->get();
        $stafs = \App\Models\User::whereIn('role', ['admin', 'staf'])->get();
        return view('jukir.edit', compact('jukir', 'lokasis', 'stafs'));
    }

    public function update(UpdateJukirRequest $request, Jukir $jukir)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($jukir->foto) {
                \Storage::disk('public')->delete($jukir->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto-jukir', 'public');
        }

        $jukir->update($data);
        return redirect()->route('jukir.index')->with('success', 'Data jukir berhasil diperbarui.');
    }

    public function destroy(Jukir $jukir)
    {
        $status = $jukir->status === 'aktif' ? 'tidak_aktif' : 'aktif';
        $jukir->update(['status' => $status]);
        return redirect()->route('jukir.index')->with('success', 'Status jukir berhasil diubah.');
    }

    public function printCard(Jukir $jukir)
    {
        $jukir->load(['lokasiParkir', 'staf']);
        return view('jukir.card', compact('jukir'));
    }
}
