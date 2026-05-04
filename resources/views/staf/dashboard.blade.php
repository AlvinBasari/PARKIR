<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Staf Operasional') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- Welcome Card -->
            <div class="bg-dishub text-white p-8 rounded-2xl shadow-lg relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="text-2xl font-bold mb-2 uppercase tracking-wide">Selamat Bertugas, {{ auth()->user()->name }}!</h3>
                    <p class="text-blue-100 mb-6">Monitoring wilayah Jakarta Timur tetap terkendali hari ini.</p>
                    
                    <div class="flex flex-wrap gap-4">
                        <div class="bg-blue-800 bg-opacity-40 backdrop-blur-sm p-4 rounded-xl border border-blue-700">
                            <p class="text-xs text-blue-200 uppercase font-bold mb-1">Setoran Saya (Bulan Ini)</p>
                            <p class="text-2xl font-bold">Rp {{ number_format($mySetoranBulanIni, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-blue-800 bg-opacity-40 backdrop-blur-sm p-4 rounded-xl border border-blue-700">
                            <p class="text-xs text-blue-200 uppercase font-bold mb-1">Total Jukir Terdata</p>
                            <p class="text-2xl font-bold">{{ $myJukirs }} Orang</p>
                        </div>
                    </div>
                </div>
                
                <!-- Abstract backgrounds -->
                <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-blue-500 rounded-full opacity-20 blur-3xl"></div>
                <div class="absolute -left-10 top-0 w-40 h-40 bg-white rounded-full opacity-10 blur-2xl"></div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('jukir.create') }}" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:border-dishub hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="bg-blue-50 p-3 rounded-lg text-dishub">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 uppercase text-sm">Daftarkan Jukir Baru</h4>
                            <p class="text-sm text-gray-500">Input biodata dan foto juru parkir liar baru.</p>
                        </div>
                    </div>
                </a>
                <a href="{{ route('setoran.create') }}" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:border-dishub hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="bg-green-50 p-3 rounded-lg text-green-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 uppercase text-sm font-bold">Input Setoran Jukir</h4>
                            <p class="text-sm text-gray-500">Catat jumlah setoran harian/mingguan.</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Recent Setoran -->
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <div class="flex items-center justify-between mb-4 border-b pb-4">
                    <h3 class="font-bold text-gray-700 uppercase text-sm">Input Terbaru Saya</h3>
                    <a href="{{ route('setoran.index') }}" class="text-xs text-dishub hover:underline font-bold uppercase tracking-wider">Lihat Semua</a>
                </div>
                <div class="space-y-4">
                    @forelse($setoranTerbaru as $s)
                    <div class="flex items-center justify-between group">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 group-hover:bg-dishub group-hover:text-white transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800 uppercase text-sm">{{ $s->jukir->nama_lengkap ?? 'Unknown' }}</p>
                                <p class="text-xs text-gray-400 uppercase tracking-tighter">{{ $s->lokasiParkir->nama_lokasi ?? '-' }} • {{ \Carbon\Carbon::parse($s->tanggal_setoran)->format('d M') }}</p>
                            </div>
                        </div>
                        <span class="font-bold text-green-600">Rp {{ number_format($s->jumlah, 0, ',', '.') }}</span>
                    </div>
                    @empty
                    <p class="text-center py-4 text-gray-400 text-sm">Belum ada inputan terbaru.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
