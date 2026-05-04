<x-app-layout>
    <div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto min-h-screen">
        
        <!-- Header Section -->
        <div class="mb-8 bg-white/80 backdrop-blur-xl rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col sm:flex-row justify-between items-center gap-4 relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-blue-500/10 rounded-full blur-3xl"></div>
            <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-indigo-500/10 rounded-full blur-3xl"></div>
            
            <div class="relative z-10">
                <h2 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-[#0A1A44] to-[#2563EB] tracking-tight">
                    Command Center Peta
                </h2>
                <p class="text-sm text-gray-500 mt-1 font-medium">Pemantauan titik parkir terintegrasi Dishub Jakarta Timur</p>
            </div>
            
            <div class="flex gap-3 relative z-10">
                <a href="{{ route('lokasi.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 rounded-xl font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                    </svg>
                    Kelola Lokasi
                </a>
            </div>
        </div>

        <!-- Statistics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Lokasi -->
            <div class="bg-white/80 backdrop-blur-xl overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100 hover:shadow-md transition-all duration-300 group">
                <div class="p-6 relative overflow-hidden">
                    <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-blue-50 rounded-full blur-2xl group-hover:bg-blue-100 transition-colors"></div>
                    <div class="flex items-center gap-4 relative z-10">
                        <div class="p-3 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl border border-blue-200/50 shadow-inner">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.242-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total Titik</p>
                            <p class="text-2xl font-extrabold text-[#0A1A44]">{{ number_format($stats['total_lokasi'], 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Kapasitas -->
            <div class="bg-white/80 backdrop-blur-xl overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100 hover:shadow-md transition-all duration-300 group">
                <div class="p-6 relative overflow-hidden">
                    <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-indigo-50 rounded-full blur-2xl group-hover:bg-indigo-100 transition-colors"></div>
                    <div class="flex items-center gap-4 relative z-10">
                        <div class="p-3 bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-xl border border-indigo-200/50 shadow-inner">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total Kapasitas</p>
                            <p class="text-2xl font-extrabold text-[#0A1A44]">{{ number_format($stats['total_kapasitas'], 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lokasi Motor -->
            <div class="bg-white/80 backdrop-blur-xl overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100 hover:shadow-md transition-all duration-300 group">
                <div class="p-6 relative overflow-hidden">
                    <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-emerald-50 rounded-full blur-2xl group-hover:bg-emerald-100 transition-colors"></div>
                    <div class="flex items-center gap-4 relative z-10">
                        <div class="p-3 bg-gradient-to-br from-emerald-50 to-emerald-100 rounded-xl border border-emerald-200/50 shadow-inner">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Parkir Motor</p>
                            <p class="text-2xl font-extrabold text-[#0A1A44]">{{ number_format($stats['lokasi_motor'], 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lokasi Mobil/Campuran -->
            <div class="bg-white/80 backdrop-blur-xl overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100 hover:shadow-md transition-all duration-300 group">
                <div class="p-6 relative overflow-hidden">
                    <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-orange-50 rounded-full blur-2xl group-hover:bg-orange-100 transition-colors"></div>
                    <div class="flex items-center gap-4 relative z-10">
                        <div class="p-3 bg-gradient-to-br from-orange-50 to-orange-100 rounded-xl border border-orange-200/50 shadow-inner">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Mobil/Campuran</p>
                            <p class="text-2xl font-extrabold text-[#0A1A44]">{{ number_format($stats['lokasi_mobil'] + $stats['campuran'], 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex flex-col lg:flex-row gap-6 h-[70vh] min-h-[600px]">
            <!-- Sidebar Lokasi -->
            <div class="w-full lg:w-1/3 flex flex-col bg-white/80 backdrop-blur-xl rounded-2xl shadow-sm border border-gray-100 overflow-hidden h-full">
                <div class="p-5 border-b border-gray-100 bg-white/50">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                        </svg>
                        Daftar Lokasi Aktif
                    </h3>
                    <div class="mt-3 relative">
                        <input type="text" id="searchInput" placeholder="Cari lokasi parkir..." class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block pl-10 p-2.5 transition-colors">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="flex-1 overflow-y-auto p-3 space-y-2" id="locationList">
                    @forelse($lokasis as $lokasi)
                        @if($lokasi->latitude && $lokasi->longitude)
                        <div class="location-item cursor-pointer p-4 rounded-xl border border-gray-100 bg-white hover:bg-blue-50 hover:border-blue-200 hover:shadow-sm transition-all duration-200" 
                             data-lat="{{ $lokasi->latitude }}" 
                             data-lng="{{ $lokasi->longitude }}"
                             data-id="{{ $lokasi->id }}"
                             data-name="{{ strtolower($lokasi->nama_lokasi . ' ' . $lokasi->alamat) }}">
                            <div class="flex justify-between items-start mb-1">
                                <h4 class="font-bold text-sm text-gray-800 leading-tight">{{ $lokasi->nama_lokasi }}</h4>
                                @if($lokasi->jenis_kendaraan == 'motor')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-emerald-100 text-emerald-800 border border-emerald-200">Motor</span>
                                @elseif($lokasi->jenis_kendaraan == 'mobil')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-blue-100 text-blue-800 border border-blue-200">Mobil</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-orange-100 text-orange-800 border border-orange-200">Campuran</span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500 line-clamp-2 mb-2">{{ $lokasi->alamat }}</p>
                            <div class="flex items-center gap-4 text-xs text-gray-600">
                                <div class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    {{ $lokasi->jukirs->count() ?? 0 }} Jukir
                                </div>
                                <div class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path></svg>
                                    Kap. {{ $lokasi->kapasitas ?? '-' }}
                                </div>
                            </div>
                        </div>
                        @endif
                    @empty
                        <div class="text-center py-8 text-gray-500 text-sm">
                            Belum ada lokasi parkir aktif dengan koordinat.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Map Container -->
            <div class="w-full lg:w-2/3 h-full bg-white/80 backdrop-blur-xl rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col relative group">
                <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                <div id="main-map" class="w-full flex-1 z-0" style="z-index: 1;"></div>
                
                <!-- Map Overlay Helper -->
                <div class="absolute bottom-4 left-4 z-[400] bg-white/90 backdrop-blur-sm px-3 py-2 rounded-xl shadow-md border border-gray-100 text-xs text-gray-600 flex items-center gap-2 pointer-events-none opacity-80 group-hover:opacity-100 transition-opacity">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Klik item di sidebar untuk menggeser peta
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        /* Custom Scrollbar for sidebar */
        #locationList::-webkit-scrollbar {
            width: 6px;
        }
        #locationList::-webkit-scrollbar-track {
            background: #f1f5f9; 
            border-radius: 4px;
        }
        #locationList::-webkit-scrollbar-thumb {
            background: #cbd5e1; 
            border-radius: 4px;
        }
        #locationList::-webkit-scrollbar-thumb:hover {
            background: #94a3b8; 
        }

        /* Leaflet Map Customizations */
        .leaflet-container {
            font-family: inherit;
        }
        
        /* Custom Marker */
        .custom-div-icon {
            background: transparent;
            border: none;
        }
        .marker-pin {
            width: 30px;
            height: 30px;
            border-radius: 50% 50% 50% 0;
            background: #2563eb;
            position: absolute;
            transform: rotate(-45deg);
            left: 50%;
            top: 50%;
            margin: -15px 0 0 -15px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 2px solid white;
        }
        .marker-pin::after {
            content: '';
            width: 14px;
            height: 14px;
            margin: 6px 0 0 6px;
            background: #fff;
            position: absolute;
            border-radius: 50%;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.2);
        }
        
        /* Pulse Animation for Active Marker */
        .marker-active .marker-pin {
            background: #ef4444; /* Red for active */
            animation: pulse-ring 2s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
        }

        @keyframes pulse-ring {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        /* Premium Popup */
        .leaflet-popup-content-wrapper {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-radius: 1rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(229, 231, 235, 0.5);
            padding: 0;
            overflow: hidden;
        }
        .leaflet-popup-content {
            margin: 0;
            line-height: 1.5;
        }
        .leaflet-popup-tip {
            background: rgba(255, 255, 255, 0.95);
        }
        .leaflet-container a.leaflet-popup-close-button {
            color: #9ca3af;
            padding: 8px 8px 0 0;
            width: 24px;
            height: 24px;
            font-size: 20px;
        }
        .leaflet-container a.leaflet-popup-close-button:hover {
            color: #4b5563;
            background: transparent;
        }
    </style>
    @endpush

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Inisialisasi Peta
            var map = L.map('main-map', {
                zoomControl: false // Kita akan tambahkan di posisi lain
            }).setView([-6.208753, 106.845599], 12);

            // Tambahkan Zoom Control di kanan bawah
            L.control.zoom({
                position: 'bottomright'
            }).addTo(map);

            // Layer Peta (menggunakan CartoDB Positron untuk tampilan yang lebih bersih/modern)
            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a> &copy; <a href="https://carto.com/attributions">CARTO</a>'
            }).addTo(map);

            var lokasis = @json($lokasis);
            var bounds = [];
            var markers = {}; // Menyimpan referensi marker berdasarkan ID lokasi

            // Custom Icon
            var defaultIcon = L.divIcon({
                className: 'custom-div-icon',
                html: "<div class='marker-pin'></div>",
                iconSize: [30, 42],
                iconAnchor: [15, 42],
                popupAnchor: [0, -35]
            });
            
            var activeIcon = L.divIcon({
                className: 'custom-div-icon marker-active',
                html: "<div class='marker-pin'></div>",
                iconSize: [30, 42],
                iconAnchor: [15, 42],
                popupAnchor: [0, -35]
            });

            lokasis.forEach(function(lokasi) {
                if (lokasi.latitude && lokasi.longitude) {
                    var lat = parseFloat(lokasi.latitude);
                    var lng = parseFloat(lokasi.longitude);
                    
                    // Render Jukirs (jika ada)
                    var jukirList = '';
                    if(lokasi.jukirs && lokasi.jukirs.length > 0) {
                        var names = lokasi.jukirs.map(j => `<span class="inline-block bg-gray-100 text-gray-700 text-[10px] px-2 py-1 rounded-md mb-1 mr-1 border border-gray-200">${j.nama}</span>`).join('');
                        jukirList = `<div class="mt-3 pt-3 border-t border-gray-100">
                                        <div class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Juru Parkir Aktif</div>
                                        <div class="flex flex-wrap">${names}</div>
                                     </div>`;
                    } else {
                        jukirList = `<div class="mt-3 pt-3 border-t border-gray-100 text-xs text-gray-400 italic">Belum ada jukir ditugaskan</div>`;
                    }

                    // Tentukan warna badge tipe
                    var typeBadge = '';
                    if(lokasi.jenis_kendaraan == 'motor') typeBadge = '<span class="bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide">Motor</span>';
                    else if(lokasi.jenis_kendaraan == 'mobil') typeBadge = '<span class="bg-blue-100 text-blue-800 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide">Mobil</span>';
                    else typeBadge = '<span class="bg-orange-100 text-orange-800 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide">Campuran</span>';

                    var popupContent = `
                        <div class="p-5 min-w-[240px] max-w-[280px]">
                            <div class="flex justify-between items-start mb-2 pr-4">
                                <h3 class="font-extrabold text-base text-[#0A1A44] leading-tight">${lokasi.nama_lokasi}</h3>
                            </div>
                            <p class="text-xs text-gray-500 mb-3 leading-relaxed flex items-start gap-1.5">
                                <svg class="w-3.5 h-3.5 mt-0.5 flex-shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.242-4.243a8 8 0 1111.314 0z"></path></svg>
                                ${lokasi.alamat}
                            </p>
                            
                            <div class="flex flex-wrap gap-2 mb-1">
                                ${typeBadge}
                                <span class="bg-gray-100 text-gray-700 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide">Kap: ${lokasi.kapasitas || '-'}</span>
                            </div>
                            
                            ${jukirList}

                            <div class="mt-3 bg-gray-50 rounded-lg p-2 text-[9px] text-gray-400 font-mono text-center border border-gray-100">
                                ${lat.toFixed(6)}, ${lng.toFixed(6)}
                            </div>
                        </div>
                    `;

                    var marker = L.marker([lat, lng], {icon: defaultIcon}).addTo(map);
                    marker.bindPopup(popupContent);
                    
                    // Simpan marker di object berdasarkan ID lokasi
                    markers[lokasi.id] = marker;
                    
                    // Event saat popup dibuka (ubah icon jadi aktif)
                    marker.on('popupopen', function() {
                        this.setIcon(activeIcon);
                        // Highlight item di sidebar
                        document.querySelectorAll('.location-item').forEach(el => {
                            el.classList.remove('ring-2', 'ring-blue-500', 'bg-blue-50');
                            if(el.dataset.id == lokasi.id) {
                                el.classList.add('ring-2', 'ring-blue-500', 'bg-blue-50');
                                el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                            }
                        });
                    });

                    // Event saat popup ditutup (ubah icon ke default)
                    marker.on('popupclose', function() {
                        this.setIcon(defaultIcon);
                        document.querySelectorAll('.location-item').forEach(el => {
                            el.classList.remove('ring-2', 'ring-blue-500', 'bg-blue-50');
                        });
                    });
                    
                    bounds.push([lat, lng]);
                }
            });

            // Adjust map view
            if (bounds.length > 0) {
                map.fitBounds(bounds, {padding: [50, 50], maxZoom: 16});
            }

            // Interaksi Sidebar Click -> Map FlyTo
            document.querySelectorAll('.location-item').forEach(item => {
                item.addEventListener('click', function() {
                    var lat = parseFloat(this.dataset.lat);
                    var lng = parseFloat(this.dataset.lng);
                    var id = this.dataset.id;
                    
                    // Fly to location
                    map.flyTo([lat, lng], 17, {
                        animate: true,
                        duration: 1.5
                    });
                    
                    // Buka popup jika marker ada
                    if(markers[id]) {
                        setTimeout(() => {
                            markers[id].openPopup();
                        }, 1500); // Buka setelah animasi selesai
                    }
                });
            });

            // Fitur Pencarian di Sidebar
            const searchInput = document.getElementById('searchInput');
            if(searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const term = e.target.value.toLowerCase();
                    document.querySelectorAll('.location-item').forEach(item => {
                        const name = item.dataset.name;
                        if(name.includes(term)) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
