<?php

namespace App\Services;

use App\Models\FasilitasPublik;
use App\Models\LokasiParkir;

class SpatialService
{
    /**
     * Menghitung jarak antara 2 titik koordinat (dalam Meter) menggunakan Haversine Formula
     */
    public static function haversineDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // Radius bumi dalam meter

        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($lonDelta / 2) * sin($lonDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c, 2);
    }

    /**
     * Memperbarui jarak ke fasilitas publik terdekat dan mendeteksi pelanggaran radius buffer
     */
    public static function syncProximityAndBuffer(LokasiParkir $lokasi): void
    {
        if (empty($lokasi->latitude) || empty($lokasi->longitude)) {
            return;
        }

        $fasilitas = FasilitasPublik::all();
        if ($fasilitas->isEmpty()) {
            return;
        }

        $nearest = null;
        $minDistance = INF;

        foreach ($fasilitas as $fasum) {
            $dist = self::haversineDistance(
                (float) $lokasi->latitude,
                (float) $lokasi->longitude,
                (float) $fasum->latitude,
                (float) $fasum->longitude
            );

            if ($dist < $minDistance) {
                $minDistance = $dist;
                $nearest = $fasum;
            }
        }

        if ($nearest) {
            // Evaluasi pelanggaran buffer berdasarkan tipologi parkir:
            // 1. tepi_jalan (On-Street): Melanggar jika berada di dalam radius buffer fasum (harus steril).
            // 2. dalam_gedung (Off-Street): BUKAN pelanggaran buffer (berfungsi sebagai Park & Ride / kantong resmi).
            // 3. pelataran_usaha (Minimarket/Ruko): Melanggar jika dalam buffer DAN ada laporan luberan (aduan >= 3 atau macet).
            $kategori = $lokasi->kategori_tempat_parkir ?? 'tepi_jalan';
            $inBuffer = $minDistance <= $nearest->radius_buffer_meter;

            $isViolating = match ($kategori) {
                'dalam_gedung'     => false, // Fasilitas off-street resmi pendukung mobilitas
                'pelataran_usaha'  => $inBuffer && ($lokasi->tingkat_aduan >= 3 || $lokasi->kondisi_lalu_lintas === 'macet_total'),
                default            => $inBuffer, // 'tepi_jalan' on-street wajib steril
            };

            $lokasi->updateQuietly([
                'jarak_fasum_meter' => $minDistance,
                'fasilitas_terdekat_id' => $nearest->id,
                'is_violating_buffer' => $isViolating,
            ]);
        }
    }

    /**
     * Otomatis membuat draf poligon / garis koridor perkiraan awal (Pre-Mapping)
     * berdasarkan koordinat titik tengah dan kategori tempat parkir
     */
    public static function generateDefaultDraftPolygon(float $lat, float $lng, string $kategori = 'tepi_jalan'): array
    {
        // 1 derajat latitude ~ 111.320 meter
        // 1 derajat longitude di khatulistiwa / Jakarta ~ 110.574 meter
        $mPerLat = 111320.0;
        $mPerLng = 110574.0;

        if ($kategori === 'pelataran_usaha') {
            // Kotak perkiraan pelataran ruko/minimarket: 15m lebar x 10m panjang
            $dLat = (10.0 / 2) / $mPerLat;
            $dLng = (15.0 / 2) / $mPerLng;

            return [
                [$lat + $dLat, $lng - $dLng],
                [$lat + $dLat, $lng + $dLng],
                [$lat - $dLat, $lng + $dLng],
                [$lat - $dLat, $lng - $dLng]
            ];
        } elseif ($kategori === 'dalam_gedung') {
            // Kotak perkiraan tapak gedung parkir / off-street: 30m x 25m
            $dLat = (25.0 / 2) / $mPerLat;
            $dLng = (30.0 / 2) / $mPerLng;

            return [
                [$lat + $dLat, $lng - $dLng],
                [$lat + $dLat, $lng + $dLng],
                [$lat - $dLat, $lng + $dLng],
                [$lat - $dLat, $lng - $dLng]
            ];
        } else {
            // Default: 'tepi_jalan' (On-Street corridor): Garis koridor bahu jalan panjang 40m x lebar 3.5m
            $dLat = (40.0 / 2) / $mPerLat;
            $dLng = (3.5 / 2) / $mPerLng;

            return [
                [$lat + $dLat, $lng - $dLng],
                [$lat + $dLat, $lng + $dLng],
                [$lat - $dLat, $lng + $dLng],
                [$lat - $dLat, $lng - $dLng]
            ];
        }
    }

    /**
     * Sinkronisasi spasial untuk seluruh lokasi parkir
     */
    public static function syncAllLocations(): void
    {
        $lokasis = LokasiParkir::whereNotNull('latitude')->whereNotNull('longitude')->get();
        foreach ($lokasis as $lokasi) {
            self::syncProximityAndBuffer($lokasi);
        }
    }
}
