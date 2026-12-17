<?php

namespace App\Http\Controllers;

use App\Models\FasilitasPublik;
use App\Models\LokasiParkir;
use App\Models\User;
use App\Services\SpatialService;
use Illuminate\Http\Request;

class MapMonitorController extends Controller
{
    public function index(Request $request)
    {
        $lokasis = LokasiParkir::with(['jukirs', 'fasilitasTerdekat'])
            ->where('is_active', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderByRaw('ranking_topsis IS NULL, ranking_topsis ASC')
            ->get();

        $fasilitas = FasilitasPublik::all();

        $stats = [
            'total_lokasi' => $lokasis->count(),
            'total_kapasitas' => $lokasis->sum('kapasitas'),
            'prioritas_1' => $lokasis->where('rekomendasi_topsis', 'penertiban_segera')->count(),
            'prioritas_2' => $lokasis->where('rekomendasi_topsis', 'pengawasan_berkala')->count(),
            'prioritas_3' => $lokasis->where('rekomendasi_topsis', 'rekomendasi_mitra')->count(),
            'pelanggaran_buffer' => $lokasis->where('is_violating_buffer', true)->count(),
            'total_fasum' => $fasilitas->count(),
        ];

        // Koordinat atau ID fokus jika diarahkan dari tautan tabel lokasi
        $focusLat = $request->input('lat');
        $focusLng = $request->input('lng');
        $focusId  = $request->input('id');

        return view('map.index', compact('lokasis', 'fasilitas', 'stats', 'focusLat', 'focusLng', 'focusId'));
    }

    private function ensureAdmin(): void
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Akses Pemetaan Awal & Disposisi hanya untuk Admin.');
        }
    }

    /**
     * Pemetaan Awal & Disposisi Laporan (Khusus Admin)
     */
    public function kepler()
    {
        $this->ensureAdmin();
        $lokasis = LokasiParkir::with(['jukirs', 'fasilitasTerdekat', 'setorans'])
            ->where('is_active', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->where(function($q) {
                $q->whereNull('sumber_data')
                  ->orWhere('sumber_data', '!=', 'rekap_laporan_masyarakat')
                  ->orWhere('status_alur', 'disetujui');
            })
            ->get();

        $fasilitas = FasilitasPublik::all();
        $stafs = User::where('role', 'staf')->get(['id', 'name', 'email']);

        // Data draf laporan yang belum diverifikasi atau masih ditugaskan (Alur 2)
        $drafts = LokasiParkir::with('staf')
            ->where('sumber_data', 'rekap_laporan_masyarakat')
            ->where('status_alur', '!=', 'disetujui')
            ->orderBy('id', 'desc')
            ->get();

        // Siapkan baris dataset CSV/JSON untuk Kepler.gl
        $keplerRows = [];
        foreach ($lokasis as $loc) {
            $keplerRows[] = [
                (int) $loc->id,
                $loc->nama_lokasi,
                $loc->kategori_label,
                (float) $loc->latitude,
                (float) $loc->longitude,
                (int) $loc->kapasitas,
                (float) ($loc->luas_m2 ?? ($loc->kapasitas * 15)),
                (int) $loc->jukirs->count(),
                (int) $loc->setorans->sum('jumlah_setor'),
                (float) ($loc->skor_topsis ?? 0),
                $loc->ranking_topsis ? "Peringkat #{$loc->ranking_topsis}" : "Belum Diranking",
                $loc->rekomendasi_topsis ? ucwords(str_replace('_', ' ', $loc->rekomendasi_topsis)) : "Normal",
                $loc->is_violating_buffer ? "Melanggar Buffer (<50m)" : "Aman / Legal",
                $loc->fasilitasTerdekat ? $loc->fasilitasTerdekat->nama_fasilitas : "-",
                $loc->jarak_ke_fasilitas ? round((float) $loc->jarak_ke_fasilitas) : 0,
                $loc->status_alur ?? 'disetujui'
            ];
        }

        return view('map.kepler', compact('keplerRows', 'lokasis', 'fasilitas', 'stafs', 'drafts'));
    }

    /**
     * Import Rekap Laporan Titik Parkir (Excel / CSV / Manual Input)
     * Otomatis membuat draf poligon awal (Pre-Mapping)
     */
    public function importLaporan(Request $request)
    {
        $this->ensureAdmin();
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'kategori_tempat_parkir' => 'required|in:tepi_jalan,pelataran_usaha,dalam_gedung',
            'staf_id' => 'nullable|exists:users,id',
            'instruksi_verifikasi' => 'nullable|string',
            'custom_polygon' => 'nullable|string', // JSON array jika admin gambar garis manual
        ]);

        $lat = (float) $request->latitude;
        $lng = (float) $request->longitude;
        $kategori = $request->kategori_tempat_parkir;

        // Gunakan custom polygon jika ada, atau biarkan null agar ditarik manual oleh Admin
        $drafPolygon = null;
        if ($request->filled('custom_polygon')) {
            $drafPolygon = json_decode($request->custom_polygon, true);
        }

        $statusAlur = $request->filled('staf_id') ? 'ditugaskan' : 'draft_laporan';

        $lokasi = LokasiParkir::create([
            'nama_lokasi' => $request->nama_lokasi,
            'alamat' => $request->alamat ?? $request->nama_lokasi,
            'kelurahan' => $request->kelurahan ?? 'Jatinegara',
            'kecamatan' => $request->kecamatan ?? 'Jakarta Timur',
            'latitude' => $lat,
            'longitude' => $lng,
            'kategori_tempat_parkir' => $kategori,
            'kelas_jalan' => 'kolektor',
            'jenis_kendaraan' => 'campuran',
            'kapasitas' => 0, // Belum diukur riil oleh staf
            'is_active' => true,
            'sumber_data' => 'rekap_laporan_masyarakat',
            'status_alur' => $statusAlur,
            'status_verifikasi' => 'menunggu_persetujuan',
            'staf_id' => $request->staf_id,
            'draf_polygon_koordinat' => $drafPolygon,
            'instruksi_verifikasi' => $request->instruksi_verifikasi ?? 'Harap verifikasi langsung ke lokasi, ukur batas kotak fisik parkiran, dan hitung kapasitas riilnya.',
            'tanggal_penugasan' => $request->filled('staf_id') ? now() : null,
        ]);

        return redirect()->back()->with('success', "Titik laporan \"{$lokasi->nama_lokasi}\" berhasil dicatat. Silakan tarik garis koridor di peta!");
    }

    /**
     * Disposisikan Draf Laporan ke Staf Tertentu
     */
    public function assignDraft(Request $request, $id)
    {
        $this->ensureAdmin();
        $request->validate([
            'staf_id' => 'required|exists:users,id',
            'instruksi_verifikasi' => 'nullable|string',
        ]);

        $lokasi = LokasiParkir::findOrFail($id);
        $lokasi->update([
            'staf_id' => $request->staf_id,
            'status_alur' => 'ditugaskan',
            'instruksi_verifikasi' => $request->instruksi_verifikasi ?? $lokasi->instruksi_verifikasi,
            'tanggal_penugasan' => now(),
        ]);

        return redirect()->back()->with('success', "Tugas verifikasi lapangan untuk \"{$lokasi->nama_lokasi}\" berhasil didisposisikan ke staf!");
    }

    /**
     * Import Rekap Laporan Batch / Banyak Lokasi Sekaligus (Excel / CSV)
     */
    public function importBatch(Request $request)
    {
        $this->ensureAdmin();
        $rows = $request->input('rows');
        if (is_string($rows)) {
            $rows = json_decode($rows, true);
        }

        if (empty($rows) || !is_array($rows)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Data baris Excel/CSV kosong atau tidak valid.'], 422);
            }
            return redirect()->back()->with('error', 'Data baris Excel/CSV kosong.');
        }

        $defaultStafId = $request->input('staf_id');
        $defaultInstruksi = $request->input('instruksi_verifikasi') ?? 'Harap verifikasi langsung ke lokasi, ukur batas kotak fisik parkiran, dan hitung kapasitas riilnya.';
        $statusAlur = !empty($defaultStafId) ? 'ditugaskan' : 'draft_laporan';

        $importedCount = 0;
        foreach ($rows as $item) {
            $nama = $item['nama_lokasi'] ?? $item['nama'] ?? $item['lokasi'] ?? null;
            $lat = isset($item['latitude']) ? (float) $item['latitude'] : (isset($item['lat']) ? (float) $item['lat'] : null);
            $lng = isset($item['longitude']) ? (float) $item['longitude'] : (isset($item['lng']) ? (float) $item['lng'] : null);

            if (empty($nama) || $lat === null || $lng === null) {
                continue;
            }

            // Normalisasi kategori tipologi
            $rawKategori = strtolower(trim($item['kategori'] ?? $item['kategori_tempat_parkir'] ?? $item['tipe'] ?? 'tepi_jalan'));
            $kategori = 'tepi_jalan';
            if (str_contains($rawKategori, 'minimarket') || str_contains($rawKategori, 'pelataran') || str_contains($rawKategori, 'ruko')) {
                $kategori = 'pelataran_usaha';
            } elseif (str_contains($rawKategori, 'gedung') || str_contains($rawKategori, 'off-street') || str_contains($rawKategori, 'mall')) {
                $kategori = 'dalam_gedung';
            }

            // Biarkan draf polygon null agar ditarik manual secara presisi oleh Admin di peta
            $drafPolygon = null;

            $lokasi = LokasiParkir::create([
                'nama_lokasi'            => $nama,
                'alamat'                 => $item['alamat'] ?? $nama,
                'kelurahan'              => $item['kelurahan'] ?? 'Jatinegara',
                'kecamatan'              => $item['kecamatan'] ?? 'Jakarta Timur',
                'latitude'               => $lat,
                'longitude'              => $lng,
                'kategori_tempat_parkir' => $kategori,
                'kelas_jalan'            => 'kolektor',
                'jenis_kendaraan'        => 'campuran',
                'kapasitas'              => 0,
                'is_active'              => true,
                'sumber_data'            => 'rekap_laporan_masyarakat',
                'status_alur'            => $statusAlur,
                'status_verifikasi'      => 'menunggu_persetujuan',
                'staf_id'                => $defaultStafId,
                'draf_polygon_koordinat' => null,
                'instruksi_verifikasi'   => $defaultInstruksi,
                'tanggal_penugasan'      => !empty($defaultStafId) ? now() : null,
            ]);

            SpatialService::syncProximityAndBuffer($lokasi);
            $importedCount++;
        }

        $msg = "Berhasil mengimpor {$importedCount} lokasi dari rekap Excel! Titik lokasi telah masuk dan siap untuk ditarik garis koridor manual oleh Admin di peta.";

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $msg, 'count' => $importedCount]);
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Hapus Garis Koridor Pre-Mapping (Kembali ke status Belum Ditarik Garis)
     */
    public function deleteCorridor(Request $request, $id)
    {
        $this->ensureAdmin();
        $lokasi = LokasiParkir::findOrFail($id);
        $lokasi->update([
            'draf_polygon_koordinat' => null
        ]);

        $msg = "Garis koridor untuk \"{$lokasi->nama_lokasi}\" berhasil dihapus. Status titik kembali menjadi 'Belum Ditarik Garis'.";

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }
        return redirect()->back()->with('success', $msg);
    }

    /**
     * Hapus Titik Draf Laporan
     */
    public function deleteDraft(Request $request, $id)
    {
        $this->ensureAdmin();
        $lokasi = LokasiParkir::findOrFail($id);
        $nama = $lokasi->nama_lokasi;
        $lokasi->delete();

        $msg = "Titik draf laporan \"{$nama}\" berhasil dihapus dari sistem.";

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }
        return redirect()->back()->with('success', $msg);
    }

    /**
     * Simpan Garis / Poligon Koridor Hasil Tarik Garis Peta (Drawing Tool)
     */
    public function saveCustomCorridor(Request $request)
    {
        $this->ensureAdmin();
        $request->validate([
            'draft_id'               => 'nullable|exists:lokasi_parkirs,id',
            'nama_lokasi'            => 'nullable|string|max:255',
            'alamat'                 => 'nullable|string',
            'kategori_tempat_parkir' => 'nullable|string',
            'polygon_koordinat'      => 'required',
            'staf_id'                => 'nullable|exists:users,id',
            'instruksi_verifikasi'   => 'nullable|string',
        ]);

        $coords = $request->polygon_koordinat;
        if (is_string($coords)) {
            $coords = json_decode($coords, true);
        }

        if (empty($coords) || !is_array($coords) || count($coords) < 3) {
            return response()->json(['success' => false, 'message' => 'Garis poligon minimal harus memiliki 3 titik sudut.'], 422);
        }

        // Hitung centroid (titik tengah) dari titik-titik yang ditarik
        $sumLat = 0; $sumLng = 0; $count = count($coords);
        foreach ($coords as $pt) {
            $sumLat += (float) $pt[0];
            $sumLng += (float) $pt[1];
        }
        $cLat = $sumLat / $count;
        $cLng = $sumLng / $count;

        if ($request->filled('draft_id')) {
            $lokasi = LokasiParkir::findOrFail($request->draft_id);
            $lokasi->update([
                'draf_polygon_koordinat' => $coords,
                'latitude' => $cLat,
                'longitude' => $cLng,
            ]);
            SpatialService::syncProximityAndBuffer($lokasi);
            $msg = "Garis koridor pemetaan untuk draf \"{$lokasi->nama_lokasi}\" berhasil diperbarui!";
        } else {
            $stafId = $request->staf_id;
            $statusAlur = !empty($stafId) ? 'ditugaskan' : 'draft_laporan';
            $kategori = $request->kategori_tempat_parkir ?? 'tepi_jalan';

            $lokasi = LokasiParkir::create([
                'nama_lokasi'            => $request->nama_lokasi ?: 'Draf Penarikan Garis Peta #' . rand(100, 999),
                'alamat'                 => $request->alamat ?: 'Lokasi hasil penarikan garis manual pada peta',
                'kelurahan'              => 'Jatinegara',
                'kecamatan'              => 'Jakarta Timur',
                'latitude'               => $cLat,
                'longitude'              => $cLng,
                'kategori_tempat_parkir' => $kategori,
                'kelas_jalan'            => 'kolektor',
                'jenis_kendaraan'        => 'campuran',
                'kapasitas'              => 0,
                'is_active'              => true,
                'sumber_data'            => 'rekap_laporan_masyarakat',
                'status_alur'            => $statusAlur,
                'status_verifikasi'      => 'menunggu_persetujuan',
                'staf_id'                => $stafId,
                'draf_polygon_koordinat' => $coords,
                'instruksi_verifikasi'   => $request->instruksi_verifikasi ?? 'Harap verifikasi langsung ke lokasi fisik sesuai batas garis koridor yang telah ditarik Admin.',
                'tanggal_penugasan'      => !empty($stafId) ? now() : null,
            ]);

            SpatialService::syncProximityAndBuffer($lokasi);
            $msg = "Titik lokasi baru \"{$lokasi->nama_lokasi}\" berhasil dicatat berdasarkan garis koridor yang Anda tarik di peta!";
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $msg, 'data' => $lokasi]);
        }

        return redirect()->back()->with('success', $msg);
    }
}
