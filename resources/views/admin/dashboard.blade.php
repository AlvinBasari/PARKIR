<x-app-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8 space-y-8 max-w-7xl mx-auto">
        
        <!-- Welcome Banner -->
        <div class="relative bg-gradient-to-r from-[#0A1A44] to-[#16388A] rounded-[2rem] p-8 md:p-10 overflow-hidden shadow-2xl shadow-blue-900/20">
            <!-- Decorative blur orbs -->
            <div class="absolute top-0 right-0 -mt-16 -mr-16 w-64 h-64 bg-blue-400/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 left-1/4 w-48 h-48 bg-cyan-400/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute top-1/2 right-1/4 w-32 h-32 bg-purple-500/20 rounded-full blur-2xl pointer-events-none"></div>
            
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-2 tracking-tight">Ringkasan Sistem Perparkiran</h2>
                    <p class="text-blue-200 font-medium text-base md:text-lg max-w-xl">Pantau statistik juru parkir, sebaran lokasi, dan performa setoran retribusi secara real-time.</p>
                </div>
                <div class="flex items-center gap-4 shrink-0">
                    <div class="px-6 py-3 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 text-white text-center shadow-lg">
                        <p class="text-xs text-blue-200 font-bold uppercase tracking-wider mb-1">Periode Aktif</p>
                        <p class="font-bold text-lg tracking-wide">{{ now()->translatedFormat('F Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Setoran -->
            <div class="bg-white rounded-3xl p-6 shadow-xl shadow-gray-200/50 border border-gray-100 hover:-translate-y-1 hover:shadow-2xl hover:shadow-gray-200/60 transition-all duration-300 relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 group-hover:scale-110 transition-all duration-500">
                    <svg class="w-24 h-24 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                </div>
                <div class="flex items-start justify-between relative z-10">
                    <div>
                        <p class="text-xs font-extrabold text-gray-500 uppercase tracking-widest mb-2">Total Setoran</p>
                        <h3 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-700 to-blue-500">
                            <span class="text-xl font-bold">Rp</span>{{ number_format($stats['total_setoran'], 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center text-blue-600 shadow-inner">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Setoran Bulan Ini -->
            <div class="bg-white rounded-3xl p-6 shadow-xl shadow-gray-200/50 border border-gray-100 hover:-translate-y-1 hover:shadow-2xl hover:shadow-gray-200/60 transition-all duration-300 relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 group-hover:scale-110 transition-all duration-500">
                    <svg class="w-24 h-24 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                </div>
                <div class="flex items-start justify-between relative z-10">
                    <div>
                        <p class="text-xs font-extrabold text-gray-500 uppercase tracking-widest mb-2">Bulan Ini</p>
                        <h3 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-green-400">
                            <span class="text-xl font-bold">Rp</span>{{ number_format($stats['setoran_bulan_ini'], 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center text-emerald-600 shadow-inner">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Total Jukir -->
            <div class="bg-white rounded-3xl p-6 shadow-xl shadow-gray-200/50 border border-gray-100 hover:-translate-y-1 hover:shadow-2xl hover:shadow-gray-200/60 transition-all duration-300 relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 group-hover:scale-110 transition-all duration-500">
                    <svg class="w-24 h-24 text-amber-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                </div>
                <div class="flex items-start justify-between relative z-10">
                    <div>
                        <p class="text-xs font-extrabold text-gray-500 uppercase tracking-widest mb-2">Total Jukir</p>
                        <h3 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-amber-500 to-orange-400">
                            {{ $stats['total_jukir'] }} <span class="text-base text-gray-400 font-bold">Orang</span>
                        </h3>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-50 to-amber-100 flex items-center justify-center text-amber-600 shadow-inner">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Total Lokasi -->
            <div class="bg-white rounded-3xl p-6 shadow-xl shadow-gray-200/50 border border-gray-100 hover:-translate-y-1 hover:shadow-2xl hover:shadow-gray-200/60 transition-all duration-300 relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 group-hover:scale-110 transition-all duration-500">
                    <svg class="w-24 h-24 text-purple-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                </div>
                <div class="flex items-start justify-between relative z-10">
                    <div>
                        <p class="text-xs font-extrabold text-gray-500 uppercase tracking-widest mb-2">Lokasi Aktif</p>
                        <h3 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-indigo-500">
                            {{ $stats['total_lokasi'] }} <span class="text-base text-gray-400 font-bold">Titik</span>
                        </h3>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-50 to-purple-100 flex items-center justify-center text-purple-600 shadow-inner">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Chart -->
            <div class="lg:col-span-2 bg-white p-8 rounded-[2rem] shadow-xl shadow-gray-200/50 border border-gray-100 flex flex-col">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Tren Setoran Retribusi</h3>
                        <p class="text-sm text-gray-500 font-medium mt-1">Performa pendapatan 6 bulan terakhir</p>
                    </div>
                    <span class="px-4 py-1.5 bg-blue-50 text-blue-600 text-xs font-bold rounded-full border border-blue-100 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span> Grafik
                    </span>
                </div>
                <div class="relative flex-1 w-full min-h-[250px]">
                    <canvas id="setoranChart"></canvas>
                </div>
            </div>

            <!-- Status Distribution -->
            <div class="bg-white p-8 rounded-[2rem] shadow-xl shadow-gray-200/50 border border-gray-100 flex flex-col">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Status Jukir</h3>
                        <p class="text-sm text-gray-500 font-medium mt-1">Sebaran berdasarkan status</p>
                    </div>
                </div>
                <div class="relative flex-1 flex items-center justify-center min-h-[250px]">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Top Locations -->
            <div class="bg-white p-8 rounded-[2rem] shadow-xl shadow-gray-200/50 border border-gray-100">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xl font-bold text-gray-900">Top 5 Lokasi Tertinggi</h3>
                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 border border-blue-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                </div>
                <div class="space-y-4">
                    @foreach($topLokasi as $index => $lok)
                    <div class="flex items-center justify-between p-4 rounded-2xl bg-gray-50/80 border border-gray-100 hover:bg-white hover:shadow-lg hover:shadow-blue-900/5 hover:border-blue-100 transition-all duration-300 group">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-white shadow-sm flex items-center justify-center font-extrabold text-gray-400 group-hover:text-blue-600 group-hover:bg-blue-50 transition-colors border border-gray-50">
                                #{{ $index + 1 }}
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 text-base">{{ $lok->lokasiParkir->nama_lokasi ?? 'Unknown' }}</p>
                                <p class="text-xs font-medium text-gray-500 mt-0.5">{{ $lok->lokasiParkir->kecamatan ?? '-' }}</p>
                            </div>
                        </div>
                        <span class="font-extrabold text-blue-700 bg-blue-50 px-4 py-2 rounded-xl shadow-sm border border-blue-100 text-sm">
                            Rp {{ number_format($lok->total, 0, ',', '.') }}
                        </span>
                    </div>
                    @endforeach
                    @if(count($topLokasi) === 0)
                        <div class="text-center py-8 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                            <svg class="w-10 h-10 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            <p class="text-gray-500 font-medium">Belum ada data setoran per lokasi.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Deposits -->
            <div class="bg-white p-8 rounded-[2rem] shadow-xl shadow-gray-200/50 border border-gray-100 flex flex-col">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xl font-bold text-gray-900">Setoran Terbaru</h3>
                    <a href="{{ route('setoran.index') }}" class="text-sm font-bold text-blue-600 hover:text-blue-800 bg-blue-50 px-4 py-2 rounded-full hover:bg-blue-100 transition-colors">Lihat Semua</a>
                </div>
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="text-gray-400 border-b-2 border-gray-100">
                                <th class="pb-4 font-bold uppercase tracking-wider text-xs">Juru Parkir & Lokasi</th>
                                <th class="pb-4 font-bold uppercase tracking-wider text-xs">Jumlah</th>
                                <th class="pb-4 font-bold uppercase tracking-wider text-xs text-right">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($setoranTerbaru as $s)
                            <tr class="hover:bg-gray-50/80 transition-colors group">
                                <td class="py-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-gray-100 to-gray-200 flex items-center justify-center text-gray-600 font-extrabold shadow-sm border border-white">
                                            {{ substr($s->jukir->nama_lengkap ?? 'U', 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900">{{ $s->jukir->nama_lengkap ?? 'Unknown' }}</p>
                                            <p class="text-xs font-medium text-gray-500 mt-0.5">{{ $s->lokasiParkir->nama_lokasi ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 align-middle">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-extrabold bg-green-50 text-green-700 border border-green-100 shadow-sm">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        Rp {{ number_format($s->jumlah, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="py-4 align-middle text-right text-gray-500 font-semibold text-xs">
                                    {{ \Carbon\Carbon::parse($s->tanggal_setoran)->format('d M Y') }}
                                </td>
                            </tr>
                            @endforeach
                            @if(count($setoranTerbaru) === 0)
                                <tr>
                                    <td colspan="3" class="text-center py-8">
                                        <div class="flex flex-col items-center justify-center text-gray-400">
                                            <svg class="w-10 h-10 mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            <span class="font-medium">Belum ada riwayat setoran.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Setoran Bulanan Chart - Beautiful Styling
            const ctx1 = document.getElementById('setoranChart').getContext('2d');
            
            // Create gradient for line chart
            let gradient = ctx1.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(37, 99, 235, 0.4)'); // blue-600
            gradient.addColorStop(1, 'rgba(37, 99, 235, 0.0)');

            new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: {!! json_encode($setoranBulanan->pluck('bulan')) !!},
                    datasets: [{
                        label: 'Total Setoran',
                        data: {!! json_encode($setoranBulanan->pluck('total')) !!},
                        borderColor: '#2563eb', // blue-600
                        backgroundColor: gradient,
                        borderWidth: 3,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#2563eb',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            padding: 12,
                            titleFont: { family: 'Outfit', size: 13 },
                            bodyFont: { family: 'Outfit', size: 14, weight: 'bold' },
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    let value = context.raw || 0;
                                    return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                                }
                            }
                        }
                    },
                    scales: {
                        y: { 
                            beginAtZero: true,
                            grid: { color: '#f1f5f9', drawBorder: false },
                            ticks: { 
                                font: { family: 'Outfit' },
                                color: '#64748b',
                                callback: function(value) {
                                    if(value >= 1000000) return 'Rp ' + (value / 1000000) + 'M';
                                    if(value >= 1000) return 'Rp ' + (value / 1000) + 'k';
                                    return 'Rp ' + value;
                                }
                            }
                        },
                        x: {
                            grid: { display: false, drawBorder: false },
                            ticks: { font: { family: 'Outfit' }, color: '#64748b' }
                        }
                    }
                }
            });

            // Status Distribution Chart - Beautiful Doughnut
            const ctx2 = document.getElementById('statusChart').getContext('2d');
            new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: ['Aktif', 'Tidak Aktif', 'Prospek', 'Mitra'],
                    datasets: [{
                        data: [
                            {{ $statusJukir['aktif'] ?? 0 }},
                            {{ $statusJukir['tidak_aktif'] ?? 0 }},
                            {{ $statusJukir['prospek_mitra'] ?? 0 }},
                            {{ $statusJukir['mitra_resmi'] ?? 0 }}
                        ],
                        backgroundColor: ['#10B981', '#EF4444', '#F59E0B', '#3B82F6'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '75%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                font: { family: 'Outfit', size: 12, weight: '600' },
                                color: '#475569'
                            }
                        },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            padding: 12,
                            titleFont: { family: 'Outfit', size: 13 },
                            bodyFont: { family: 'Outfit', size: 14, weight: 'bold' },
                            displayColors: true,
                            usePointStyle: true
                        }
                    }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
