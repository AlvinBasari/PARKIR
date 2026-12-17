<?php

namespace App\Services;

use App\Models\Kriteria;
use App\Models\LokasiParkir;

class TopsisService
{
    /**
     * Mengeksekusi algoritma TOPSIS secara lengkap
     *
     * @return array{
     *   alternatifs: array,
     *   kriterias: array,
     *   raw_matrix: array,
     *   normalized_matrix: array,
     *   weighted_matrix: array,
     *   ideal_positive: array,
     *   ideal_negative: array,
     *   distance_positive: array,
     *   distance_negative: array,
     *   preference_values: array,
     *   ranked_results: array
     * }
     */
    public function calculate(): array
    {
        // 1. Ambil Kriteria Aktif & Pastikan Bobot AHP Ada
        $kriterias = Kriteria::orderBy('urutan')->get();
        if ($kriterias->isEmpty()) {
            return [];
        }

        // Pastikan jarak fasum & buffer sudah tersinkronisasi sebelum kalkulasi
        SpatialService::syncAllLocations();

        // 2. Ambil Semua Lokasi Parkir Aktif & Sudah Disetujui Supervisi Admin
        $lokasis = LokasiParkir::where('is_active', true)
            ->where('status_verifikasi', 'disetujui')
            ->get();
        if ($lokasis->isEmpty()) {
            return [];
        }

        $m = $lokasis->count();
        $n = $kriterias->count();

        // 3. Bangun Matriks Keputusan Mentah (X)
        $rawMatrix = [];
        $lokasiList = [];

        foreach ($lokasis as $i => $lokasi) {
            $lokasiList[$i] = $lokasi;
            $rawMatrix[$i] = [];

            foreach ($kriterias as $kriteria) {
                $rawMatrix[$i][$kriteria->kode] = $this->extractCriterionValue($lokasi, $kriteria->kode);
            }
        }

        // 4. Hitung Pembagi (Divisor) untuk Tiap Kriteria: sqrt(sum(X_ij^2))
        $divisors = [];
        foreach ($kriterias as $kriteria) {
            $kode = $kriteria->kode;
            $sumSquares = 0.0;
            for ($i = 0; $i < $m; $i++) {
                $sumSquares += pow($rawMatrix[$i][$kode], 2);
            }
            $divisors[$kode] = sqrt($sumSquares);
        }

        // 5. Normalisasi Matriks (R)
        $normMatrix = [];
        for ($i = 0; $i < $m; $i++) {
            $normMatrix[$i] = [];
            foreach ($kriterias as $kriteria) {
                $kode = $kriteria->kode;
                $normMatrix[$i][$kode] = $divisors[$kode] > 0 ? ($rawMatrix[$i][$kode] / $divisors[$kode]) : 0;
            }
        }

        // 6. Matriks Normalisasi Terbobot (Y = R * W)
        $weightedMatrix = [];
        for ($i = 0; $i < $m; $i++) {
            $weightedMatrix[$i] = [];
            foreach ($kriterias as $kriteria) {
                $kode = $kriteria->kode;
                $weightedMatrix[$i][$kode] = $normMatrix[$i][$kode] * $kriteria->bobot;
            }
        }

        // 7. Menentukan Solusi Ideal Positif (A+) dan Solusi Ideal Negatif (A-)
        $idealPos = [];
        $idealNeg = [];
        foreach ($kriterias as $kriteria) {
            $kode = $kriteria->kode;
            $columnValues = array_column($weightedMatrix, $kode);

            if ($kriteria->jenis === 'benefit') {
                $idealPos[$kode] = !empty($columnValues) ? max($columnValues) : 0;
                $idealNeg[$kode] = !empty($columnValues) ? min($columnValues) : 0;
            } else {
                // Cost: Positif = Minimum, Negatif = Maximum
                $idealPos[$kode] = !empty($columnValues) ? min($columnValues) : 0;
                $idealNeg[$kode] = !empty($columnValues) ? max($columnValues) : 0;
            }
        }

        // 8. Menghitung Jarak Euclidean (D+ dan D-)
        $distPos = [];
        $distNeg = [];
        $prefValues = [];
        $results = [];

        for ($i = 0; $i < $m; $i++) {
            $sumPos = 0.0;
            $sumNeg = 0.0;

            foreach ($kriterias as $kriteria) {
                $kode = $kriteria->kode;
                $sumPos += pow($weightedMatrix[$i][$kode] - $idealPos[$kode], 2);
                $sumNeg += pow($weightedMatrix[$i][$kode] - $idealNeg[$kode], 2);
            }

            $distPos[$i] = sqrt($sumPos);
            $distNeg[$i] = sqrt($sumNeg);

            // Nilai Preferensi V_i = D- / (D+ + D-)
            $totalDist = $distPos[$i] + $distNeg[$i];
            $vScore = $totalDist > 0 ? ($distNeg[$i] / $totalDist) : 0.0;
            $prefValues[$i] = round($vScore, 4);

            $rekomendasi = $this->classifyRecommendation($vScore);

            $results[] = [
                'lokasi_id' => $lokasiList[$i]->id,
                'nama_lokasi' => $lokasiList[$i]->nama_lokasi,
                'kecamatan' => $lokasiList[$i]->kecamatan,
                'skor' => $prefValues[$i],
                'd_plus' => round($distPos[$i], 4),
                'd_minus' => round($distNeg[$i], 4),
                'rekomendasi' => $rekomendasi,
                'lokasi' => $lokasiList[$i],
            ];
        }

        // 9. Perangkingan (Urutkan dari Skor Tertinggi)
        usort($results, fn ($a, $b) => $b['skor'] <=> $a['skor']);

        // Simpan Hasil ke Database
        foreach ($results as $rank => $item) {
            $ranking = $rank + 1;
            LokasiParkir::where('id', $item['lokasi_id'])->update([
                'skor_topsis' => $item['skor'],
                'ranking_topsis' => $ranking,
                'rekomendasi_topsis' => $item['rekomendasi'],
            ]);
            $results[$rank]['ranking'] = $ranking;
        }

        return [
            'kriterias' => $kriterias,
            'raw_matrix' => $rawMatrix,
            'normalized_matrix' => $normMatrix,
            'weighted_matrix' => $weightedMatrix,
            'ideal_positive' => $idealPos,
            'ideal_negative' => $idealNeg,
            'distance_positive' => $distPos,
            'distance_negative' => $distNeg,
            'ranked_results' => $results,
        ];
    }

