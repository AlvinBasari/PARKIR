<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('lokasi.index') }}" 
                   class="p-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:text-blue-600 hover:bg-slate-50 transition shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        @if(($lokasiParkir->kategori_tempat_parkir ?? 'tepi_jalan') === 'tepi_jalan')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                <svg class="w-3 h-3 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                <span>On-Street (Bahu Jalan)</span>
                            </span>
                        @elseif($lokasiParkir->kategori_tempat_parkir === 'pelataran_usaha')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                <svg class="w-3 h-3 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                <span>Minimarket / Ruko</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-800 border border-blue-200">
                                <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                <span>Off-Street (Gedung/Kantong)</span>
                            </span>
                        @endif

                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $lokasiParkir->status_verifikasi === 'disetujui' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($lokasiParkir->status_verifikasi === 'menunggu_persetujuan' ? 'bg-amber-50 text-amber-800 border border-amber-200 animate-pulse' : 'bg-rose-50 text-rose-700 border border-rose-200') }}">
                            {{ $lokasiParkir->status_verifikasi === 'disetujui' ? '✓ Resmi Berizin' : ($lokasiParkir->status_verifikasi === 'menunggu_persetujuan' ? '⏳ Menunggu ACC Staf' : '✗ Ditolak') }}
                        </span>
                        @if($lokasiParkir->is_active)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                Non-Aktif
                            </span>
                        @endif
                    </div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        {{ $lokasiParkir->nama_lokasi }}
                    </h1>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                @if($lokasiParkir->latitude && $lokasiParkir->longitude)
                <a href="{{ route('map.monitor', ['lat' => $lokasiParkir->latitude, 'lng' => $lokasiParkir->longitude]) }}" 
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-bold transition border border-blue-200">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                    <span>Buka di Peta GIS</span>
                </a>
                @endif

                <a href="{{ route('lokasi.edit', $lokasiParkir) }}" 
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:text-amber-600 hover:bg-slate-50 text-xs font-bold transition shadow-sm">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                    <span>Edit Informasi</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <x-flash-message />

            <!-- Grid 2 Kolom: Kiri Visual & Geospasial, Kanan Detail Administrasi & SPK -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                
                <!-- Kolom Kiri: Foto Lokasi & Mini Peta Leaflet (5 Kolom) -->
                <div class="lg:col-span-5 space-y-6">
                    
                    <!-- Foto Lokasi -->
                    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Foto Titik Lokasi Parkir</h3>
                        <div class="w-full h-64 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden relative group">
                            @if($lokasiParkir->foto_lokasi)
                                <img src="{{ asset('storage/' . $lokasiParkir->foto_lokasi) }}" 
                                     alt="{{ $lokasiParkir->nama_lokasi }}" 
                                     class="w-full h-full object-cover">
                                <a href="{{ asset('storage/' . $lokasiParkir->foto_lokasi) }}" target="_blank"
                                   class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/>
                                    </svg>
                                    <span>Buka Gambar Asli</span>
                                </a>
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 p-6 text-center">
                                    <svg class="w-12 h-12 mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <p class="text-xs font-semibold text-slate-500">Tidak ada lampiran foto</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Survei staf lapangan tidak menyertakan foto dokumentasi.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Mini Peta Spasial GIS -->
                    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Peta Spasial Geografis</h3>
                            @if($lokasiParkir->latitude && $lokasiParkir->longitude)
                            <a href="https://www.google.com/maps/search/?api=1&query={{ $lokasiParkir->latitude }},{{ $lokasiParkir->longitude }}" 
                               target="_blank"
                               class="text-[11px] font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1">
                                <span>Buka Google Maps</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                            @endif
                        </div>

                        <div id="miniMap" class="w-full h-64 rounded-xl border border-slate-200 overflow-hidden"></div>

                        <div class="mt-3 p-3 rounded-xl bg-slate-50 text-xs border border-slate-100 space-y-1.5">
                            <div class="flex justify-between">
                                <span class="text-slate-500">Koordinat GPS:</span>
                                <span class="font-mono font-bold text-slate-800">{{ $lokasiParkir->latitude ?: '-' }}, {{ $lokasiParkir->longitude ?: '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Fasilitas Publik Terdekat:</span>
                                <span class="font-bold text-slate-800">{{ $lokasiParkir->fasilitasTerdekat->nama_fasilitas ?? 'Tidak terdeteksi' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Jarak ke Fasum:</span>
                                <span class="font-bold {{ $lokasiParkir->is_violating_buffer ? 'text-rose-600' : 'text-emerald-700' }}">
                                    {{ round($lokasiParkir->jarak_fasum_meter) }} meter
                                    @if($lokasiParkir->is_violating_buffer)
                                        (Melanggar Radius Buffer 500m)
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Kolom Kanan: Parameter Operasional, SPK, dan Supervisi (7 Kolom) -->
                <div class="lg:col-span-7 space-y-6">
                    
                    <!-- Informasi Umum & Legalitas -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
                        <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3 mb-4">
                            Informasi Spesifikasi Titik Parkir
                        </h3>

                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-6 text-xs">
                            <div>
                                <dt class="text-slate-400 font-medium">Alamat Lengkap</dt>
                                <dd class="font-bold text-slate-800 mt-0.5 text-sm">{{ $lokasiParkir->alamat ?: '-' }}</dd>
                            </div>

                            <div>
                                <dt class="text-slate-400 font-medium">Wilayah Administrasi</dt>
                                <dd class="font-bold text-slate-800 mt-0.5 text-sm">
                                    Kec. {{ $lokasiParkir->kecamatan ?: '-' }}, Kel. {{ $lokasiParkir->kelurahan ?: '-' }}
                                </dd>
                            </div>

                            <div>
                                <dt class="text-slate-400 font-medium">Kapasitas Satuan Ruang Parkir (SRP)</dt>
                                <dd class="font-extrabold text-slate-900 mt-0.5 text-base">
                                    {{ $lokasiParkir->kapasitas ?: 0 }} <span class="text-xs font-semibold text-slate-400">SRP</span>
                                    @if($lokasiParkir->luas_area_meter)
                                        <span class="text-xs font-semibold text-indigo-700 bg-indigo-50 border border-indigo-100 px-2 py-0.5 rounded-md ml-1 font-mono">Luas: {{ number_format($lokasiParkir->luas_area_meter, 1) }} m²</span>
                                    @endif
                                </dd>
                            </div>

                            <div>
                                <dt class="text-slate-400 font-medium">Jenis Kendaraan Diizinkan</dt>
                                <dd class="font-bold text-slate-800 mt-0.5 capitalize">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-extrabold uppercase {{ strtolower($lokasiParkir->jenis_kendaraan) === 'mobil' ? 'bg-indigo-50 text-indigo-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $lokasiParkir->jenis_kendaraan ?: 'Motor' }}
                                    </span>
                                </dd>
                            </div>

                            <div>
                                <dt class="text-slate-400 font-medium">Kelas Jalan</dt>
                                <dd class="font-bold text-slate-800 mt-0.5 capitalize">
                                    Jalan {{ $lokasiParkir->kelas_jalan ?: 'Kolektor' }}
                                </dd>
                            </div>

                            <div>
                                <dt class="text-slate-400 font-medium">Kondisi Lalu Lintas Sekitar</dt>
                                <dd class="font-bold text-slate-800 mt-0.5 capitalize">
                                    {{ str_replace('_', ' ', $lokasiParkir->kondisi_lalu_lintas ?: 'Normal') }}
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Rekomendasi SPK AHP-TOPSIS -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                            <h3 class="text-sm font-bold text-slate-900">Hasil Evaluasi SPK TOPSIS (Prioritas Penertiban)</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700">Metode Multi-Kriteria</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 text-center">
                                <p class="text-[11px] font-bold text-slate-400 uppercase">Ranking SPK</p>
                                <p class="text-3xl font-extrabold text-slate-900 mt-1">
                                    {{ $lokasiParkir->ranking_topsis ? '#' . $lokasiParkir->ranking_topsis : '-' }}
                                </p>
                            </div>

                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 text-center">
                                <p class="text-[11px] font-bold text-slate-400 uppercase">Skor Preferensi</p>
                                <p class="text-3xl font-extrabold text-blue-600 mt-1">
                                    {{ $lokasiParkir->skor_topsis ? number_format($lokasiParkir->skor_topsis, 4) : '-' }}
                                </p>
                            </div>

                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 text-center">
                                <p class="text-[11px] font-bold text-slate-400 uppercase">Rekomendasi</p>
                                <div class="mt-2">
                                    @if($lokasiParkir->rekomendasi_topsis === 'penertiban_segera')
                                        <span class="px-2.5 py-1 rounded text-xs font-black uppercase bg-rose-100 text-rose-800">
                                            Penertiban Segera
                                        </span>
                                    @elseif($lokasiParkir->rekomendasi_topsis === 'pengawasan_berkala')
                                        <span class="px-2.5 py-1 rounded text-xs font-black uppercase bg-amber-100 text-amber-800">
                                            Pengawasan Berkala
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded text-xs font-black uppercase bg-blue-100 text-blue-800">
                                            Rekomendasi Mitra
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-500">Bobot kriteria dihitung menggunakan pairwise matrix AHP.</span>
                            <a href="{{ route('spk.index') }}" class="font-bold text-blue-600 hover:text-blue-800">Buka Matriks SPK Lengkap →</a>
                        </div>
                    </div>

                    <!-- Audit Trail Supervisi Lapangan -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
                        <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3 mb-4">
                            Audit Trail Supervisi & Staf Lapangan
                        </h3>

                        <dl class="space-y-3 text-xs">
                            <div class="flex justify-between py-1 border-b border-slate-50">
                                <span class="text-slate-500">Staf Lapangan yang Melakukan Survei:</span>
                                <span class="font-bold text-slate-800">{{ $lokasiParkir->staf->name ?? 'Admin Dishub (Input Manual)' }}</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-50">
                                <span class="text-slate-500">Tanggal Pengajuan Survei:</span>
                                <span class="font-semibold text-slate-800">{{ $lokasiParkir->created_at->translatedFormat('l, d F Y - H:i') }} WIB</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-50">
                                <span class="text-slate-500">Tanggal Verifikasi Supervisi:</span>
                                <span class="font-semibold text-slate-800">
                                    {{ $lokasiParkir->tanggal_verifikasi ? \Carbon\Carbon::parse($lokasiParkir->tanggal_verifikasi)->translatedFormat('l, d F Y - H:i') . ' WIB' : 'Belum diverifikasi' }}
                                </span>
                            </div>
                            @if($lokasiParkir->catatan_verifikasi)
                            <div class="py-1">
                                <span class="text-slate-500 block mb-1">Catatan Supervisi:</span>
                                <p class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-slate-700 italic">
                                    "{{ $lokasiParkir->catatan_verifikasi }}"
                                </p>
                            </div>
                            @endif
                        </dl>
                    </div>

                </div>

            </div>

            <!-- Personel Juru Parkir Bertugas di Titik Ini -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Juru Parkir Terdaftar di Lokasi Ini</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Personel jurukir yang bertugas dan memiliki kartu tanda pengenal QR</p>
                    </div>
                    <span class="text-xs font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-full">
                        {{ $lokasiParkir->jukirs->count() }} Orang
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse($lokasiParkir->jukirs as $jukir)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-slate-200 overflow-hidden flex-shrink-0 flex items-center justify-center font-bold text-slate-600">
                            @if($jukir->foto)
                                <img src="{{ asset('storage/' . $jukir->foto) }}" alt="{{ $jukir->nama_lengkap }}" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr($jukir->nama_lengkap, 0, 1)) }}
                            @endif
                        </div>
                        <div class="overflow-hidden flex-1">
                            <h4 class="font-bold text-slate-900 text-sm truncate">{{ $jukir->nama_lengkap }}</h4>
                            <p class="text-[11px] text-slate-500 font-mono mt-0.5">{{ $jukir->kode_jukir ?: 'KODE -' }}</p>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold mt-1 {{ $jukir->status === 'aktif' ? 'bg-emerald-100 text-emerald-800' : ($jukir->status === 'mitra_resmi' ? 'bg-blue-100 text-blue-800' : 'bg-slate-200 text-slate-700') }}">
                                {{ ucwords(str_replace('_', ' ', $jukir->status)) }}
                            </span>
                        </div>
                        <a href="{{ route('jukir.show', $jukir) }}" class="p-2 text-slate-400 hover:text-blue-600 transition" title="Lihat Profil Jukir">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                    @empty
                    <div class="sm:col-span-3 text-center py-8 text-xs text-slate-400 bg-slate-50/50 rounded-xl border border-dashed border-slate-200">
                        Belum ada juru parkir yang terdaftar di lokasi ini.
                    </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    @push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endpush

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const lat = {{ $lokasiParkir->latitude ?: -6.225 }};
            const lng = {{ $lokasiParkir->longitude ?: 106.900 }};
            const isBufferViolating = {{ $lokasiParkir->is_violating_buffer ? 'true' : 'false' }};

            const map = L.map('miniMap', {
                zoomControl: false,
                attributionControl: false
            }).setView([lat, lng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19
            }).addTo(map);

            L.control.zoom({ position: 'topright' }).addTo(map);

            // Custom Marker Pin
            const markerColor = isBufferViolating ? '#e11d48' : '#2563eb';
            const customIcon = L.divIcon({
                className: 'custom-pin',
                html: `<div style="background-color: ${markerColor}; width: 24px; height: 24px; border-radius: 50%; border: 3px solid white; box-shadow: 0 4px 6px rgba(0,0,0,0.3);"></div>`,
                iconSize: [24, 24],
                iconAnchor: [12, 12]
            });

            const marker = L.marker([lat, lng], { icon: customIcon }).addTo(map);
            marker.bindPopup(`<b>{{ addslashes($lokasiParkir->nama_lokasi) }}</b><br>{{ addslashes($lokasiParkir->alamat) }}`).openPopup();

            // Render Poligon Lahan jika ada data hasil ukur staf
            @if(!empty($lokasiParkir->polygon_koordinat))
                try {
                    const polyCoords = @json($lokasiParkir->polygon_koordinat);
                    if (Array.isArray(polyCoords) && polyCoords.length >= 3) {
                        L.polygon(polyCoords, {
                            color: markerColor,
                            weight: 2,
                            fillColor: markerColor,
                            fillOpacity: 0.25,
                            dashArray: '3, 3'
                        }).addTo(map);
                    }
                } catch(e) {}
            @endif

            // Lingkaran Radius Buffer Fasum Terdekat
            @if($lokasiParkir->fasilitasTerdekat && $lokasiParkir->fasilitasTerdekat->latitude)
                const fasumLat = {{ $lokasiParkir->fasilitasTerdekat->latitude }};
                const fasumLng = {{ $lokasiParkir->fasilitasTerdekat->longitude }};
                const bufferRadius = {{ $lokasiParkir->fasilitasTerdekat->radius_buffer_meter ?? 50 }};
                
                L.circle([fasumLat, fasumLng], {
                    radius: bufferRadius,
                    color: '#e11d48',
                    fillColor: '#f43f5e',
                    fillOpacity: 0.15,
                    weight: 1.5,
                    dashArray: '4, 4'
                }).addTo(map).bindPopup(`<b>Zona Buffer Steril (${bufferRadius}m):</b><br>{{ addslashes($lokasiParkir->fasilitasTerdekat->nama_fasilitas) }}`);

                const fasumIcon = L.divIcon({
                    className: 'fasum-pin',
                    html: `
                        <div style="background-color: #0B132B; color: white; width: 24px; height: 24px; border-radius: 6px; border: 2px solid white; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 5px rgba(0,0,0,0.3);">
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                    `,
                    iconSize: [24, 24],
                    iconAnchor: [12, 12]
                });
                L.marker([fasumLat, fasumLng], { icon: fasumIcon }).addTo(map);
            @endif
        });
    </script>
    @endpush
</x-app-layout>
