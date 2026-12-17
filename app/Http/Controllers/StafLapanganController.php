<?php

namespace App\Http\Controllers;

use App\Models\FasilitasPublik;
use App\Models\Jukir;
use App\Models\LokasiParkir;
use App\Models\Setoran;
use App\Services\SpatialService;
use App\Services\TopsisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StafLapanganController extends Controller
{
    /**
     * Beranda Mobile PWA Khusus Staf Lapangan
     */
    public function dashboard()
    {
        $userId = Auth::id();

        $stats = [
            'lokasi_diajukan' => LokasiParkir::where('staf_id', $userId)->count(),
            'lokasi_pending'  => LokasiParkir::where('staf_id', $userId)->where('status_verifikasi', 'menunggu_persetujuan')->count(),
            'jukir_binaan'    => Jukir::where('staf_id', $userId)->count(),
            'setoran_ditarik' => Setoran::where('staf_id', $userId)->sum('jumlah'),
        ];

        $pengajuanTerbaru = LokasiParkir::where('staf_id', $userId)
            ->latest()
            ->limit(5)
            ->get();

        // Ambil daftar tugas verifikasi lapangan yang didisposisikan kepada staf ini
        $tugasVerifikasi = LokasiParkir::where('staf_id', $userId)
            ->where('status_alur', 'ditugaskan')
            ->orderBy('tanggal_penugasan', 'desc')
            ->get();

        $stats['tugas_disposisi'] = $tugasVerifikasi->count();

        $jukirs = Jukir::where('status', 'aktif')->orWhere('status', 'mitra_resmi')->get();

        return view('staf.dashboard_mobile', compact('stats', 'pengajuanTerbaru', 'tugasVerifikasi', 'jukirs'));
    }

    /**
     * Form Mobile Survei & Pemetaan Lokasi Parkir Baru (GPS + Foto)
     * Dapat menerima parameter id lokasi draf untuk diverifikasi
     */
    public function surveiForm(Request $request)
    {
        $lokasiDraft = null;
        if ($request->filled('draft_id')) {
            $lokasiDraft = LokasiParkir::find($request->draft_id);
        }

        return view('staf.survei_lokasi', compact('lokasiDraft'));
    }

    /**
     * Menyimpan hasil survei dari staf lapangan (Menunggu Approval Admin)
     */
    public function storeSurvei(Request $request)
    {
        $request->validate([
            'nama_lokasi'            => 'required|string|max:255',
            'kategori_tempat_parkir' => 'required|in:tepi_jalan,dalam_gedung,pelataran_usaha',
            'alamat'                 => 'required|string',
            'kelurahan'              => 'required|string|max:100',
            'kecamatan'              => 'required|string|max:100',
            'latitude'               => 'required|numeric',
            'longitude'              => 'required|numeric',
            'kelas_jalan'            => 'required|in:arteri,kolektor,lingkungan',
            'lebar_jalan_meter'      => 'nullable|numeric|min:1',
            'luas_area_meter'        => 'nullable|numeric|min:0',
            'polygon_koordinat'      => 'nullable|string',
            'metode_survei'          => 'nullable|string',
            'kondisi_lalu_lintas'    => 'required|in:lancar,padat_merayap,macet_total',
            'kapasitas'              => 'required|integer|min:1',
            'jenis_kendaraan'        => 'required|in:motor,mobil,campuran',
            'tingkat_aduan'          => 'required|integer|min:1|max:5',
            'foto_lokasi'            => 'nullable|image|max:5120', // Maksimal 5MB
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_lokasi')) {
            $fotoPath = $request->file('foto_lokasi')->store('foto-lokasi', 'public');
        }

        // Parse polygon koordinat jika ada
        $polygon = null;
        if (!empty($request->polygon_koordinat)) {
            $polygon = json_decode($request->polygon_koordinat, true);
        }

        // Estimasi potensi retribusi harian berdasarkan jenis kendaraan
        $kapasitas = (int) $request->kapasitas;
        $potensi = match($request->jenis_kendaraan) {
            'motor' => $kapasitas * 2000 * 3, // Rp 2.000 x 3 turnover per hari
            'mobil' => $kapasitas * 5000 * 2, // Rp 5.000 x 2 turnover per hari
            default => (int) round(($kapasitas * 0.7 * 2000 * 3) + ($kapasitas * 0.3 * 5000 * 2)),
        };

        // Cek apakah ini verifikasi dari draf disposisi (Alur 2) atau survei mandiri baru (Alur 1)
        if ($request->filled('draft_id')) {
            $lokasi = LokasiParkir::findOrFail($request->draft_id);
            $lokasi->update([
                'nama_lokasi'            => $request->nama_lokasi,
                'kategori_tempat_parkir' => $request->kategori_tempat_parkir,
                'alamat'                 => $request->alamat,
                'kelurahan'              => $request->kelurahan,
                'kecamatan'              => $request->kecamatan,
                'latitude'               => $request->latitude,
                'longitude'              => $request->longitude,
                'kelas_jalan'            => $request->kelas_jalan,
                'lebar_jalan_meter'      => $request->lebar_jalan_meter,
                'luas_area_meter'        => $request->luas_area_meter,
                'polygon_koordinat'      => $polygon,
                'metode_survei'          => $request->metode_survei ?? 'polygon_gps',
                'kondisi_lalu_lintas'    => $request->kondisi_lalu_lintas,
                'kapasitas'              => $kapasitas,
                'jenis_kendaraan'        => $request->jenis_kendaraan,
                'tingkat_aduan'          => $request->tingkat_aduan,
                'foto_lokasi'            => $fotoPath ?? $lokasi->foto_lokasi,
                'staf_id'                => Auth::id(),
                'status_alur'            => 'menunggu_persetujuan',
                'status_verifikasi'      => 'menunggu_persetujuan',
                'is_active'              => false, // Belum aktif sampai di-ACC admin
                'potensi_retribusi_harian' => $potensi,
            ]);

            // Hitung ulang jarak spasial & pelanggaran buffer
            SpatialService::syncProximityAndBuffer($lokasi);

            return redirect()->route('staf.dashboard')->with('success', "Verifikasi fisik lapangan untuk \"{$lokasi->nama_lokasi}\" berhasil diselesaikan dan dikirim ke Admin untuk persetujuan akhir!");
        }

        // Simpan data lokasi survei mandiri baru (Alur 1) berstatus MENUNGGU PERSETUJUAN
        $lokasi = LokasiParkir::create([
            'nama_lokasi'            => $request->nama_lokasi,
            'kategori_tempat_parkir' => $request->kategori_tempat_parkir,
            'alamat'                 => $request->alamat,
            'kelurahan'              => $request->kelurahan,
            'kecamatan'              => $request->kecamatan,
            'latitude'               => $request->latitude,
            'longitude'              => $request->longitude,
            'kelas_jalan'            => $request->kelas_jalan,
            'lebar_jalan_meter'      => $request->lebar_jalan_meter,
            'luas_area_meter'        => $request->luas_area_meter,
            'polygon_koordinat'      => $polygon,
            'metode_survei'          => $request->metode_survei ?? 'manual',
            'kondisi_lalu_lintas'    => $request->kondisi_lalu_lintas,
            'kapasitas'              => $kapasitas,
            'jenis_kendaraan'        => $request->jenis_kendaraan,
            'tingkat_aduan'          => $request->tingkat_aduan,
            'foto_lokasi'            => $fotoPath,
            'staf_id'                => Auth::id(),
            'sumber_data'            => 'survei_lapangan',
            'status_alur'            => 'menunggu_persetujuan',
            'status_verifikasi'      => 'menunggu_persetujuan',
            'is_active'              => false, // Belum aktif sampai di-ACC admin
            'potensi_retribusi_harian' => $potensi,
        ]);

        // Hitung jarak spasial awal & pelanggaran buffer
        SpatialService::syncProximityAndBuffer($lokasi);

        return redirect()->route('staf.dashboard')->with('success', 'Data survei lokasi berhasil dikirim ke Admin Pusat untuk disupervisi & di-ACC!');
    }

    /**
     * Menyimpan hasil survei Fasilitas Umum (Zona Buffer) dari staf lapangan
     */
    public function storeFasum(Request $request)
    {
        $validated = $request->validate([
            'nama_fasilitas'      => 'required|string|max:255',
            'kategori'            => 'required|in:stasiun,terminal,halte,pasar,mall,simpang,lainnya',
            'latitude'            => 'required|numeric|between:-90,90',
            'longitude'           => 'required|numeric|between:-180,180',
            'radius_buffer_meter' => 'required|integer|min:10|max:500',
            'alamat'              => 'required|string',
            'kecamatan'           => 'required|string|max:100',
        ]);

        $fasum = FasilitasPublik::create($validated);

        // Sinkronisasi ulang jarak buffer semua titik parkir & ranking SPK TOPSIS
        SpatialService::syncAllLocations();
        (new TopsisService())->calculate();

        return redirect()->route('staf.dashboard')->with('success', "Fasilitas umum \"{$fasum->nama_fasilitas}\" (zona buffer {$fasum->radius_buffer_meter}m) berhasil didata & langsung aktif di peta GIS!");
    }

    /**
     * Halaman Scanner QR Code Kamera Mobile
     */
    public function scanner()
    {
        return view('staf.scanner');
    }

    /**
     * API Pencarian Jukir Berdasarkan Kode (Hasil Scan QR)
     */
    public function jukirLookup(string $kode)
    {
        $jukir = Jukir::with('lokasiParkir')
            ->where('kode_jukir', $kode)
            ->orWhere('nik', $kode)
            ->first();

        if (!$jukir) {
            return response()->json([
                'success' => false,
                'message' => 'Kartu Pengenal Jukir tidak terdaftar dalam database Dishub!'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $jukir->id,
                'kode_jukir' => $jukir->kode_jukir,
                'nama' => $jukir->nama_lengkap,
                'nik' => $jukir->nik,
                'status' => $jukir->status,
                'lokasi' => $jukir->lokasiParkir ? $jukir->lokasiParkir->nama_lokasi : 'Belum ditentukan',
                'lokasi_id' => $jukir->lokasi_id,
                'foto' => $jukir->foto ? asset('storage/' . $jukir->foto) : null,
            ]
        ]);
    }

    /**
     * Form Penarikan Setoran Lapangan
     */
    public function tarikSetoranForm(Request $request)
    {
        $jukirs = Jukir::with('lokasiParkir')->where('status', 'aktif')->orWhere('status', 'mitra_resmi')->get();
        $selectedJukir = null;

        if ($request->filled('jukir_id')) {
            $selectedJukir = Jukir::with('lokasiParkir')->find($request->jukir_id);
        }

        return view('staf.tarik_setoran', compact('jukirs', 'selectedJukir'));
    }

    /**
     * Menyimpan transaksi penarikan setoran oleh staf lapangan
     */
    public function storeSetoran(Request $request)
    {
        $request->validate([
            'jukir_id'        => 'required|exists:jukirs,id',
            'jumlah'          => 'required|numeric|min:1000',
            'tanggal_setoran' => 'required|date',
            'bukti_setoran'   => 'nullable|image|max:5120',
            'catatan'         => 'nullable|string',
        ]);

        $jukir = Jukir::findOrFail($request->jukir_id);

        $buktiPath = null;
        if ($request->hasFile('bukti_setoran')) {
            $buktiPath = $request->file('bukti_setoran')->store('bukti-setoran', 'public');
        }

        Setoran::create([
            'jukir_id'        => $jukir->id,
            'lokasi_id'       => $jukir->lokasi_id,
            'staf_id'         => Auth::id(),
            'jumlah'          => $request->jumlah,
            'tanggal_setoran' => $request->tanggal_setoran,
            'bukti_setoran'   => $buktiPath,
            'catatan'         => $request->catatan,
        ]);

        return redirect()->route('staf.dashboard')->with('success', "Penarikan setoran sebesar Rp " . number_format($request->jumlah, 0, ',', '.') . " dari {$jukir->nama_lengkap} berhasil dicatat!");
    }
}
