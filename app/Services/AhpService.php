<?php

namespace App\Services;

use App\Models\AhpComparison;
use App\Models\Kriteria;

class AhpService
{
    /**
     * Tabel Random Index (RI) Saaty
     */
    protected static array $randomIndices = [
        1 => 0.00,
        2 => 0.00,
        3 => 0.58,
        4 => 0.90,
        5 => 1.12,
        6 => 1.24,
        7 => 1.32,
        8 => 1.41,
        9 => 1.45,
        10 => 1.49,
    ];

    /**
     * Menghitung bobot kriteria AHP dan menguji rasio konsistensi (CR)
     *
     * @return array{
     *   matrix: array,
     *   col_sums: array,
     *   norm_matrix: array,
     *   weights: array,
     *   lambda_max: float,
     *   ci: float,
     *   cr: float,
     *   is_consistent: bool
     * }
     */
    public function calculate(): array
    {
        $kriterias = Kriteria::orderBy('urutan')->get();
        $n = $kriterias->count();

        if ($n === 0) {
            return [
                'matrix' => [],
                'col_sums' => [],
                'norm_matrix' => [],
                'weights' => [],
                'lambda_max' => 0.0,
                'ci' => 0.0,
                'cr' => 0.0,
                'is_consistent' => true,
            ];
        }

        $kriteriaIds = $kriterias->pluck('id')->toArray();
        $comparisons = AhpComparison::all()->keyBy(fn ($c) => $c->kriteria_1_id . '_' . $c->kriteria_2_id);

        // 1. Membangun Matriks Perbandingan Berpasangan (n x n)
        $matrix = [];
        foreach ($kriteriaIds as $i => $idI) {
            $matrix[$i] = [];
            foreach ($kriteriaIds as $j => $idJ) {
                if ($i === $j) {
                    $matrix[$i][$j] = 1.0;
                } elseif (isset($comparisons[$idI . '_' . $idJ])) {
                    $matrix[$i][$j] = (float) $comparisons[$idI . '_' . $idJ]->nilai;
                } elseif (isset($comparisons[$idJ . '_' . $idI])) {
                    $val = (float) $comparisons[$idJ . '_' . $idI]->nilai;
                    $matrix[$i][$j] = $val > 0 ? (1.0 / $val) : 1.0;
                } else {
                    $matrix[$i][$j] = 1.0;
                }
            }
        }

        // 2. Menghitung Jumlah Kolom
        $colSums = array_fill(0, $n, 0.0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $colSums[$j] += $matrix[$i][$j];
            }
        }

        // 3. Normalisasi Matriks & Menghitung Bobot Prioritas (Eigen Vector)
        $normMatrix = [];
        $weights = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            $normMatrix[$i] = [];
            $rowSum = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $normVal = $colSums[$j] > 0 ? ($matrix[$i][$j] / $colSums[$j]) : 0;
                $normMatrix[$i][$j] = $normVal;
                $rowSum += $normVal;
            }
            $weights[$i] = $rowSum / $n; // Bobot w_i
        }

        // 4. Uji Konsistensi (Lambda Max, CI, CR)
        $lambdaMax = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $wsv = 0.0; // Weighted Sum Vector
            for ($j = 0; $j < $n; $j++) {
                $wsv += $matrix[$i][$j] * $weights[$j];
            }
            $lambdaMax += $weights[$i] > 0 ? ($wsv / $weights[$i]) : 0;
        }
        $lambdaMax = $lambdaMax / $n;

        $ci = $n > 1 ? (($lambdaMax - $n) / ($n - 1)) : 0.0;
        $ri = self::$randomIndices[$n] ?? 1.49;
        $cr = $ri > 0 ? ($ci / $ri) : 0.0;
        $isConsistent = $cr <= 0.10;

        // 5. Simpan Bobot ke Database jika konsisten (atau selalu update untuk kalkulasi)
        foreach ($kriterias as $index => $kriteria) {
            $kriteria->update(['bobot' => round($weights[$index], 4)]);
        }

        return [
            'kriterias' => $kriterias,
            'matrix' => $matrix,
            'col_sums' => $colSums,
            'norm_matrix' => $normMatrix,
            'weights' => $weights,
            'lambda_max' => round($lambdaMax, 4),
            'ci' => round($ci, 4),
            'cr' => round($cr, 4),
            'is_consistent' => $isConsistent,
        ];
    }
}
