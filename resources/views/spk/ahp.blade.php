<x-app-layout>
    <div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto min-h-screen">
        
        <!-- Header Section -->
        <div class="mb-8 bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700 uppercase tracking-wider">
                        Analytic Hierarchy Process (AHP)
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                        Skala Saaty (1 - 9)
                    </span>
                </div>
                <h2 class="text-2xl font-black text-[#0A1A44] tracking-tight">
                    Matriks Perbandingan & Bobot Kriteria
                </h2>
                <p class="text-sm text-gray-500 mt-1 font-medium">
                    Kalkulasi bobot prioritas kriteria dan pengujian rasio konsistensi (Consistency Ratio / CR)
                </p>
            </div>
            
            <div class="flex gap-3">
                <a href="{{ route('spk.index') }}" class="inline-flex items-center px-4 py-2.5 bg-white border border-gray-200 rounded-xl font-semibold text-xs text-gray-700 uppercase tracking-wider shadow-sm hover:bg-gray-50 transition duration-150 gap-2">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Ranking TOPSIS
                </a>
            </div>
        </div>

        @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-3 text-emerald-800 text-sm font-medium">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
        @endif

        <!-- Consistency Test Banner -->
        <div class="mb-8 p-6 rounded-2xl border {{ $ahpResult['is_consistent'] ? 'bg-emerald-50/50 border-emerald-200' : 'bg-red-50 border-red-300' }} shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl {{ $ahpResult['is_consistent'] ? 'bg-emerald-600 text-white' : 'bg-red-600 text-white' }} flex items-center justify-center shadow-md">
                        @if($ahpResult['is_consistent'])
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                        @else
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        @endif
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-xl font-extrabold text-[#0A1A44]">
                                {{ $ahpResult['is_consistent'] ? 'Matriks Kriteria Konsisten (Valid Secara Akademis)' : 'Matriks Tidak Konsisten' }}
                            </h3>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $ahpResult['is_consistent'] ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                CR = {{ $ahpResult['cr'] }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">
                            Berdasarkan teori Thomas L. Saaty (1980), matriks perbandingan berpasangan dinyatakan <strong>konsisten</strong> apabila nilai <em>Consistency Ratio (CR) &le; 0.10</em>.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-6 bg-white/80 p-3 rounded-xl border border-gray-100 text-xs font-mono">
                    <div>
                        <span class="text-gray-400 block">&lambda; max</span>
                        <span class="font-bold text-[#0A1A44] text-sm">{{ $ahpResult['lambda_max'] }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block">CI</span>
                        <span class="font-bold text-[#0A1A44] text-sm">{{ $ahpResult['ci'] }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block">RI (n=5)</span>
                        <span class="font-bold text-[#0A1A44] text-sm">1.12</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block">CR</span>
                        <span class="font-black {{ $ahpResult['is_consistent'] ? 'text-emerald-600' : 'text-red-600' }} text-sm">{{ $ahpResult['cr'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Matriks Perbandingan Berpasangan Table -->
        <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
            <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                <h3 class="text-lg font-bold text-[#0A1A44]">1. Matriks Perbandingan Berpasangan (Pairwise Comparison Matrix)</h3>
                <p class="text-xs text-gray-500">Nilai perbandingan kepentingan relatif antar kriteria dari pakar Dishub</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50/75 text-xs uppercase font-bold text-gray-500 tracking-wider border-b border-gray-200/60">
                        <tr>
                            <th class="px-6 py-4">Kriteria</th>
                            @foreach($kriterias as $k)
                            <th class="px-6 py-4 text-center font-bold text-blue-700">{{ $k->kode }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-medium">
                        @foreach($kriterias as $i => $rowK)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap font-bold text-[#0A1A44]">
                                {{ $rowK->kode }} - {{ $rowK->nama }}
                            </td>
                            @foreach($kriterias as $j => $colK)
                            <td class="px-6 py-4 text-center font-mono font-semibold {{ $i == $j ? 'bg-blue-50/50 text-blue-800' : 'text-gray-700' }}">
                                {{ number_format($ahpResult['matrix'][$i][$j] ?? 1, 4, ',', '.') }}
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                        <tr class="bg-gray-50/90 font-bold text-[#0A1A44]">
                            <td class="px-6 py-4 uppercase text-xs tracking-wider">Jumlah Kolom (&Sigma;)</td>
                            @foreach($kriterias as $j => $colK)
                            <td class="px-6 py-4 text-center font-mono text-blue-900">
                                {{ number_format($ahpResult['col_sums'][$j] ?? 0, 4, ',', '.') }}
                            </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Matriks Normalisasi & Bobot Prioritas (Eigen Vector) -->
        <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
            <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                <h3 class="text-lg font-bold text-[#0A1A44]">2. Matriks Normalisasi & Bobot Prioritas Kriteria (Eigen Vector)</h3>
                <p class="text-xs text-gray-500">Bobot $W_j$ hasil rata-rata baris normalisasi yang digunakan pada algoritma TOPSIS</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50/75 text-xs uppercase font-bold text-gray-500 tracking-wider border-b border-gray-200/60">
                        <tr>
                            <th class="px-6 py-4">Kriteria</th>
                            @foreach($kriterias as $k)
                            <th class="px-6 py-4 text-center">{{ $k->kode }}</th>
                            @endforeach
                            <th class="px-6 py-4 text-center bg-blue-100/60 text-blue-900 font-extrabold">Bobot Prioritas ($W_j$)</th>
                            <th class="px-6 py-4 text-center bg-indigo-100/60 text-indigo-900 font-extrabold">Persentase</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-medium">
                        @foreach($kriterias as $i => $rowK)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap font-bold text-[#0A1A44]">
                                {{ $rowK->kode }} - {{ $rowK->nama }}
                            </td>
                            @foreach($kriterias as $j => $colK)
                            <td class="px-6 py-4 text-center font-mono text-xs text-gray-500">
                                {{ number_format($ahpResult['norm_matrix'][$i][$j] ?? 0, 4, ',', '.') }}
                            </td>
                            @endforeach
                            <!-- Bobot W_j -->
                            <td class="px-6 py-4 text-center font-mono font-black text-blue-700 bg-blue-50/40 text-base">
                                {{ number_format($ahpResult['weights'][$i] ?? 0, 4, ',', '.') }}
                            </td>
                            <!-- Persentase Progress -->
                            <td class="px-6 py-4 text-center bg-indigo-50/30">
                                <span class="font-extrabold text-indigo-700">{{ number_format(($ahpResult['weights'][$i] ?? 0) * 100, 2) }}%</span>
                                <div class="w-20 bg-gray-200 rounded-full h-1.5 mx-auto mt-1 overflow-hidden">
                                    <div class="bg-indigo-600 h-1.5 rounded-full" style="width: {{ ($ahpResult['weights'][$i] ?? 0) * 100 }}%"></div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        <tr class="bg-blue-50/70 font-extrabold text-blue-950">
                            <td class="px-6 py-4 uppercase text-xs tracking-wider" colspan="{{ $kriterias->count() + 1 }}">Total Bobot (&Sigma; W)</td>
                            <td class="px-6 py-4 text-center font-mono text-base">
                                {{ number_format(array_sum($ahpResult['weights'] ?? []), 4, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center font-mono text-base">100.00%</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
