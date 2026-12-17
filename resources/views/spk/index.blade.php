<x-app-layout>
    <div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto min-h-screen">
        
        <!-- Header Section -->
        <div class="mb-8 bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-700 uppercase tracking-wider">
                        Spatial Decision Support System
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700">
                        AHP - TOPSIS
                    </span>
                </div>
                <h2 class="text-2xl font-black text-[#0A1A44] tracking-tight">
                    Prioritas Penertiban & Penataan Jukir
                </h2>
                <p class="text-sm text-gray-500 mt-1 font-medium">
                    Hasil analisis multikriteria spasial Unit Pengelola Perparkiran Dishub DKI Jakarta Timur
                </p>
            </div>
            
            <div class="flex flex-wrap gap-3">
                <form action="{{ route('spk.recalculate') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold text-xs uppercase tracking-wider shadow-sm transition duration-150 gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Hitung Ulang SPK
                    </button>
                </form>

                <a href="{{ route('spk.ahp') }}" class="inline-flex items-center px-4 py-2.5 bg-white border border-gray-200 rounded-xl font-semibold text-xs text-gray-700 uppercase tracking-wider shadow-sm hover:bg-gray-50 transition duration-150 gap-2">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>
                    </svg>
                    Bobot AHP
                </a>

                <a href="{{ route('map.monitor') }}" class="inline-flex items-center px-4 py-2.5 bg-[#0A1A44] text-white rounded-xl font-semibold text-xs uppercase tracking-wider shadow-md hover:bg-[#0E2259] transition duration-150 gap-2">
                    <svg class="w-4 h-4 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                    Peta GIS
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

        <!-- Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <!-- Prioritas 1: Penertiban Segera -->
            <div class="bg-white p-5 rounded-2xl border border-red-100 shadow-sm relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-red-600 uppercase tracking-wider">Prioritas I (Segera)</p>
                        <h3 class="text-2xl font-black text-[#0A1A44] mt-1">{{ $stats['prioritas_1'] }} <span class="text-xs font-medium text-gray-500">Titik</span></h3>
                        <p class="text-[11px] text-gray-500 mt-1">Skor $V_i \ge 0.60$ (Operasi Gabungan)</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center border border-red-200">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Prioritas 2: Pengawasan Berkala -->
            <div class="bg-white p-5 rounded-2xl border border-amber-100 shadow-sm relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-amber-600 uppercase tracking-wider">Prioritas II (Pengawasan)</p>
                        <h3 class="text-2xl font-black text-[#0A1A44] mt-1">{{ $stats['prioritas_2'] }} <span class="text-xs font-medium text-gray-500">Titik</span></h3>
                        <p class="text-[11px] text-gray-500 mt-1">Skor $0.40 \le V_i < 0.60$</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-200">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Prioritas 3: Rekomendasi Mitra Resmi -->
            <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Prioritas III (Prospek Mitra)</p>
                        <h3 class="text-2xl font-black text-[#0A1A44] mt-1">{{ $stats['prioritas_3'] }} <span class="text-xs font-medium text-gray-500">Titik</span></h3>
                        <p class="text-[11px] text-gray-500 mt-1">Skor $V_i < 0.40$ (Layak Diresmikan)</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-200">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Pelanggaran Buffer Spasial -->
            <div class="bg-white p-5 rounded-2xl border border-purple-100 shadow-sm relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-purple-600 uppercase tracking-wider">Pelanggaran Buffer Spasial</p>
                        <h3 class="text-2xl font-black text-[#0A1A44] mt-1">{{ $stats['melanggar_buffer'] }} <span class="text-xs font-medium text-gray-500">Titik</span></h3>
                        <p class="text-[11px] text-gray-500 mt-1">< 50m dari Simpang/Fasum Vital</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center border border-purple-200">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Peringkat Hasil TOPSIS -->
        <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
            <div class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-gradient-to-r from-gray-50 to-white">
                <div>
                    <h3 class="text-lg font-bold text-[#0A1A44]">Tabel Perangkingan Alternatif (TOPSIS Ranking)</h3>
                    <p class="text-xs text-gray-500">Berdasarkan kedekatan relatif terhadap Solusi Ideal Positif ($A^+$) dan Solusi Ideal Negatif ($A^-$)</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-medium text-gray-400">Total: {{ $lokasis->count() }} Lokasi</span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50/75 text-xs uppercase font-bold text-gray-500 tracking-wider border-b border-gray-200/60">
                        <tr>
                            <th class="px-6 py-4">Peringkat</th>
                            <th class="px-6 py-4">Nama Titik Parkir</th>
                            <th class="px-6 py-4">Kecamatan</th>
                            <th class="px-6 py-4">Kelas Jalan</th>
                            <th class="px-6 py-4">Fasum Terdekat & Jarak Spasial</th>
                            <th class="px-6 py-4">Status Buffer (50m)</th>
                            <th class="px-6 py-4 text-center">Skor TOPSIS ($V_i$)</th>
                            <th class="px-6 py-4">Rekomendasi Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-medium">
                        @forelse($lokasis as $lokasi)
                        <tr class="hover:bg-blue-50/40 transition duration-150">
                            <!-- Peringkat -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="inline-flex items-center justify-center w-8 h-8 rounded-full font-extrabold text-xs
                                    {{ $lokasi->ranking_topsis == 1 ? 'bg-amber-100 text-amber-800 ring-2 ring-amber-400' :
                                       ($lokasi->ranking_topsis <= 3 ? 'bg-blue-100 text-blue-800 font-bold' : 'bg-gray-100 text-gray-700') }}">
                                    #{{ $lokasi->ranking_topsis }}
                                </div>
                            </td>

                            <!-- Nama Lokasi -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-bold text-[#0A1A44]">{{ $lokasi->nama_lokasi }}</div>
                                <div class="text-xs text-gray-400">Kapasitas: {{ $lokasi->kapasitas }} Kendaraan</div>
                            </td>

                            <!-- Kecamatan -->
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                {{ $lokasi->kecamatan ?? '-' }}
                            </td>

                            <!-- Kelas Jalan -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-md text-xs font-semibold uppercase
                                    {{ $lokasi->kelas_jalan == 'arteri' ? 'bg-red-50 text-red-700 border border-red-200' :
                                       ($lokasi->kelas_jalan == 'kolektor' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-gray-50 text-gray-700 border border-gray-200') }}">
                                    {{ $lokasi->kelas_jalan }}
                                </span>
                            </td>

                            <!-- Fasum Terdekat & Jarak Spasial -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-xs font-bold text-gray-800">{{ $lokasi->fasilitasTerdekat?->nama_fasilitas ?? 'Terdeteksi Otomatis' }}</div>
                                <div class="text-[11px] text-blue-600 font-semibold">{{ number_format($lokasi->jarak_fasum_meter, 1, ',', '.') }} meter</div>
                            </td>

                            <!-- Status Buffer -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($lokasi->is_violating_buffer)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-red-100 text-red-800 border border-red-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-600 animate-pulse"></span>
                                        Melanggar Buffer
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        Aman (>50m)
                                    </span>
                                @endif
                            </td>

                            <!-- Skor TOPSIS -->
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="text-base font-black text-[#0A1A44] font-mono">
                                    {{ number_format($lokasi->skor_topsis, 4, ',', '.') }}
                                </div>
                                <div class="w-24 bg-gray-200 rounded-full h-1.5 mx-auto mt-1 overflow-hidden">
                                    <div class="h-1.5 rounded-full {{ $lokasi->skor_topsis >= 0.6 ? 'bg-red-500' : ($lokasi->skor_topsis >= 0.4 ? 'bg-amber-500' : 'bg-emerald-500') }}"
                                         style="width: {{ min(100, $lokasi->skor_topsis * 100) }}%"></div>
                                </div>
                            </td>

                            <!-- Rekomendasi Tindakan -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($lokasi->rekomendasi_topsis == 'penertiban_segera')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-red-50 text-red-700 border border-red-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-600 animate-pulse"></span>
                                        Prioritas I - Penertiban
                                    </span>
                                @elseif($lokasi->rekomendasi_topsis == 'pengawasan_berkala')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Prioritas II - Pengawasan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Prioritas III - Mitra Resmi
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-10 text-gray-500 text-sm">
                                Belum ada data lokasi parkir yang dihitung. Klik tombol "Hitung Ulang SPK" di atas.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Matriks Kriteria Reference Card -->
        <div class="bg-gradient-to-r from-blue-900 to-[#0A1A44] rounded-2xl p-6 text-white shadow-xl relative overflow-hidden">
            <div class="relative z-10">
                <h4 class="text-lg font-bold mb-2">Penjelasan Kriteria & Bobot AHP yang Digunakan:</h4>
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mt-4 text-xs">
                    @foreach($kriterias as $kriteria)
                    <div class="bg-white/10 rounded-xl p-3 border border-white/10 backdrop-blur-md">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-bold text-cyan-300">{{ $kriteria->kode }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $kriteria->jenis == 'benefit' ? 'bg-emerald-500/30 text-emerald-300' : 'bg-red-500/30 text-red-300' }}">
                                {{ strtoupper($kriteria->jenis) }}
                            </span>
                        </div>
                        <div class="font-semibold text-white truncate">{{ $kriteria->nama }}</div>
                        <div class="mt-2 text-cyan-200 text-sm font-black">
                            Bobot: {{ number_format($kriteria->bobot * 100, 1) }}%
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
