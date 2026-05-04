<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-[#0A1A44] to-[#2563EB] tracking-tight">
                    Manajemen Lokasi Parkir
                </h2>
                <p class="text-sm text-gray-500 font-medium mt-1">Kelola dan pantau seluruh titik lokasi parkir di wilayah Anda.</p>
            </div>
            <a href="{{ route('lokasi.create') }}"
               class="inline-flex items-center gap-2 bg-gradient-to-r from-[#0A1A44] to-[#16388A] text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-blue-900/20 hover:shadow-blue-900/40 hover:-translate-y-0.5 transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Lokasi
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <x-flash-message />

            {{-- Stats Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Total Lokasi -->
                <div class="bg-gradient-to-br from-blue-600 to-[#0A1A44] p-6 rounded-2xl shadow-lg shadow-blue-900/20 text-white flex items-center justify-between group overflow-hidden relative">
                    <!-- Background decor -->
                    <div class="absolute -right-6 -top-6 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:bg-white/20 transition-all duration-500"></div>
                    <div class="relative z-10">
                        <p class="text-blue-200 text-xs font-bold uppercase tracking-wider mb-1">Total Lokasi</p>
                        <h3 class="text-4xl font-extrabold">{{ $stats['total'] }}</h3>
                    </div>
                    <div class="relative z-10 p-3 bg-white/10 backdrop-blur-sm rounded-xl border border-white/20">
                        <svg class="w-8 h-8 text-blue-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                    </div>
                </div>

                <!-- Aktif -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between relative overflow-hidden group hover:border-green-200 transition-colors">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-green-50 rounded-full transition-transform duration-700 group-hover:scale-[2]"></div>
                    <div class="relative z-10">
                        <div class="flex items-center gap-2 mb-1">
                            <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse shadow-sm shadow-green-500/50"></div>
                            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Aktif</p>
                        </div>
                        <h3 class="text-4xl font-extrabold text-gray-800">{{ $stats['aktif'] }}</h3>
                    </div>
                    <div class="relative z-10 p-3 bg-green-50 rounded-xl border border-green-100 text-green-600 group-hover:bg-white transition-colors">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                <!-- Non-Aktif -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between relative overflow-hidden group hover:border-red-200 transition-colors">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-red-50 rounded-full transition-transform duration-700 group-hover:scale-[2]"></div>
                    <div class="relative z-10">
                        <div class="flex items-center gap-2 mb-1">
                            <div class="w-2 h-2 rounded-full bg-red-500 shadow-sm shadow-red-500/50"></div>
                            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Non-Aktif</p>
                        </div>
                        <h3 class="text-4xl font-extrabold text-gray-800">{{ $stats['nonaktif'] }}</h3>
                    </div>
                    <div class="relative z-10 p-3 bg-red-50 rounded-xl border border-red-100 text-red-600 group-hover:bg-white transition-colors">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
            </div>

            {{-- Charts Grid --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Chart: Jenis Kendaraan -->
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-sm font-extrabold text-gray-800 uppercase tracking-wider">Proporsi Kendaraan</h3>
                        <span class="px-3 py-1 bg-blue-50 text-blue-600 text-[10px] font-bold rounded-full border border-blue-100">Keseluruhan</span>
                    </div>
                    <div class="relative w-full h-48 flex justify-center">
                        <canvas id="kendaraanChart"></canvas>
                    </div>
                </div>

                <!-- Chart: Top Kecamatan -->
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-sm font-extrabold text-gray-800 uppercase tracking-wider">Sebaran per Kecamatan</h3>
                        <span class="px-3 py-1 bg-blue-50 text-blue-600 text-[10px] font-bold rounded-full border border-blue-100">Distribusi</span>
                    </div>
                    <div class="relative w-full h-48">
                        <canvas id="kecamatanChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- Search & Filter Bar --}}
            <div class="bg-white border border-gray-200 p-3 rounded-2xl shadow-sm flex flex-col sm:flex-row gap-4 justify-between items-center">
                <form method="GET" action="{{ route('lokasi.index') }}" class="w-full sm:w-1/2 flex relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400 group-focus-within:text-blue-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama lokasi, kecamatan, atau kelurahan..."
                        class="w-full pl-11 pr-4 py-2.5 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 text-sm">
                    
                    <button type="submit" class="absolute right-2 top-1.5 bottom-1.5 bg-[#0A1A44] hover:bg-blue-700 text-white px-5 rounded-lg text-sm font-bold transition-colors shadow-sm">
                        Cari
                    </button>
                </form>

                @if(request('search'))
                <div class="w-full sm:w-auto text-right">
                    <a href="{{ route('lokasi.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 px-4 py-2.5 rounded-xl transition-colors border border-red-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        Reset Pencarian
                    </a>
                </div>
                @endif
            </div>

            {{-- Table Card --}}
            <div class="bg-white border border-gray-200 overflow-hidden shadow-sm rounded-2xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="px-6 py-4 font-bold text-gray-500 text-xs uppercase tracking-wider w-16">No</th>
                                <th class="px-6 py-4 font-bold text-gray-500 text-xs uppercase tracking-wider">Lokasi Parkir</th>
                                <th class="px-6 py-4 font-bold text-gray-500 text-xs uppercase tracking-wider">Wilayah</th>
                                <th class="px-6 py-4 font-bold text-gray-500 text-xs uppercase tracking-wider">Kapasitas</th>
                                <th class="px-6 py-4 font-bold text-gray-500 text-xs uppercase tracking-wider text-center">Status</th>
                                <th class="px-6 py-4 font-bold text-gray-500 text-xs uppercase tracking-wider text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($lokasis as $i => $lokasi)
                                <tr class="hover:bg-blue-50/50 transition-colors group">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-medium">{{ $lokasis->firstItem() + $i }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-bold text-gray-900 text-sm">{{ $lokasi->nama_lokasi }}</div>
                                        <div class="mt-1">
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border {{ strtolower($lokasi->jenis_kendaraan) == 'mobil' ? 'bg-indigo-50 text-indigo-600 border-indigo-100' : 'bg-orange-50 text-orange-600 border-orange-100' }}">
                                                {{ $lokasi->jenis_kendaraan }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-gray-800">{{ $lokasi->kecamatan }}</div>
                                        <div class="text-xs font-medium text-gray-500 mt-0.5">{{ $lokasi->kelurahan }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="inline-flex items-baseline gap-1">
                                            <span class="text-base font-extrabold text-gray-800">{{ $lokasi->kapasitas ?? '0' }}</span>
                                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">SRP</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if ($lokasi->is_active)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-green-50 text-green-700 border border-green-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                                Non-Aktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="flex items-center justify-center gap-2 transition-opacity">
                                            <a href="{{ route('lokasi.edit', $lokasi) }}"
                                               class="p-2 text-blue-600 bg-white border border-blue-100 rounded-lg hover:bg-blue-50 transition-colors shadow-sm" title="Edit Data">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            </a>
                                            <form action="{{ route('lokasi.destroy', $lokasi) }}" method="POST"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin {{ $lokasi->is_active ? 'menonaktifkan' : 'mengaktifkan' }} lokasi ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="p-2 rounded-lg transition-colors shadow-sm border {{ $lokasi->is_active ? 'text-red-600 bg-white border-red-100 hover:bg-red-50' : 'text-green-600 bg-white border-green-100 hover:bg-green-50' }}" title="{{ $lokasi->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                    @if($lokasi->is_active)
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                                    @else
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                    @endif
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center justify-center text-gray-400">
                                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                            </div>
                                            <p class="font-bold text-gray-500">Belum ada data lokasi parkir.</p>
                                            <p class="text-sm mt-1">Silakan tambah data baru atau gunakan kata kunci pencarian yang lain.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pagination --}}
            @if($lokasis->hasPages())
            <div class="bg-white px-6 py-4 rounded-2xl shadow-sm border border-gray-100">
                {{ $lokasis->withQueryString()->links() }}
            </div>
            @endif

        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const kendaraanCtx = document.getElementById('kendaraanChart').getContext('2d');
            const kecamatanCtx = document.getElementById('kecamatanChart').getContext('2d');

            new Chart(kendaraanCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode(array_keys($chartKendaraan)) !!},
                    datasets: [{
                        data: {!! json_encode(array_values($chartKendaraan)) !!},
                        backgroundColor: ['#4F46E5', '#F97316', '#3B82F6', '#10B981'],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: { bottom: 20 }
                    },
                    plugins: {
                        legend: { 
                            position: 'bottom', 
                            labels: { usePointStyle: true, boxWidth: 8, padding: 20, font: { family: 'Inter', size: 12, weight: '500' } } 
                        }
                    },
                    cutout: '75%'
                }
            });

            new Chart(kecamatanCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode(array_keys($chartKecamatan)) !!},
                    datasets: [{
                        label: 'Jumlah Lokasi',
                        data: {!! json_encode(array_values($chartKecamatan)) !!},
                        backgroundColor: '#3B82F6',
                        borderRadius: 6,
                        barThickness: 32,
                        maxBarThickness: 40
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1, font: { family: 'Inter', size: 11 } }, grid: { borderDash: [4, 4], color: '#f3f4f6' }, border: { display: false } },
                        x: { grid: { display: false }, ticks: { font: { family: 'Inter', size: 11, weight: '500' } }, border: { display: false } }
                    }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
