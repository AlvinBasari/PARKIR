<?php

namespace App\Http\Controllers;

use App\Models\FasilitasPublik;
use App\Services\SpatialService;
use App\Services\TopsisService;
use Illuminate\Http\Request;

class FasilitasPublikController extends Controller
{
    /**
     * Tambah Fasilitas Umum baru (dari panel Admin)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_fasilitas'      => 'required|string|max:255',
            'kategori'            => 'required|in:stasiun,terminal,halte,pasar,mall,simpang,lainnya',
            'latitude'            => 'required|numeric|between:-90,90',
            'longitude'           => 'required|numeric|between:-180,180',
            'radius_buffer_meter' => 'required|integer|min:10|max:500',
            'alamat'              => 'nullable|string',
            'kecamatan'           => 'nullable|string|max:100',
        ]);

        $fasum = FasilitasPublik::create($validated);

        // Sinkronisasi ulang jarak buffer semua titik parkir & ranking SPK TOPSIS
        SpatialService::syncAllLocations();
        (new TopsisService())->calculate();

        return redirect()->route('lokasi.index', ['tab' => 'fasum'])
            ->with('success', "Fasilitas umum \"{$fasum->nama_fasilitas}\" (buffer {$fasum->radius_buffer_meter}m) berhasil ditambahkan dan zonasi buffer telah disinkronkan.");
    }

    /**
     * Perbarui data Fasilitas Umum (dari panel Admin)
     */
    public function update(Request $request, FasilitasPublik $fasilitasPublik)
    {
        $validated = $request->validate([
            'nama_fasilitas'      => 'required|string|max:255',
            'kategori'            => 'required|in:stasiun,terminal,halte,pasar,mall,simpang,lainnya',
            'latitude'            => 'required|numeric|between:-90,90',
            'longitude'           => 'required|numeric|between:-180,180',
            'radius_buffer_meter' => 'required|integer|min:10|max:500',
            'alamat'              => 'nullable|string',
            'kecamatan'           => 'nullable|string|max:100',
        ]);

        $fasilitasPublik->update($validated);

        // Sinkronisasi ulang jarak buffer & ranking TOPSIS
        SpatialService::syncAllLocations();
        (new TopsisService())->calculate();

        return redirect()->route('lokasi.index', ['tab' => 'fasum'])
            ->with('success', "Fasilitas umum \"{$fasilitasPublik->nama_fasilitas}\" berhasil diperbarui dan zonasi buffer telah disinkronkan.");
    }

    /**
     * Hapus data Fasilitas Umum
     */
    public function destroy(FasilitasPublik $fasilitasPublik)
    {
        $nama = $fasilitasPublik->nama_fasilitas;
        $fasilitasPublik->delete();

        // Sinkronisasi ulang jarak buffer & ranking TOPSIS
        SpatialService::syncAllLocations();
        (new TopsisService())->calculate();

        return redirect()->route('lokasi.index', ['tab' => 'fasum'])
            ->with('success', "Fasilitas umum \"{$nama}\" berhasil dihapus dan zonasi buffer telah diperbarui.");
    }
}
