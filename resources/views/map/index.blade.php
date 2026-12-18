<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-100">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
                        WebGIS Spasial
                    </span>
                    <span class="text-xs text-slate-400 font-semibold">• Suku Dinas Perhubungan Jakarta Timur</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                    Monitoring Peta Spasial & Buffer Zone
                </h1>
            </div>

            <!-- Header Quick Actions -->
            <div class="flex items-center gap-2.5 flex-shrink-0">
                <a href="{{ route('spk.index') }}" 
                   class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 px-3.5 py-2 rounded-xl text-xs font-bold shadow-xs transition">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span>Ranking TOPSIS</span>
                </a>

                <a href="{{ route('lokasi.index') }}" 
                   class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 px-3.5 py-2 rounded-xl text-xs font-bold shadow-xs transition">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                    <span>Tabel Lokasi</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-4">
        
        <!-- 1. Spatial KPI Summary Strip -->
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            
            <div class="bg-white p-3.5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Titik</p>
                    <p class="text-xl font-black text-slate-900 mt-0.5">{{ $stats['total_lokasi'] }} <span class="text-xs font-medium text-slate-400">Titik</span></p>
                </div>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>

            <div class="bg-white p-3.5 rounded-2xl border border-rose-200/80 shadow-xs flex items-center justify-between bg-rose-50/20">
                <div>
                    <p class="text-[10px] font-bold text-rose-600 uppercase tracking-wider flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600 animate-pulse"></span> P1 Tertibkan
                    </p>
                    <p class="text-xl font-black text-rose-700 mt-0.5">{{ $stats['prioritas_1'] }} <span class="text-xs font-medium text-rose-400">Titik</span></p>
                </div>
                <span class="px-2 py-1 rounded-lg bg-rose-100 text-rose-700 font-black text-xs">P1</span>
            </div>

            <div class="bg-white p-3.5 rounded-2xl border border-amber-200/80 shadow-xs flex items-center justify-between bg-amber-50/20">
                <div>
                    <p class="text-[10px] font-bold text-amber-600 uppercase tracking-wider">P2 Awasi</p>
                    <p class="text-xl font-black text-amber-700 mt-0.5">{{ $stats['prioritas_2'] }} <span class="text-xs font-medium text-amber-400">Titik</span></p>
                </div>
                <span class="px-2 py-1 rounded-lg bg-amber-100 text-amber-700 font-black text-xs">P2</span>
            </div>

            <div class="bg-white p-3.5 rounded-2xl border border-emerald-200/80 shadow-xs flex items-center justify-between bg-emerald-50/20">
                <div>
                    <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">P3 Mitra</p>
                    <p class="text-xl font-black text-emerald-700 mt-0.5">{{ $stats['prioritas_3'] }} <span class="text-xs font-medium text-emerald-400">Titik</span></p>
                </div>
                <span class="px-2 py-1 rounded-lg bg-emerald-100 text-emerald-700 font-black text-xs">P3</span>
            </div>

            <div class="bg-white p-3.5 rounded-2xl border border-purple-200/80 shadow-xs flex items-center justify-between bg-purple-50/20 col-span-2 sm:col-span-1">
                <div>
                    <p class="text-[10px] font-bold text-purple-700 uppercase tracking-wider">Langgar Buffer</p>
                    <p class="text-xl font-black text-purple-800 mt-0.5">{{ $stats['pelanggaran_buffer'] }} <span class="text-xs font-medium text-purple-400">Titik</span></p>
                </div>
                <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-xs flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
            </div>

        </div>

        <!-- 2. Studio Workspace Area (Sidebar + Map Viewport) -->
        <div class="flex flex-col lg:flex-row gap-4 h-[calc(100vh-12.5rem)] min-h-[620px] relative">
            
            <!-- Left: Sidebar Daftar Titik & Filter -->
            <div id="mapSidebar" class="w-full lg:w-[340px] flex flex-col bg-white rounded-2xl shadow-sm border border-slate-200/90 overflow-hidden flex-shrink-0">
                
                <div class="p-3.5 border-b border-slate-100 bg-slate-50/80 space-y-2.5">
                    
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                            <span>Daftar Titik Pantau</span>
                        </h3>
                        <span id="locationCount" class="text-[11px] font-bold text-slate-600 bg-white border border-slate-200 px-2 py-0.5 rounded-full font-mono">
                            {{ $lokasis->count() }} titik
                        </span>
                    </div>

                    <!-- Search Input -->
                    <div class="relative">
                        <input type="text" id="searchInput" 
                               placeholder="Cari jalan, kelurahan, atau kecamatan..." 
                               class="w-full bg-white border border-slate-200 text-slate-900 text-xs rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 block pl-8 pr-7 py-2 transition-colors">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-2.5 pointer-events-none text-slate-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <button type="button" id="clearSearchBtn" class="hidden absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400 hover:text-slate-600">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Filter Tabs -->
                    <div class="flex gap-1.5 overflow-x-auto pb-0.5 scrollbar-none text-[11px] font-bold" id="filterTabs">
                        <button class="filter-btn active px-3 py-1.5 rounded-lg bg-[#0B132B] text-white transition whitespace-nowrap" data-filter="all">
                            Semua
                        </button>
                        <button class="filter-btn px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 transition whitespace-nowrap inline-flex items-center gap-1.5" data-filter="tepi_jalan">
                            <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            <span>On-Street</span>
                        </button>
                        <button class="filter-btn px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 transition whitespace-nowrap inline-flex items-center gap-1.5" data-filter="pelataran_usaha">
                            <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            <span>Minimarket</span>
                        </button>
                        <button class="filter-btn px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 transition whitespace-nowrap inline-flex items-center gap-1.5" data-filter="dalam_gedung">
                            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <span>Off-Street</span>
                        </button>
                        <button class="filter-btn px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 transition whitespace-nowrap inline-flex items-center gap-1.5" data-filter="penertiban_segera">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                            <span>P1</span>
                        </button>
                        <button class="filter-btn px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 transition whitespace-nowrap inline-flex items-center gap-1.5" data-filter="buffer_violation">
                            <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                            <span>Buffer</span>
                        </button>
                    </div>

                </div>

                <!-- Location Items List -->
                <div class="flex-1 overflow-y-auto p-2.5 space-y-2 sidebar-scroll" id="locationList">
                    @forelse($lokasis as $lokasi)
                        @if($lokasi->latitude && $lokasi->longitude)
                        <div class="location-item cursor-pointer p-3 rounded-xl border border-slate-200/80 bg-white hover:bg-blue-50/50 hover:border-blue-300 hover:shadow-xs transition-all duration-150" 
                             data-lat="{{ $lokasi->latitude }}" 
                             data-lng="{{ $lokasi->longitude }}"
                             data-id="{{ $lokasi->id }}"
                             data-category="{{ $lokasi->rekomendasi_topsis ?? 'none' }}"
                             data-tipe="{{ $lokasi->kategori_tempat_parkir ?? 'tepi_jalan' }}"
                             data-buffer="{{ $lokasi->is_violating_buffer ? '1' : '0' }}"
                             data-name="{{ strtolower($lokasi->nama_lokasi . ' ' . $lokasi->alamat . ' ' . $lokasi->kecamatan . ' ' . $lokasi->kelurahan) }}">
                            
                            <!-- Badges Header -->
                            <div class="flex items-center justify-between gap-1 mb-1.5">
                                @if(($lokasi->kategori_tempat_parkir ?? 'tepi_jalan') === 'tepi_jalan')
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <svg class="w-2.5 h-2.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                        <span>On-Street</span>
                                    </span>
                                @elseif($lokasi->kategori_tempat_parkir === 'pelataran_usaha')
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                        <svg class="w-2.5 h-2.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                        <span>Minimarket</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold bg-blue-50 text-blue-800 border border-blue-200">
                                        <svg class="w-2.5 h-2.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        <span>Off-Street</span>
                                    </span>
                                @endif

                                <!-- Rekomendasi Badge -->
                                @if($lokasi->rekomendasi_topsis == 'penertiban_segera')
                                    <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-rose-100 text-rose-800 whitespace-nowrap flex-shrink-0">P1 - Tertibkan</span>
                                @elseif($lokasi->rekomendasi_topsis == 'pengawasan_berkala')
                                    <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-amber-100 text-amber-800 whitespace-nowrap flex-shrink-0">P2 - Awasi</span>
                                @elseif($lokasi->rekomendasi_topsis == 'rekomendasi_mitra')
                                    <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-emerald-100 text-emerald-800 whitespace-nowrap flex-shrink-0">P3 - Mitra</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-600 flex-shrink-0">Umum</span>
                                @endif
                            </div>

                            <div class="flex items-center gap-1.5 overflow-hidden mb-1">
                                @if($lokasi->ranking_topsis)
                                <span class="inline-flex items-center justify-center w-5 h-5 rounded-md text-[10px] font-black flex-shrink-0 {{ $lokasi->ranking_topsis <= 3 ? 'bg-rose-100 text-rose-800' : 'bg-slate-100 text-slate-700' }}">
                                    #{{ $lokasi->ranking_topsis }}
                                </span>
                                @endif
                                <h4 class="font-bold text-xs text-slate-900 leading-snug truncate">{{ $lokasi->nama_lokasi }}</h4>
                            </div>

                            <p class="text-[11px] text-slate-500 line-clamp-1 mb-1.5">{{ $lokasi->alamat }}</p>

                            <!-- Spasial Buffer Warning -->
                            @if($lokasi->fasilitasTerdekat)
                            <div class="mb-2 p-1.5 rounded-lg text-[10px] flex items-center justify-between {{ $lokasi->is_violating_buffer ? 'bg-rose-50 text-rose-900 border border-rose-200' : 'bg-slate-50 text-slate-600' }}">
                                <span class="truncate flex items-center gap-1 font-medium">
                                    <svg class="w-3 h-3 text-purple-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    </svg>
                                    {{ $lokasi->fasilitasTerdekat->nama_fasilitas }}
                                </span>
                                <span class="font-bold ml-1 whitespace-nowrap font-mono {{ $lokasi->is_violating_buffer ? 'text-rose-700' : 'text-slate-700' }}">
                                    {{ number_format($lokasi->jarak_fasum_meter, 0) }}m {{ $lokasi->is_violating_buffer ? '(!)' : '' }}
                                </span>
                            </div>
                            @endif

                            <div class="flex items-center justify-between text-[11px] text-slate-500 border-t border-slate-100 pt-1.5">
                                <div class="flex items-center gap-2">
                                    <span class="uppercase text-[10px] px-1.5 py-0.2 rounded bg-slate-100 font-bold text-slate-700">{{ $lokasi->kelas_jalan }}</span>
                                    <span>Kap: <strong class="text-slate-800">{{ $lokasi->kapasitas ?? '-' }}</strong> SRP</span>
                                    @if($lokasi->luas_area_meter)
                                    <span class="text-[10px] text-indigo-700 font-semibold bg-indigo-50 px-1 rounded">{{ number_format($lokasi->luas_area_meter, 0) }}m²</span>
                                    @endif
                                </div>
                                @if($lokasi->skor_topsis)
                                <div class="font-mono text-xs font-bold text-blue-700">
                                    V: {{ number_format($lokasi->skor_topsis, 3) }}
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif
                    @empty
                        <div class="text-center py-10 text-slate-400 text-xs">
                            Belum ada lokasi parkir aktif dengan koordinat GPS.
                        </div>
                    @endforelse
                </div>

            </div>

            <!-- Right: The Map Viewport (ONLY THIS CONTAINER EXPANDS TO FULLSCREEN) -->
            <div id="mapViewport" class="flex-1 h-full bg-slate-100 rounded-2xl shadow-sm border border-slate-200/90 overflow-hidden relative">
                <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                
                <!-- Leaflet Canvas -->
                <div id="main-map" class="w-full h-full z-0" style="z-index: 1;"></div>

                <!-- Floating Top-Left Controls: Fullscreen & Center View -->
                <div class="absolute top-3.5 left-3.5 z-[400] flex items-center gap-2">
                    
                    <!-- Dedicated Map-Only Fullscreen Button -->
                    <button type="button" id="btnMapFullscreen"
                            class="h-9 px-3.5 bg-white/95 backdrop-blur-md hover:bg-white text-slate-800 hover:text-blue-700 rounded-xl shadow-md border border-slate-200/90 text-xs font-bold transition flex items-center gap-2"
                            title="Layar Penuh Kanvas Peta Saja (F11 / Fullscreen)">
                        <svg id="iconExpandFs" class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                        </svg>
                        <svg id="iconCompressFs" class="w-4 h-4 text-rose-600 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        <span id="textFsStatus">Layar Penuh</span>
                    </button>

                    <!-- Reset View / Center to Jakarta Timur -->
                    <button type="button" id="btnResetView"
                            class="h-9 w-9 bg-white/95 backdrop-blur-md hover:bg-white text-slate-700 hover:text-blue-600 rounded-xl shadow-md border border-slate-200/90 flex items-center justify-center transition"
                            title="Pusatkan Peta ke Jakarta Timur">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v2m0 12v2m8-8h-2M6 12H4m12 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </button>

                    <!-- Toggle Sidebar Visibility -->
                    <button type="button" id="btnToggleSidebar"
                            class="h-9 px-3 bg-white/95 backdrop-blur-md hover:bg-white text-slate-700 hover:text-blue-600 rounded-xl shadow-md border border-slate-200/90 text-xs font-semibold transition flex items-center gap-1.5"
                            title="Sembunyikan / Tampilkan Daftar Titik">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                        </svg>
                        <span class="hidden md:inline text-[11px]">Daftar Titik</span>
                    </button>

                </div>

                <!-- Floating Top-Right GIS Layer & Basemap Control Center -->
                <div class="absolute top-3.5 right-3.5 z-[400] bg-white/95 backdrop-blur-md p-3.5 rounded-2xl shadow-xl border border-slate-200/90 text-xs text-slate-700 flex flex-col gap-2.5 max-w-[260px]">
                    
                    <div class="font-black text-[11px] uppercase tracking-wider text-slate-900 border-b border-slate-100 pb-1.5 flex items-center justify-between">
                        <span>Layer Analisis GIS</span>
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    </div>

                    <!-- Basemap Switcher Buttons (100% Free of 'API Key Required' Watermarks) -->
                    <div class="space-y-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Peta Dasar:</span>
                        <div class="grid grid-cols-3 gap-1 p-0.5 bg-slate-100 rounded-xl" id="basemapPills">
                            <button type="button" data-basemap="osm" class="bm-btn active py-1 text-[10px] font-bold rounded-lg bg-white text-slate-900 shadow-xs transition">
                                OSM Jalan
                            </button>
                            <button type="button" data-basemap="esri_street" class="bm-btn py-1 text-[10px] font-bold rounded-lg text-slate-500 hover:text-slate-800 transition">
                                Esri Topo
                            </button>
                            <button type="button" data-basemap="esri" class="bm-btn py-1 text-[10px] font-bold rounded-lg text-slate-500 hover:text-slate-800 transition">
                                Satelit
                            </button>
                        </div>
                    </div>

                    <!-- GIS Overlays Toggles -->
                    <div class="space-y-1.5 pt-1 border-t border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Overlay Tematik:</span>
                        
                        <label class="flex items-center gap-2 cursor-pointer hover:text-blue-600 transition">
                            <input type="checkbox" id="toggleMask" checked class="rounded text-blue-600 focus:ring-blue-500 w-3.5 h-3.5">
                            <span class="text-xs font-semibold">Fokus Batas Jaktim (Cut-out)</span>
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer hover:text-blue-600 transition">
                            <input type="checkbox" id="toggleParkir" checked class="rounded text-blue-600 focus:ring-blue-500 w-3.5 h-3.5">
                            <span class="text-xs font-semibold">Titik Jukir & SPK TOPSIS</span>
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer hover:text-purple-600 transition">
                            <input type="checkbox" id="toggleBuffer" checked class="rounded text-purple-600 focus:ring-purple-500 w-3.5 h-3.5">
                            <span class="text-xs font-semibold">Zona Buffer Fasum (50-100m)</span>
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer hover:text-rose-600 transition">
                            <input type="checkbox" id="toggleHeatmap" class="rounded text-rose-600 focus:ring-rose-500 w-3.5 h-3.5">
                            <span class="text-xs font-semibold">Heatmap Kepadatan Parkir</span>
                        </label>
                    </div>

                </div>

                <!-- Floating Bottom-Left Legend Panel -->
                <div class="absolute bottom-3.5 left-3.5 z-[400] bg-white/95 backdrop-blur-md px-3.5 py-2.5 rounded-2xl shadow-lg border border-slate-200/90 text-xs text-slate-700 flex flex-wrap items-center gap-3">
                    <span class="font-black text-slate-900 text-xs uppercase tracking-wider">Legenda:</span>
                    <span class="flex items-center gap-1.5 font-bold text-[11px]"><span class="w-3 h-3 rounded-full bg-rose-500 border-2 border-white shadow-xs"></span> P1 Tertibkan</span>
                    <span class="flex items-center gap-1.5 font-bold text-[11px]"><span class="w-3 h-3 rounded-full bg-amber-500 border-2 border-white shadow-xs"></span> P2 Pengawasan</span>
                    <span class="flex items-center gap-1.5 font-bold text-[11px]"><span class="w-3 h-3 rounded-full bg-emerald-500 border-2 border-white shadow-xs"></span> P3 Mitra Resmi</span>
                    <span class="flex items-center gap-1.5 font-bold text-[11px]"><span class="w-3 h-3 rounded-full bg-purple-600 border-2 border-white shadow-xs"></span> Fasum & Buffer</span>
                </div>

                <!-- Top Floating Notification when Fullscreen Active -->
                <div id="fsActiveBar" class="hidden absolute top-4 left-1/2 -translate-x-1/2 z-[500] bg-[#0B132B]/95 text-white backdrop-blur-md px-4 py-2 rounded-full shadow-2xl border border-white/20 text-xs font-bold flex items-center gap-3">
                    <span class="flex items-center gap-1.5 text-blue-300">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        Layar Penuh Peta Aktif
                    </span>
                    <span class="text-slate-400">|</span>
                    <button type="button" id="btnExitFsBar" class="text-white hover:text-rose-400 font-extrabold flex items-center gap-1 transition">
                        <span>Keluar Layar Penuh (ESC)</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

            </div>

        </div>

    </div>

    @push('styles')
    <style>
        /* Map-Only Fullscreen CSS Class Fallback */
        .map-fullscreen-active {
            position: fixed !important;
            inset: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            z-index: 99999 !important;
            border-radius: 0 !important;
            margin: 0 !important;
        }

        /* Modern High-DPI WebGIS Marker Pins */
        .custom-div-icon { background: transparent; border: none; }
        .gis-marker-pin {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            color: #ffffff;
            font-weight: 900;
            font-size: 13px;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            border: 2.5px solid #ffffff;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.35);
            position: relative;
            transition: transform 0.15s ease-out;
        }
        .gis-marker-pin::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 6px solid #ffffff;
        }
        .gis-marker-pin:hover {
            transform: scale(1.15);
            z-index: 999;
        }

        /* Marker Warna Berdasarkan TOPSIS & Kategori */
        .pin-p1 { background: #E11D48; } /* Rose/Merah Penertiban */
        .pin-p2 { background: #D97706; } /* Amber Pengawasan */
        .pin-p3 { background: #059669; } /* Hijau Emerald Mitra */
        .pin-default { background: #2563EB; } /* Biru */
        .pin-fasum { background: #7C3AED; } /* Purple Fasum */

        /* Popup Leaflet Styling */
        .leaflet-popup-content-wrapper {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            border-radius: 1rem;
            box-shadow: 0 20px 35px -5px rgba(11, 19, 43, 0.2);
            border: 1px solid rgba(226, 232, 240, 0.95);
            padding: 0;
            overflow: hidden;
        }
        .leaflet-popup-content { margin: 0; line-height: 1.4; }
    </style>
    @endpush

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.heat/0.2.0/leaflet-heat.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Data dari Controller
            var lokasis = @json($lokasis);
            var fasilitas = @json($fasilitas);
            var focusLat = @json($focusLat);
            var focusLng = @json($focusLng);
            var focusId  = @json($focusId);

            var defaultCenter = [-6.2250, 106.8850];
            var defaultZoom = 12;

            // Inisialisasi Peta (Dibatasi pada Area Jakarta Timur & Sekitarnya)
            var jaktimBounds = L.latLngBounds(
                L.latLng(-6.38, 106.82), // Southwest
                L.latLng(-6.14, 106.99)  // Northeast
            );

            var map = L.map('main-map', {
                zoomControl: false,
                minZoom: 11,
                maxZoom: 19,
                maxBounds: jaktimBounds.pad(0.35),
                maxBoundsViscosity: 0.85
            }).setView(defaultCenter, defaultZoom);

            L.control.zoom({ position: 'bottomright' }).addTo(map);

            // Layer Garis Batas Administrasi Jakarta Timur (Kota, 10 Kecamatan, 64 Kelurahan — tanpa masking penutup)
            var maskLayerGroup = L.layerGroup().addTo(map);

            // 1. Batas 64 Kelurahan (Hijau Tosca / Teal putus-putus agar kontras & tidak nyaru dengan jalan oranye OSM)
            fetch('/geojson/jakarta_timur_kelurahan.geojson')
                .then(response => response.json())
                .then(data => {
                    L.geoJSON(data, {
                        style: {
                            color: '#0D9488',
                            weight: 1.4,
                            opacity: 0.82,
                            dashArray: '3, 3'
                        },
                        onEachFeature: function(feature, layer) {
                            if (feature.properties && feature.properties.name) {
                                layer.bindTooltip('Kel. ' + feature.properties.name, { sticky: true });
                            }
                        }
                    }).addTo(maskLayerGroup);
                })
                .catch(err => console.warn('Kelurahan GeoJSON failed to load:', err));

            // 2. Batas 10 Kecamatan (Ungu Violet tegas agar beda jelas dari jalan & kelurahan)
            fetch('/geojson/jakarta_timur_kecamatan.geojson')
                .then(response => response.json())
                .then(data => {
                    L.geoJSON(data, {
                        style: {
                            color: '#7C3AED',
                            weight: 2.4,
                            opacity: 0.92,
                            dashArray: '8, 4'
                        },
                        onEachFeature: function(feature, layer) {
                            if (feature.properties && feature.properties.name) {
                                layer.bindTooltip('Kec. ' + feature.properties.name, { sticky: true });
                            }
                        }
                    }).addTo(maskLayerGroup);
                })
                .catch(err => console.warn('Kecamatan GeoJSON failed to load:', err));

            // 3. Garis Batas Luar Kota Jakarta Timur (Navy Gelap Solid dengan Halo Putih)
            fetch('/geojson/jakarta_timur_mask.json')
                .then(response => response.json())
                .then(data => {
                    var boundaryPoints = data.boundaryPoints;
                    if (boundaryPoints) {
                        L.polyline(boundaryPoints, {
                            color: '#ffffff',
                            weight: 6,
                            opacity: 0.75,
                            interactive: false
                        }).addTo(maskLayerGroup);

                        L.polyline(boundaryPoints, {
                            color: '#0F172A',
                            weight: 3.2,
                            opacity: 0.95,
                            lineCap: 'round',
                            lineJoin: 'round',
                            interactive: false
                        }).addTo(maskLayerGroup);
                    }

                    // Pasang interaksi toggle Batas Wilayah
                    var toggleMaskCheckbox = document.getElementById('toggleMask');
                    if (toggleMaskCheckbox) {
                        toggleMaskCheckbox.addEventListener('change', function(e) {
                            if (e.target.checked) {
                                map.addLayer(maskLayerGroup);
                            } else {
                                map.removeLayer(maskLayerGroup);
                            }
                        });
                    }
                })
                .catch(err => console.warn('GeoJSON Boundary failed to load:', err));

            // 1. Basemap Layers (100% BEBAS WATERMARK & TANPA API KEY)
            // Default: OpenStreetMap (Resmi, Cepat, Bebas Watermark)
            var osmLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            var esriStreetLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                attribution: '&copy; Esri World Street Map'
            });

            var esriLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                attribution: '&copy; Esri World Imagery'
            });

            // Basemap Switcher Handler
            document.querySelectorAll('#basemapPills .bm-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('#basemapPills .bm-btn').forEach(b => {
                        b.classList.remove('active', 'bg-white', 'text-slate-900', 'shadow-xs');
                        b.classList.add('text-slate-500');
                    });
                    this.classList.add('active', 'bg-white', 'text-slate-900', 'shadow-xs');
                    this.classList.remove('text-slate-500');

                    var type = this.dataset.basemap;
                    map.removeLayer(osmLayer);
                    map.removeLayer(esriStreetLayer);
                    map.removeLayer(esriLayer);

                    if (type === 'esri_street') {
                        esriStreetLayer.addTo(map);
                    } else if (type === 'esri') {
                        esriLayer.addTo(map);
                    } else {
                        osmLayer.addTo(map);
                    }
                });
            });

            // Layer Groups
            var parkirLayerGroup = L.layerGroup().addTo(map);
            var bufferLayerGroup = L.layerGroup().addTo(map);
            var heatLayer = null;

            var bounds = [];
            var markers = {};

            // 2. Render Fasilitas Publik & Lingkar Buffer
            fasilitas.forEach(function(fasum) {
                if (fasum.latitude && fasum.longitude) {
                    var fLat = parseFloat(fasum.latitude);
                    var fLng = parseFloat(fasum.longitude);
                    var radius = fasum.radius_buffer_meter || 50;

                    // Lingkar Buffer Larangan Parkir
                    var circle = L.circle([fLat, fLng], {
                        radius: radius,
                        color: '#7C3AED',
                        fillColor: '#8B5CF6',
                        fillOpacity: 0.16,
                        weight: 2,
                        dashArray: '4, 4'
                    }).addTo(bufferLayerGroup);

                    var fasumIcon = L.divIcon({
                        className: 'custom-div-icon',
                        html: `
                            <div class="gis-marker-pin pin-fasum" title="${fasum.nama_fasilitas}">
                                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                        `,
                        iconSize: [32, 38],
                        iconAnchor: [16, 38],
                        popupAnchor: [0, -36]
                    });

                    var fasumMarker = L.marker([fLat, fLng], { icon: fasumIcon }).addTo(bufferLayerGroup);

                    var fasumPopup = `
                        <div class="p-4 min-w-[240px]">
                            <div class="flex items-center gap-1.5 mb-1">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-800 uppercase tracking-wider">${fasum.kategori}</span>
                                <span class="text-[10px] text-slate-400">Simpul Fasum Vital</span>
                            </div>
                            <h3 class="font-extrabold text-sm text-slate-900">${fasum.nama_fasilitas}</h3>
                            <p class="text-xs text-slate-500 mt-1">${fasum.alamat || '-'}</p>
                            <div class="mt-3 p-2 bg-purple-50 rounded-xl border border-purple-200 text-xs text-purple-900">
                                <div class="font-extrabold text-purple-950">Radius Buffer: ${radius} Meter</div>
                                <div class="text-[10px] text-purple-700 mt-0.5">Batas steril larangan parkir di sekitar fasilitas vital.</div>
                            </div>
                        </div>
                    `;
                    fasumMarker.bindPopup(fasumPopup);
                    circle.bindPopup(fasumPopup);
                }
            });

            // 3. Render Titik Parkir & Analisis TOPSIS
            var heatPoints = [];

            lokasis.forEach(function(lokasi) {
                if (lokasi.latitude && lokasi.longitude) {
                    var lat = parseFloat(lokasi.latitude);
                    var lng = parseFloat(lokasi.longitude);

                    var intensity = lokasi.skor_topsis ? parseFloat(lokasi.skor_topsis) : 0.5;
                    heatPoints.push([lat, lng, intensity]);

                    var pinClass = 'pin-default';
                    if (lokasi.rekomendasi_topsis === 'penertiban_segera') {
                        pinClass = 'pin-p1';
                    } else if (lokasi.rekomendasi_topsis === 'pengawasan_berkala') {
                        pinClass = 'pin-p2';
                    } else if (lokasi.rekomendasi_topsis === 'rekomendasi_mitra') {
                        pinClass = 'pin-p3';
                    }

                    var icon = L.divIcon({
                        className: 'custom-div-icon',
                        html: `
                            <div class="gis-marker-pin ${pinClass}" title="${lokasi.nama_lokasi}">
                                <span class="leading-none text-xs font-black">P</span>
                            </div>
                        `,
                        iconSize: [32, 38],
                        iconAnchor: [16, 38],
                        popupAnchor: [0, -36]
                    });

                    // Jukir tags
                    var jukirList = '';
                    if (lokasi.jukirs && lokasi.jukirs.length > 0) {
                        var names = lokasi.jukirs.map(j => `<span class="inline-block bg-blue-50 text-blue-700 text-[10px] font-bold px-2 py-0.5 rounded-md mb-1 mr-1 border border-blue-200">${j.nama_lengkap}</span>`).join('');
                        jukirList = `<div class="mt-2.5 pt-2.5 border-t border-slate-100">
                                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Juru Parkir Binaan:</div>
                                        <div class="flex flex-wrap">${names}</div>
                                     </div>`;
                    } else {
                        jukirList = `<div class="mt-2.5 pt-2.5 border-t border-slate-100 text-[11px] text-slate-400 italic">Belum ada jukir terdaftar</div>`;
                    }

                    // Rekomendasi Badge
                    var badgeRekomendasi = '';
                    if (lokasi.rekomendasi_topsis === 'penertiban_segera') {
                        badgeRekomendasi = '<span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 border border-rose-200">Prioritas I - Penertiban</span>';
                    } else if (lokasi.rekomendasi_topsis === 'pengawasan_berkala') {
                        badgeRekomendasi = '<span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700 border border-amber-200">Prioritas II - Pengawasan</span>';
                    } else if (lokasi.rekomendasi_topsis === 'rekomendasi_mitra') {
                        badgeRekomendasi = '<span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">Prioritas III - Mitra Resmi</span>';
                    }

                    // Buffer Status Banner
                    var bufferBanner = '';
                    if (lokasi.is_violating_buffer) {
                        bufferBanner = `
                            <div class="mt-2.5 p-2 bg-rose-50 rounded-xl border border-rose-200 text-xs text-rose-800">
                                <div class="font-extrabold flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full bg-rose-600 animate-pulse"></span>
                                    Melanggar Buffer Steril!
                                </div>
                                <div class="text-[10px] mt-0.5 text-rose-700">
                                    Hanya <strong>${Math.round(lokasi.jarak_fasum_meter)}m</strong> dari ${lokasi.fasilitas_terdekat ? lokasi.fasilitas_terdekat.nama_fasilitas : 'Fasilitas Vital'}.
                                </div>
                            </div>
                        `;
                    } else if (lokasi.fasilitas_terdekat) {
                        bufferBanner = `
                            <div class="mt-2.5 p-1.5 bg-slate-50 rounded-xl border border-slate-200 text-[10px] text-slate-600 flex justify-between">
                                <span>Fasum Terdekat: <strong>${lokasi.fasilitas_terdekat.nama_fasilitas}</strong></span>
                                <span class="font-bold">${Math.round(lokasi.jarak_fasum_meter)}m</span>
                            </div>
                        `;
                    }

                    var showUrl = "{{ url('/lokasi') }}/" + lokasi.id;

                    // Tipologi Badge
                    var badgeTipologi = '';
                    var kat = lokasi.kategori_tempat_parkir || 'tepi_jalan';
                    if (kat === 'dalam_gedung') {
                        badgeTipologi = `
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-800 border border-blue-200">
                                <svg class="w-2.5 h-2.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                <span>Off-Street (Gedung/Kantong)</span>
                            </span>
                        `;
                    } else if (kat === 'pelataran_usaha') {
                        badgeTipologi = `
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                <svg class="w-2.5 h-2.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                <span>Minimarket / Ruko</span>
                            </span>
                        `;
                    } else {
                        badgeTipologi = `
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-800 border border-rose-200">
                                <svg class="w-2.5 h-2.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                <span>On-Street (Bahu Jalan)</span>
                            </span>
                        `;
                    }

                    // Popup Modal Content
                    var popupContent = `
                        <div class="p-4 min-w-[260px] max-w-[300px]">
                            <div class="flex items-center justify-between gap-1 mb-1">
                                ${badgeTipologi}
                                ${lokasi.ranking_topsis ? `<span class="text-[10px] font-bold text-slate-500 font-mono">#${lokasi.ranking_topsis}</span>` : ''}
                            </div>
                            <div class="mb-1.5">${badgeRekomendasi}</div>
                            
                            <h3 class="font-extrabold text-sm text-slate-900 leading-tight mt-1">${lokasi.nama_lokasi}</h3>
                            <p class="text-[11px] text-slate-500 mt-0.5">${lokasi.alamat}</p>
                            
                            <div class="flex flex-wrap gap-1 mt-2">
                                <span class="bg-slate-100 text-slate-700 px-2 py-0.5 rounded text-[10px] font-bold uppercase">${lokasi.jenis_kendaraan}</span>
                                <span class="bg-slate-100 text-slate-700 px-2 py-0.5 rounded text-[10px] font-bold uppercase">Kap: ${lokasi.kapasitas || '-'} SRP</span>
                                ${lokasi.luas_area_meter ? `<span class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded text-[10px] font-bold uppercase">Luas: ${parseFloat(lokasi.luas_area_meter).toFixed(0)} m²</span>` : ''}
                                <span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded text-[10px] font-bold uppercase">Jalan ${lokasi.kelas_jalan}</span>
                            </div>

                            ${bufferBanner}

                            ${lokasi.skor_topsis ? `
                            <div class="mt-2.5 p-2 bg-blue-50/70 rounded-xl border border-blue-100 flex items-center justify-between text-xs">
                                <span class="text-slate-500 text-[11px]">Skor Preferensi TOPSIS:</span>
                                <span class="font-black text-blue-800 font-mono">${parseFloat(lokasi.skor_topsis).toFixed(4)}</span>
                            </div>
                            ` : ''}

                            ${jukirList}

                            <div class="mt-3 pt-2.5 border-t border-slate-100">
                                <a href="${showUrl}" class="w-full inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-lg bg-slate-900 hover:bg-blue-600 text-white text-[11px] font-bold transition">
                                    <span>Lihat Detail Lokasi & Analisis</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    `;

                    // Render Bidang Poligon Presisi Lahan Parkir (Hanya jika memiliki data survei sudut poligon)
                    var pts = null;
                    if (lokasi.polygon_koordinat) {
                        try {
                            pts = typeof lokasi.polygon_koordinat === 'string' ? JSON.parse(lokasi.polygon_koordinat) : lokasi.polygon_koordinat;
                        } catch(err) {
                            pts = null;
                        }
                    }

                    if (pts && Array.isArray(pts) && pts.length >= 3) {
                        // Styling warna sesuai tipologi dan pelanggaran buffer:
                        var polyStroke = kat === 'tepi_jalan' 
                            ? (lokasi.is_violating_buffer ? '#EF4444' : '#F97316')
                            : (kat === 'dalam_gedung' ? '#2563EB' : '#D97706');
                        
                        var polyOpacity = kat === 'dalam_gedung' ? 0.35 : 0.28;

                        var polyArea = L.polygon(pts, {
                            color: polyStroke,
                            weight: 2.5,
                            fillColor: polyStroke,
                            fillOpacity: polyOpacity,
                            dashArray: kat === 'tepi_jalan' ? '5, 5' : null
                        }).addTo(parkirLayerGroup);

                        polyArea.bindPopup(popupContent);
                        polyArea.on('mouseover', function() { this.setStyle({ weight: 4, fillOpacity: 0.5 }); });
                        polyArea.on('mouseout', function() { this.setStyle({ weight: 2.5, fillOpacity: polyOpacity }); });
                    }

                    var marker = L.marker([lat, lng], { icon: icon }).addTo(parkirLayerGroup);
                    marker.bindPopup(popupContent);
                    markers[lokasi.id] = marker;

                    marker.on('popupopen', function() {
                        document.querySelectorAll('.location-item').forEach(el => {
                            el.classList.remove('ring-2', 'ring-blue-500', 'bg-blue-50/80');
                            if (el.dataset.id == lokasi.id) {
                                el.classList.add('ring-2', 'ring-blue-500', 'bg-blue-50/80');
                                el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                            }
                        });
                    });

                    marker.on('popupclose', function() {
                        document.querySelectorAll('.location-item').forEach(el => {
                            el.classList.remove('ring-2', 'ring-blue-500', 'bg-blue-50/80');
                        });
                    });

                    bounds.push([lat, lng]);
                }
            });

            // 4. Heatmap Layer
            if (typeof L.heatLayer === 'function' && heatPoints.length > 0) {
                heatLayer = L.heatLayer(heatPoints, {
                    radius: 35,
                    blur: 20,
                    maxZoom: 15,
                    gradient: { 0.2: '#2563EB', 0.5: '#F59E0B', 0.8: '#E11D48', 1.0: '#881337' }
                });
            }

            // Adjust Zoom Bounds & Focus Handling
            if (focusLat && focusLng) {
                map.setView([parseFloat(focusLat), parseFloat(focusLng)], 17);
                if (focusId && markers[focusId]) {
                    setTimeout(() => { markers[focusId].openPopup(); }, 800);
                }
            } else if (bounds.length > 0) {
                map.fitBounds(bounds, { padding: [50, 50], maxZoom: 15 });
            }

            // 5. Toggle Layer Controls
            document.getElementById('toggleParkir').addEventListener('change', function(e) {
                if (e.target.checked) map.addLayer(parkirLayerGroup);
                else map.removeLayer(parkirLayerGroup);
            });

            document.getElementById('toggleBuffer').addEventListener('change', function(e) {
                if (e.target.checked) map.addLayer(bufferLayerGroup);
                else map.removeLayer(bufferLayerGroup);
            });

            document.getElementById('toggleHeatmap').addEventListener('change', function(e) {
                if (heatLayer) {
                    if (e.target.checked) map.addLayer(heatLayer);
                    else map.removeLayer(heatLayer);
                }
            });

            // 6. Reset View Button
            document.getElementById('btnResetView').addEventListener('click', function() {
                if (bounds.length > 0) {
                    map.fitBounds(bounds, { padding: [50, 50], maxZoom: 15 });
                } else {
                    map.setView(defaultCenter, defaultZoom);
                }
            });

            // 7. FULLSCREEN MAP ONLY IMPLEMENTATION ("full screen map nya saja")
            // Target is STRICTLY the mapViewport element (excluding sidebar & header)
            const mapViewport = document.getElementById('mapViewport');
            const btnMapFullscreen = document.getElementById('btnMapFullscreen');
            const iconExpandFs = document.getElementById('iconExpandFs');
            const iconCompressFs = document.getElementById('iconCompressFs');
            const textFsStatus = document.getElementById('textFsStatus');
            const fsActiveBar = document.getElementById('fsActiveBar');
            const btnExitFsBar = document.getElementById('btnExitFsBar');

            function toggleMapOnlyFullscreen() {
                const isNativeFs = (document.fullscreenElement === mapViewport || 
                                    document.webkitFullscreenElement === mapViewport || 
                                    document.msFullscreenElement === mapViewport);
                const isCssFs = mapViewport.classList.contains('map-fullscreen-active');

                if (!isNativeFs && !isCssFs) {
                    // Enter fullscreen on MAP ONLY
                    if (mapViewport.requestFullscreen) {
                        mapViewport.requestFullscreen().catch(() => enableCssMapFullscreen());
                    } else if (mapViewport.webkitRequestFullscreen) {
                        mapViewport.webkitRequestFullscreen();
                    } else if (mapViewport.msRequestFullscreen) {
                        mapViewport.msRequestFullscreen();
                    } else {
                        enableCssMapFullscreen();
                    }
                } else {
                    // Exit fullscreen
                    if (document.exitFullscreen && isNativeFs) {
                        document.exitFullscreen();
                    } else if (document.webkitExitFullscreen && isNativeFs) {
                        document.webkitExitFullscreen();
                    } else {
                        disableCssMapFullscreen();
                    }
                }
            }

            function enableCssMapFullscreen() {
                mapViewport.classList.add('map-fullscreen-active');
                updateMapFsUI(true);
            }

            function disableCssMapFullscreen() {
                mapViewport.classList.remove('map-fullscreen-active');
                updateMapFsUI(false);
            }

            function updateMapFsUI(isFull) {
                if (isFull) {
                    iconExpandFs.classList.add('hidden');
                    iconCompressFs.classList.remove('hidden');
                    textFsStatus.innerText = 'Tutup Layar';
                    fsActiveBar.classList.remove('hidden');
                } else {
                    iconExpandFs.classList.remove('hidden');
                    iconCompressFs.classList.add('hidden');
                    textFsStatus.innerText = 'Layar Penuh';
                    fsActiveBar.classList.add('hidden');
                }
                setTimeout(() => map.invalidateSize(), 200);
            }

            if (btnMapFullscreen) btnMapFullscreen.addEventListener('click', toggleMapOnlyFullscreen);
            if (btnExitFsBar) btnExitFsBar.addEventListener('click', toggleMapOnlyFullscreen);

            // Native fullscreen change listeners
            document.addEventListener('fullscreenchange', function() {
                const isFull = (document.fullscreenElement === mapViewport);
                updateMapFsUI(isFull);
            });
            document.addEventListener('webkitfullscreenchange', function() {
                const isFull = (document.webkitFullscreenElement === mapViewport);
                updateMapFsUI(isFull);
            });

            // Escape key listener for CSS fullscreen
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && mapViewport.classList.contains('map-fullscreen-active')) {
                    disableCssMapFullscreen();
                }
            });

            // 8. Toggle Sidebar Visibility
            const btnToggleSidebar = document.getElementById('btnToggleSidebar');
            const mapSidebar = document.getElementById('mapSidebar');
            if (btnToggleSidebar && mapSidebar) {
                btnToggleSidebar.addEventListener('click', function() {
                    mapSidebar.classList.toggle('hidden');
                    setTimeout(() => map.invalidateSize(), 200);
                });
            }

            // 9. Interaksi Klik Sidebar -> Smooth FlyTo Marker
            document.querySelectorAll('.location-item').forEach(item => {
                item.addEventListener('click', function() {
                    var lat = parseFloat(this.dataset.lat);
                    var lng = parseFloat(this.dataset.lng);
                    var id = this.dataset.id;
                    
                    map.flyTo([lat, lng], 17, { animate: true, duration: 1.2 });
                    
                    if (markers[id]) {
                        setTimeout(() => { markers[id].openPopup(); }, 1200);
                    }
                });
            });

            // 10. Filter Tabs Kategori di Sidebar
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.filter-btn').forEach(b => {
                        b.classList.remove('active', 'bg-[#0B132B]', 'text-white');
                        b.classList.add('bg-white', 'text-slate-600', 'border', 'border-slate-200');
                    });
                    this.classList.add('active', 'bg-[#0B132B]', 'text-white');
                    this.classList.remove('bg-white', 'text-slate-600', 'border', 'border-slate-200');

                    var filter = this.dataset.filter;
                    var visibleCount = 0;

                    document.querySelectorAll('.location-item').forEach(item => {
                        var cat = item.dataset.category;
                        var tipe = item.dataset.tipe;
                        var isBuffer = item.dataset.buffer === '1';

                        var match = false;
                        if (filter === 'all') match = true;
                        else if (filter === 'buffer_violation') match = isBuffer;
                        else if (filter === 'tepi_jalan' || filter === 'pelataran_usaha' || filter === 'dalam_gedung') match = (tipe === filter);
                        else match = (cat === filter);

                        if (match) {
                            item.style.display = 'block';
                            visibleCount++;
                        } else {
                            item.style.display = 'none';
                        }
                    });

                    document.getElementById('locationCount').innerText = visibleCount + ' titik';
                });
            });

            // 11. Pencarian Real-time di Sidebar & Clear Button
            const searchInput = document.getElementById('searchInput');
            const clearSearchBtn = document.getElementById('clearSearchBtn');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const term = e.target.value.toLowerCase();
                    if (term.length > 0) clearSearchBtn.classList.remove('hidden');
                    else clearSearchBtn.classList.add('hidden');

                    var visibleCount = 0;
                    document.querySelectorAll('.location-item').forEach(item => {
                        const name = item.dataset.name;
                        if (name.includes(term)) {
                            item.style.display = 'block';
                            visibleCount++;
                        } else {
                            item.style.display = 'none';
                        }
                    });
                    document.getElementById('locationCount').innerText = visibleCount + ' titik';
                });

                if (clearSearchBtn) {
                    clearSearchBtn.addEventListener('click', function() {
                        searchInput.value = '';
                        clearSearchBtn.classList.add('hidden');
                        searchInput.dispatchEvent(new Event('input'));
                    });
                }
            }
        });
    </script>
    @endpush
</x-app-layout>
