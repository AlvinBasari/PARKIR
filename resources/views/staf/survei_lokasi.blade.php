<x-app-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-2xl mx-auto min-h-screen">
        
        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <a href="{{ route('staf.dashboard') }}" class="text-xs font-semibold text-blue-700 hover:text-blue-900 flex items-center gap-1.5 mb-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Beranda Staf
                </a>
                <h2 class="text-2xl font-bold text-[#0A1A44] tracking-tight">Form Survei & Pemetaan</h2>
                <p class="text-xs text-gray-500">Pendataan titik lokasi parkir baru di wilayah tugas Jakarta Timur</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 border border-blue-100 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>

        @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-xs text-red-700 space-y-1">
            <span class="font-bold block">Terdapat kesalahan pengisian data:</span>
            @foreach($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
        @endif

        @php
            $initialSurveyType = (old('nama_fasilitas') || request('mode') === 'fasum') && !isset($lokasiDraft) ? 'fasum' : 'parkir';
        @endphp

        @if(!isset($lokasiDraft) || !$lokasiDraft)
        <!-- Switcher Tipe Survei: Lokasi Parkir vs Fasilitas Umum -->
        <div class="mb-5 grid grid-cols-2 gap-2 p-1.5 bg-slate-200/70 rounded-2xl border border-slate-200">
            <button type="button" id="btnSwitchParkir"
                    class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl text-xs font-bold transition-all {{ $initialSurveyType === 'parkir' ? 'bg-[#0A1A44] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Survei Lokasi Parkir</span>
            </button>
            <button type="button" id="btnSwitchFasum"
                    class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl text-xs font-bold transition-all {{ $initialSurveyType === 'fasum' ? 'bg-cyan-700 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <span>Survei Fasilitas Umum</span>
            </button>
        </div>
        @endif

        <form id="formSurveiParkir" action="{{ route('staf.survei.store') }}" method="POST" enctype="multipart/form-data" class="{{ $initialSurveyType === 'fasum' ? 'hidden' : '' }} space-y-6 bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-gray-200/80">
            @csrf

            @if(isset($lokasiDraft) && $lokasiDraft)
                <input type="hidden" name="draft_id" value="{{ $lokasiDraft->id }}">
                <div class="p-4 bg-gradient-to-r from-amber-50 to-orange-50 border-2 border-amber-300 rounded-xl space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[10px] font-black bg-amber-200 text-amber-900 border border-amber-300 uppercase tracking-wider">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-600 animate-ping"></span>
                            Tugas Disposisi (Alur 2)
                        </span>
                        <span class="text-[10px] font-mono text-amber-800">ID Draf: #{{ $lokasiDraft->id }}</span>
                    </div>
                    <h3 class="text-sm font-extrabold text-amber-950">{{ $lokasiDraft->nama_lokasi }}</h3>
                    <p class="text-xs text-amber-800">
                        <strong class="font-bold">Instruksi Admin:</strong> {{ $lokasiDraft->instruksi_verifikasi ?? 'Verifikasi fisik di lapangan, sesuaikan batas poligon jika bergeser, dan rekam foto aktual.' }}
                    </p>
                </div>
            @endif

            <!-- 1. MODE & PEMETAAN SPASIAL (MULTI-TITIK / SINGLE) -->
            <div class="space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-700 tracking-wider">1. Pemetaan Geospasial Parkir</label>
                        <p class="text-[11px] text-gray-500">Pilih metode pemetaan lahan parkir via HP</p>
                    </div>

                    <!-- Mode Selector Tab -->
                    <div class="inline-flex p-1 bg-slate-100 rounded-xl text-xs font-semibold self-start sm:self-auto">
                        <button type="button" id="tabModePolygon" class="px-3 py-1.5 rounded-lg bg-blue-700 text-white shadow-sm transition flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                            <span>Multi-Titik (Kotak)</span>
                        </button>
                        <button type="button" id="tabModeSingle" class="px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 004 11a7.96 7.96 0 001.077 3.99"/></svg>
                            <span>Titik Tunggal</span>
                        </button>
                    </div>
                </div>

                <!-- Action Controls Bar for Mobile -->
                <div class="flex flex-wrap items-center justify-between gap-2 p-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                    <div class="flex flex-wrap items-center gap-2">
                        <!-- Multi-point record button -->
                        <button type="button" id="btnRecordCorner" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-700 hover:bg-blue-800 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                            <svg class="w-3.5 h-3.5 animate-spin hidden" id="recordSpinner" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                            <svg class="w-3.5 h-3.5" id="recordIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span id="recordText">+ Rekam Sudut GPS Saat Ini</span>
                        </button>

                        <!-- Single Point lock button -->
                        <button type="button" id="btnGetLocation" class="hidden inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-700 hover:bg-blue-800 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                            <svg class="w-3.5 h-3.5 animate-spin hidden" id="gpsSpinner" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                            <svg class="w-3.5 h-3.5" id="gpsIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm8.94 3A8.994 8.994 0 0013 3.06V1h-2v2.06A8.994 8.994 0 003.06 11H1v2h2.06A8.994 8.994 0 0011 20.94V23h2v-2.06A8.994 8.994 0 0020.94 13H23v-2h-2.06zM12 19c-3.87 0-7-3.13-7-7s3.13-7 7-7 7 3.13 7 7-3.13 7-7 7z"/></svg>
                            <span id="gpsText">Kunci GPS Lokasi Saya</span>
                        </button>

                        <button type="button" id="btnUndoCorner" title="Batalkan sudut terakhir" class="px-2.5 py-1.5 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 rounded-lg text-xs font-medium transition flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                            <span>Undo</span>
                        </button>

                        <button type="button" id="btnResetCorners" title="Hapus semua titik sudut" class="px-2.5 py-1.5 bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 rounded-lg text-xs font-medium transition flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            <span>Reset</span>
                        </button>

                        @if(isset($lokasiDraft) && !empty($lokasiDraft->draf_polygon_koordinat))
                        <button type="button" id="btnUseDraftPolygon" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-bold transition flex items-center gap-1.5 shadow-sm animate-pulse">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            <span>Gunakan Garis Estimasi Pre-Mapping</span>
                        </button>
                        @endif
                    </div>

                    <!-- Basemap Switcher -->
                    <div class="flex items-center gap-1 text-[11px]">
                        <span class="text-slate-400 font-medium">Layer:</span>
                        <button type="button" id="btnLayerOsm" class="px-2 py-1 bg-white text-blue-700 border border-blue-300 font-bold rounded shadow-xs">OSM</button>
                        <button type="button" id="btnLayerSat" class="px-2 py-1 bg-white text-slate-600 border border-slate-300 font-medium rounded hover:text-slate-900">Satelit</button>
                    </div>
                </div>

                <!-- Leaflet Map Container -->
                <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                <div class="relative">
                    <div id="survey-map" class="w-full h-64 sm:h-72 rounded-xl border border-gray-300 overflow-hidden shadow-inner z-0"></div>
                    
                    <!-- Live GPS Badge Overlay -->
                    <div class="absolute top-2 left-2 z-10 bg-white/90 backdrop-blur-md px-2.5 py-1 rounded-lg border border-slate-200/80 shadow-xs flex items-center gap-1.5 text-[11px] font-semibold text-slate-700">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span id="mapHintText">Ketuk peta / rekam GPS untuk membuat sudut kotak parkir</span>
                    </div>
                </div>

                <!-- Real-time Area & SRP Calculation Card (Visible in Polygon Mode) -->
                <div id="calcCardPolygon" class="p-3.5 bg-gradient-to-br from-blue-50/90 to-indigo-50/70 border border-blue-200/80 rounded-xl space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-blue-700 text-white flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                            </span>
                            <div>
                                <h4 class="text-xs font-bold text-blue-950">Hasil Kalkulasi Dimensi & SRP Geodesic</h4>
                                <p class="text-[10px] text-blue-700">Formula Shoelace Kelengkungan Bumi & Standar Kepdirjen Hubdat 272/1996</p>
                            </div>
                        </div>
                        <span id="badgePointsCount" class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 border border-blue-200">
                            0 Sudut Terdata
                        </span>
                    </div>

                    <!-- Metrics Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-1 text-center">
                        <div class="bg-white p-2.5 rounded-lg border border-blue-100 shadow-xs">
                            <span class="text-[10px] text-gray-500 font-bold uppercase block">Luas Area Riil</span>
                            <span id="txtLuasArea" class="text-sm font-extrabold text-blue-900 font-mono">0.0 m²</span>
                        </div>
                        <div class="bg-white p-2.5 rounded-lg border border-blue-100 shadow-xs">
                            <span class="text-[10px] text-gray-500 font-bold uppercase block">Keliling Lahan</span>
                            <span id="txtKeliling" class="text-sm font-extrabold text-slate-800 font-mono">0.0 m</span>
                        </div>
                        <div class="bg-white p-2.5 rounded-lg border border-blue-100 shadow-xs">
                            <span class="text-[10px] text-gray-500 font-bold uppercase block">SRP Motor (1.5m²)</span>
                            <span id="txtSrpMotor" class="text-sm font-extrabold text-emerald-600 font-mono">0 SRP</span>
                        </div>
                        <div class="bg-white p-2.5 rounded-lg border border-blue-100 shadow-xs">
                            <span class="text-[10px] text-gray-500 font-bold uppercase block">SRP Mobil (12.5m²)</span>
                            <span id="txtSrpMobil" class="text-sm font-extrabold text-indigo-600 font-mono">0 SRP</span>
                        </div>
                    </div>

                    <!-- Auto Fill CTA -->
                    <div class="flex items-center justify-between pt-1 border-t border-blue-100/80">
                        <span class="text-[11px] text-blue-900 font-medium">Terapkan kapasitas hasil kalkulasi ini ke form:</span>
                        <button type="button" id="btnApplySrp" disabled class="px-3 py-1.5 bg-blue-700 hover:bg-blue-800 disabled:bg-slate-300 disabled:cursor-not-allowed text-white rounded-lg text-xs font-bold shadow-xs transition flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Terapkan ke Input Kapasitas</span>
                        </button>
                    </div>
                </div>

                <!-- Hidden Form Fields for Spatial Data -->
                <input type="hidden" name="metode_survei" id="inputMetode" value="polygon_gps">
                <input type="hidden" name="luas_area_meter" id="inputLuas" value="{{ old('luas_area_meter', '') }}">
                <input type="hidden" name="polygon_koordinat" id="inputPolygon" value="{{ old('polygon_koordinat', '') }}">

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <div>
                        <span class="text-[10px] text-gray-500 font-bold uppercase">Latitude (Titik Pusat)</span>
                        <input type="text" name="latitude" id="inputLat" value="{{ old('latitude', isset($lokasiDraft) ? $lokasiDraft->latitude : '-6.225000') }}" required readonly class="w-full bg-gray-50 border border-gray-200 rounded-lg text-xs font-mono font-bold p-2 text-gray-800">
                    </div>
                    <div>
                        <span class="text-[10px] text-gray-500 font-bold uppercase">Longitude (Titik Pusat)</span>
                        <input type="text" name="longitude" id="inputLng" value="{{ old('longitude', isset($lokasiDraft) ? $lokasiDraft->longitude : '106.885000') }}" required readonly class="w-full bg-gray-50 border border-gray-200 rounded-lg text-xs font-mono font-bold p-2 text-gray-800">
                    </div>
                </div>
            </div>

            <!-- 2. Foto Lapangan -->
            <div class="pt-4 border-t border-gray-100">
                <label class="block text-xs font-bold uppercase text-gray-700 tracking-wider mb-1">2. Foto Kondisi Lapangan</label>
                <input type="file" name="foto_lokasi" accept="image/*" capture="environment" class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-gray-200 rounded-lg p-1.5">
                <p class="text-[10px] text-gray-400 mt-1">Lampirkan foto marka jalan, rambu larangan, atau aktivitas parkir di lokasi.</p>
            </div>

            <!-- 3. Informasi Alamat -->
            <div class="pt-4 border-t border-gray-100 space-y-3">
                <label class="block text-xs font-bold uppercase text-gray-700 tracking-wider">3. Tipologi & Identitas Lokasi</label>
                
                @php
                    $kategoriVal = old('kategori_tempat_parkir', isset($lokasiDraft) ? $lokasiDraft->kategori_tempat_parkir : 'tepi_jalan');
                @endphp
                <!-- Pilihan 3 Kategori Tipologi Parkir -->
                <div>
                    <span class="text-[11px] text-gray-700 font-bold block mb-1.5">Kategori Tipologi Parkir (Wajib Dipilih)</span>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        <label class="relative flex flex-col p-3 rounded-xl border border-slate-200 cursor-pointer hover:border-rose-400 bg-white has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50/60 transition shadow-xs">
                            <input type="radio" name="kategori_tempat_parkir" value="tepi_jalan" {{ $kategoriVal === 'tepi_jalan' ? 'checked' : '' }} class="sr-only">
                            <div class="flex items-center gap-2 text-xs font-bold text-rose-900">
                                <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                </span>
                                <span>Tepi / Bahu Jalan</span>
                            </div>
                            <span class="text-[10px] text-slate-500 mt-2 leading-tight">On-Street / Ruang Milik Jalan. Wajib ditertibkan jika berada dalam zona buffer fasum.</span>
                        </label>

                        <label class="relative flex flex-col p-3 rounded-xl border border-slate-200 cursor-pointer hover:border-amber-400 bg-white has-[:checked]:border-amber-600 has-[:checked]:bg-amber-50/60 transition shadow-xs">
                            <input type="radio" name="kategori_tempat_parkir" value="pelataran_usaha" {{ $kategoriVal === 'pelataran_usaha' ? 'checked' : '' }} class="sr-only">
                            <div class="flex items-center gap-2 text-xs font-bold text-amber-900">
                                <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                </span>
                                <span>Minimarket / Ruko</span>
                            </div>
                            <span class="text-[10px] text-slate-500 mt-2 leading-tight">Pelataran Indomaret/Alfamart/Ruko. Diawasi jika luber ke trotoar & potensi jukir liar.</span>
                        </label>

                        <label class="relative flex flex-col p-3 rounded-xl border border-slate-200 cursor-pointer hover:border-blue-400 bg-white has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50/60 transition shadow-xs">
                            <input type="radio" name="kategori_tempat_parkir" value="dalam_gedung" {{ $kategoriVal === 'dalam_gedung' ? 'checked' : '' }} class="sr-only">
                            <div class="flex items-center gap-2 text-xs font-bold text-blue-900">
                                <span class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </span>
                                <span>Dalam Gedung</span>
                            </div>
                            <span class="text-[10px] text-slate-500 mt-2 leading-tight">Off-Street resmi. Berfungsi sebagai Park & Ride legal pendukung mobilitas (Aman buffer).</span>
                        </label>
                    </div>
                </div>

                <div>
                    <span class="text-[11px] text-gray-600 font-medium">Nama Titik / Landmark</span>
                    <input type="text" name="nama_lokasi" placeholder="Contoh: Bahu Jalan Depan RS Premier Jatinegara atau Indomaret Otista 88" value="{{ old('nama_lokasi', isset($lokasiDraft) ? $lokasiDraft->nama_lokasi : '') }}" required class="w-full border border-gray-200 rounded-lg text-xs p-2.5 mt-0.5 focus:ring-blue-600 focus:border-blue-600">
                </div>

                <div>
                    <span class="text-[11px] text-gray-600 font-medium">Alamat Detail</span>
                    <textarea name="alamat" rows="2" placeholder="Nama jalan, nomor patokan ruko/gedung" required class="w-full border border-gray-200 rounded-lg text-xs p-2.5 mt-0.5 focus:ring-blue-600 focus:border-blue-600">{{ old('alamat', isset($lokasiDraft) ? $lokasiDraft->alamat : '') }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <span class="text-[11px] text-gray-600 font-medium">Kecamatan</span>
                        <input type="text" name="kecamatan" value="{{ old('kecamatan', 'Jatinegara') }}" required class="w-full border border-gray-200 rounded-lg text-xs p-2.5 mt-0.5">
                    </div>
                    <div>
                        <span class="text-[11px] text-gray-600 font-medium">Kelurahan</span>
                        <input type="text" name="kelurahan" value="{{ old('kelurahan', 'Bali Mester') }}" required class="w-full border border-gray-200 rounded-lg text-xs p-2.5 mt-0.5">
                    </div>
                </div>
            </div>

            <!-- 4. Parameter Kemacetan & Jalan -->
            <div class="pt-4 border-t border-gray-100 space-y-3">
                <label class="block text-xs font-bold uppercase text-gray-700 tracking-wider">4. Parameter Teknis Jalan & Kemacetan</label>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <span class="text-[11px] text-gray-600 font-medium">Kelas Jalan</span>
                        <select name="kelas_jalan" required class="w-full border border-gray-200 rounded-lg text-xs p-2.5 mt-0.5 bg-white">
                            <option value="arteri">Jalan Arteri</option>
                            <option value="kolektor" selected>Jalan Kolektor</option>
                            <option value="lingkungan">Jalan Lingkungan</option>
                        </select>
                    </div>

                    <div>
                        <span class="text-[11px] text-gray-600 font-medium">Kondisi Lalu Lintas</span>
                        <select name="kondisi_lalu_lintas" required class="w-full border border-gray-200 rounded-lg text-xs p-2.5 mt-0.5 bg-white font-semibold text-gray-800">
                            <option value="macet_total">Macet Total</option>
                            <option value="padat_merayap" selected>Padat Merayap</option>
                            <option value="lancar">Lancar</option>
                        </select>
                    </div>

                    <div>
                        <span class="text-[11px] text-gray-600 font-medium">Lebar Jalan (Meter)</span>
                        <input type="number" step="0.5" name="lebar_jalan_meter" id="inputLebarJalan" value="{{ old('lebar_jalan_meter', '7.0') }}" required class="w-full border border-gray-200 rounded-lg text-xs p-2.5 mt-0.5 font-mono">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <span class="text-[11px] text-gray-600 font-medium">Jenis Parkir</span>
                        <select name="jenis_kendaraan" id="selectJenisKendaraan" required class="w-full border border-gray-200 rounded-lg text-xs p-2.5 mt-0.5 bg-white font-medium text-slate-800">
                            <option value="motor">Sepeda Motor</option>
                            <option value="mobil">Mobil</option>
                            <option value="campuran" selected>Campuran</option>
                        </select>
                    </div>

                    <div>
                        <span class="text-[11px] text-gray-600 font-medium">Kapasitas (Kendaraan)</span>
                        <input type="number" name="kapasitas" id="inputKapasitas" value="{{ old('kapasitas', '30') }}" required class="w-full border border-blue-400 bg-blue-50/30 rounded-lg text-xs p-2.5 mt-0.5 font-mono font-bold text-blue-900 focus:bg-white transition">
                        <span class="text-[10px] text-slate-400 block mt-0.5">Dapat diisi manual atau via tombol "Terapkan SRP".</span>
                    </div>

                    <div>
                        <span class="text-[11px] text-gray-600 font-medium">Tingkat Aduan Warga</span>
                        <select name="tingkat_aduan" required class="w-full border border-gray-200 rounded-lg text-xs p-2.5 mt-0.5 bg-white">
                            <option value="1">1 - Sangat Jarang</option>
                            <option value="2">2 - Jarang</option>
                            <option value="3" selected>3 - Cukup Sering</option>
                            <option value="4">4 - Sering</option>
                            <option value="5">5 - Sangat Sering</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('staf.dashboard') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-lg text-xs font-semibold shadow-sm transition flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Kirim ke Admin Supervisi</span>
                </button>
            </div>
        </form>

        <!-- FORM MODE 2: PENDATAAN FASILITAS UMUM (ZONA BUFFER) -->
        <form id="formSurveiFasum" action="{{ route('staf.fasum.store') }}" method="POST" class="{{ $initialSurveyType === 'fasum' ? '' : 'hidden' }} space-y-5 bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-cyan-200/80">
            @csrf

            <div class="p-3.5 bg-cyan-50/80 border border-cyan-200 rounded-xl flex items-start gap-3">
                <div class="w-8 h-8 rounded-lg bg-cyan-600 text-white flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div>
                    <h3 class="text-xs font-extrabold text-cyan-950">Pendataan Titik Fasilitas Umum (Zona Buffer GIS)</h3>
                    <p class="text-[11px] text-cyan-800 mt-0.5 leading-relaxed">
                        Tandai simpul transportasi, pasar, mall, atau simpang vital baru. Data ini otomatis memperbarui radius buffer & perhitungan jarak SPK TOPSIS.
                    </p>
                </div>
            </div>

            <!-- 1. Peta & Kunci GPS Fasum -->
            <div class="space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <label class="block text-xs font-bold uppercase text-gray-700 tracking-wider">1. Koordinat & Radius Buffer Fasum</label>
                    <button type="button" id="btnFasumGps" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-cyan-700 hover:bg-cyan-800 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm8.94 3A8.994 8.994 0 0013 3.06V1h-2v2.06A8.994 8.994 0 003.06 11H1v2h2.06A8.994 8.994 0 0011 20.94V23h2v-2.06A8.994 8.994 0 0020.94 13H23v-2h-2.06z"/></svg>
                        <span id="fasumGpsText">Kunci GPS Lokasi Saya</span>
                    </button>
                </div>

                <div class="relative">
                    <div id="fasum-map" class="w-full h-64 rounded-xl border border-gray-300 overflow-hidden shadow-inner z-0"></div>
                    <div class="absolute top-2 left-2 z-10 bg-white/90 backdrop-blur-md px-2.5 py-1 rounded-lg border border-slate-200/80 shadow-xs text-[11px] font-semibold text-slate-700">
                        Ketuk peta atau geser pin untuk menentukan titik fasilitas umum
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <span class="text-[10px] text-gray-500 font-bold uppercase">Latitude</span>
                        <input type="text" name="latitude" id="fasumInputLat" value="{{ old('latitude', '-6.225000') }}" required readonly class="w-full bg-gray-50 border border-gray-200 rounded-lg text-xs font-mono font-bold p-2 text-gray-800">
                    </div>
                    <div>
                        <span class="text-[10px] text-gray-500 font-bold uppercase">Longitude</span>
                        <input type="text" name="longitude" id="fasumInputLng" value="{{ old('longitude', '106.885000') }}" required readonly class="w-full bg-gray-50 border border-gray-200 rounded-lg text-xs font-mono font-bold p-2 text-gray-800">
                    </div>
                </div>
            </div>

            <!-- 2. Identitas Fasilitas Umum -->
            <div class="pt-4 border-t border-gray-100 space-y-3">
                <label class="block text-xs font-bold uppercase text-gray-700 tracking-wider">2. Identitas Fasilitas Umum</label>

                <div>
                    <span class="text-[11px] text-gray-600 font-medium">Nama Fasilitas Umum <span class="text-rose-500">*</span></span>
                    <input type="text" name="nama_fasilitas" value="{{ old('nama_fasilitas') }}" required placeholder="Contoh: Halte TransJakarta Kampung Melayu / RS Premier Jatinegara" class="w-full border border-gray-200 rounded-lg text-xs p-2.5 mt-0.5 focus:ring-cyan-600 focus:border-cyan-600">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <span class="text-[11px] text-gray-600 font-medium">Kategori Fasilitas <span class="text-rose-500">*</span></span>
                        <select name="kategori" required class="w-full border border-gray-200 rounded-lg text-xs p-2.5 mt-0.5 bg-white">
                            <option value="stasiun" {{ old('kategori') === 'stasiun' ? 'selected' : '' }}>Stasiun (KRL / LRT)</option>
                            <option value="terminal" {{ old('kategori') === 'terminal' ? 'selected' : '' }}>Terminal Bus</option>
                            <option value="halte" {{ old('kategori', 'halte') === 'halte' ? 'selected' : '' }}>Halte TransJakarta</option>
                            <option value="pasar" {{ old('kategori') === 'pasar' ? 'selected' : '' }}>Pasar Tradisional</option>
                            <option value="mall" {{ old('kategori') === 'mall' ? 'selected' : '' }}>Pusat Perbelanjaan / Mall</option>
                            <option value="simpang" {{ old('kategori') === 'simpang' ? 'selected' : '' }}>Simpang Jalan Vital</option>
                            <option value="lainnya" {{ old('kategori') === 'lainnya' ? 'selected' : '' }}>Lainnya (RS, Sekolah, dll.)</option>
                        </select>
                    </div>
                    <div>
                        <span class="text-[11px] text-gray-600 font-medium">Radius Zona Buffer (Meter) <span class="text-rose-500">*</span></span>
                        <input type="number" name="radius_buffer_meter" id="fasumInputRadius" value="{{ old('radius_buffer_meter', 50) }}" min="10" max="500" required class="w-full border border-cyan-300 bg-cyan-50/40 rounded-lg text-xs font-mono font-bold p-2.5 mt-0.5 text-cyan-900">
                        <span class="text-[10px] text-gray-400">Standar sterilisasi bahu jalan: 50 – 75 meter.</span>
                    </div>
                </div>

                <div>
                    <span class="text-[11px] text-gray-600 font-medium">Alamat Detail <span class="text-rose-500">*</span></span>
                    <textarea name="alamat" rows="2" required placeholder="Nama jalan & patokan lokasi fasilitas umum" class="w-full border border-gray-200 rounded-lg text-xs p-2.5 mt-0.5 focus:ring-cyan-600 focus:border-cyan-600">{{ old('alamat') }}</textarea>
                </div>

                <div>
                    <span class="text-[11px] text-gray-600 font-medium">Kecamatan <span class="text-rose-500">*</span></span>
                    <input type="text" name="kecamatan" value="{{ old('kecamatan', 'Jatinegara') }}" required class="w-full border border-gray-200 rounded-lg text-xs p-2.5 mt-0.5">
                </div>
            </div>

            <!-- Submit Fasum -->
            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('staf.dashboard') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-cyan-700 hover:bg-cyan-800 text-white rounded-lg text-xs font-semibold shadow-sm transition flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Simpan Fasilitas Umum & Sinkron Buffer</span>
                </button>
            </div>
        </form>

    </div>

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var defaultLat = parseFloat(document.getElementById('inputLat').value) || -6.225000;
            var defaultLng = parseFloat(document.getElementById('inputLng').value) || 106.885000;

            // Inisialisasi Map
            var map = L.map('survey-map').setView([defaultLat, defaultLng], 15);

            // Layer Tiles: OSM & Esri Satelit
            var osmLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            var satLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                attribution: '&copy; Esri & Maxar'
            });

            // Basemap buttons
            var btnLayerOsm = document.getElementById('btnLayerOsm');
            var btnLayerSat = document.getElementById('btnLayerSat');

            btnLayerOsm.addEventListener('click', function() {
                if (!map.hasLayer(osmLayer)) {
                    map.removeLayer(satLayer);
                    map.addLayer(osmLayer);
                    btnLayerOsm.className = "px-2 py-1 bg-white text-blue-700 border border-blue-300 font-bold rounded shadow-xs";
                    btnLayerSat.className = "px-2 py-1 bg-white text-slate-600 border border-slate-300 font-medium rounded hover:text-slate-900";
                }
            });

            btnLayerSat.addEventListener('click', function() {
                if (!map.hasLayer(satLayer)) {
                    map.removeLayer(osmLayer);
                    map.addLayer(satLayer);
                    btnLayerSat.className = "px-2 py-1 bg-white text-blue-700 border border-blue-300 font-bold rounded shadow-xs";
                    btnLayerOsm.className = "px-2 py-1 bg-white text-slate-600 border border-slate-300 font-medium rounded hover:text-slate-900";
                }
            });

            // State Pemetaan
            var currentMode = 'polygon'; // 'polygon' | 'single'
            var polygonPoints = []; // Array of [lat, lng]
            var cornerMarkers = []; // Array of L.Marker
            var polygonLayer = null;
            var singleMarker = null;

            // Formula Haversine Distance (meters)
            function haversine(lat1, lon1, lat2, lon2) {
                var R = 6371000;
                var dLat = (lat2 - lat1) * Math.PI / 180;
                var dLon = (lon2 - lon1) * Math.PI / 180;
                var a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                        Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                        Math.sin(dLon/2) * Math.sin(dLon/2);
                var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
                return R * c;
            }

            // Formula Geodesic Shoelace Polygon Area (m²)
            function calculatePolygonArea(points) {
                if (points.length < 3) return 0;
                var R = 6371000;
                var meanLat = points.reduce((sum, p) => sum + p[0], 0) / points.length;
                var meanLng = points.reduce((sum, p) => sum + p[1], 0) / points.length;
                var radMeanLat = meanLat * Math.PI / 180;
                var radMeanLng = meanLng * Math.PI / 180;

                // Konversi koordinat bumi ke Cartesian bidang datar lokal (Equirectangular)
                var coords = points.map(function(p) {
                    var x = R * ((p[1] * Math.PI / 180) - radMeanLng) * Math.cos(radMeanLat);
                    var y = R * ((p[0] * Math.PI / 180) - radMeanLat);
                    return [x, y];
                });

                // Shoelace formula
                var area = 0;
                for (var i = 0; i < coords.length; i++) {
                    var j = (i + 1) % coords.length;
                    area += coords[i][0] * coords[j][1];
                    area -= coords[j][0] * coords[i][1];
                }
                return Math.abs(area) / 2;
            }

            // Formula Keliling Lahan
            function calculatePolygonPerimeter(points) {
                if (points.length < 2) return 0;
                var perim = 0;
                for (var i = 0; i < points.length; i++) {
                    var next = (i + 1) % points.length;
                    if (points.length === 2 && next === 0) continue; // Jangan loop balik jika baru 2 titik (garis)
                    perim += haversine(points[i][0], points[i][1], points[next][0], points[next][1]);
                }
                return perim;
            }

            // Hitung Centroid (Titik Tengah)
            function calculateCentroid(points) {
                if (points.length === 0) return [defaultLat, defaultLng];
                var sumLat = points.reduce((s, p) => s + p[0], 0);
                var sumLng = points.reduce((s, p) => s + p[1], 0);
                return [sumLat / points.length, sumLng / points.length];
            }

            // Update UI & SRP Display
            function refreshPolygonDisplay() {
                var count = polygonPoints.length;
                document.getElementById('badgePointsCount').innerText = count + " Sudut Terdata";

                // Update Leaflet Polygon
                if (polygonLayer) {
                    map.removeLayer(polygonLayer);
                    polygonLayer = null;
                }

                if (count >= 2) {
                    polygonLayer = L.polygon(polygonPoints, {
                        color: '#2563EB',
                        weight: 2.5,
                        fillColor: '#3B82F6',
                        fillOpacity: 0.25,
                        dashArray: count < 3 ? '6, 6' : null
                    }).addTo(map);
                }

                var area = calculatePolygonArea(polygonPoints);
                var perim = calculatePolygonPerimeter(polygonPoints);

                document.getElementById('txtLuasArea').innerText = area.toFixed(1) + " m²";
                document.getElementById('txtKeliling').innerText = perim.toFixed(1) + " m";

                // Standar SRP Kepdirjen Hubdat 272/1996
                var srpMotor = Math.floor(area / 1.5);
                var srpMobil = Math.floor(area / 12.5);
                
                // Campuran: 60% motor (1.5m²), 40% mobil (12.5m²)
                var mixedMotor = Math.floor((area * 0.6) / 1.5);
                var mixedMobil = Math.floor((area * 0.4) / 12.5);
                var srpCampuran = mixedMotor + mixedMobil;

                document.getElementById('txtSrpMotor').innerText = srpMotor + " SRP";
                document.getElementById('txtSrpMobil').innerText = srpMobil + " SRP";

                // Update hidden inputs
                document.getElementById('inputLuas').value = area.toFixed(2);
                document.getElementById('inputPolygon').value = count >= 3 ? JSON.stringify(polygonPoints) : '';

                // Enable / disable button apply
                var btnApply = document.getElementById('btnApplySrp');
                if (count >= 3 && area > 0) {
                    btnApply.removeAttribute('disabled');
                    // Update Centroid ke input lat/lng
                    var centroid = calculateCentroid(polygonPoints);
                    document.getElementById('inputLat').value = centroid[0].toFixed(6);
                    document.getElementById('inputLng').value = centroid[1].toFixed(6);
                } else {
                    btnApply.setAttribute('disabled', 'disabled');
                }
            }

            // Buat Numbered Marker Icon
            function createNumberedIcon(num) {
                return L.divIcon({
                    className: 'custom-corner-icon',
                    html: `<div style="background-color: #2563EB; color: white; width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: bold; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);">${num}</div>`,
                    iconSize: [22, 22],
                    iconAnchor: [11, 11]
                });
            }

            // Tambah Titik Sudut ke Poligon
            function addCorner(lat, lng) {
                var index = polygonPoints.length;
                polygonPoints.push([lat, lng]);

                var marker = L.marker([lat, lng], {
                    draggable: true,
                    icon: createNumberedIcon(index + 1)
                }).addTo(map);

                marker.cornerIndex = index;
                marker.on('dragend', function(e) {
                    var newPos = marker.getLatLng();
                    polygonPoints[marker.cornerIndex] = [newPos.lat, newPos.lng];
                    refreshPolygonDisplay();
                });

                cornerMarkers.push(marker);
                refreshPolygonDisplay();
            }

            // Undo Sudut Terakhir
            document.getElementById('btnUndoCorner').addEventListener('click', function() {
                if (polygonPoints.length > 0) {
                    polygonPoints.pop();
                    var lastMarker = cornerMarkers.pop();
                    if (lastMarker) map.removeLayer(lastMarker);
                    refreshPolygonDisplay();
                }
            });

            // Reset Semua Sudut
            document.getElementById('btnResetCorners').addEventListener('click', function() {
                if (confirm('Hapus semua titik sudut pemetaan?')) {
                    polygonPoints = [];
                    cornerMarkers.forEach(m => map.removeLayer(m));
                    cornerMarkers = [];
                    refreshPolygonDisplay();
                }
            });

            // Tombol Rekam Sudut GPS Saat Ini
            var btnRecordCorner = document.getElementById('btnRecordCorner');
            var recordSpinner = document.getElementById('recordSpinner');
            var recordIcon = document.getElementById('recordIcon');
            var recordText = document.getElementById('recordText');

            btnRecordCorner.addEventListener('click', function() {
                if ("geolocation" in navigator) {
                    recordSpinner.classList.remove('hidden');
                    recordIcon.classList.add('hidden');
                    recordText.innerText = "Membaca GPS HP...";

                    navigator.geolocation.getCurrentPosition(function (position) {
                        var uLat = position.coords.latitude;
                        var uLng = position.coords.longitude;

                        addCorner(uLat, uLng);
                        map.panTo([uLat, uLng]);

                        recordSpinner.classList.add('hidden');
                        recordIcon.classList.remove('hidden');
                        var nextNum = polygonPoints.length + 1;
                        recordText.innerText = `+ Rekam Sudut ${nextNum} (GPS)`;
                    }, function (error) {
                        recordSpinner.classList.add('hidden');
                        recordIcon.classList.remove('hidden');
                        recordText.innerText = "+ Rekam Sudut GPS";
                        alert("Gagal membaca GPS: " + error.message);
                    }, {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    });
                } else {
                    alert("Browser tidak mendukung geolokasi GPS.");
                }
            });

            // Map Click Handler: Tambah titik jika mode polygon, atau set posisi jika single mode
            map.on('click', function (e) {
                if (currentMode === 'polygon') {
                    addCorner(e.latlng.lat, e.latlng.lng);
                } else {
                    if (!singleMarker) {
                        singleMarker = L.marker(e.latlng, { draggable: true }).addTo(map);
                        singleMarker.on('dragend', function(ev) {
                            var p = singleMarker.getLatLng();
                            document.getElementById('inputLat').value = p.lat.toFixed(6);
                            document.getElementById('inputLng').value = p.lng.toFixed(6);
                        });
                    } else {
                        singleMarker.setLatLng(e.latlng);
                    }
                    document.getElementById('inputLat').value = e.latlng.lat.toFixed(6);
                    document.getElementById('inputLng').value = e.latlng.lng.toFixed(6);
                }
            });

            // Terapkan SRP ke Input Form
            document.getElementById('btnApplySrp').addEventListener('click', function() {
                var area = calculatePolygonArea(polygonPoints);
                if (area <= 0) return;

                var jenis = document.getElementById('selectJenisKendaraan').value;
                var kapInput = document.getElementById('inputKapasitas');
                var calculatedKap = 0;

                if (jenis === 'motor') {
                    calculatedKap = Math.floor(area / 1.5);
                } else if (jenis === 'mobil') {
                    calculatedKap = Math.floor(area / 12.5);
                } else {
                    // Campuran (60% motor, 40% mobil)
                    var mMotor = Math.floor((area * 0.6) / 1.5);
                    var mMobil = Math.floor((area * 0.4) / 12.5);
                    calculatedKap = mMotor + mMobil;
                }

                if (calculatedKap < 1) calculatedKap = 1;
                kapInput.value = calculatedKap;

                // Visual flash highlight
                kapInput.classList.add('ring-4', 'ring-blue-400');
                setTimeout(() => kapInput.classList.remove('ring-4', 'ring-blue-400'), 1500);

                alert(`Kapasitas berhasil diterapkan: ${calculatedKap} kendaraan (${jenis.toUpperCase()}) dari luas area ${area.toFixed(1)} m²`);
            });

            // Mode Switching (Polygon vs Single)
            var tabModePolygon = document.getElementById('tabModePolygon');
            var tabModeSingle = document.getElementById('tabModeSingle');
            var calcCardPolygon = document.getElementById('calcCardPolygon');
            var btnGetLocation = document.getElementById('btnGetLocation');
            var btnUndoCorner = document.getElementById('btnUndoCorner');
            var btnResetCorners = document.getElementById('btnResetCorners');
            var mapHintText = document.getElementById('mapHintText');

            tabModePolygon.addEventListener('click', function() {
                currentMode = 'polygon';
                document.getElementById('inputMetode').value = 'polygon_gps';

                tabModePolygon.className = "px-3 py-1.5 rounded-lg bg-blue-700 text-white shadow-sm transition flex items-center gap-1.5";
                tabModeSingle.className = "px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition flex items-center gap-1.5";

                btnRecordCorner.classList.remove('hidden');
                btnUndoCorner.classList.remove('hidden');
                btnResetCorners.classList.remove('hidden');
                btnGetLocation.classList.add('hidden');
                calcCardPolygon.classList.remove('hidden');

                if (singleMarker) {
                    map.removeLayer(singleMarker);
                    singleMarker = null;
                }
                mapHintText.innerText = "Ketuk peta / rekam GPS untuk membuat sudut kotak parkir";
                refreshPolygonDisplay();
            });

            tabModeSingle.addEventListener('click', function() {
                currentMode = 'single';
                document.getElementById('inputMetode').value = 'single_gps';

                tabModeSingle.className = "px-3 py-1.5 rounded-lg bg-blue-700 text-white shadow-sm transition flex items-center gap-1.5";
                tabModePolygon.className = "px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition flex items-center gap-1.5";

                btnRecordCorner.classList.add('hidden');
                btnUndoCorner.classList.add('hidden');
                btnResetCorners.classList.add('hidden');
                btnGetLocation.classList.remove('hidden');
                calcCardPolygon.classList.add('hidden');

                // Clear polygon
                polygonPoints = [];
                cornerMarkers.forEach(m => map.removeLayer(m));
                cornerMarkers = [];
                if (polygonLayer) {
                    map.removeLayer(polygonLayer);
                    polygonLayer = null;
                }

                var curLat = parseFloat(document.getElementById('inputLat').value) || defaultLat;
                var curLng = parseFloat(document.getElementById('inputLng').value) || defaultLng;

                singleMarker = L.marker([curLat, curLng], { draggable: true }).addTo(map);
                singleMarker.on('dragend', function(ev) {
                    var p = singleMarker.getLatLng();
                    document.getElementById('inputLat').value = p.lat.toFixed(6);
                    document.getElementById('inputLng').value = p.lng.toFixed(6);
                });

                mapHintText.innerText = "Klik 'Kunci GPS' atau geser pin untuk menentukan titik parkir";
            });

            // Single Mode GPS Lock
            btnGetLocation.addEventListener('click', function () {
                if ("geolocation" in navigator) {
                    var gpsSpinner = document.getElementById('gpsSpinner');
                    var gpsIcon = document.getElementById('gpsIcon');
                    var gpsText = document.getElementById('gpsText');

                    gpsSpinner.classList.remove('hidden');
                    gpsIcon.classList.add('hidden');
                    gpsText.innerText = "Mengunci GPS...";

                    navigator.geolocation.getCurrentPosition(function (position) {
                        var userLat = position.coords.latitude;
                        var userLng = position.coords.longitude;

                        if (!singleMarker) {
                            singleMarker = L.marker([userLat, userLng], { draggable: true }).addTo(map);
                        } else {
                            singleMarker.setLatLng([userLat, userLng]);
                        }

                        map.flyTo([userLat, userLng], 17);
                        document.getElementById('inputLat').value = userLat.toFixed(6);
                        document.getElementById('inputLng').value = userLng.toFixed(6);

                        gpsSpinner.classList.add('hidden');
                        gpsIcon.classList.remove('hidden');
                        gpsText.innerText = "GPS Terkunci";
                        setTimeout(() => { gpsText.innerText = "Kunci GPS Lokasi Saya"; }, 3000);
                    }, function (error) {
                        gpsSpinner.classList.add('hidden');
                        gpsIcon.classList.remove('hidden');
                        gpsText.innerText = "Gagal Kunci GPS";
                        alert("Gagal membaca GPS: " + error.message);
                    }, {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    });
                }
            });

            // Inisialisasi awal
            refreshPolygonDisplay();

            // Render Garis Panduan Estimasi Laporan jika ada data draf (Alur 2)
            var draftPolygonCoords = @json(isset($lokasiDraft) && !empty($lokasiDraft->draf_polygon_koordinat) ? $lokasiDraft->draf_polygon_koordinat : []);
            var draftGuideLayer = null;

            if (draftPolygonCoords && Array.isArray(draftPolygonCoords) && draftPolygonCoords.length >= 3) {
                draftGuideLayer = L.polygon(draftPolygonCoords, {
                    color: '#4F46E5', // Indigo
                    weight: 2.5,
                    dashArray: '8, 8',
                    fillColor: '#818CF8',
                    fillOpacity: 0.18
                }).addTo(map);

                draftGuideLayer.bindPopup('<div class="p-1"><strong>📐 Garis Estimasi Pre-Mapping</strong><br><span class="text-xs text-gray-500">Estimasi draf koridor dari aduan/rekap awal. Silakan verifikasi fisik & sesuaikan batasnya.</span></div>');
                map.fitBounds(draftGuideLayer.getBounds(), { padding: [40, 40] });

                var btnUseDraft = document.getElementById('btnUseDraftPolygon');
                if (btnUseDraft) {
                    btnUseDraft.addEventListener('click', function() {
                        if (currentMode !== 'polygon') {
                            tabModePolygon.click();
                        }
                        // Reset sudut yang ada
                        polygonPoints = [];
                        cornerMarkers.forEach(m => map.removeLayer(m));
                        cornerMarkers = [];

                        // Adopsi titik-titik dari estimasi pre-mapping
                        draftPolygonCoords.forEach(function(pt) {
                            addCorner(pt[0], pt[1]);
                        });

                        setTimeout(function() {
                            var btnApply = document.getElementById('btnApplySrp');
                            if (btnApply && !btnApply.disabled) {
                                btnApply.click();
                            }
                        }, 250);

                        alert('Garis estimasi berhasil diadopsi sebagai batas awal! Anda dapat menggeser pin nomor di setiap sudut jika kondisi lapangan berbeda.');
                    });
                }
            }

            // =================================================================
            // MODE SWITCHER: SURVEI LOKASI PARKIR vs FASILITAS UMUM (ZONA BUFFER)
            // =================================================================
            var btnSwitchParkir = document.getElementById('btnSwitchParkir');
            var btnSwitchFasum  = document.getElementById('btnSwitchFasum');
            var formParkir      = document.getElementById('formSurveiParkir');
            var formFasum       = document.getElementById('formSurveiFasum');
            var fasumMap        = null;
            var fasumMarker     = null;
            var fasumCircle     = null;

            function initFasumMap() {
                if (fasumMap) {
                    setTimeout(function() { fasumMap.invalidateSize(); }, 100);
                    return;
                }
                var fLat = parseFloat(document.getElementById('fasumInputLat').value) || -6.225000;
                var fLng = parseFloat(document.getElementById('fasumInputLng').value) || 106.885000;
                var fRad = parseInt(document.getElementById('fasumInputRadius').value) || 50;

                fasumMap = L.map('fasum-map').setView([fLat, fLng], 16);
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(fasumMap);

                fasumMarker = L.marker([fLat, fLng], { draggable: true }).addTo(fasumMap);
                fasumCircle = L.circle([fLat, fLng], {
                    radius: fRad,
                    color: '#0891B2',
                    weight: 2,
                    fillColor: '#06B6D4',
                    fillOpacity: 0.18,
                    dashArray: '5, 5'
                }).addTo(fasumMap);

                function updateFasumPos(lat, lng) {
                    fasumMarker.setLatLng([lat, lng]);
                    fasumCircle.setLatLng([lat, lng]);
                    document.getElementById('fasumInputLat').value = lat.toFixed(6);
                    document.getElementById('fasumInputLng').value = lng.toFixed(6);
                }

                fasumMarker.on('dragend', function() {
                    var p = fasumMarker.getLatLng();
                    updateFasumPos(p.lat, p.lng);
                });

                fasumMap.on('click', function(e) {
                    updateFasumPos(e.latlng.lat, e.latlng.lng);
                });

                document.getElementById('fasumInputRadius').addEventListener('input', function(e) {
                    var r = parseInt(e.target.value) || 50;
                    if (fasumCircle) fasumCircle.setRadius(r);
                });

                document.getElementById('btnFasumGps').addEventListener('click', function() {
                    if (!('geolocation' in navigator)) {
                        alert('Browser tidak mendukung geolokasi GPS.');
                        return;
                    }
                    var gpsText = document.getElementById('fasumGpsText');
                    gpsText.innerText = 'Membaca GPS...';
                    navigator.geolocation.getCurrentPosition(function(pos) {
                        updateFasumPos(pos.coords.latitude, pos.coords.longitude);
                        fasumMap.flyTo([pos.coords.latitude, pos.coords.longitude], 17);
                        gpsText.innerText = 'GPS Terkunci';
                        setTimeout(() => { gpsText.innerText = 'Kunci GPS Lokasi Saya'; }, 2500);
                    }, function(err) {
                        gpsText.innerText = 'Kunci GPS Lokasi Saya';
                        alert('Gagal membaca GPS: ' + err.message);
                    }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 });
                });

                setTimeout(function() { fasumMap.invalidateSize(); }, 150);
            }

            if (btnSwitchParkir && btnSwitchFasum) {
                btnSwitchParkir.addEventListener('click', function() {
                    formParkir.classList.remove('hidden');
                    formFasum.classList.add('hidden');
                    btnSwitchParkir.className = 'flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl text-xs font-bold transition-all bg-[#0A1A44] text-white shadow-sm';
                    btnSwitchFasum.className  = 'flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-slate-900';
                    setTimeout(function() { map.invalidateSize(); }, 100);
                });

                btnSwitchFasum.addEventListener('click', function() {
                    formParkir.classList.add('hidden');
                    formFasum.classList.remove('hidden');
                    btnSwitchFasum.className  = 'flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl text-xs font-bold transition-all bg-cyan-700 text-white shadow-sm';
                    btnSwitchParkir.className = 'flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-slate-900';
                    initFasumMap();
                });

                if (!formFasum.classList.contains('hidden')) {
                    initFasumMap();
                }
            }
        });
    </script>
    @endpush
</x-app-layout>