    /**
     * Mengambil nilai numerik kriteria dari atribut model LokasiParkir
     */
    protected function extractCriterionValue(LokasiParkir $lokasi, string $kode): float
    {
        $trafficMultiplier = match ($lokasi->kondisi_lalu_lintas) {
            'macet_total' => 1.5,
            'padat_merayap' => 1.25,
            default => 1.0,
        };

        return match ($kode) {
            'C1' => (float) ($lokasi->nilai_kelas_jalan * $trafficMultiplier), // Arteri (5) x Traffic (1.0 - 1.5)
            'C2' => (float) max(1.0, $lokasi->jarak_fasum_meter ?? 500.0), // Jarak dalam meter
            'C3' => (float) max(1.0, (float) ($lokasi->kapasitas ?? 10)), // Kapasitas kendaraan
            'C4' => (float) max(1.0, (float) ($lokasi->tingkat_aduan ?? 1)), // 1 - 5
            'C5' => (float) max(10000.0, (float) ($lokasi->potensi_retribusi_harian ?? 50000)), // Estimasi rupiah
            default => 1.0,
        };
    }

    /**
     * Mengklasifikasikan keputusan berdasarkan nilai preferensi V
     */
    protected function classifyRecommendation(float $score): string
    {
        if ($score >= 0.60) {
            return 'penertiban_segera'; // Prioritas 1
        } elseif ($score >= 0.40) {
            return 'pengawasan_berkala'; // Prioritas 2
        } else {
            return 'rekomendasi_mitra'; // Prioritas 3 (Layak diresmikan)
        }
    }
}
