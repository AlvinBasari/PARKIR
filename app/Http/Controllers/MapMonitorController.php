<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\LokasiParkir;

class MapMonitorController extends Controller
{
    public function index()
    {
        $lokasis = LokasiParkir::with('jukirs')
            ->where('is_active', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        $stats = [
            'total_lokasi' => $lokasis->count(),
            'total_kapasitas' => $lokasis->sum('kapasitas'),
            'lokasi_motor' => $lokasis->where('jenis_kendaraan', 'motor')->count(),
            'lokasi_mobil' => $lokasis->where('jenis_kendaraan', 'mobil')->count(),
            'campuran' => $lokasis->where('jenis_kendaraan', 'campuran')->count(),
        ];

        return view('map.index', compact('lokasis', 'stats'));
    }
}
