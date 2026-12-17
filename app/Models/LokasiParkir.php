<?php

namespace App\Models;

use App\Services\SpatialService;
use Illuminate\Database\Eloquent\Model;

class LokasiParkir extends Model
{
    protected $guarded = [];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'jarak_fasum_meter' => 'float',
        'luas_area_meter' => 'float',
        'polygon_koordinat' => 'array',
        'draf_polygon_koordinat' => 'array',
        'is_violating_buffer' => 'boolean',
        'skor_topsis' => 'float',
        'ranking_topsis' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(function (LokasiParkir $lokasi) {
            // Auto-sync jika latitude/longitude berubah atau jika belum pernah disinkronkan
            if (!empty($lokasi->latitude) && !empty($lokasi->longitude)) {
                if ($lokasi->wasChanged(['latitude', 'longitude']) || is_null($lokasi->jarak_fasum_meter)) {
                    SpatialService::syncProximityAndBuffer($lokasi);
                }
            }
        });
    }

    public function jukirs()
    {
        return $this->hasMany(Jukir::class, 'lokasi_id');
    }

    public function setorans()
    {
        return $this->hasMany(Setoran::class, 'lokasi_id');
    }

    public function fasilitasTerdekat()
    {
        return $this->belongsTo(FasilitasPublik::class, 'fasilitas_terdekat_id');
    }

    public function staf()
    {
        return $this->belongsTo(User::class, 'staf_id');
    }

    public function aduans()
    {
        return $this->hasMany(AduanMasyarakat::class, 'lokasi_id');
    }

    public function scopeDisetujui($query)
    {
        return $query->where('status_verifikasi', 'disetujui');
    }

    public function scopeMenunggu($query)
    {
        return $query->where('status_verifikasi', 'menunggu_persetujuan');
    }

    /**
     * Konversi nilai kelas jalan ke nilai numerik untuk kalkulasi SPK (1 - 5)
     * Arteri = 5 (paling vital/macet), Kolektor = 3, Lingkungan = 1
     */
    public function getNilaiKelasJalanAttribute(): int
    {
        return match ($this->kelas_jalan) {
            'arteri' => 5,
            'kolektor' => 3,
            'lingkungan' => 1,
            default => 3,
        };
    }

    /**
     * Warna penanda prioritas berdasarkan rekomendasi TOPSIS
     */
    public function getMarkerColorAttribute(): string
    {
        return match ($this->rekomendasi_topsis) {
            'penertiban_segera' => '#EF4444', // Merah
            'pengawasan_berkala' => '#F59E0B', // Kuning/Oranye
            'rekomendasi_mitra' => '#10B981', // Hijau
            default => '#3B82F6', // Biru standar
        };
    }

    /**
     * Label teks rekomendasi yang ramah pengguna
     */
    public function getLabelRekomendasiAttribute(): string
    {
        return match ($this->rekomendasi_topsis) {
            'penertiban_segera' => 'Prioritas I - Penertiban Segera',
            'pengawasan_berkala' => 'Prioritas II - Pengawasan Berkala',
            'rekomendasi_mitra' => 'Prioritas III - Rekomendasi Mitra Resmi',
            default => 'Belum Dianalisis',
        };
    }
}
