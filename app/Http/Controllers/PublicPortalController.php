<?php

namespace App\Http\Controllers;

use App\Models\AduanMasyarakat;
use App\Models\FasilitasPublik;
use App\Models\Jukir;
use App\Models\LokasiParkir;
use App\Services\SpatialService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicPortalController extends Controller
{
    /**
     * Halaman Portal Publik Masyarakat (Lokasi Parkir Resmi, Tarif, Jukir & Kanal Aduan)
     */
    public function index()
    {
        // Hanya tampilkan titik parkir resmi (disetujui & aktif) untuk masyarakat
        $lokasis = LokasiParkir::with([
                'jukirs' => fn ($q) => $q->whereIn('status', ['aktif', 'mitra_resmi']),
                'fasilitasTerdekat',
            ])
            ->withCount(['aduans' => fn ($q) => $q->where('status', '!=', 'ditolak')])
            ->where('status_verifikasi', 'disetujui')
            ->where('is_active', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('nama_lokasi')
            ->get();

        $fasilitas = FasilitasPublik::all();

        // Statistik indikator real-time
        $stats = [
            'total_lokasi'    => $lokasis->count(),
            'total_kapasitas' => (int) $lokasis->sum('kapasitas'),
            'total_jukir'     => Jukir::whereIn('status', ['aktif', 'mitra_resmi'])->count(),
            'total_aduan'     => AduanMasyarakat::where('status', '!=', 'ditolak')->count(),
            'total_fasum'     => $fasilitas->count(),
            'tepi_jalan'      => $lokasis->where('kategori_tempat_parkir', 'tepi_jalan')->count(),
            'pelataran_usaha' => $lokasis->where('kategori_tempat_parkir', 'pelataran_usaha')->count(),
            'dalam_gedung'    => $lokasis->where('kategori_tempat_parkir', 'dalam_gedung')->count(),
        ];

        // Data grafik sebaran per kecamatan
        $chartKecamatan = $lokasis
            ->filter(fn ($l) => !empty($l->kecamatan) && $l->kecamatan !== 'x')
            ->groupBy('kecamatan')
            ->map(fn ($g) => $g->count())
            ->sortDesc()
            ->take(8)
            ->toArray();

        // Data grafik tipologi parkir
        $chartTipologi = [
            'Tepi / Bahu Jalan' => $stats['tepi_jalan'],
            'Minimarket / Ruko' => $stats['pelataran_usaha'],
            'Gedung Parkir'     => $stats['dalam_gedung'],
        ];

        // Data grafik kategori aduan masyarakat
        $aduanRaw = AduanMasyarakat::select('kategori_aduan', DB::raw('count(*) as total'))
            ->where('status', '!=', 'ditolak')
            ->groupBy('kategori_aduan')
            ->pluck('total', 'kategori_aduan')
            ->toArray();

        $chartAduan = [
            'Pungli / Tarif'    => $aduanRaw['pungli_tarif'] ?? 0,
            'Parkir Liar'       => $aduanRaw['parkir_liar'] ?? 0,
            'Kemacetan'         => $aduanRaw['kemacetan'] ?? 0,
            'Jukir Tidak Resmi' => $aduanRaw['jukir_tidak_resmi'] ?? 0,
            'Meluber ke Fasum'  => $aduanRaw['meluber_fasum'] ?? 0,
        ];

        // Kecamatan unik untuk filter
        $listKecamatan = $lokasis->pluck('kecamatan')
            ->filter(fn ($k) => !empty($k) && $k !== 'x')
            ->unique()
            ->sort()
            ->values();

        // Data JSON bersih untuk peta interaktif & tabel publik
        $lokasisJson = $lokasis->map(function ($loc) {
            return [
                'id'            => $loc->id,
                'nama_lokasi'   => $loc->nama_lokasi,
                'alamat'        => $loc->alamat,
                'kelurahan'     => $loc->kelurahan,
                'kecamatan'     => $loc->kecamatan,
                'latitude'      => (float) $loc->latitude,
                'longitude'     => (float) $loc->longitude,
                'kategori'      => $loc->kategori_tempat_parkir ?? 'tepi_jalan',
                'kategori_label'=> $loc->kategori_label,
                'kapasitas'     => (int) $loc->kapasitas,
                'jenis_kendaraan'=> $loc->jenis_kendaraan ?? 'campuran',
                'tarif_motor'   => 'Rp 2.000 / jam',
                'tarif_mobil'   => 'Rp 5.000 / jam',
                'aduans_count'  => (int) $loc->aduans_count,
                'tingkat_aduan' => (int) ($loc->tingkat_aduan ?? 1),
                'fasum_terdekat'=> $loc->fasilitasTerdekat ? $loc->fasilitasTerdekat->nama_fasilitas : null,
                'jarak_fasum'   => $loc->jarak_fasum_meter ? round((float) $loc->jarak_fasum_meter) : null,
                'jukirs'        => $loc->jukirs->map(fn ($j) => [
                    'nama'   => $j->nama_lengkap,
                    'kode'   => $j->kode_jukir,
                    'status' => $j->status === 'mitra_resmi' ? 'Mitra Resmi' : 'Jukir Aktif',
                ])->values()->all(),
            ];
        })->values();

        return view('public.portal', compact(
            'lokasis', 'lokasisJson', 'fasilitas', 'stats',
            'chartKecamatan', 'chartTipologi', 'chartAduan', 'listKecamatan'
        ));
    }

    /**
     * Kirim Aduan Masyarakat (Terhubung ke SPK TOPSIS C4 atau Pemetaan Awal)
     */
    public function storeAduan(Request $request)
    {
        $request->validate([
            'tipe_laporan'    => 'required|in:lokasi_terdaftar,lokasi_baru',
            'lokasi_id'       => 'required_if:tipe_laporan,lokasi_terdaftar|nullable|exists:lokasi_parkirs,id',
            'nama_lokasi_baru'=> 'required_if:tipe_laporan,lokasi_baru|nullable|string|max:255',
            'alamat_kejadian' => 'required_if:tipe_laporan,lokasi_baru|nullable|string',
            'latitude'        => 'required_if:tipe_laporan,lokasi_baru|nullable|numeric|between:-90,90',
            'longitude'       => 'required_if:tipe_laporan,lokasi_baru|nullable|numeric|between:-180,180',
            'kategori_aduan'  => 'required|in:pungli_tarif,parkir_liar,kemacetan,jukir_tidak_resmi,meluber_fasum',
            'nama_pelapor'    => 'nullable|string|max:120',
            'kontak_pelapor'  => 'nullable|string|max:60',
            'deskripsi'       => 'required|string|min:10|max:1500',
            'foto_bukti'      => 'nullable|image|max:5120',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_bukti')) {
            $fotoPath = $request->file('foto_bukti')->store('aduan-masyarakat', 'public');
        }

        // Buat kode tiket unik: ADU-YYYY-XXXX
        $seq = (AduanMasyarakat::max('id') ?? 0) + 1;
        $kodeTiket = 'ADU-' . date('Y') . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);

        $lokasiId = null;

        if ($request->tipe_laporan === 'lokasi_terdaftar') {
            $lokasiId = (int) $request->lokasi_id;
            $lokasiTarget = LokasiParkir::find($lokasiId);

            AduanMasyarakat::create([
                'kode_tiket'      => $kodeTiket,
                'lokasi_id'       => $lokasiId,
                'nama_pelapor'    => $request->nama_pelapor ?: 'Warga Anonim',
                'kontak_pelapor'  => $request->kontak_pelapor,
                'kategori_aduan'  => $request->kategori_aduan,
                'alamat_kejadian' => $lokasiTarget?->alamat,
                'latitude'        => $lokasiTarget?->latitude,
                'longitude'       => $lokasiTarget?->longitude,
                'deskripsi'       => $request->deskripsi,
                'foto_bukti'      => $fotoPath,
                'status'          => 'masuk',
            ]);

            // Otomatis perbarui skor C4 (Tingkat Keluhan) & hitung ulang SPK TOPSIS
            AduanMasyarakat::syncTingkatAduanLokasi($lokasiId);

            $pesan = "Terima kasih! Aduan Anda (Tiket {$kodeTiket}) telah kami terima dan langsung diteruskan ke tim pengawasan UPP Dishub Jakarta Timur untuk segera ditindaklanjuti.";
        } else {
            // Lokasi parkir liar baru -> otomatis masuk ke Pemetaan Awal Admin (/map-kepler)
            $lat = (float) $request->latitude;
            $lng = (float) $request->longitude;

            $draftLokasi = LokasiParkir::create([
                'nama_lokasi'            => '[Aduan Warga] ' . $request->nama_lokasi_baru,
                'alamat'                 => $request->alamat_kejadian,
                'kelurahan'              => 'Jakarta Timur',
                'kecamatan'              => 'Jakarta Timur',
                'latitude'               => $lat,
                'longitude'              => $lng,
                'kategori_tempat_parkir' => 'tepi_jalan',
                'kelas_jalan'            => 'kolektor',
                'jenis_kendaraan'        => 'campuran',
                'kapasitas'              => 0,
                'tingkat_aduan'          => 3,
                'is_active'              => true,
                'sumber_data'            => 'rekap_laporan_masyarakat',
                'status_alur'            => 'draft_laporan',
                'status_verifikasi'      => 'menunggu_persetujuan',
                'draf_polygon_koordinat' => null,
                'instruksi_verifikasi'   => "Laporan warga ({$kodeTiket}): {$request->deskripsi}",
            ]);

            SpatialService::syncProximityAndBuffer($draftLokasi);

            AduanMasyarakat::create([
                'kode_tiket'       => $kodeTiket,
                'lokasi_id'        => $draftLokasi->id,
                'nama_pelapor'     => $request->nama_pelapor ?: 'Warga Anonim',
                'kontak_pelapor'   => $request->kontak_pelapor,
                'kategori_aduan'   => $request->kategori_aduan,
                'nama_lokasi_baru' => $request->nama_lokasi_baru,
                'alamat_kejadian'  => $request->alamat_kejadian,
                'latitude'         => $lat,
                'longitude'        => $lng,
                'deskripsi'        => $request->deskripsi,
                'foto_bukti'       => $fotoPath,
                'status'           => 'masuk',
            ]);

            $pesan = "Terima kasih! Laporan lokasi parkir liar baru (Tiket {$kodeTiket}) telah diteruskan ke Peta Pemetaan Awal Dishub untuk ditindaklanjuti petugas lapangan.";
        }

        return redirect()->route('public.portal')->with('aduan_success', $pesan);
    }

    /**
     * API Publik: Verifikasi Keaslian Jukir Resmi Dishub (tanpa login)
     */
    public function cekJukir(Request $request)
    {
        $q = trim((string) $request->input('q', ''));
        if (strlen($q) < 2) {
            return response()->json(['found' => false, 'data' => []]);
        }

        $jukirs = Jukir::with('lokasiParkir')
            ->whereIn('status', ['aktif', 'mitra_resmi'])
            ->where(function ($query) use ($q) {
                $query->where('kode_jukir', 'like', "%{$q}%")
                    ->orWhere('nama_lengkap', 'like', "%{$q}%");
            })
            ->limit(6)
            ->get();

        return response()->json([
            'found' => $jukirs->isNotEmpty(),
            'data'  => $jukirs->map(fn ($j) => [
                'kode_jukir' => $j->kode_jukir,
                'nama'       => $j->nama_lengkap,
                'status'     => $j->status === 'mitra_resmi' ? 'Mitra Resmi Dishub' : 'Jukir Aktif Terdaftar',
                'lokasi'     => $j->lokasiParkir ? $j->lokasiParkir->nama_lokasi : 'Penugasan Area Jakarta Timur',
                'alamat'     => $j->lokasiParkir ? $j->lokasiParkir->alamat : '-',
                'foto'       => $j->foto ? asset('storage/' . $j->foto) : null,
            ])->values(),
        ]);
    }

    /**
     * Admin: Perbarui Status / Tolak Aduan Warga (Otomatis sinkron ulang C4 & TOPSIS)
     */
    public function updateStatusAduan(Request $request, AduanMasyarakat $aduan)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:masuk,diproses,selesai,ditolak',
        ]);

        $aduan->update(['status' => $request->status]);

        if ($aduan->lokasi_id) {
            AduanMasyarakat::syncTingkatAduanLokasi($aduan->lokasi_id);
        }

        return redirect()->route('lokasi.index', ['tab' => 'aduan'])
            ->with('success', "Status aduan {$aduan->kode_tiket} diperbarui menjadi \"" . ucfirst($request->status) . "\" dan skor SPK TOPSIS telah disinkronkan.");
    }

    /**
     * Admin: Hapus Aduan Spam
     */
    public function destroyAduan(AduanMasyarakat $aduan)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        $lokasiId = $aduan->lokasi_id;
        $kode = $aduan->kode_tiket;
        $aduan->delete();

        if ($lokasiId) {
            AduanMasyarakat::syncTingkatAduanLokasi($lokasiId);
        }

        return redirect()->route('lokasi.index', ['tab' => 'aduan'])
            ->with('success', "Aduan {$kode} dihapus dan perhitungan C4 TOPSIS telah diperbarui.");
    }
}
