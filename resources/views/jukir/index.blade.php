<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-[#0A1A44] to-[#2563EB] tracking-tight">
                    Manajemen Juru Parkir
                </h2>
                <p class="text-sm text-gray-500 font-medium mt-1">Kelola data petugas juru parkir di seluruh lokasi.</p>
            </div>
            <a href="{{ route('jukir.create') }}"
               class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-[#0A1A44] to-[#16388A] text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:shadow-lg hover:shadow-blue-900/30 hover:-translate-y-0.5 transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Jukir Baru
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <x-flash-message />

            {{-- Stats Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Total Jukir -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 group hover:border-blue-200 transition-colors">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Total Jukir</p>
                        <h3 class="text-2xl font-black text-gray-800">{{ $stats['total'] }}</h3>
                    </div>
                </div>

                <!-- Mitra Resmi -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 group hover:border-blue-200 transition-colors">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Mitra Resmi</p>
                        <h3 class="text-2xl font-black text-gray-800">{{ $stats['mitra_resmi'] }}</h3>
                    </div>
                </div>

                <!-- Prospek Mitra -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 group hover:border-yellow-200 transition-colors">
                    <div class="w-12 h-12 rounded-xl bg-yellow-50 text-yellow-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Prospek Mitra</p>
                        <h3 class="text-2xl font-black text-gray-800">{{ $stats['prospek_mitra'] }}</h3>
                    </div>
                </div>

                <!-- Tidak Aktif -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 group hover:border-red-200 transition-colors">
                    <div class="w-12 h-12 rounded-xl bg-red-50 text-red-500 flex items-center justify-center group-hover:scale-110 transition-transform duration-300 relative">
                        <span class="absolute top-1 right-1 w-2.5 h-2.5 bg-red-500 rounded-full animate-ping"></span>
                        <span class="absolute top-1 right-1 w-2.5 h-2.5 bg-red-500 rounded-full"></span>
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Tidak Aktif</p>
                        <h3 class="text-2xl font-black text-gray-800">{{ $stats['tidak_aktif'] }}</h3>
                    </div>
                </div>
            </div>

            {{-- Charts Grid --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Chart: Status Jukir -->
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-sm font-extrabold text-gray-800 uppercase tracking-wider">Sebaran Status Jukir</h3>
                        <span class="px-3 py-1 bg-blue-50 text-blue-600 text-[10px] font-bold rounded-full border border-blue-100">Keseluruhan</span>
                    </div>
                    <div class="relative w-full h-48 flex justify-center">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>

                <!-- Chart: Top Lokasi -->
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-sm font-extrabold text-gray-800 uppercase tracking-wider">Top 5 Lokasi Jukir Terbanyak</h3>
                        <span class="px-3 py-1 bg-blue-50 text-blue-600 text-[10px] font-bold rounded-full border border-blue-100">Distribusi</span>
                    </div>
                    <div class="relative w-full h-48">
                        <canvas id="lokasiChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- Filter & Search Bar --}}
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                <form method="GET" action="{{ route('jukir.index') }}" class="flex flex-col md:flex-row gap-3">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama atau NIK juru parkir..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 text-sm">
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <select name="status" class="w-full sm:w-40 px-4 py-2.5 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 text-sm appearance-none cursor-pointer">
                            <option value="">Semua Status</option>
                            <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="tidak_aktif" {{ request('status') === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                            <option value="prospek_mitra" {{ request('status') === 'prospek_mitra' ? 'selected' : '' }}>Prospek Mitra</option>
                            <option value="mitra_resmi" {{ request('status') === 'mitra_resmi' ? 'selected' : '' }}>Mitra Resmi</option>
                        </select>

                        <select name="lokasi_id" class="w-full sm:w-48 px-4 py-2.5 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 text-sm appearance-none cursor-pointer">
                            <option value="">Semua Lokasi</option>
                            @foreach ($lokasis as $lok)
                                <option value="{{ $lok->id }}" {{ request('lokasi_id') == $lok->id ? 'selected' : '' }}>
                                    {{ $lok->nama_lokasi }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit" class="px-5 py-2.5 bg-gray-800 text-white rounded-xl text-sm font-bold hover:bg-gray-700 transition-colors shadow-sm whitespace-nowrap">
                            Cari Data
                        </button>

                        @if(request()->hasAny(['search', 'status', 'lokasi_id']))
                            <a href="{{ route('jukir.index') }}" class="px-5 py-2.5 bg-red-50 text-red-600 border border-red-100 rounded-xl text-sm font-bold hover:bg-red-100 transition-colors shadow-sm whitespace-nowrap flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Table --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/80 border-b border-gray-100">
                                <th class="px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider w-16">#</th>
                                <th class="px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Profil Jukir</th>
                                <th class="px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Lokasi Tugas</th>
                                <th class="px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Status</th>
                                <th class="px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($jukirs as $i => $jukir)
                                @php
                                    $statusColor = match($jukir->status) {
                                        'aktif'         => 'bg-green-50 text-green-700 border-green-200',
                                        'tidak_aktif'   => 'bg-red-50 text-red-700 border-red-200',
                                        'prospek_mitra' => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                                        'mitra_resmi'   => 'bg-blue-50 text-blue-700 border-blue-200',
                                        default         => 'bg-gray-50 text-gray-700 border-gray-200',
                                    };
                                    $statusLabel = match($jukir->status) {
                                        'aktif'         => 'Aktif',
                                        'tidak_aktif'   => 'Tidak Aktif',
                                        'prospek_mitra' => 'Prospek',
                                        'mitra_resmi'   => 'Mitra',
                                        default         => '-',
                                    };
                                @endphp
                                <tr class="group hover:bg-blue-50/30 transition-colors duration-200">
                                    <td class="px-5 py-4 text-sm text-gray-500 font-medium">
                                        {{ $jukirs->firstItem() + $i }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            @if ($jukir->foto)
                                                <img src="{{ asset('storage/' . $jukir->foto) }}" class="w-10 h-10 rounded-full object-cover border border-gray-200 shadow-sm">
                                            @else
                                                <div class="w-10 h-10 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-400 shadow-sm">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                                </div>
                                            @endif
                                            <div>
                                                <a href="{{ route('jukir.show', $jukir) }}" class="text-sm font-bold text-gray-800 hover:text-blue-600 transition-colors">
                                                    {{ $jukir->nama_lengkap }}
                                                </a>
                                                <div class="text-xs text-gray-500 font-mono mt-0.5">NIK: {{ $jukir->nik }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-gray-600 font-medium">
                                        {{ $jukir->lokasiParkir->nama_lokasi ?? '-' }}
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <div class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-bold border {{ $statusColor }}">
                                            @if($jukir->status === 'aktif' || $jukir->status === 'mitra_resmi')
                                                <span class="w-1.5 h-1.5 rounded-full bg-current mr-1.5 animate-pulse"></span>
                                            @endif
                                            {{ $statusLabel }}
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2 transition-opacity duration-200">
                                            <a href="{{ route('jukir.print-card', $jukir) }}" target="_blank" class="p-2 text-purple-600 bg-purple-50 hover:bg-purple-100 hover:text-purple-700 rounded-lg transition-colors shadow-sm" title="Cetak Kartu Identitas">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                            </a>
                                            <a href="{{ route('jukir.show', $jukir) }}" class="p-2 text-blue-600 bg-blue-50 hover:bg-blue-100 hover:text-blue-700 rounded-lg transition-colors shadow-sm" title="Detail">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            </a>
                                            <a href="{{ route('jukir.edit', $jukir) }}" class="p-2 text-green-600 bg-green-50 hover:bg-green-100 hover:text-green-700 rounded-lg transition-colors shadow-sm" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>
                                            <form action="{{ route('jukir.destroy', $jukir) }}" method="POST" onsubmit="return confirm('Ubah status jukir ini?')" class="inline-block">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-2 text-red-600 bg-red-50 hover:bg-red-100 hover:text-red-700 rounded-lg transition-colors shadow-sm" title="Ubah Status">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center">
                                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                        </div>
                                        <h3 class="text-sm font-bold text-gray-900 mb-1">Belum ada Juru Parkir</h3>
                                        <p class="text-sm text-gray-500">Mulai dengan menambahkan data juru parkir baru.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($jukirs->hasPages())
                    <div class="px-5 py-4 border-t border-gray-100 bg-gray-50/50">
                        {{ $jukirs->withQueryString()->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chartOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { family: "'Inter', sans-serif", size: 11, weight: '500' }
                        }
                    }
                }
            };

            // Chart Status
            const ctxStatus = document.getElementById('statusChart').getContext('2d');
            new Chart(ctxStatus, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($chartStatus['labels']) !!},
                    datasets: [{
                        data: {!! json_encode($chartStatus['data']) !!},
                        backgroundColor: ['#10B981', '#EF4444', '#F59E0B', '#3B82F6'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    ...chartOptions,
                    cutout: '75%',
                }
            });

            // Chart Lokasi
            const ctxLokasi = document.getElementById('lokasiChart').getContext('2d');
            new Chart(ctxLokasi, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($chartLokasi['labels']) !!},
                    datasets: [{
                        label: 'Jumlah Jukir',
                        data: {!! json_encode($chartLokasi['data']) !!},
                        backgroundColor: '#3B82F6',
                        borderRadius: 6,
                        barThickness: 24
                    }]
                },
                options: {
                    ...chartOptions,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0, font: { family: "'Inter', sans-serif", size: 11 } },
                            grid: { borderDash: [4, 4], color: '#f3f4f6', drawBorder: false }
                        },
                        x: {
                            ticks: { font: { family: "'Inter', sans-serif", size: 11 } },
                            grid: { display: false, drawBorder: false }
                        }
                    }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
