<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AduanMasyarakat extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function lokasiParkir()
    {
        return $this->belongsTo(LokasiParkir::class, 'lokasi_id');
    }

    public function getKategoriLabelAttribute(): string
    {
        return match ($this->kategori_aduan) {
            'pungli_tarif'      => 'Pungli / Tarif Tidak Sesuai',
            'parkir_liar'       => 'Parkir Liar',
            'kemacetan'         => 'Mengganggu Lalu Lintas / Macet',
            'jukir_tidak_resmi' => 'Jukir Tidak Resmi / Tanpa Karcis',
            'meluber_fasum'     => 'Meluber ke Trotoar / Fasum',
            default             => 'Lainnya',
        };
    }

    /**
     * Hitung ulang skor C4 (tingkat_aduan skala 1-5) untuk satu lokasi parkir
     * berdasarkan jumlah aduan aktif (non-ditolak), lalu sinkronkan buffer & TOPSIS.
     */
    public static function syncTingkatAduanLokasi(int $lokasiId): void
    {
        $lokasi = LokasiParkir::find($lokasiId);
        if (!$lokasi) {
            return;
        }

        $jumlahAduan = self::where('lokasi_id', $lokasiId)
            ->where('status', '!=', 'ditolak')
            ->count();

        $skorC4 = match (true) {
            $jumlahAduan >= 8 => 5,
            $jumlahAduan >= 5 => 4,
            $jumlahAduan >= 3 => 3,
            $jumlahAduan >= 1 => 2,
            default           => 1,
        };

        // Pastikan tidak menurunkan nilai survei awal jika jumlah aduan publik masih 0,
        // namun naikkan/sesuaikan secara objektif saat ada aduan warga masuk.
        if ($jumlahAduan > 0) {
            $lokasi->update(['tingkat_aduan' => max((int) $lokasi->tingkat_aduan, $skorC4)]);
        }

        \App\Services\SpatialService::syncProximityAndBuffer($lokasi);
        (new \App\Services\TopsisService())->calculate();
    }
}
