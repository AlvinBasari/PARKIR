<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-100">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                        Basis Data Geospasial
                    </span>
                    <span class="text-xs text-slate-400 font-semibold">• Suku Dinas Perhubungan Jakarta Timur</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Manajemen Titik Lokasi Parkir
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">
                    Kelola data titik parkir, status supervisi verifikasi lapangan, radius buffer fasilitas publik, dan zonasi penertiban.
                </p>
            </div>

            <!-- Quick Action Hub -->
            <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 flex-shrink-0">
                @if($stats['pending'] > 0)
                <a href="{{ route('lokasi.approvals') }}"
                   class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white px-3.5 py-2.5 rounded-xl text-xs font-bold shadow-sm transition-all animate-pulse">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Persetujuan Staf</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-white text-amber-900">
                        {{ $stats['pending'] }}
                    </span>
                </a>
                @else
                <a href="{{ route('lokasi.approvals') }}"
                   class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 px-3.5 py-2.5 rounded-xl text-xs font-bold shadow-sm transition-all">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Persetujuan Usulan</span>
                </a>
                @endif

                <a href="{{ route('map.monitor') }}"
                   class="inline-flex items-center gap-2 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                    <span>Peta Spasial GIS</span>
                </a>

                <a href="{{ route('lokasi.create') }}"
                   class="inline-flex items-center gap-2 bg-[#0B132B] hover:bg-blue-700 text-white px-4 py-2.5 rounded-xl text-xs font-bold shadow-sm transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Tambah Lokasi Manual</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <x-flash-message />

            <!-- Tab Switcher: Lokasi Parkir vs Fasilitas Umum vs Aduan Warga -->
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-3">
                <div class="inline-flex flex-wrap items-center gap-1.5 bg-slate-100 p-1 rounded-xl border border-slate-200/80">
                    <a href="{{ route('lokasi.index', ['tab' => 'parkir']) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold transition-all {{ $activeTab === 'parkir' ? 'bg-[#0B132B] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Titik Lokasi Parkir</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $activeTab === 'parkir' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                            {{ $stats['total'] }}
                        </span>
                    </a>
                    <a href="{{ route('lokasi.index', ['tab' => 'fasum']) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold transition-all {{ $activeTab === 'fasum' ? 'bg-cyan-700 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>Fasilitas Umum (Zona Buffer)</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $activeTab === 'fasum' ? 'bg-white/20 text-white' : 'bg-cyan-100 text-cyan-800' }}">
                            {{ $totalFasum }}
                        </span>
                    </a>
                    <a href="{{ route('lokasi.index', ['tab' => 'aduan']) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold transition-all {{ $activeTab === 'aduan' ? 'bg-rose-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                        </svg>
                        <span>Aduan Masyarakat</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $activeTab === 'aduan' ? 'bg-white/20 text-white' : ($totalAduanMasuk > 0 ? 'bg-rose-100 text-rose-700' : 'bg-slate-200 text-slate-700') }}">
                            {{ $aduans->count() }}
                        </span>
                    </a>
                </div>

                @if($activeTab === 'fasum')
                <button type="button" onclick="openFasumModal()"
                        class="inline-flex items-center gap-2 bg-cyan-700 hover:bg-cyan-800 text-white px-4 py-2.5 rounded-xl text-xs font-bold shadow-sm transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Tambah Fasilitas Umum</span>
                </button>
                @endif
            </div>

            @if($activeTab === 'parkir')
            <!-- 1. KPI Operational Metrics Strip -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                
                <!-- KPI 1: Total Titik Parkir -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Titik Parkir</p>
                        <h3 class="text-2xl font-extrabold text-slate-900 mt-1">
                            {{ $stats['total'] }} <span class="text-xs font-semibold text-slate-500">Lokasi</span>
                        </h3>
                        <p class="text-[11px] text-slate-500 mt-1">
                            Total Kapasitas: <strong class="text-slate-800">{{ number_format($stats['total_kapasitas']) }}</strong> SRP
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                </div>

                <!-- KPI 2: Status Supervisi & Verifikasi -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Status Supervisi</p>
                        <h3 class="text-2xl font-extrabold text-emerald-700 mt-1">
                            {{ $stats['disetujui'] }} <span class="text-xs font-semibold text-slate-500">Resmi Berizin</span>
                        </h3>
                        <p class="text-[11px] text-slate-500 mt-1">
                            <strong class="text-amber-700">{{ $stats['pending'] }}</strong> Menunggu ACC • 
                            <strong class="text-rose-600">{{ $stats['ditolak'] }}</strong> Ditolak
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>

                <!-- KPI 3: Kepatuhan Zonasi Buffer GIS -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Zonasi Buffer GIS</p>
                        <h3 class="text-2xl font-extrabold text-rose-600 mt-1">
                            {{ $stats['buffer_violations'] }} <span class="text-xs font-semibold text-rose-500">Melanggar Buffer</span>
                        </h3>
                        <p class="text-[11px] text-slate-500 mt-1">
                            <strong class="text-slate-800">{{ $stats['gis_mapped'] }}</strong> terpetakan koordinat GPS
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                </div>

                <!-- KPI 4: Operasional Lapangan -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Status Operasional</p>
                        <h3 class="text-2xl font-extrabold text-slate-900 mt-1">
                            {{ $stats['aktif'] }} <span class="text-xs font-semibold text-emerald-600 font-bold">Aktif</span>
                        </h3>
                        <p class="text-[11px] text-slate-500 mt-1">
                            <strong class="text-slate-400">{{ $stats['nonaktif'] }}</strong> Titik Non-Aktif
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                </div>

            </div>

            <!-- 2. Charts Section (Distribusi Wilayah & Kendaraan) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Sebaran per Kecamatan (2 Kolom) -->
                <div class="lg:col-span-2 bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Sebaran Titik Parkir per Kecamatan</h3>
                            <p class="text-xs text-slate-500 font-medium">Distribusi geografis di wilayah Jakarta Timur</p>
                        </div>
                        <span class="px-2.5 py-1 bg-slate-100 text-slate-600 text-[10px] font-bold rounded-lg">Wilayah</span>
                    </div>
                    <div class="relative w-full h-48">
                        <canvas id="kecamatanChart"></canvas>
                    </div>
                </div>

                <!-- Proporsi Kendaraan (1 Kolom) -->
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Jenis Kendaraan</h3>
                            <p class="text-xs text-slate-500 font-medium">Klasifikasi peruntukan parkir</p>
                        </div>
                        <span class="px-2.5 py-1 bg-slate-100 text-slate-600 text-[10px] font-bold rounded-lg">Kategori</span>
                    </div>
                    <div class="relative w-full h-48 flex items-center justify-center">
                        <canvas id="kendaraanChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- 3. Advanced Multi-Filter & Search Bar -->
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200/80 space-y-3">
                <form method="GET" action="{{ route('lokasi.index') }}" class="space-y-3">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                        
                        <!-- Search Box (Col span 2) -->
                        <div class="sm:col-span-2 relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Cari nama lokasi, jalan, kelurahan, atau kecamatan..."
                                   class="w-full pl-10 pr-4 py-2 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-xs transition">
                        </div>

                        <!-- Filter Status Supervisi -->
                        <div>
                            <select name="status_verifikasi" class="w-full py-2 px-3 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-xs text-slate-700 font-medium">
                                <option value="">Semua Status Supervisi</option>
                                <option value="disetujui" {{ request('status_verifikasi') === 'disetujui' ? 'selected' : '' }}>Resmi (Disetujui)</option>
                                <option value="menunggu_persetujuan" {{ request('status_verifikasi') === 'menunggu_persetujuan' ? 'selected' : '' }}>Menunggu ACC Staf</option>
                                <option value="ditolak" {{ request('status_verifikasi') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>

                        <!-- Filter Kecamatan -->
                        <div>
                            <select name="kecamatan" class="w-full py-2 px-3 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-xs text-slate-700 font-medium">
                                <option value="">Semua Kecamatan</option>
                                @foreach($listKecamatan as $kec)
                                    <option value="{{ $kec }}" {{ request('kecamatan') === $kec ? 'selected' : '' }}>Kec. {{ $kec }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filter Buffer GIS -->
                        <div>
                            <select name="buffer" class="w-full py-2 px-3 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-xs text-slate-700 font-medium">
                                <option value="">Semua Zona Buffer</option>
                                <option value="violating" {{ request('buffer') === 'violating' ? 'selected' : '' }}>Melanggar Buffer (<500m Fasum)</option>
                                <option value="safe" {{ request('buffer') === 'safe' ? 'selected' : '' }}>Zona Aman (>500m Fasum)</option>
                            </select>
                        </div>

                    </div>

                    <!-- Row 2: Secondary Filters & Action Buttons -->
                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100">
                        <div class="flex flex-wrap items-center gap-3">
                            <!-- Filter Jenis Kendaraan -->
                            <select name="jenis_kendaraan" class="py-1.5 px-3 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white text-xs text-slate-700">
                                <option value="">Semua Kendaraan</option>
                                <option value="motor" {{ request('jenis_kendaraan') === 'motor' ? 'selected' : '' }}>Motor</option>
                                <option value="mobil" {{ request('jenis_kendaraan') === 'mobil' ? 'selected' : '' }}>Mobil</option>
                                <option value="campuran" {{ request('jenis_kendaraan') === 'campuran' ? 'selected' : '' }}>Campuran</option>
                            </select>

                            <!-- Filter Status Operasional -->
                            <select name="is_active" class="py-1.5 px-3 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white text-xs text-slate-700">
                                <option value="">Semua Status Operasi</option>
                                <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Hanya Aktif</option>
                                <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Hanya Non-Aktif</option>
                            </select>

                            <!-- Sorting Option -->
                            <select name="sort" class="py-1.5 px-3 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white text-xs text-slate-700 font-semibold">
                                <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                                <option value="spk" {{ request('sort') === 'spk' ? 'selected' : '' }}>Urutkan: Prioritas SPK TOPSIS</option>
                                <option value="kapasitas" {{ request('sort') === 'kapasitas' ? 'selected' : '' }}>Urutkan: Kapasitas Terbesar</option>
                                <option value="nama" {{ request('sort') === 'nama' ? 'selected' : '' }}>Urutkan: Nama (A-Z)</option>
                            </select>

                            <!-- Pilihan Jumlah Baris per Halaman -->
                            <select name="per_page" class="py-1.5 px-3 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white text-xs text-slate-700 font-semibold" title="Jumlah data per halaman">
                                <option value="5" {{ request('per_page', 5) == 5 ? 'selected' : '' }}>5 baris / hal</option>
                                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 baris / hal</option>
                                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 baris / hal</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 baris / hal</option>
                            </select>
                        </div>

                        <div class="flex items-center gap-2">
                            @if(request()->hasAny(['search', 'status_verifikasi', 'kecamatan', 'buffer', 'jenis_kendaraan', 'is_active', 'sort', 'per_page']))
                            <a href="{{ route('lokasi.index') }}" 
                                class="px-3.5 py-1.5 rounded-xl text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 transition-colors border border-rose-100 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                <span>Reset Filter</span>
                            </a>
                            @endif

                            <button type="submit" 
                                    class="px-5 py-1.5 rounded-xl text-xs font-bold bg-[#0B132B] hover:bg-blue-700 text-white shadow-sm transition-colors flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                                </svg>
                                <span>Terapkan Filter</span>
                            </button>
                        </div>
                    </div>

                </form>
            </div>

            <!-- 4. Interactive Data Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider text-[11px]">
                                <th class="py-3.5 px-4 w-12 text-center">No</th>
                                <th class="py-3.5 px-4">Titik Lokasi & Alamat</th>
                                <th class="py-3.5 px-4">Kepatuhan GIS & Buffer</th>
                                <th class="py-3.5 px-4">Kapasitas & Jalan</th>
                                <th class="py-3.5 px-4">Status Supervisi</th>
                                <th class="py-3.5 px-4">Rekomendasi SPK</th>
                                <th class="py-3.5 px-4 text-center">Operasional</th>
                                <th class="py-3.5 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($lokasis as $i => $lokasi)
                            <tr class="hover:bg-slate-50/70 transition-colors group">
                                
                                <!-- No -->
                                <td class="py-4 px-4 text-center text-slate-400 font-bold">
                                    {{ $lokasis->firstItem() + $i }}
                                </td>

                                <!-- Titik Lokasi & Alamat -->
                                <td class="py-4 px-4">
                                    <div class="flex items-start gap-3">
                                        <!-- Photo Thumbnail with Fallback -->
                                        <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden flex-shrink-0 flex items-center justify-center">
                                            @if($lokasi->foto_lokasi)
                                                <img src="{{ asset('storage/' . $lokasi->foto_lokasi) }}" alt="Foto" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="max-w-xs">
                                            <a href="{{ route('lokasi.show', $lokasi) }}" 
                                               class="font-extrabold text-slate-900 hover:text-blue-600 transition-colors text-sm line-clamp-1"
                                               title="{{ $lokasi->nama_lokasi }}">
                                                {{ $lokasi->nama_lokasi }}
                                            </a>
                                            <p class="text-slate-500 text-[11px] mt-0.5 line-clamp-1" title="{{ $lokasi->alamat }}">
                                                {{ $lokasi->alamat ?: 'Alamat belum diinput' }}
                                            </p>
                                            <div class="flex items-center gap-1.5 mt-1">
                                                @if(($lokasi->kategori_tempat_parkir ?? 'tepi_jalan') === 'tepi_jalan')
                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                        <svg class="w-2.5 h-2.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                                        <span>On-Street</span>
                                                    </span>
                                                @elseif($lokasi->kategori_tempat_parkir === 'pelataran_usaha')
                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                                        <svg class="w-2.5 h-2.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                                        <span>Minimarket/Ruko</span>
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold bg-blue-50 text-blue-800 border border-blue-200">
                                                        <svg class="w-2.5 h-2.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                                        <span>Off-Street</span>
                                                    </span>
                                                @endif
                                                <span class="inline-flex items-center gap-1 text-[10px] font-medium text-slate-500">
                                                    Kec. {{ $lokasi->kecamatan ?: '-' }} • Kel. {{ $lokasi->kelurahan ?: '-' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Kepatuhan GIS & Buffer -->
                                <td class="py-4 px-4">
                                    <div class="space-y-1">
                                        @if(($lokasi->kategori_tempat_parkir ?? 'tepi_jalan') === 'dalam_gedung')
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-extrabold bg-blue-50 text-blue-700 border border-blue-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                                Park & Ride Resmi (Legal)
                                            </span>
                                            <p class="text-[10px] text-slate-500 leading-tight">
                                                Dekat: <strong class="text-slate-700">{{ $lokasi->fasilitasTerdekat->nama_fasilitas ?? 'Fasum' }}</strong> 
                                                ({{ round($lokasi->jarak_fasum_meter) }}m)
                                            </p>
                                        @elseif($lokasi->is_violating_buffer)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                                                Melanggar Zona Steril (&le;{{ $lokasi->fasilitasTerdekat->radius_buffer_meter ?? 50 }}m)
                                            </span>
                                            <p class="text-[10px] text-slate-500 leading-tight">
                                                Dekat: <strong class="text-slate-700">{{ $lokasi->fasilitasTerdekat->nama_fasilitas ?? 'Fasilitas Publik' }}</strong> 
                                                ({{ round($lokasi->jarak_fasum_meter) }}m)
                                            </p>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Zona Aman Buffer
                                            </span>
                                            <p class="text-[10px] text-slate-400">
                                                Jarak fasum: {{ round($lokasi->jarak_fasum_meter) }}m
                                            </p>
                                        @endif

                                        @if($lokasi->latitude && $lokasi->longitude)
                                        <a href="{{ route('map.monitor', ['lat' => $lokasi->latitude, 'lng' => $lokasi->longitude]) }}" 
                                           class="inline-flex items-center gap-1 text-[10px] font-semibold text-blue-600 hover:text-blue-800 hover:underline"
                                           title="Buka titik koordinat di Peta GIS">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            </svg>
                                            <span>{{ number_format($lokasi->latitude, 4) }}, {{ number_format($lokasi->longitude, 4) }}</span>
                                        </a>
                                        @endif
                                    </div>
                                </td>

                                <!-- Kapasitas & Kelas Jalan -->
                                <td class="py-4 px-4">
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-1.5">
                                            <span class="font-extrabold text-slate-900 text-sm">{{ $lokasi->kapasitas ?: 0 }}</span>
                                            <span class="text-[10px] font-bold text-slate-400 uppercase">SRP</span>
                                            <span class="px-1.5 py-0.2 rounded text-[9px] font-bold uppercase {{ strtolower($lokasi->jenis_kendaraan) === 'mobil' ? 'bg-indigo-50 text-indigo-700' : 'bg-amber-50 text-amber-700' }}">
                                                {{ $lokasi->jenis_kendaraan ?: 'Motor' }}
                                            </span>
                                        </div>
                                        <p class="text-[10px] text-slate-500 capitalize">
                                            Jalan: <strong class="text-slate-700">{{ $lokasi->kelas_jalan ?: 'Kolektor' }}</strong>
                                        </p>
                                        <p class="text-[10px] text-slate-400">
                                            {{ $lokasi->jukirs->count() }} Jukir Bertugas
                                        </p>
                                    </div>
                                </td>

                                <!-- Status Supervisi -->
                                <td class="py-4 px-4">
                                    <div class="space-y-1">
                                        @if($lokasi->status_verifikasi === 'disetujui')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Resmi (Disetujui)
                                            </span>
                                        @elseif($lokasi->status_verifikasi === 'menunggu_persetujuan')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200 animate-pulse">
                                                <svg class="w-3 h-3 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                Menunggu ACC
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                Ditolak
                                            </span>
                                        @endif

                                        @if($lokasi->staf)
                                        <p class="text-[10px] text-slate-500 leading-tight">
                                            Survei: <span class="font-medium text-slate-700">{{ $lokasi->staf->name }}</span>
                                        </p>
                                        @endif
                                    </div>
                                </td>

                                <!-- Rekomendasi SPK TOPSIS -->
                                <td class="py-4 px-4">
                                    @if($lokasi->ranking_topsis)
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-1.5">
                                            <span class="w-5 h-5 rounded-full bg-slate-800 text-white font-extrabold text-[10px] flex items-center justify-center">
                                                #{{ $lokasi->ranking_topsis }}
                                            </span>
                                            <span class="text-[10px] font-bold text-slate-600">
                                                Skor: {{ number_format($lokasi->skor_topsis, 4) }}
                                            </span>
                                        </div>
                                        <span class="px-2 py-0.5 rounded text-[9px] font-extrabold uppercase {{ $lokasi->rekomendasi_topsis === 'penertiban_segera' ? 'bg-rose-100 text-rose-800' : ($lokasi->rekomendasi_topsis === 'pengawasan_berkala' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800') }}">
                                            {{ str_replace('_', ' ', $lokasi->rekomendasi_topsis) }}
                                        </span>
                                    </div>
                                    @else
                                    <span class="text-[11px] text-slate-400 font-medium">Belum dihitung</span>
                                    @endif
                                </td>

                                <!-- Status Operasional -->
                                <td class="py-4 px-4 text-center">
                                    @if($lokasi->is_active)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            Non-Aktif
                                        </span>
                                    @endif
                                </td>

                                <!-- Aksi -->
                                <td class="py-4 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <!-- Detail Button -->
                                        <a href="{{ route('lokasi.show', $lokasi) }}"
                                           class="p-1.5 text-slate-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors border border-transparent hover:border-blue-100" 
                                           title="Lihat Detail Lengkap & Peta">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>

                                        <!-- GIS Map Button -->
                                        @if($lokasi->latitude && $lokasi->longitude)
                                        <a href="{{ route('map.monitor', ['lat' => $lokasi->latitude, 'lng' => $lokasi->longitude]) }}"
                                           class="p-1.5 text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors border border-transparent hover:border-indigo-100" 
                                           title="Buka Titik di Map Monitor">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                            </svg>
                                        </a>
                                        @endif

                                        <!-- Edit Button -->
                                        <a href="{{ route('lokasi.edit', $lokasi) }}"
                                           class="p-1.5 text-slate-600 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-colors border border-transparent hover:border-amber-100" 
                                           title="Edit Informasi Lokasi">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                            </svg>
                                        </a>

                                        <!-- Toggle Status Button -->
                                        <form action="{{ route('lokasi.destroy', $lokasi) }}" method="POST"
                                              onsubmit="return confirm('Apakah Anda yakin ingin {{ $lokasi->is_active ? 'menonaktifkan' : 'mengaktifkan kembali' }} lokasi {{ addslashes($lokasi->nama_lokasi) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="p-1.5 rounded-lg transition-colors border border-transparent {{ $lokasi->is_active ? 'text-slate-400 hover:text-rose-600 hover:bg-rose-50 hover:border-rose-100' : 'text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 hover:border-emerald-100' }}" 
                                                    title="{{ $lokasi->is_active ? 'Nonaktifkan Titik Ini' : 'Aktifkan Kembali' }}">
                                                @if($lokasi->is_active)
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                                </svg>
                                                @else
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                @endif
                                            </button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="py-12 px-4 text-center">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center mb-3 text-slate-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                            </svg>
                                        </div>
                                        <p class="font-bold text-slate-700 text-sm">Tidak ada data lokasi yang sesuai</p>
                                        <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci lain atau reset filter yang sedang aktif.</p>
                                        <a href="{{ route('lokasi.index') }}" class="mt-3 text-xs font-bold text-blue-600 hover:text-blue-800">
                                            Tampilkan Semua Data Lokasi
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                @if($lokasis->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-200/80 bg-slate-50/70">
                    {{ $lokasis->links() }}
                </div>
                @elseif($lokasis->total() > 0)
                <div class="px-5 py-3.5 border-t border-slate-200/80 bg-slate-50/70 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                    <div>
                        Menampilkan <span class="font-bold text-slate-700">1</span> sampai <span class="font-bold text-slate-700">{{ $lokasis->total() }}</span> dari <span class="font-bold text-slate-700">{{ $lokasis->total() }}</span> lokasi parkir
                    </div>
                    <div class="text-[11px] text-slate-400 font-medium">
                        Halaman 1 dari 1 (Semua data ditampilkan)
                    </div>
                </div>
                @endif
            </div>

            <!-- Catatan Ringkas Istilah Teknis (SRP & Fasum) -->
            <div class="bg-white rounded-xl border border-slate-200/80 p-4 shadow-sm text-xs text-slate-600">
                <div class="flex items-center gap-2 mb-2.5 font-bold text-slate-800">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-xs uppercase tracking-wider text-slate-700">Keterangan Istilah Teknis:</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs leading-relaxed text-slate-600">
                    <div class="flex items-start gap-2.5 bg-slate-50/80 p-2.5 rounded-lg border border-slate-100">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-800 flex-shrink-0">SRP</span>
                        <div>
                            <strong class="text-slate-900 font-semibold">Satuan Ruang Parkir:</strong> Luas standar per 1 unit kendaraan (Mobil: ± 12,5 m², Motor: ± 1,5 m²) sesuai Kepdirjen Hubdat No. 272/1996.
                        </div>
                    </div>
                    <div class="flex items-start gap-2.5 bg-slate-50/80 p-2.5 rounded-lg border border-slate-100">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 flex-shrink-0">Fasum</span>
                        <div>
                            <strong class="text-slate-900 font-semibold">Fasilitas Umum:</strong> Titik simpul publik (stasiun, pasar, terminal) yang menjadi pusat tarikan perjalanan dengan batas radius pantau buffer 500 meter.
                        </div>
                    </div>
                </div>
            </div>
            @elseif($activeTab === 'fasum')
            <!-- TAB 2: MANAJEMEN FASILITAS UMUM (ZONA BUFFER GIS) -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Daftar Fasilitas Umum Vital (Zona Buffer)</h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Setiap penambahan, perubahan radius, atau penghapusan fasum otomatis menghitung ulang jarak buffer & ranking SPK TOPSIS.
                        </p>
                    </div>

                    <form method="GET" action="{{ route('lokasi.index') }}" class="flex flex-wrap items-center gap-2">
                        <input type="hidden" name="tab" value="fasum">
                        <input type="text" name="fasum_search" value="{{ request('fasum_search') }}" placeholder="Cari nama / kecamatan..."
                               class="text-xs border border-slate-200 rounded-xl px-3 py-2 w-48 focus:ring-cyan-600 focus:border-cyan-600">
                        <select name="fasum_kategori" onchange="this.form.submit()"
                                class="text-xs border border-slate-200 rounded-xl px-3 py-2 bg-white focus:ring-cyan-600 focus:border-cyan-600">
                            <option value="">Semua Kategori</option>
                            @foreach(['stasiun' => 'Stasiun', 'terminal' => 'Terminal', 'halte' => 'Halte', 'pasar' => 'Pasar', 'mall' => 'Mall', 'simpang' => 'Simpang', 'lainnya' => 'Lainnya'] as $k => $lbl)
                                <option value="{{ $k }}" {{ request('fasum_kategori') === $k ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition">Cari</button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-xs">
                        <thead class="bg-slate-50/80 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5 text-left">Nama Fasilitas & Alamat</th>
                                <th class="px-4 py-3.5 text-left">Kategori</th>
                                <th class="px-4 py-3.5 text-left">Koordinat GPS</th>
                                <th class="px-4 py-3.5 text-center">Radius Buffer</th>
                                <th class="px-4 py-3.5 text-center">Titik Parkir Terdekat</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($fasilitasPubliks as $fasum)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900">{{ $fasum->nama_fasilitas }}</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        {{ $fasum->alamat ?? '-' }}
                                        @if($fasum->kecamatan)
                                            <span class="text-slate-400">• Kec. {{ $fasum->kecamatan }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-cyan-50 text-cyan-800 border border-cyan-200">
                                        {{ $fasum->kategori }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 font-mono text-[11px] text-slate-600">
                                    {{ number_format($fasum->latitude, 6) }}, {{ number_format($fasum->longitude, 6) }}
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-extrabold font-mono bg-amber-50 text-amber-800 border border-amber-200">
                                        {{ $fasum->radius_buffer_meter }} m
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $fasum->lokasi_parkirs_count > 0 ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $fasum->lokasi_parkirs_count }} Titik
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-1.5">
                                    <button type="button"
                                            onclick='openFasumModal(@json($fasum))'
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg text-[11px] font-bold transition">
                                        Edit
                                    </button>
                                    <form action="{{ route('fasum.destroy', $fasum) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus fasilitas umum {{ addslashes($fasum->nama_fasilitas) }}? Jarak buffer semua titik parkir akan dihitung ulang.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-[11px] font-bold transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-slate-400">
                                    Belum ada data fasilitas umum yang cocok.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- MODAL TAMBAH / EDIT FASILITAS UMUM -->
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
            <div id="modalFasumAdmin" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
                <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-xl max-h-[90vh] overflow-y-auto">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h3 id="modalFasumTitle" class="text-base font-extrabold text-slate-900">Tambah Fasilitas Umum</h3>
                            <p class="text-[11px] text-slate-500">Klik pada peta untuk memilih titik koordinat & lihat preview radius buffer.</p>
                        </div>
                        <button type="button" onclick="closeFasumModal()" class="text-slate-400 hover:text-slate-700 text-lg font-bold px-2">✕</button>
                    </div>

                    <form id="formFasumAdmin" action="{{ route('fasum.store') }}" method="POST" class="p-6 space-y-4">
                        @csrf
                        <input type="hidden" name="_method" id="fasumFormMethod" value="POST">

                        <div id="admin-fasum-map" class="w-full h-56 rounded-xl border border-slate-300 z-0"></div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Latitude</label>
                                <input type="text" name="latitude" id="adminFasumLat" value="-6.225000" required class="w-full border border-slate-200 rounded-lg text-xs font-mono p-2 bg-slate-50">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Longitude</label>
                                <input type="text" name="longitude" id="adminFasumLng" value="106.885000" required class="w-full border border-slate-200 rounded-lg text-xs font-mono p-2 bg-slate-50">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Fasilitas Umum *</label>
                            <input type="text" name="nama_fasilitas" id="adminFasumNama" required placeholder="Contoh: Stasiun Jatinegara / Pasar Rawamangun" class="w-full border border-slate-200 rounded-lg text-xs p-2.5">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Kategori *</label>
                                <select name="kategori" id="adminFasumKategori" required class="w-full border border-slate-200 rounded-lg text-xs p-2.5 bg-white">
                                    <option value="stasiun">Stasiun (KRL / LRT)</option>
                                    <option value="terminal">Terminal Bus</option>
                                    <option value="halte">Halte TransJakarta</option>
                                    <option value="pasar">Pasar Tradisional</option>
                                    <option value="mall">Mall / Pusat Belanja</option>
                                    <option value="simpang">Simpang Jalan Vital</option>
                                    <option value="lainnya">Lainnya (RS, Sekolah, dll.)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Radius Buffer (Meter) *</label>
                                <input type="number" name="radius_buffer_meter" id="adminFasumRadius" value="50" min="10" max="500" required class="w-full border border-cyan-300 bg-cyan-50/40 rounded-lg text-xs font-mono font-bold p-2.5 text-cyan-900">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Alamat</label>
                                <input type="text" name="alamat" id="adminFasumAlamat" placeholder="Nama jalan / patokan" class="w-full border border-slate-200 rounded-lg text-xs p-2.5">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Kecamatan</label>
                                <input type="text" name="kecamatan" id="adminFasumKecamatan" placeholder="Contoh: Jatinegara" class="w-full border border-slate-200 rounded-lg text-xs p-2.5">
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                            <button type="button" onclick="closeFasumModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">Batal</button>
                            <button type="submit" class="px-5 py-2 bg-cyan-700 hover:bg-cyan-800 text-white rounded-xl text-xs font-bold shadow-sm transition">Simpan & Sinkron Buffer</button>
                        </div>
                    </form>
                </div>
            </div>
            @elseif($activeTab === 'aduan')
            <!-- TAB 3: ADUAN MASYARAKAT (INPUT KRITERIA C4 TOPSIS) -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Daftar Aduan Masyarakat (Portal Publik)</h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Aduan aktif otomatis memengaruhi skor <strong>Kriteria C4 (Tingkat Keluhan)</strong> pada algoritma SPK TOPSIS. Menolak/menghapus spam otomatis menghitung ulang C4.
                        </p>
                    </div>
                    <a href="{{ route('public.portal') }}" target="_blank"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-bold transition">
                        <span>Buka Portal Publik</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-xs">
                        <thead class="bg-slate-50/80 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5 text-left">Tiket & Pelapor</th>
                                <th class="px-4 py-3.5 text-left">Lokasi & Kategori</th>
                                <th class="px-4 py-3.5 text-left">Uraian Aduan</th>
                                <th class="px-4 py-3.5 text-center">Bukti</th>
                                <th class="px-4 py-3.5 text-center">Status</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($aduans as $aduan)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <div class="font-mono font-extrabold text-slate-900">{{ $aduan->kode_tiket }}</div>
                                    <div class="text-[11px] text-slate-600 mt-0.5">{{ $aduan->nama_pelapor ?? 'Warga Anonim' }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $aduan->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 mb-1">
                                        {{ $aduan->kategori_label }}
                                    </span>
                                    <div class="font-bold text-slate-800">
                                        {{ $aduan->lokasiParkir ? $aduan->lokasiParkir->nama_lokasi : ($aduan->nama_lokasi_baru ?? '-') }}
                                    </div>
                                    <div class="text-[11px] text-slate-500">{{ $aduan->alamat_kejadian ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3.5 max-w-xs text-slate-700 leading-relaxed">
                                    {{ $aduan->deskripsi }}
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    @if($aduan->foto_bukti)
                                        <a href="{{ asset('storage/' . $aduan->foto_bukti) }}" target="_blank"
                                           class="inline-flex items-center px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-[10px] font-bold hover:underline">
                                            Lihat Foto
                                        </a>
                                    @else
                                        <span class="text-slate-400 text-[10px]">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <form action="{{ route('aduan.update-status', $aduan) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()"
                                                class="text-[11px] font-bold rounded-lg border-slate-200 py-1 px-2 bg-white">
                                            <option value="masuk" {{ $aduan->status === 'masuk' ? 'selected' : '' }}>Masuk</option>
                                            <option value="diproses" {{ $aduan->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                            <option value="selesai" {{ $aduan->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                            <option value="ditolak" {{ $aduan->status === 'ditolak' ? 'selected' : '' }}>Ditolak (Spam)</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <form action="{{ route('aduan.destroy', $aduan) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus aduan {{ $aduan->kode_tiket }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-[11px] font-bold transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-slate-400">
                                    Belum ada aduan masyarakat yang masuk dari Portal Publik.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Chart: Jenis Kendaraan (Doughnut)
            const kendaraanCtx = document.getElementById('kendaraanChart');
            if (kendaraanCtx) {
                new Chart(kendaraanCtx.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: {!! json_encode(array_map('ucfirst', array_keys($chartKendaraan))) !!},
                        datasets: [{
                            data: {!! json_encode(array_values($chartKendaraan)) !!},
                            backgroundColor: ['#2563eb', '#f59e0b', '#10b981', '#6366f1'],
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
                                    usePointStyle: true,
                                    pointStyle: 'circle',
                                    padding: 12,
                                    font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' },
                                    color: '#475569'
                                }
                            }
                        }
                    }
                });
            }

            // Chart: Sebaran per Kecamatan (Bar)
            const kecamatanCtx = document.getElementById('kecamatanChart');
            if (kecamatanCtx) {
                new Chart(kecamatanCtx.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode(array_keys($chartKecamatan)) !!},
                        datasets: [{
                            label: 'Jumlah Titik Parkir',
                            data: {!! json_encode(array_values($chartKecamatan)) !!},
                            backgroundColor: '#1d4ed8',
                            borderRadius: 6,
                            barThickness: 24,
                            maxBarThickness: 32
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0B132B',
                                titleFont: { family: 'Plus Jakarta Sans', size: 12 },
                                bodyFont: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' },
                                padding: 10,
                                cornerRadius: 8
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { stepSize: 1, font: { family: 'Plus Jakarta Sans', size: 10 }, color: '#64748b' },
                                grid: { color: '#f1f5f9' },
                                border: { display: false }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: { family: 'Plus Jakarta Sans', size: 10, weight: '600' }, color: '#475569' },
                                border: { display: false }
                            }
                        }
                    }
                });
            }
        });
    </script>
    @if($activeTab === 'fasum')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        let adminFasumMap = null;
        let adminFasumMarker = null;
        let adminFasumCircle = null;

        function initAdminFasumMap(lat, lng, radius) {
            if (!adminFasumMap) {
                adminFasumMap = L.map('admin-fasum-map').setView([lat, lng], 16);
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(adminFasumMap);

                adminFasumMarker = L.marker([lat, lng], { draggable: true }).addTo(adminFasumMap);
                adminFasumCircle = L.circle([lat, lng], {
                    radius: radius,
                    color: '#0891B2',
                    weight: 2,
                    fillColor: '#06B6D4',
                    fillOpacity: 0.18,
                    dashArray: '5, 5'
                }).addTo(adminFasumMap);

                function syncPos(lt, lg) {
                    adminFasumMarker.setLatLng([lt, lg]);
                    adminFasumCircle.setLatLng([lt, lg]);
                    document.getElementById('adminFasumLat').value = lt.toFixed(6);
                    document.getElementById('adminFasumLng').value = lg.toFixed(6);
                }

                adminFasumMarker.on('dragend', () => {
                    const p = adminFasumMarker.getLatLng();
                    syncPos(p.lat, p.lng);
                });

                adminFasumMap.on('click', (e) => {
                    syncPos(e.latlng.lat, e.latlng.lng);
                });

                document.getElementById('adminFasumRadius').addEventListener('input', (e) => {
                    const r = parseInt(e.target.value) || 50;
                    if (adminFasumCircle) adminFasumCircle.setRadius(r);
                });
            } else {
                adminFasumMap.setView([lat, lng], 16);
                adminFasumMarker.setLatLng([lat, lng]);
                adminFasumCircle.setLatLng([lat, lng]);
                adminFasumCircle.setRadius(radius);
            }
            setTimeout(() => adminFasumMap.invalidateSize(), 150);
        }

        function openFasumModal(fasum = null) {
            const modal = document.getElementById('modalFasumAdmin');
            const form  = document.getElementById('formFasumAdmin');
            const methodInput = document.getElementById('fasumFormMethod');
            const title = document.getElementById('modalFasumTitle');

            let lat = -6.225000, lng = 106.885000, rad = 50;

            if (fasum) {
                title.innerText = 'Edit Fasilitas Umum';
                form.action = `/fasilitas-publik/${fasum.id}`;
                methodInput.value = 'PUT';
                document.getElementById('adminFasumNama').value = fasum.nama_fasilitas || '';
                document.getElementById('adminFasumKategori').value = fasum.kategori || 'halte';
                document.getElementById('adminFasumRadius').value = fasum.radius_buffer_meter || 50;
                document.getElementById('adminFasumAlamat').value = fasum.alamat || '';
                document.getElementById('adminFasumKecamatan').value = fasum.kecamatan || '';
                lat = parseFloat(fasum.latitude) || lat;
                lng = parseFloat(fasum.longitude) || lng;
                rad = parseInt(fasum.radius_buffer_meter) || 50;
            } else {
                title.innerText = 'Tambah Fasilitas Umum Baru';
                form.action = '{{ route("fasum.store") }}';
                methodInput.value = 'POST';
                form.reset();
                document.getElementById('adminFasumRadius').value = 50;
            }

            document.getElementById('adminFasumLat').value = lat.toFixed(6);
            document.getElementById('adminFasumLng').value = lng.toFixed(6);

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            initAdminFasumMap(lat, lng, rad);
        }

        function closeFasumModal() {
            const modal = document.getElementById('modalFasumAdmin');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
    @endif
    @endpush
</x-app-layout>
