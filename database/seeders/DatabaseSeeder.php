<?php

namespace Database\Seeders;

use App\Models\AhpComparison;
use App\Models\Kriteria;
use App\Models\User;
use App\Services\AhpService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Production-clean seeder:
     * Hanya membuat 1 akun Super Admin + master 5 Kriteria SPK (tanpa data dummy).
     */
    public function run(): void
    {
        // 1. Akun Super Admin
        if (User::where('email', 'admin@dishub.test')->doesntExist()) {
            $this->call([
                AdminSeeder::class,
            ]);
        }

        // 2. Master 5 Kriteria SPK (konfigurasi sistem, bukan data dummy)
        $kriteriasData = [
            [
                'kode' => 'C1',
                'nama' => 'Kelas & Kepadatan Jalan',
                'jenis' => 'benefit',
                'deskripsi' => 'Hierarki jalan dan tingkat kepadatan lalu lintas (Arteri = 5, Kolektor = 3, Lingkungan = 1).',
                'urutan' => 1,
            ],
            [
                'kode' => 'C2',
                'nama' => 'Jarak ke Fasilitas Publik (Spasial)',
                'jenis' => 'cost',
                'deskripsi' => 'Jarak spasial titik parkir ke simpul transportasi/fasum terdekat dalam meter.',
                'urutan' => 2,
            ],
            [
                'kode' => 'C3',
                'nama' => 'Kapasitas Tampung Parkir',
                'jenis' => 'benefit',
                'deskripsi' => 'Daya tampung kendaraan roda 2 dan 4 pada lokasi parkir (SRP).',
                'urutan' => 3,
            ],
            [
                'kode' => 'C4',
                'nama' => 'Tingkat Keluhan Masyarakat',
                'jenis' => 'benefit',
                'deskripsi' => 'Frekuensi aduan masyarakat terkait pungli atau kemacetan (Skala 1 - 5).',
                'urutan' => 4,
            ],
            [
                'kode' => 'C5',
                'nama' => 'Potensi Penerimaan Retribusi',
                'jenis' => 'benefit',
                'deskripsi' => 'Estimasi potensi pendapatan retribusi harian.',
                'urutan' => 5,
            ],
        ];

        foreach ($kriteriasData as $item) {
            Kriteria::updateOrCreate(['kode' => $item['kode']], $item);
        }

        // 3. Matriks Perbandingan Awal AHP (hanya jika belum ada)
        if (AhpComparison::count() === 0) {
            $c1 = Kriteria::where('kode', 'C1')->first();
            $c2 = Kriteria::where('kode', 'C2')->first();
            $c3 = Kriteria::where('kode', 'C3')->first();
            $c4 = Kriteria::where('kode', 'C4')->first();
            $c5 = Kriteria::where('kode', 'C5')->first();

            $comparisons = [
                [$c1->id, $c2->id, 2.0],
                [$c1->id, $c3->id, 3.0],
                [$c1->id, $c4->id, 2.0],
                [$c1->id, $c5->id, 4.0],
                [$c2->id, $c3->id, 2.0],
                [$c2->id, $c4->id, 1.0],
                [$c2->id, $c5->id, 3.0],
                [$c3->id, $c4->id, 0.5],
                [$c3->id, $c5->id, 2.0],
                [$c4->id, $c5->id, 2.0],
            ];

            foreach ($comparisons as [$id1, $id2, $val]) {
                AhpComparison::updateOrCreate(
                    ['kriteria_1_id' => $id1, 'kriteria_2_id' => $id2],
                    ['nilai' => $val]
                );
            }

            (new AhpService())->calculate();
        }
    }
}
