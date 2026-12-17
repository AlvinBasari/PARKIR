<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-100">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                        Basis Data Retribusi
                    </span>
                    <span class="text-xs text-slate-400 font-semibold">• Suku Dinas Perhubungan Jakarta Timur</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Rekapitulasi & Penerimaan Setoran Parkir
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">
                    Monitoring penerimaan retribusi juru parkir binaan, histori transaksi harian, dan audit tanda terima pembayaran.
                </p>
            </div>

            <!-- Action Buttons Hub -->
            <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 flex-shrink-0">
                <a href="{{ route('staf.tarik-setoran') }}"
                   class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 px-3.5 py-2.5 rounded-xl text-xs font-bold shadow-sm transition-all">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>Form Tarik Setoran Staf</span>
                </a>

                <a href="{{ route('setoran.create') }}"
                   class="inline-flex items-center gap-2 bg-[#0B132B] hover:bg-blue-700 text-white px-4 py-2.5 rounded-xl text-xs font-bold shadow-sm transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Catat Setoran Baru</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <x-flash-message />

            <!-- 1. KPI Financial Overview Strip -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                
                <!-- KPI 1: Total Keseluruhan -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Akumulasi Retribusi</p>
                        <h3 class="text-2xl font-extrabold text-slate-900 mt-1">
                            Rp {{ number_format($stats['total_keseluruhan'], 0, ',', '.') }}
                        </h3>
                        <p class="text-[11px] text-slate-500 mt-1">
                            Dari <strong class="text-slate-800">{{ $stats['total_transaksi'] }}</strong> transaksi tercatat
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>

                <!-- KPI 2: Setoran Bulan Ini -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Penerimaan Bulan Ini</p>
                        <h3 class="text-2xl font-extrabold text-emerald-700 mt-1">
                            Rp {{ number_format($stats['total_bulan_ini'], 0, ',', '.') }}
                        </h3>
                        <p class="text-[11px] text-slate-500 mt-1">
                            Bulan <strong class="text-slate-800">{{ now()->translatedFormat('F Y') }}</strong>
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                </div>

                <!-- KPI 3: Rata-Rata Nominal -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Rata-rata per Setoran</p>
                        <h3 class="text-2xl font-extrabold text-slate-900 mt-1">
                            Rp {{ number_format($stats['rata_rata'], 0, ',', '.') }}
                        </h3>
                        <p class="text-[11px] text-slate-500 mt-1">
                            Tertinggi: <strong class="text-slate-800">Rp {{ number_format($stats['setoran_tertinggi'], 0, ',', '.') }}</strong>
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                    </div>
                </div>

                <!-- KPI 4: Kepatuhan Jukir -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Juru Parkir Menyetor</p>
                        <h3 class="text-2xl font-extrabold text-slate-900 mt-1">
                            {{ $stats['jukir_aktif_setor'] }} <span class="text-xs font-semibold text-slate-500">Jukir Aktif</span>
                        </h3>
                        <p class="text-[11px] text-slate-500 mt-1">
                            Dari total <strong class="text-slate-800">{{ $stats['total_transaksi'] }}</strong> bukti penerimaan
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>

            </div>

            <!-- 2. Charts Section (Tren 6 Bulan & Top Lokasi Penghasil Retribusi) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Tren 6 Bulan (2 Kolom) -->
                <div class="lg:col-span-2 bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Tren Penerimaan Retribusi 6 Bulan Terakhir</h3>
                            <p class="text-xs text-slate-500 font-medium">Grafik akumulasi setoran yang disetorkan ke kas daerah</p>
                        </div>
                        <span class="px-2.5 py-1 bg-blue-50 text-blue-700 text-[10px] font-bold rounded-lg border border-blue-100">Tren Waktu</span>
                    </div>
                    <div class="relative w-full h-56">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>

                <!-- Top 5 Lokasi Penghasil Retribusi (1 Kolom) -->
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Top 5 Lokasi Retribusi</h3>
                            <p class="text-xs text-slate-500 font-medium">Titik parkir dengan perolehan setoran terbesar</p>
                        </div>
                        <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 text-[10px] font-bold rounded-lg border border-emerald-100">Top Titik</span>
                    </div>
                    <div class="relative w-full h-56 flex items-center justify-center">
                        <canvas id="topLokasiChart"></canvas>
                    </div>
                </div>

            </div>

            <!-- 3. Advanced Multi-Filter & Search Bar -->
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200/80 space-y-3">
                <form method="GET" action="{{ route('setoran.index') }}" class="space-y-3">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                        
                        <!-- Search Box (Col span 2) -->
                        <div class="sm:col-span-2 relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Cari nama jukir, kode jukir, lokasi, atau catatan..."
                                   class="w-full pl-10 pr-4 py-2 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-xs transition">
                        </div>

                        <!-- Filter Jukir -->
                        <div>
                            <select name="jukir_id" class="w-full py-2 px-3 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-xs text-slate-700 font-medium">
                                <option value="">Semua Juru Parkir</option>
                                @foreach ($jukirs as $j)
                                    <option value="{{ $j->id }}" {{ request('jukir_id') == $j->id ? 'selected' : '' }}>
                                        {{ $j->nama_lengkap }} ({{ $j->kode_jukir ?? 'JKR' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filter Lokasi -->
                        <div>
                            <select name="lokasi_id" class="w-full py-2 px-3 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-xs text-slate-700 font-medium">
                                <option value="">Semua Lokasi Parkir</option>
                                @foreach ($lokasis as $lok)
                                    <option value="{{ $lok->id }}" {{ request('lokasi_id') == $lok->id ? 'selected' : '' }}>
                                        {{ $lok->nama_lokasi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filter Periode -->
                        <div>
                            <select name="periode" class="w-full py-2 px-3 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-xs text-slate-700 font-medium">
                                <option value="">Semua Periode</option>
                                <option value="harian" {{ request('periode') === 'harian' ? 'selected' : '' }}>Harian</option>
                                <option value="mingguan" {{ request('periode') === 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                                <option value="bulanan" {{ request('periode') === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                            </select>
                        </div>

                    </div>

                    <!-- Row 2: Date Filters & Action Controls -->
                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100">
                        <div class="flex flex-wrap items-center gap-3">
                            <!-- Dari Tanggal -->
                            <div class="flex items-center gap-1.5 text-xs text-slate-500">
                                <span>Dari:</span>
                                <input type="date" name="dari" value="{{ request('dari') }}"
                                       class="py-1 px-2.5 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white text-xs text-slate-700">
                            </div>

                            <!-- Sampai Tanggal -->
                            <div class="flex items-center gap-1.5 text-xs text-slate-500">
                                <span>Sampai:</span>
                                <input type="date" name="sampai" value="{{ request('sampai') }}"
                                       class="py-1 px-2.5 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white text-xs text-slate-700">
                            </div>

                            <!-- Sorting Option -->
                            <select name="sort" class="py-1.5 px-3 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white text-xs text-slate-700 font-semibold">
                                <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Urutkan: Tanggal Terbaru</option>
                                <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Urutkan: Tanggal Terlama</option>
                                <option value="nominal_desc" {{ request('sort') === 'nominal_desc' ? 'selected' : '' }}>Urutkan: Nominal Terbesar</option>
                                <option value="nominal_asc" {{ request('sort') === 'nominal_asc' ? 'selected' : '' }}>Urutkan: Nominal Terkecil</option>
                            </select>

                            <!-- Pilihan Baris per Halaman -->
                            <select name="per_page" class="py-1.5 px-3 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white text-xs text-slate-700 font-semibold" title="Jumlah data per halaman">
                                <option value="5" {{ request('per_page', 5) == 5 ? 'selected' : '' }}>5 data / hal</option>
                                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 data / hal</option>
                                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 data / hal</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 data / hal</option>
                            </select>
                        </div>

                        <div class="flex items-center gap-2">
                            @if(request()->hasAny(['search', 'jukir_id', 'lokasi_id', 'periode', 'dari', 'sampai', 'sort', 'per_page']))
                            <a href="{{ route('setoran.index') }}" 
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

                <!-- Filter Active Summary Alert -->
                @if(request()->hasAny(['search', 'jukir_id', 'lokasi_id', 'periode', 'dari', 'sampai']))
                <div class="mt-3 bg-blue-50/70 border border-blue-100 rounded-xl px-4 py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                    <div class="flex items-center gap-2 text-blue-900 font-medium">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Akumulasi setoran hasil filter aktif:</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-extrabold text-blue-950 text-sm">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                        <span class="text-blue-600 font-semibold text-[11px]">
                            ({{ $setorans->total() }} transaksi)
                        </span>
                    </div>
                </div>
                @endif
            </div>

            <!-- 4. Data Table Section -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-xs">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th class="px-4 py-3.5 text-left font-bold text-slate-600 uppercase tracking-wider text-[11px] w-12">#</th>
                                <th class="px-4 py-3.5 text-left font-bold text-slate-600 uppercase tracking-wider text-[11px]">Tanggal Setoran</th>
                                <th class="px-4 py-3.5 text-left font-bold text-slate-600 uppercase tracking-wider text-[11px]">Juru Parkir</th>
                                <th class="px-4 py-3.5 text-left font-bold text-slate-600 uppercase tracking-wider text-[11px]">Lokasi Parkir</th>
                                <th class="px-4 py-3.5 text-center font-bold text-slate-600 uppercase tracking-wider text-[11px]">Periode</th>
                                <th class="px-4 py-3.5 text-left font-bold text-slate-600 uppercase tracking-wider text-[11px]">Staf Penerima</th>
                                <th class="px-4 py-3.5 text-right font-bold text-slate-600 uppercase tracking-wider text-[11px]">Nominal Retribusi</th>
                                <th class="px-4 py-3.5 text-center font-bold text-slate-600 uppercase tracking-wider text-[11px] w-28">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($setorans as $i => $s)
                                @php
                                    $periodeBadge = match($s->periode) {
                                        'harian'   => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'mingguan' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'bulanan'  => 'bg-purple-50 text-purple-700 border-purple-200',
                                        default    => 'bg-slate-50 text-slate-700 border-slate-200',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition-colors group">
                                    
                                    <!-- # Row Num -->
                                    <td class="px-4 py-3.5 text-slate-400 font-semibold">
                                        {{ $setorans->firstItem() + $i }}
                                    </td>

                                    <!-- Tanggal Setoran -->
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-900">
                                                    {{ \Carbon\Carbon::parse($s->tanggal_setoran)->format('d M Y') }}
                                                </div>
                                                <div class="text-[11px] text-slate-400">
                                                    {{ \Carbon\Carbon::parse($s->tanggal_setoran)->diffForHumans() }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Juru Parkir -->
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-2.5">
                                            @if(!empty($s->jukir?->foto))
                                            <img src="{{ asset('storage/' . $s->jukir->foto) }}" alt="{{ $s->jukir->nama_lengkap }}" class="w-8 h-8 rounded-full object-cover border border-slate-200 flex-shrink-0">
                                            @else
                                            <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-xs flex-shrink-0">
                                                {{ strtoupper(substr($s->jukir->nama_lengkap ?? 'J', 0, 2)) }}
                                            </div>
                                            @endif

                                            <div>
                                                <div class="font-bold text-slate-900 flex items-center gap-1.5">
                                                    <span>{{ $s->jukir->nama_lengkap ?? '-' }}</span>
                                                    @if(!empty($s->jukir?->kode_jukir))
                                                    <span class="px-1.5 py-0.2 rounded text-[10px] font-mono font-bold bg-slate-100 text-slate-600">
                                                        {{ $s->jukir->kode_jukir }}
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="text-[11px] text-slate-400">
                                                    NIK: {{ $s->jukir->nik ?? '-' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Lokasi Parkir -->
                                    <td class="px-4 py-3.5">
                                        @if($s->lokasiParkir)
                                        <a href="{{ route('lokasi.show', $s->lokasiParkir) }}" 
                                           class="font-semibold text-slate-900 hover:text-blue-600 transition flex items-center gap-1 group/loc">
                                            <span>{{ $s->lokasiParkir->nama_lokasi }}</span>
                                            <svg class="w-3.5 h-3.5 text-slate-400 group-hover/loc:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                            </svg>
                                        </a>
                                        <div class="text-[11px] text-slate-400">
                                            Kec. {{ $s->lokasiParkir->kecamatan ?? '-' }}
                                        </div>
                                        @else
                                        <span class="text-slate-400 italic">Lokasi #{{ $s->lokasi_id }}</span>
                                        @endif
                                    </td>

                                    <!-- Periode -->
                                    <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold capitalize border {{ $periodeBadge }}">
                                            {{ $s->periode }}
                                        </span>
                                    </td>

                                    <!-- Staf Penerima -->
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <div class="text-slate-800 font-semibold">
                                            {{ $s->staf->name ?? 'Admin Dishub' }}
                                        </div>
                                        <div class="text-[11px] text-slate-400 font-mono">
                                            NIP: {{ $s->staf->nip ?? '-' }}
                                        </div>
                                    </td>

                                    <!-- Nominal Retribusi -->
                                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                        <span class="font-extrabold text-slate-900 text-sm tracking-tight">
                                            Rp {{ number_format($s->jumlah, 0, ',', '.') }}
                                        </span>
                                        @if($s->catatan)
                                        <div class="text-[10px] text-slate-400 truncate max-w-[150px] ml-auto" title="{{ $s->catatan }}">
                                            "{{ $s->catatan }}"
                                        </div>
                                        @endif
                                    </td>

                                    <!-- Aksi Action Buttons -->
                                    <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-1.5">
                                            
                                            <!-- Lihat Tanda Bukti Kwitansi -->
                                            <a href="{{ route('setoran.show', $s) }}" 
                                               class="p-1.5 text-slate-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors border border-transparent hover:border-blue-100"
                                               title="Lihat Tanda Bukti Pembayaran">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>

                                            <!-- Edit Setoran -->
                                            <a href="{{ route('setoran.edit', $s) }}" 
                                               class="p-1.5 text-slate-600 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-colors border border-transparent hover:border-amber-100"
                                               title="Edit Data Setoran">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                                </svg>
                                            </a>

                                            <!-- Hapus Setoran -->
                                            <form action="{{ route('setoran.destroy', $s) }}" method="POST" class="inline"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus data setoran sebesar Rp {{ number_format($s->jumlah, 0, ',', '.') }} ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors border border-transparent hover:border-rose-100"
                                                        title="Hapus Bukti Setoran">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center text-slate-400">
                                            <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center mb-3 text-slate-400">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                                </svg>
                                            </div>
                                            <p class="text-sm font-bold text-slate-700">Tidak ada transaksi setoran yang sesuai</p>
                                            <p class="text-xs text-slate-400 mt-1">Coba gunakan filter lain atau catat setoran baru.</p>
                                            <a href="{{ route('setoran.index') }}" class="mt-3 text-xs font-bold text-blue-600 hover:text-blue-800">
                                                Tampilkan Semua Transaksi
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination Footer -->
                @if($setorans->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-200/80 bg-slate-50/70">
                    {{ $setorans->links() }}
                </div>
                @elseif($setorans->total() > 0)
                <div class="px-5 py-3.5 border-t border-slate-200/80 bg-slate-50/70 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                    <div>
                        Menampilkan <span class="font-bold text-slate-700">1</span> sampai <span class="font-bold text-slate-700">{{ $setorans->total() }}</span> dari <span class="font-bold text-slate-700">{{ $setorans->total() }}</span> transaksi setoran
                    </div>
                    <div class="text-[11px] text-slate-400 font-medium">
                        Halaman 1 dari 1 (Semua data ditampilkan)
                    </div>
                </div>
                @endif
            </div>

            <!-- Catatan Ringkas Petunjuk Retribusi -->
            <div class="bg-white rounded-xl border border-slate-200/80 p-4 shadow-sm text-xs text-slate-600">
                <div class="flex items-center gap-2 mb-2 font-bold text-slate-800">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-xs uppercase tracking-wider text-slate-700">Pedoman Penyetoran Retribusi Dishub:</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs leading-relaxed text-slate-600">
                    <div class="flex items-start gap-2.5 bg-slate-50/80 p-2.5 rounded-lg border border-slate-100">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-800 flex-shrink-0">TBP</span>
                        <div>
                            <strong class="text-slate-900 font-semibold">Tanda Bukti Pembayaran:</strong> Setiap setoran yang dicatat menghasilkan nomor referensi TBP resmi dan dapat dicetak sebagai tanda bukti sah penerimaan kas daerah.
                        </div>
                    </div>
                    <div class="flex items-start gap-2.5 bg-slate-50/80 p-2.5 rounded-lg border border-slate-100">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 flex-shrink-0">SOP</span>
                        <div>
                            <strong class="text-slate-900 font-semibold">Validasi Petugas Lapangan:</strong> Penarikan setoran lapangan wajib divalidasi oleh petugas surveyor/staf ber-NIP dan langsung tercatat pada saldo rekapitulasi harian.
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Chart 1: Trend Setoran (Line Chart)
            const trendCtx = document.getElementById('trendChart');
            if (trendCtx) {
                const ctx = trendCtx.getContext('2d');
                const gradientBlue = ctx.createLinearGradient(0, 0, 0, 240);
                gradientBlue.addColorStop(0, 'rgba(37, 99, 235, 0.35)');
                gradientBlue.addColorStop(1, 'rgba(37, 99, 235, 0.00)');

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($chartTrendLabels) !!},
                        datasets: [{
                            label: 'Penerimaan Retribusi (Rp)',
                            data: {!! json_encode($chartTrendData) !!},
                            borderColor: '#2563EB',
                            backgroundColor: gradientBlue,
                            borderWidth: 2.5,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#2563EB',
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
                                backgroundColor: 'rgba(11, 19, 43, 0.95)',
                                titleFont: { size: 12, family: "'Plus Jakarta Sans', sans-serif" },
                                bodyFont: { size: 13, weight: 'bold', family: "'Plus Jakarta Sans', sans-serif" },
                                padding: 10,
                                cornerRadius: 8,
                                callbacks: {
                                    label: function(context) {
                                        return ' Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f1f5f9' },
                                ticks: {
                                    color: '#64748b',
                                    font: { family: "'Plus Jakarta Sans', sans-serif", size: 10 },
                                    callback: function(val) {
                                        if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(1) + ' Jt';
                                        if (val >= 1000) return 'Rp ' + (val / 1000) + ' Rb';
                                        return val;
                                    }
                                }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { color: '#64748b', font: { family: "'Plus Jakarta Sans', sans-serif", size: 11 } }
                            }
                        }
                    }
                });
            }

            // Chart 2: Top Lokasi Penghasil Retribusi (Doughnut Chart)
            const topLokasiCtx = document.getElementById('topLokasiChart');
            if (topLokasiCtx) {
                new Chart(topLokasiCtx.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: {!! json_encode($chartLokasiLabels) !!},
                        datasets: [{
                            data: {!! json_encode($chartLokasiData) !!},
                            backgroundColor: [
                                '#2563EB', // Blue 600
                                '#10B981', // Emerald 500
                                '#F59E0B', // Amber 500
                                '#8B5CF6', // Purple 500
                                '#EC4899'  // Pink 500
                            ],
                            borderWidth: 2,
                            borderColor: '#ffffff',
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 12,
                                    usePointStyle: true,
                                    pointStyle: 'circle',
                                    font: { family: "'Plus Jakarta Sans', sans-serif", size: 10, weight: '600' },
                                    color: '#475569'
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(11, 19, 43, 0.95)',
                                titleFont: { size: 11, family: "'Plus Jakarta Sans', sans-serif" },
                                bodyFont: { size: 12, weight: 'bold', family: "'Plus Jakarta Sans', sans-serif" },
                                padding: 10,
                                cornerRadius: 8,
                                callbacks: {
                                    label: function(context) {
                                        return ' Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
