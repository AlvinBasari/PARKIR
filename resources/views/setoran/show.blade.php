<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('setoran.index') }}" 
                   class="w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-600 hover:text-slate-900 hover:bg-slate-50 flex items-center justify-center transition shadow-sm"
                   title="Kembali ke Daftar Setoran">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <div class="flex items-center gap-2 mb-0.5">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                            Tanda Bukti Pembayaran
                        </span>
                        <span class="text-xs text-slate-400 font-semibold">• No. Ref: TBP-{{ str_pad($setoran->id, 6, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Detail & Bukti Setoran Retribusi
                    </h1>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2.5 flex-shrink-0">
                <button onclick="window.print()" 
                        class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>Cetak Kwitansi (PDF)</span>
                </button>

                <a href="{{ route('setoran.edit', $setoran) }}" 
                   class="inline-flex items-center gap-2 bg-[#0B132B] hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                    <span>Edit Data</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <x-flash-message />

            <!-- Official Receipt Card (Print Friendly) -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/90 overflow-hidden printable-area">
                
                <!-- Kop Resmi Dishub DKI -->
                <div class="border-b-2 border-slate-800 p-6 sm:p-8 bg-slate-50/50">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="flex items-center gap-2 p-2 bg-white rounded-xl shadow-xs border border-slate-200/70">
                                <img src="{{ asset('images/logo-dki.svg') }}" alt="DKI Jakarta" class="h-10 w-auto object-contain">
                                <span class="h-6 w-px bg-slate-200"></span>
                                <img src="{{ asset('images/dishub-logo.png') }}" alt="Dishub" class="h-10 w-auto object-contain">
                            </div>
                            <div>
                                <h3 class="text-xs font-bold text-slate-500 uppercase tracking-widest">Pemerintah Provinsi DKI Jakarta</h3>
                                <h2 class="text-base sm:text-lg font-black text-slate-900 uppercase tracking-tight">Dinas Perhubungan • Unit Pengelola Perparkiran</h2>
                                <p class="text-[11px] text-slate-500 font-medium">Suku Dinas Perhubungan Kota Administrasi Jakarta Timur</p>
                            </div>
                        </div>

                        <div class="text-right hidden sm:block">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                ✓ Terverifikasi Resmi
                            </span>
                            <p class="text-[11px] text-slate-400 font-mono mt-1">ID: TBP-{{ str_pad($setoran->id, 6, '0', STR_PAD_LEFT) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Judul Dokumen & Highlight Nominal -->
                <div class="p-6 sm:p-8 space-y-6">
                    <div class="text-center py-2 border-b border-dashed border-slate-200">
                        <h2 class="text-lg font-extrabold text-slate-900 tracking-wider uppercase">
                            Tanda Bukti Penerimaan Setoran Retribusi (TBP)
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Dokumen sah tanda penerimaan setoran retribusi parkir on-street wilayah Jakarta Timur
                        </p>
                    </div>

                    <!-- Nominal Banner -->
                    <div class="bg-gradient-to-r from-blue-50/80 via-indigo-50/50 to-blue-50/80 border border-blue-100/90 rounded-2xl p-6 text-center">
                        <p class="text-xs font-bold uppercase tracking-wider text-blue-700 mb-1">Jumlah Setoran Diterima</p>
                        <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">
                            Rp {{ number_format($setoran->jumlah, 0, ',', '.') }}
                        </h1>
                        <div class="inline-flex items-center gap-2 mt-3 px-3.5 py-1 rounded-full text-xs font-bold bg-white text-slate-700 border border-slate-200 shadow-xs">
                            <span class="capitalize">Periode: <strong>{{ $setoran->periode }}</strong></span>
                            <span class="text-slate-300">•</span>
                            <span>Tanggal: <strong>{{ \Carbon\Carbon::parse($setoran->tanggal_setoran)->format('d F Y') }}</strong></span>
                        </div>
                    </div>

                    <!-- Grid Detail Transaksi -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                        
                        <!-- Kolom Kiri: Informasi Jukir & Petugas -->
                        <div class="space-y-4">
                            <div class="bg-slate-50/80 rounded-xl p-4 border border-slate-200/70 space-y-3">
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    Identitas Juru Parkir (Penyetor)
                                </h4>
                                
                                <div class="flex items-start gap-3.5 pt-1">
                                    @if(!empty($setoran->jukir->foto))
                                    <img src="{{ asset('storage/' . $setoran->jukir->foto) }}" alt="{{ $setoran->jukir->nama_lengkap }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200 shadow-xs flex-shrink-0">
                                    @else
                                    <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-base flex-shrink-0">
                                        {{ strtoupper(substr($setoran->jukir->nama_lengkap ?? 'J', 0, 2)) }}
                                    </div>
                                    @endif

                                    <div class="space-y-0.5">
                                        <h5 class="text-sm font-bold text-slate-900">{{ $setoran->jukir->nama_lengkap ?? 'Data Tidak Ditemukan' }}</h5>
                                        <div class="flex flex-wrap items-center gap-1.5 text-[11px] text-slate-500">
                                            @if(!empty($setoran->jukir->kode_jukir))
                                            <span class="px-2 py-0.5 rounded bg-slate-200/80 font-mono font-bold text-slate-800">{{ $setoran->jukir->kode_jukir }}</span>
                                            @endif
                                            <span>NIK: {{ $setoran->jukir->nik ?? '-' }}</span>
                                        </div>
                                        <p class="text-xs text-slate-600 pt-1">
                                            No. HP: <strong class="text-slate-800">{{ $setoran->jukir->no_hp ?? '-' }}</strong>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Petugas Penerima -->
                            <div class="bg-slate-50/80 rounded-xl p-4 border border-slate-200/70 space-y-2">
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                    Petugas Penerima / Surveyor
                                </h4>
                                <div class="text-xs space-y-1 pt-1">
                                    <p class="text-slate-800 font-bold text-sm">{{ $setoran->staf->name ?? 'Admin / Staf Dishub' }}</p>
                                    <p class="text-slate-500">NIP / ID: <span class="font-mono text-slate-700 font-semibold">{{ $setoran->staf->nip ?? '-' }}</span></p>
                                    <p class="text-slate-500">Email: <span class="text-slate-700">{{ $setoran->staf->email ?? '-' }}</span></p>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Lokasi Parkir & Catatan -->
                        <div class="space-y-4">
                            <div class="bg-slate-50/80 rounded-xl p-4 border border-slate-200/70 space-y-3">
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Lokasi Penugasan Parkir
                                </h4>

                                <div class="space-y-2 text-xs">
                                    <div>
                                        <p class="text-sm font-bold text-slate-900">{{ $setoran->lokasiParkir->nama_lokasi ?? 'Lokasi #' . $setoran->lokasi_id }}</p>
                                        <p class="text-slate-500 mt-0.5">{{ $setoran->lokasiParkir->alamat ?? '-' }}</p>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-200/70 text-[11px]">
                                        <div>
                                            <span class="text-slate-400 block">Kecamatan:</span>
                                            <strong class="text-slate-700">{{ $setoran->lokasiParkir->kecamatan ?? '-' }}</strong>
                                        </div>
                                        <div>
                                            <span class="text-slate-400 block">Kelurahan:</span>
                                            <strong class="text-slate-700">{{ $setoran->lokasiParkir->kelurahan ?? '-' }}</strong>
                                        </div>
                                        <div>
                                            <span class="text-slate-400 block">Kapasitas SRP:</span>
                                            <strong class="text-slate-700">{{ $setoran->lokasiParkir->kapasitas ?? '-' }} Kendaraan</strong>
                                        </div>
                                        <div>
                                            <span class="text-slate-400 block">Jenis Kendaraan:</span>
                                            <strong class="text-slate-700 capitalize">{{ $setoran->lokasiParkir->jenis_kendaraan ?? '-' }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Catatan Operasional -->
                            <div class="bg-slate-50/80 rounded-xl p-4 border border-slate-200/70 space-y-1.5">
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">
                                    Catatan / Keterangan Transaksi
                                </h4>
                                <p class="text-xs text-slate-700 leading-relaxed italic bg-white p-3 rounded-lg border border-slate-100">
                                    "{{ $setoran->catatan ?: 'Tidak ada catatan tambahan untuk transaksi setoran ini.' }}"
                                </p>
                            </div>
                        </div>

                    </div>

                    <!-- Tanda Tangan & Legalisasi Digital -->
                    <div class="pt-6 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-6 text-xs text-slate-500">
                        <div class="space-y-1 text-center sm:text-left">
                            <p class="font-bold text-slate-700">Audit Jejak Sistem:</p>
                            <p class="text-[11px] text-slate-400">Dicatat pada sistem: {{ $setoran->created_at->format('d/m/Y H:i:s') }} WIB</p>
                            <p class="text-[11px] text-slate-400">Terakhir diperbarui: {{ $setoran->updated_at->format('d/m/Y H:i:s') }} WIB</p>
                        </div>

                        <div class="text-center sm:text-right space-y-1">
                            <p class="text-slate-500">Jakarta, {{ \Carbon\Carbon::parse($setoran->tanggal_setoran)->format('d F Y') }}</p>
                            <p class="font-bold text-slate-800">Petugas Pemungut Retribusi</p>
                            <div class="h-12 flex items-center justify-center sm:justify-end">
                                <span class="px-3 py-1 rounded bg-slate-100 text-slate-400 font-mono text-[10px] uppercase">
                                    [ Ditandatangani Secara Elektronik ]
                                </span>
                            </div>
                            <p class="font-bold text-slate-900 underline">{{ $setoran->staf->name ?? 'Staf Dishub Jakarta Timur' }}</p>
                            <p class="text-[11px] text-slate-500">NIP. {{ $setoran->staf->nip ?? '........................' }}</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
