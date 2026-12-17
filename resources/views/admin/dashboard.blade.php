<x-app-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8 space-y-7 max-w-7xl mx-auto">
        
        <!-- 1. Command Center Operational Header -->
        <div class="bg-[#0B132B] rounded-2xl p-6 sm:p-8 text-white shadow-xl border border-slate-800 relative overflow-hidden">
            <!-- Subtle professional background lighting -->
            <div class="absolute -right-20 -top-20 w-80 h-80 bg-blue-600/15 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -left-20 -bottom-20 w-80 h-80 bg-indigo-600/15 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div>
                    <div class="flex items-center gap-2.5 mb-2.5">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/20">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            Pusat Komando Aktif
                        </span>
                        <span class="text-xs text-slate-400 font-semibold">• Suku Dinas Perhubungan Jakarta Timur</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight leading-snug">
                        Monitoring & Pengawasan Perparkiran
                    </h1>
                    <p class="text-slate-300 text-sm sm:text-base mt-1 max-w-2xl leading-relaxed">
                        Dasbor supervisi terpadu untuk monitoring juru parkir, validasi setoran retribusi, pemantauan spasial GIS, dan rekomendasi penertiban SPK.
                    </p>
                </div>

                <!-- Quick Action Command Strip -->
                <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 flex-shrink-0">
                    <a href="{{ route('map.monitor') }}" 
                       class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold shadow-sm transition-all focus:outline-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                        </svg>
                        <span>Peta GIS</span>
                    </a>

                    <a href="{{ route('spk.index') }}" 
                       class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-white/[0.08] hover:bg-white/[0.14] text-white text-xs font-bold border border-white/10 transition-all focus:outline-none">
                        <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <span>Prioritas SPK</span>
                    </a>

                    <a href="{{ route('lokasi.approvals') }}" 
                       class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-white/[0.08] hover:bg-white/[0.14] text-white text-xs font-bold border border-white/10 transition-all focus:outline-none relative">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Persetujuan</span>
                        @if($stats['pending_approvals'] > 0)
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-400 text-slate-900 leading-none">
                            {{ $stats['pending_approvals'] }}
                        </span>
                        @endif
                    </a>
                </div>
            </div>
        </div>

        <!-- 2. Operational Attention Banners (Conditional Alerts) -->
        @if($stats['pending_approvals'] > 0)
        <div class="rounded-2xl bg-amber-500/10 border border-amber-500/20 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="p-2 rounded-xl bg-amber-500/20 text-amber-700 flex-shrink-0 mt-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-amber-900">Perhatian Supervisi: Menunggu Persetujuan Lokasi Baru</h3>
                    <p class="text-xs text-amber-800 mt-0.5">
                        Terdapat <strong>{{ $stats['pending_approvals'] }} titik parkir baru</strong> yang diajukan oleh staf lapangan dan membutuhkan verifikasi foto, titik koordinat, dan perizinan.
                    </p>
                </div>
            </div>
            <a href="{{ route('lokasi.approvals') }}" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow-sm transition-colors text-center flex-shrink-0">
                Tinjau Pengajuan ({{ $stats['pending_approvals'] }})
            </a>
        </div>
        @endif

        @if($stats['spk_penertiban'] > 0)
        <div class="rounded-2xl bg-rose-500/10 border border-rose-500/20 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="p-2 rounded-xl bg-rose-500/20 text-rose-700 flex-shrink-0 mt-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-rose-900">Rekomendasi SPK TOPSIS: Penertiban Parkir Liar Terdeteksi</h3>
                    <p class="text-xs text-rose-800 mt-0.5">
                        Sistem mendeteksi <strong>{{ $stats['spk_penertiban'] }} titik parkir</strong> dengan tingkat keparahan tinggi (melanggar batas fasilitas publik / kemacetan) yang direkomendasikan untuk operasi penertiban.
                    </p>
                </div>
            </div>
            <a href="{{ route('spk.index') }}" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm transition-colors text-center flex-shrink-0">
                Lihat Rangking Prioritas SPK
            </a>
        </div>
        @endif

        <!-- 3. Primary KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            
            <!-- KPI 1: Realisasi Retribusi -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Retribusi</span>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-3">
                    <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                        <span class="text-sm font-bold text-slate-500">Rp</span> {{ number_format($stats['total_setoran'], 0, ',', '.') }}
                    </h3>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                            Bulan ini: Rp {{ number_format($stats['setoran_bulan_ini'], 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- KPI 2: Titik Lokasi Parkir -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Lokasi Terpantau</span>
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-3">
                    <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                        {{ $stats['total_lokasi'] }} <span class="text-sm font-semibold text-slate-500">Titik Aktif</span>
                    </h3>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="text-[11px] font-medium text-slate-500">
                            <strong class="text-slate-800">{{ $stats['lokasi_gis_mapped'] }}</strong> terpetakan GIS • 
                            <strong class="text-rose-600">{{ $stats['buffer_violations'] }}</strong> zona buffer
                        </span>
                    </div>
                </div>
            </div>

            <!-- KPI 3: Personel Juru Parkir -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Data Juru Parkir</span>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-3">
                    <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                        {{ $stats['total_jukir'] }} <span class="text-sm font-semibold text-slate-500">Personel</span>
                    </h3>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="text-[11px] font-medium text-slate-500">
                            <strong class="text-emerald-700">{{ $stats['jukir_aktif'] }}</strong> Aktif • 
                            <strong class="text-blue-700">{{ $stats['jukir_mitra'] }}</strong> Mitra Resmi
                        </span>
                    </div>
                </div>
            </div>

            <!-- KPI 4: Indeks SPK & Pengawasan Lapangan -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Evaluasi SPK</span>
                    <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-3">
                    <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                        {{ $stats['spk_penertiban'] }} <span class="text-sm font-semibold text-rose-600">Perlu Ditertibkan</span>
                    </h3>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="text-[11px] font-medium text-slate-500">
                            <strong class="text-amber-700">{{ $stats['spk_pengawasan'] }}</strong> Pengawasan • 
                            <strong class="text-emerald-700">{{ $stats['spk_mitra'] }}</strong> Layak Mitra
                        </span>
                    </div>
                </div>
            </div>

        </div>

        <!-- 4. Visual Analytics (Charts Section) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Chart 1: Tren Pendapatan 6 Bulan (2 Kolom) -->
            <div class="lg:col-span-2 bg-white p-6 sm:p-7 rounded-2xl shadow-sm border border-slate-200/80 flex flex-col justify-between">
                <div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Tren Realisasi Retribusi Parkir</h3>
                            <p class="text-xs text-slate-500 font-medium mt-0.5">Catatan agregat penerimaan retribusi 6 bulan terakhir</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-semibold self-start sm:self-auto">
                            <span class="w-2 h-2 rounded-full bg-blue-600"></span> Semester Aktif
                        </span>
                    </div>
                    <div class="relative w-full h-64 sm:h-72">
                        <canvas id="setoranChart"></canvas>
                    </div>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span>Sumber data: Rekapitulasi Tarik Setoran Staf Lapangan & QRIS</span>
                    <a href="{{ route('setoran.index') }}" class="font-bold text-blue-600 hover:text-blue-800">Buka Rekap →</a>
                </div>
            </div>

            <!-- Chart 2: Distribusi Status Jukir (1 Kolom) -->
            <div class="bg-white p-6 sm:p-7 rounded-2xl shadow-sm border border-slate-200/80 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Distribusi Status Juru Parkir</h3>
                            <p class="text-xs text-slate-500 font-medium mt-0.5">Komposisi jukir terdaftar</p>
                        </div>
                        <span class="text-xs font-bold text-slate-400">{{ $stats['total_jukir'] }} Total</span>
                    </div>
                    <div class="relative w-full h-56 flex items-center justify-center">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span>Validasi kartu QR aktif: {{ $stats['jukir_mitra'] + $stats['jukir_aktif'] }} Jukir</span>
                    <a href="{{ route('jukir.index') }}" class="font-bold text-blue-600 hover:text-blue-800">Kelola Jukir →</a>
                </div>
            </div>

        </div>

        <!-- 5. Feature Synergy Hub (3-Column Grid) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Card 1: Prioritas Penertiban SPK TOPSIS -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <div class="p-1.5 rounded-lg bg-rose-50 text-rose-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900">Prioritas Penertiban (SPK)</h3>
                        </div>
                        <span class="text-[11px] font-bold text-rose-600 bg-rose-50 px-2 py-0.5 rounded">TOPSIS</span>
                    </div>

                    <div class="space-y-3">
                        @forelse($topSpkPenertiban as $spk)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 hover:bg-slate-100/80 transition-colors">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-start gap-2.5 overflow-hidden">
                                    <span class="w-5 h-5 rounded-full bg-slate-800 text-white font-bold text-[10px] flex items-center justify-center flex-shrink-0 mt-0.5">
                                        {{ $spk->ranking_topsis }}
                                    </span>
                                    <div class="overflow-hidden">
                                        <p class="text-xs font-bold text-slate-900 truncate" title="{{ $spk->nama_lokasi }}">
                                            {{ $spk->nama_lokasi }}
                                        </p>
                                        <p class="text-[10px] text-slate-500 truncate mt-0.5">
                                            Kec. {{ $spk->kecamatan ?? '-' }} • Skor {{ number_format($spk->skor_topsis, 4) }}
                                        </p>
                                    </div>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[9px] font-extrabold uppercase flex-shrink-0 {{ $spk->rekomendasi_topsis === 'penertiban_segera' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ str_replace('_', ' ', $spk->rekomendasi_topsis) }}
                                </span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-6 text-xs text-slate-400">
                            Belum ada kalkulasi SPK TOPSIS.
                        </div>
                        @endforelse
                    </div>
                </div>

                <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-400">Metode AHP + TOPSIS</span>
                    <a href="{{ route('spk.index') }}" class="font-bold text-blue-600 hover:text-blue-800">Buka Hasil SPK →</a>
                </div>
            </div>

            <!-- Card 2: Top Lokasi Retribusi Tertinggi -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <div class="p-1.5 rounded-lg bg-blue-50 text-blue-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                </svg>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900">Top Kontributor Retribusi</h3>
                        </div>
                        <span class="text-[11px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded">Pendapatan</span>
                    </div>

                    <div class="space-y-3">
                        @forelse($topLokasi as $index => $lok)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-2 hover:bg-slate-100/80 transition-colors">
                            <div class="flex items-center gap-2.5 overflow-hidden">
                                <span class="w-5 h-5 rounded-full bg-blue-600 text-white font-bold text-[10px] flex items-center justify-center flex-shrink-0">
                                    {{ $index + 1 }}
                                </span>
                                <div class="overflow-hidden">
                                    <p class="text-xs font-bold text-slate-900 truncate" title="{{ $lok->lokasiParkir->nama_lokasi ?? 'Unknown' }}">
                                        {{ $lok->lokasiParkir->nama_lokasi ?? 'Unknown' }}
                                    </p>
                                    <p class="text-[10px] text-slate-500 truncate mt-0.5">
                                        Kec. {{ $lok->lokasiParkir->kecamatan ?? '-' }}
                                    </p>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-blue-700 bg-blue-50/80 px-2.5 py-1 rounded-lg border border-blue-100 flex-shrink-0">
                                Rp {{ number_format($lok->total, 0, ',', '.') }}
                            </span>
                        </div>
                        @empty
                        <div class="text-center py-6 text-xs text-slate-400">
                            Belum ada transaksi setoran per lokasi.
                        </div>
                        @endforelse
                    </div>
                </div>

                <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-400">Total titik: {{ $stats['total_lokasi'] }}</span>
                    <a href="{{ route('lokasi.index') }}" class="font-bold text-blue-600 hover:text-blue-800">Semua Lokasi →</a>
                </div>
            </div>

            <!-- Card 3: Aktivitas Setoran Terbaru (Audit Trail) -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <div class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900">Setoran Retribusi Terkini</h3>
                        </div>
                        <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">Real-time</span>
                    </div>

                    <div class="space-y-3">
                        @forelse($setoranTerbaru as $setoran)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-2 hover:bg-slate-100/80 transition-colors">
                            <div class="flex items-center gap-2.5 overflow-hidden">
                                <div class="w-7 h-7 rounded-lg bg-gradient-to-tr from-slate-700 to-slate-900 text-white font-bold text-xs flex items-center justify-center flex-shrink-0">
                                    {{ strtoupper(substr($setoran->jukir->nama_lengkap ?? 'J', 0, 1)) }}
                                </div>
                                <div class="overflow-hidden">
                                    <p class="text-xs font-bold text-slate-900 truncate" title="{{ $setoran->jukir->nama_lengkap ?? 'Jukir' }}">
                                        {{ $setoran->jukir->nama_lengkap ?? 'Jukir' }}
                                    </p>
                                    <p class="text-[10px] text-slate-500 truncate mt-0.5">
                                        {{ $setoran->lokasiParkir->nama_lokasi ?? '-' }} • {{ \Carbon\Carbon::parse($setoran->tanggal_setoran)->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                            <span class="text-xs font-extrabold text-emerald-700 bg-emerald-50 px-2 py-1 rounded-md border border-emerald-100 flex-shrink-0">
                                +Rp {{ number_format($setoran->jumlah, 0, ',', '.') }}
                            </span>
                        </div>
                        @empty
                        <div class="text-center py-6 text-xs text-slate-400">
                            Belum ada riwayat transaksi setoran.
                        </div>
                        @endforelse
                    </div>
                </div>

                <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-400">Ditarik oleh Staf Lapangan</span>
                    <a href="{{ route('setoran.index') }}" class="font-bold text-blue-600 hover:text-blue-800">Semua Catatan →</a>
                </div>
            </div>

        </div>

        <!-- 6. GIS Spatial Integration Banner -->
        <div class="bg-gradient-to-r from-slate-900 to-[#0B132B] rounded-2xl p-6 text-white shadow-sm border border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-600/20 border border-blue-500/30 text-blue-400 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-white">Visualisasi Peta Spasial & Pemantauan Buffer GIS</h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Tinjau sebaran geografis titik parkir, zona larangan buffer fasilitas publik, dan navigasi rute penertiban secara interaktif di Map Monitor.
                    </p>
                </div>
            </div>
            <a href="{{ route('map.monitor') }}" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold transition-colors shadow-sm flex items-center justify-center gap-2 flex-shrink-0">
                <span>Buka Map Monitor GIS</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>

    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Chart 1: Setoran Bulanan Line Chart with Professional Styling
            const ctx1 = document.getElementById('setoranChart');
            if (ctx1) {
                const chart1 = ctx1.getContext('2d');
                let gradient = chart1.createLinearGradient(0, 0, 0, 300);
                gradient.addColorStop(0, 'rgba(29, 78, 216, 0.25)'); // blue-700
                gradient.addColorStop(1, 'rgba(29, 78, 216, 0.00)');

                new Chart(chart1, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($setoranBulanan->pluck('bulan')) !!},
                        datasets: [{
                            label: 'Realisasi Setoran',
                            data: {!! json_encode($setoranBulanan->pluck('total')) !!},
                            borderColor: '#1d4ed8', // blue-700
                            backgroundColor: gradient,
                            borderWidth: 2.5,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#1d4ed8',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            fill: true,
                            tension: 0.35
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0B132B',
                                titleFont: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' },
                                bodyFont: { family: 'Plus Jakarta Sans', size: 13, weight: '600' },
                                padding: 12,
                                cornerRadius: 8,
                                displayColors: false,
                                callbacks: {
                                    label: function(context) {
                                        let val = context.raw || 0;
                                        return 'Total: Rp ' + val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f1f5f9' },
                                ticks: {
                                    font: { family: 'Plus Jakarta Sans', size: 11 },
                                    color: '#64748b',
                                    callback: function(value) {
                                        if (value >= 1000000) return 'Rp ' + (value / 1000000) + ' Jt';
                                        if (value >= 1000) return 'Rp ' + (value / 1000) + ' Rb';
                                        return 'Rp ' + value;
                                    }
                                }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: { family: 'Plus Jakarta Sans', size: 11 }, color: '#64748b' }
                            }
                        }
                    }
                });
            }

            // Chart 2: Status Distribution Doughnut Chart
            const ctx2 = document.getElementById('statusChart');
            if (ctx2) {
                const chart2 = ctx2.getContext('2d');
                new Chart(chart2, {
                    type: 'doughnut',
                    data: {
                        labels: ['Aktif', 'Mitra Resmi', 'Prospek Mitra', 'Tidak Aktif'],
                        datasets: [{
                            data: [
                                {{ $statusJukir['aktif'] ?? 0 }},
                                {{ $statusJukir['mitra_resmi'] ?? 0 }},
                                {{ $statusJukir['prospek_mitra'] ?? 0 }},
                                {{ $statusJukir['tidak_aktif'] ?? 0 }}
                            ],
                            backgroundColor: ['#10b981', '#2563eb', '#f59e0b', '#ef4444'],
                            borderWidth: 2,
                            borderColor: '#ffffff',
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 14,
                                    usePointStyle: true,
                                    pointStyle: 'circle',
                                    font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' },
                                    color: '#475569'
                                }
                            },
                            tooltip: {
                                backgroundColor: '#0B132B',
                                titleFont: { family: 'Plus Jakarta Sans', size: 12 },
                                bodyFont: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' },
                                padding: 10,
                                cornerRadius: 8
                            }
                        }
                    }
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
