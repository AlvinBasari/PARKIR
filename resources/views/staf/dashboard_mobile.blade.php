<x-app-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto min-h-screen">
        
        <!-- Mobile Profile & Status Header -->
        <div class="mb-6 bg-gradient-to-r from-[#0A1A44] to-[#1E3A8A] text-white p-6 rounded-2xl shadow-lg border border-blue-900/40 relative overflow-hidden">
            <div class="relative z-10 flex items-center justify-between">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-white/10 text-blue-200 border border-white/15 uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        Aplikasi Staf Lapangan
                    </span>
                    <h2 class="text-2xl font-bold mt-2 tracking-tight">{{ Auth::user()->name }}</h2>
                    <p class="text-xs text-blue-200 mt-0.5 font-medium">Satuan Pelaksana Parkir Dishub Jakarta Timur</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center text-blue-200 border border-white/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            </div>

            <!-- Quick Counter Stats -->
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5 mt-5 pt-5 border-t border-white/10 text-center">
                <div class="bg-white/5 p-2.5 rounded-xl border border-white/5">
                    <span class="text-[10px] text-blue-200 uppercase font-semibold block">Survei Saya</span>
                    <p class="text-xl font-extrabold mt-0.5">{{ $stats['lokasi_diajukan'] }}</p>
                </div>
                <div class="bg-white/5 p-2.5 rounded-xl border border-white/5">
                    <span class="text-[10px] text-amber-200 uppercase font-semibold block">Menunggu ACC</span>
                    <p class="text-xl font-extrabold text-amber-300 mt-0.5">{{ $stats['lokasi_pending'] }}</p>
                </div>
                <div class="bg-amber-400/20 p-2.5 rounded-xl border border-amber-300/30">
                    <span class="text-[10px] text-amber-200 uppercase font-bold block">Tugas Disposisi</span>
                    <p class="text-xl font-black text-amber-300 mt-0.5">{{ $stats['tugas_disposisi'] ?? 0 }}</p>
                </div>
                <div class="bg-white/5 p-2.5 rounded-xl border border-white/5">
                    <span class="text-[10px] text-blue-200 uppercase font-semibold block">Jukir Binaan</span>
                    <p class="text-xl font-extrabold mt-0.5">{{ $stats['jukir_binaan'] }}</p>
                </div>
                <div class="bg-white/5 p-2.5 rounded-xl border border-white/5">
                    <span class="text-[10px] text-blue-200 uppercase font-semibold block">Total Setoran</span>
                    <p class="text-xs font-black text-emerald-300 mt-1.5">Rp {{ number_format($stats['setoran_ditarik'], 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <!-- PWA INSTALL BANNER (Android 1-Tap & iOS Guide) -->
        <div id="pwaInstallBanner" class="hidden mb-6 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-2xl shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <img src="/images/icons/icon-192x192.png" alt="UPP Parkir" class="w-11 h-11 rounded-xl shadow-xs flex-shrink-0 border border-blue-200">
                    <div>
                        <h3 class="text-xs font-extrabold text-slate-900">Install Aplikasi UPP Parkir di HP Anda</h3>
                        <p id="pwaInstallDesc" class="text-[11px] text-slate-600 mt-0.5 leading-snug">
                            Akses cepat dari layar utama HP seperti aplikasi native, layar penuh tanpa address bar browser.
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <button type="button" id="btnPwaInstallNow"
                            class="hidden px-4 py-2 bg-[#0A1A44] hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-sm transition items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>Install ke HP</span>
                    </button>
                    <button type="button" id="btnPwaDismiss" class="px-2.5 py-2 text-[11px] font-semibold text-slate-400 hover:text-slate-600">
                        Nanti
                    </button>
                </div>
            </div>
        </div>

        @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-3 text-emerald-800 text-xs font-semibold shadow-sm">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
        @endif

        <!-- SECTION: TUGAS VERIFIKASI DISPOSISI (ALUR 2) -->
        @if(isset($tugasVerifikasi) && $tugasVerifikasi->isNotEmpty())
        <div class="mb-8 bg-gradient-to-br from-amber-50 to-orange-50 border-2 border-amber-300 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3 pb-2.5 border-b border-amber-200/80">
                <div class="flex items-center gap-2">
                    <span class="flex h-3 w-3 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-500"></span>
                    </span>
                    <h3 class="font-extrabold text-sm text-amber-950 uppercase tracking-wide">
                        Tugas Verifikasi Lapangan (Disposisi Admin)
                    </h3>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-200 text-amber-900 border border-amber-300">
                    {{ $tugasVerifikasi->count() }} Tugas Menunggu
                </span>
            </div>
            <p class="text-xs text-amber-800 mb-4 leading-relaxed">
                Berikut titik aduan warga / rekap divisi lain yang telah dilengkapi garis draf koridor estimasi. Silakan datang ke lokasi untuk melakukan verifikasi fisik & pengukuran kotak lahan parkir.
            </p>

            <div class="space-y-3">
                @foreach($tugasVerifikasi as $tugas)
                <div class="bg-white p-4 rounded-xl border border-amber-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 text-[9px] font-extrabold rounded uppercase tracking-wider
                                @if($tugas->kategori_tempat_parkir == 'tepi_jalan') bg-rose-100 text-rose-800
                                @elseif($tugas->kategori_tempat_parkir == 'pelataran_usaha') bg-amber-100 text-amber-800
                                @else bg-blue-100 text-blue-800 @endif">
                                {{ $tugas->kategori_label }}
                            </span>
                            <span class="text-[10px] text-gray-400 font-mono">Disposisi: {{ $tugas->tanggal_penugasan ? \Carbon\Carbon::parse($tugas->tanggal_penugasan)->diffForHumans() : 'Baru saja' }}</span>
                        </div>
                        <h4 class="font-bold text-sm text-gray-900">{{ $tugas->nama_lokasi }}</h4>
                        <p class="text-xs text-gray-600 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            <span>{{ $tugas->alamat }}</span>
                        </p>
                        @if($tugas->instruksi_verifikasi)
                        <div class="mt-1.5 p-2 bg-slate-50 border border-slate-200 rounded-lg text-[11px] text-slate-700 font-medium">
                            <strong class="text-slate-900">Instruksi Admin:</strong> {{ $tugas->instruksi_verifikasi }}
                        </div>
                        @endif
                    </div>

                    <div class="flex-shrink-0">
                        <a href="{{ route('staf.survei.create', ['draft_id' => $tugas->id]) }}" class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold shadow-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                            <span>Ukur & Verifikasi Fisik</span>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Menu Utama Operasional Lapangan (Clean SVG Tiles) -->
        <div class="mb-8">
            <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3 px-1">Menu Operasional Lapangan</h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <!-- 1. Survei & Petakan Titik Baru -->
                <a href="{{ route('staf.survei.create') }}" class="group bg-white p-5 rounded-xl shadow-sm border border-gray-200/80 hover:border-blue-600 hover:shadow-md transition-all duration-200 flex sm:flex-col items-center sm:items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center border border-blue-100 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-gray-900 group-hover:text-blue-700 transition-colors">Survei Titik Baru</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Kunci GPS koordinat, foto jalan, & kondisi kemacetan.</p>
                    </div>
                </a>

                <!-- 2. Scan QR Kartu Jukir -->
                <a href="{{ route('staf.scanner') }}" class="group bg-white p-5 rounded-xl shadow-sm border border-gray-200/80 hover:border-indigo-600 hover:shadow-md transition-all duration-200 flex sm:flex-col items-center sm:items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center border border-indigo-100 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-gray-900 group-hover:text-indigo-700 transition-colors">Scan Kartu Jukir</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Pindai QR Code tanda pengenal jukir resmi Dishub.</p>
                    </div>
                </a>

                <!-- 3. Catat Tarik Setoran -->
                <a href="{{ route('staf.tarik-setoran') }}" class="group bg-white p-5 rounded-xl shadow-sm border border-gray-200/80 hover:border-emerald-600 hover:shadow-md transition-all duration-200 flex sm:flex-col items-center sm:items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center border border-emerald-100 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-gray-900 group-hover:text-emerald-700 transition-colors">Tarik Setoran</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Pencatatan penarikan setoran tunai & tanda terima.</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Riwayat Survei Saya -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200/80 p-5">
            <div class="flex justify-between items-center mb-4 pb-3 border-b border-gray-100">
                <h3 class="font-bold text-sm text-[#0A1A44] flex items-center gap-2">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Riwayat Pengajuan Survei Saya
                </h3>
                <span class="text-xs text-gray-500 font-mono">{{ $pengajuanTerbaru->count() }} Data Terakhir</span>
            </div>

            <div class="space-y-3">
                @forelse($pengajuanTerbaru as $item)
                <div class="p-3.5 rounded-lg border border-gray-100 flex items-center justify-between hover:bg-gray-50/75 transition">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-gray-100 text-gray-600 flex items-center justify-center border border-gray-200 flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-xs text-gray-900 leading-tight">{{ $item->nama_lokasi }}</h4>
                            <p class="text-[11px] text-gray-500 mt-0.5">{{ $item->alamat }}</p>
                        </div>
                    </div>

                    <div class="text-right">
                        @if($item->status_verifikasi == 'disetujui')
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Disetujui Admin
                            </span>
                        @elseif($item->status_verifikasi == 'ditolak')
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[10px] font-semibold bg-red-50 text-red-700 border border-red-200">
                                Ditolak
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                Menunggu ACC
                            </span>
                        @endif
                        <span class="block text-[10px] text-gray-400 mt-1 font-mono">{{ $item->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-gray-400 text-xs">
                    Belum ada data survei yang diajukan.
                </div>
                @endforelse
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const banner = document.getElementById('pwaInstallBanner');
            const btnInstall = document.getElementById('btnPwaInstallNow');
            const btnDismiss = document.getElementById('btnPwaDismiss');
            const desc = document.getElementById('pwaInstallDesc');

            const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
            const isDismissed = sessionStorage.getItem('pwa_banner_dismissed') === 'true';

            if (isStandalone || isDismissed) return;

            const ua = window.navigator.userAgent.toLowerCase();
            const isIos = /iphone|ipad|ipod/.test(ua);

            function showAndroidPrompt() {
                banner.classList.remove('hidden');
                btnInstall.classList.remove('hidden');
                btnInstall.classList.add('inline-flex');
            }

            if (window.deferredPwaPrompt) {
                showAndroidPrompt();
            } else if (isIos) {
                desc.innerHTML = 'Pengguna iPhone/iPad: Ketuk ikon <strong>Bagikan (↑)</strong> di Safari lalu pilih <strong>"Tambahkan ke Layar Utama"</strong>.';
                banner.classList.remove('hidden');
            }

            window.addEventListener('pwa-install-available', showAndroidPrompt);
            window.addEventListener('pwa-installed', () => banner.classList.add('hidden'));

            btnInstall.addEventListener('click', async function() {
                if (!window.deferredPwaPrompt) return;
                window.deferredPwaPrompt.prompt();
                const { outcome } = await window.deferredPwaPrompt.userChoice;
                if (outcome === 'accepted') {
                    banner.classList.add('hidden');
                }
                window.deferredPwaPrompt = null;
            });

            btnDismiss.addEventListener('click', function() {
                banner.classList.add('hidden');
                sessionStorage.setItem('pwa_banner_dismissed', 'true');
            });
        });
    </script>
    @endpush
</x-app-layout>
