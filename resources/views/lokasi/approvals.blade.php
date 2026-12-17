<x-app-layout>
    <div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto min-h-screen">
        
        <!-- Header Section -->
        <div class="mb-8 bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 uppercase tracking-wider">
                        SOP Supervisi Admin
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                        Verifikasi Data Lapangan
                    </span>
                </div>
                <h2 class="text-2xl font-black text-[#0A1A44] tracking-tight">
                    Persetujuan Pengajuan Lokasi Parkir
                </h2>
                <p class="text-sm text-gray-500 mt-1 font-medium">
                    Admin bertindak sebagai supervisor untuk meninjau dan meng-ACC hasil survei pemetaan staf lapangan
                </p>
            </div>
            
            <div class="flex gap-3 relative z-10">
                <a href="{{ route('lokasi.index') }}" class="inline-flex items-center px-4 py-2.5 bg-white border border-gray-200 rounded-xl font-semibold text-xs text-gray-700 uppercase tracking-wider shadow-sm hover:bg-gray-50 transition duration-150 gap-2">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Semua Lokasi Aktif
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

        <!-- Daftar Pengajuan Menunggu Persetujuan -->
        <div class="space-y-6">
            @forelse($pendingLokasis as $lokasi)
            <div class="bg-white/90 backdrop-blur-xl rounded-2xl shadow-sm border border-gray-100 p-6 overflow-hidden transition-all duration-200 hover:shadow-md">
                <div class="flex flex-col lg:flex-row gap-6">
                    <!-- Foto Lokasi -->
                    <div class="w-full lg:w-72 h-48 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0 relative border border-gray-200">
                        @if($lokasi->foto_lokasi)
                            <img src="{{ asset('storage/' . $lokasi->foto_lokasi) }}" alt="Foto Lokasi" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 p-4 text-center">
                                <svg class="w-10 h-10 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-xs">Tidak ada lampiran foto</span>
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-white shadow">
                            Menunggu ACC
                        </span>
                    </div>

                    <!-- Detail Data Survei -->
                    <div class="flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex flex-wrap justify-between items-start gap-2 mb-2">
                                <div>
                                    <div class="flex items-center gap-1.5 mb-1">
                                        @if(($lokasi->kategori_tempat_parkir ?? 'tepi_jalan') === 'tepi_jalan')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                <svg class="w-3 h-3 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                                <span>On-Street (Bahu Jalan)</span>
                                            </span>
                                        @elseif($lokasi->kategori_tempat_parkir === 'pelataran_usaha')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                                <svg class="w-3 h-3 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                                <span>Pelataran Usaha / Minimarket</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-800 border border-blue-200">
                                                <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                                <span>Off-Street (Gedung/Kantong)</span>
                                            </span>
                                        @endif
                                    </div>
                                    <h3 class="text-xl font-bold text-[#0A1A44]">{{ $lokasi->nama_lokasi }}</h3>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ $lokasi->alamat }}, Kec. {{ $lokasi->kecamatan }}, Kel. {{ $lokasi->kelurahan }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="text-[11px] text-gray-400 block">Surveyor Lapangan:</span>
                                    <span class="text-xs font-bold text-blue-700 font-mono">{{ $lokasi->staf?->name ?? 'Staf Dishub' }}</span>
                                </div>
                            </div>

                            <!-- Grid Parameter Lapangan & Spasial -->
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 my-4">
                                <div class="bg-gray-50 p-2.5 rounded-xl border border-gray-100 text-xs">
                                    <span class="text-gray-400 block text-[10px] uppercase font-bold">Kelas Jalan</span>
                                    <span class="font-extrabold text-[#0A1A44] uppercase">{{ $lokasi->kelas_jalan }}</span>
                                </div>

                                <div class="bg-gray-50 p-2.5 rounded-xl border border-gray-100 text-xs">
                                    <span class="text-gray-400 block text-[10px] uppercase font-bold">Kondisi Lalu Lintas</span>
                                    <span class="font-bold {{ $lokasi->kondisi_lalu_lintas == 'macet_total' ? 'text-red-600' : ($lokasi->kondisi_lalu_lintas == 'padat_merayap' ? 'text-amber-600' : 'text-emerald-600') }} capitalize">
                                        {{ str_replace('_', ' ', $lokasi->kondisi_lalu_lintas) }}
                                    </span>
                                </div>

                                <div class="bg-gray-50 p-2.5 rounded-xl border border-gray-100 text-xs">
                                    <span class="text-gray-400 block text-[10px] uppercase font-bold">Lebar Jalan</span>
                                    <span class="font-bold text-[#0A1A44]">{{ $lokasi->lebar_jalan_meter ? $lokasi->lebar_jalan_meter . ' Meter' : 'Belum diukur' }}</span>
                                </div>

                                <div class="bg-gray-50 p-2.5 rounded-xl border border-gray-100 text-xs">
                                    <span class="text-gray-400 block text-[10px] uppercase font-bold">Kapasitas Tampung</span>
                                    <span class="font-bold text-[#0A1A44]">{{ $lokasi->kapasitas }} Kendaraan ({{ ucfirst($lokasi->jenis_kendaraan) }})</span>
                                </div>

                                @if($lokasi->luas_area_meter)
                                <div class="bg-blue-50 p-2.5 rounded-xl border border-blue-100 text-xs col-span-2 sm:col-span-4 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-lg bg-blue-600 text-white flex items-center justify-center flex-shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                        </span>
                                        <span class="text-blue-900 font-semibold text-xs">Hasil Ukur Multi-Sudut Lapangan: <strong>{{ number_format($lokasi->luas_area_meter, 1) }} m²</strong> (Estimasi SRP Terverifikasi)</span>
                                    </div>
                                    <span class="text-[10px] font-mono text-blue-700 bg-white px-2 py-0.5 rounded border border-blue-200 uppercase font-bold">{{ $lokasi->metode_survei ?? 'POLYGON_GPS' }}</span>
                                </div>
                                @endif
                            </div>

                            <!-- Indikasi Spasial Awal -->
                            <div class="flex items-center gap-4 text-xs text-gray-500 font-mono">
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    Koordinat: {{ $lokasi->latitude }}, {{ $lokasi->longitude }}
                                </span>
                                @if($lokasi->fasilitasTerdekat)
                                    <span>• Jarak Fasum Terdekat: <strong>{{ $lokasi->fasilitasTerdekat->nama_fasilitas }} ({{ number_format($lokasi->jarak_fasum_meter, 0) }}m)</strong></span>
                                @endif
                            </div>
                        </div>

                        <!-- Action Buttons: Setujui vs Tolak -->
                        <div class="flex flex-wrap items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-100">
                            <!-- Form Tolak -->
                            <form action="{{ route('lokasi.reject', $lokasi->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menolak pengajuan lokasi ini?');">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-white border border-red-200 text-red-600 hover:bg-red-50 rounded-xl text-xs font-bold uppercase tracking-wider transition flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Tolak Pengajuan
                                </button>
                            </form>

                            <!-- Form ACC / Setujui -->
                            <form action="{{ route('lokasi.approve', $lokasi->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold uppercase tracking-wider shadow-sm transition flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Setujui & Aktifkan di GIS
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-2xl p-12 text-center border border-gray-100 shadow-sm">
                <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-blue-100">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-[#0A1A44]">Semua Pengajuan Telah Disupervisi</h3>
                <p class="text-sm text-gray-500 mt-1 max-w-md mx-auto">
                    Tidak ada usulan titik lokasi parkir baru yang sedang menunggu persetujuan saat ini.
                </p>
            </div>
            @endforelse

            <div class="mt-4">
                {{ $pendingLokasis->links() }}
            </div>
        </div>

    </div>
</x-app-layout>
