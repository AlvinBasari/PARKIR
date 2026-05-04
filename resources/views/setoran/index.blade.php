<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl bg-clip-text text-transparent bg-gradient-to-r from-[#0A1A44] to-[#2563EB] drop-shadow-sm leading-tight">
                Pencatatan Setoran
            </h2>
            <a href="{{ route('setoran.create') }}"
               class="inline-flex items-center gap-2 bg-gradient-to-r from-[#0A1A44] to-[#2563EB] text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:from-[#061230] hover:to-[#1D4ED8] transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Catat Setoran
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <x-flash-message />

            <!-- Statistics Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Stat 1 -->
                <div class="bg-white/80 backdrop-blur-xl border border-white/40 shadow-sm rounded-2xl p-6 relative overflow-hidden group hover:shadow-md transition-all">
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-100 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-1">Total Keseluruhan</p>
                            <h3 class="text-2xl font-bold text-gray-800">Rp {{ number_format($stats['total_keseluruhan'], 0, ',', '.') }}</h3>
                        </div>
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 shadow-inner">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Stat 2 -->
                <div class="bg-white/80 backdrop-blur-xl border border-white/40 shadow-sm rounded-2xl p-6 relative overflow-hidden group hover:shadow-md transition-all">
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-green-100 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-1">Setoran Bulan Ini</p>
                            <h3 class="text-2xl font-bold text-gray-800">Rp {{ number_format($stats['total_bulan_ini'], 0, ',', '.') }}</h3>
                        </div>
                        <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600 shadow-inner">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Stat 3 -->
                <div class="bg-white/80 backdrop-blur-xl border border-white/40 shadow-sm rounded-2xl p-6 relative overflow-hidden group hover:shadow-md transition-all">
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-purple-100 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-1">Rata-rata Setoran</p>
                            <h3 class="text-2xl font-bold text-gray-800">Rp {{ number_format($stats['rata_rata'], 0, ',', '.') }}</h3>
                        </div>
                        <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center text-purple-600 shadow-inner">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Stat 4 -->
                <div class="bg-white/80 backdrop-blur-xl border border-white/40 shadow-sm rounded-2xl p-6 relative overflow-hidden group hover:shadow-md transition-all">
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-yellow-100 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-1">Total Transaksi</p>
                            <h3 class="text-2xl font-bold text-gray-800">{{ number_format($stats['total_transaksi'], 0, ',', '.') }}</h3>
                        </div>
                        <div class="w-12 h-12 bg-yellow-50 rounded-xl flex items-center justify-center text-yellow-600 shadow-inner">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Trend Chart -->
                <div class="lg:col-span-2 bg-white/80 backdrop-blur-xl border border-white/40 shadow-sm rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        Trend Setoran (6 Bulan Terakhir)
                    </h3>
                    <div class="h-64 w-full">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>

                <!-- Distribution Chart -->
                <div class="bg-white/80 backdrop-blur-xl border border-white/40 shadow-sm rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path></svg>
                        Distribusi Periode
                    </h3>
                    <div class="h-64 w-full flex items-center justify-center">
                        <canvas id="periodeChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="bg-white/80 backdrop-blur-xl border border-white/40 shadow-sm rounded-2xl p-6">
                <form method="GET" action="{{ route('setoran.index') }}" class="flex flex-col md:flex-row flex-wrap gap-4 items-end">
                    <div class="w-full md:w-auto flex-1">
                        <label class="block text-xs font-medium text-gray-500 mb-1 uppercase tracking-wider">Jukir</label>
                        <select name="jukir_id" class="w-full rounded-xl border-gray-200 text-sm shadow-sm focus:ring-[#2563EB] focus:border-[#2563EB] bg-gray-50 hover:bg-white transition-colors">
                            <option value="">Semua Jukir</option>
                            @foreach ($jukirs as $j)
                                <option value="{{ $j->id }}" {{ request('jukir_id') == $j->id ? 'selected' : '' }}>{{ $j->nama_lengkap }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="w-full md:w-auto flex-1">
                        <label class="block text-xs font-medium text-gray-500 mb-1 uppercase tracking-wider">Lokasi</label>
                        <select name="lokasi_id" class="w-full rounded-xl border-gray-200 text-sm shadow-sm focus:ring-[#2563EB] focus:border-[#2563EB] bg-gray-50 hover:bg-white transition-colors">
                            <option value="">Semua Lokasi</option>
                            @foreach ($lokasis as $lok)
                                <option value="{{ $lok->id }}" {{ request('lokasi_id') == $lok->id ? 'selected' : '' }}>{{ $lok->nama_lokasi }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="w-full md:w-auto flex-1">
                        <label class="block text-xs font-medium text-gray-500 mb-1 uppercase tracking-wider">Periode</label>
                        <select name="periode" class="w-full rounded-xl border-gray-200 text-sm shadow-sm focus:ring-[#2563EB] focus:border-[#2563EB] bg-gray-50 hover:bg-white transition-colors">
                            <option value="">Semua Periode</option>
                            <option value="harian" {{ request('periode') === 'harian' ? 'selected' : '' }}>Harian</option>
                            <option value="mingguan" {{ request('periode') === 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                            <option value="bulanan" {{ request('periode') === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                        </select>
                    </div>

                    <div class="w-full md:w-auto flex-1">
                        <label class="block text-xs font-medium text-gray-500 mb-1 uppercase tracking-wider">Dari Tanggal</label>
                        <input type="date" name="dari" value="{{ request('dari') }}"
                            class="w-full rounded-xl border-gray-200 text-sm shadow-sm focus:ring-[#2563EB] focus:border-[#2563EB] bg-gray-50 hover:bg-white transition-colors">
                    </div>

                    <div class="w-full md:w-auto flex-1">
                        <label class="block text-xs font-medium text-gray-500 mb-1 uppercase tracking-wider">Sampai Tanggal</label>
                        <input type="date" name="sampai" value="{{ request('sampai') }}"
                            class="w-full rounded-xl border-gray-200 text-sm shadow-sm focus:ring-[#2563EB] focus:border-[#2563EB] bg-gray-50 hover:bg-white transition-colors">
                    </div>

                    <div class="w-full md:w-auto flex gap-2">
                        <button type="submit" class="bg-gradient-to-r from-[#0A1A44] to-[#2563EB] text-white px-6 py-2 rounded-xl text-sm font-medium hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                            Filter
                        </button>
                        @if(request()->hasAny(['jukir_id','lokasi_id','periode','dari','sampai']))
                            <a href="{{ route('setoran.index') }}" class="bg-gray-100 text-gray-600 border border-gray-200 px-6 py-2 rounded-xl text-sm font-medium hover:bg-gray-200 transition-colors">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                @if(request()->hasAny(['jukir_id','lokasi_id','periode','dari','sampai']))
                <div class="mt-4 bg-blue-50/50 border border-blue-100 rounded-xl px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 backdrop-blur-sm">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-sm font-medium text-blue-800">Total Setoran berdasarkan filter saat ini:</span>
                    </div>
                    <span class="font-bold text-2xl text-blue-900 tracking-tight">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                @endif
            </div>

            <!-- Table Section -->
            <div class="bg-white/80 backdrop-blur-xl border border-white/40 shadow-sm rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100 text-sm">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th class="px-6 py-4 text-left font-semibold text-gray-600 uppercase tracking-wider text-xs">#</th>
                                <th class="px-6 py-4 text-left font-semibold text-gray-600 uppercase tracking-wider text-xs">Tanggal</th>
                                <th class="px-6 py-4 text-left font-semibold text-gray-600 uppercase tracking-wider text-xs">Juru Parkir</th>
                                <th class="px-6 py-4 text-left font-semibold text-gray-600 uppercase tracking-wider text-xs">Lokasi Tugas</th>
                                <th class="px-6 py-4 text-center font-semibold text-gray-600 uppercase tracking-wider text-xs">Periode</th>
                                <th class="px-6 py-4 text-right font-semibold text-gray-600 uppercase tracking-wider text-xs">Jumlah Setoran</th>
                                <th class="px-6 py-4 text-center font-semibold text-gray-600 uppercase tracking-wider text-xs">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($setorans as $i => $s)
                                @php
                                    $periodeColors = match($s->periode) {
                                        'harian'   => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                        'mingguan' => 'bg-amber-100 text-amber-700 border-amber-200',
                                        'bulanan'  => 'bg-fuchsia-100 text-fuchsia-700 border-fuchsia-200',
                                        default    => 'bg-gray-100 text-gray-700 border-gray-200',
                                    };
                                @endphp
                                <tr class="hover:bg-blue-50/50 transition-colors group">
                                    <td class="px-6 py-4 text-gray-400 font-medium">{{ $setorans->firstItem() + $i }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($s->tanggal_setoran)->format('d M Y') }}</div>
                                                <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($s->tanggal_setoran)->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-gray-800">
                                        {{ $s->jukir->nama_lengkap ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            <span class="text-gray-700">{{ $s->lokasiParkir->nama_lokasi ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold capitalize border {{ $periodeColors }} shadow-sm">
                                            {{ $s->periode }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <span class="font-bold text-gray-900 tracking-wide text-base">
                                            Rp {{ number_format($s->jumlah, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2 transition-opacity">
                                            <a href="{{ route('setoran.edit', $s) }}" 
                                               class="p-2 text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 hover:text-blue-800 transition-colors"
                                               title="Edit Setoran">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                            </a>
                                            <form action="{{ route('setoran.destroy', $s) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="button" 
                                                        onclick="if(confirm('Apakah Anda yakin ingin menghapus data setoran ini?')) this.form.submit();"
                                                        class="p-2 text-red-600 bg-red-50 rounded-lg hover:bg-red-100 hover:text-red-800 transition-colors"
                                                        title="Hapus Setoran">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center text-gray-400">
                                            <svg class="w-12 h-12 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                            <p class="text-base font-medium text-gray-500">Belum ada data setoran yang dicatat</p>
                                            <p class="text-sm mt-1">Gunakan tombol "Catat Setoran" untuk mulai mencatat.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($setorans->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                    {{ $setorans->withQueryString()->links() }}
                </div>
                @endif
            </div>

        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Trend Chart
            const trendCtx = document.getElementById('trendChart').getContext('2d');
            const gradientBlue = trendCtx.createLinearGradient(0, 0, 0, 400);
            gradientBlue.addColorStop(0, 'rgba(37, 99, 235, 0.5)'); // Blue 600
            gradientBlue.addColorStop(1, 'rgba(37, 99, 235, 0.05)');

            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartTrendLabels) !!},
                    datasets: [{
                        label: 'Total Setoran (Rp)',
                        data: {!! json_encode($chartTrendData) !!},
                        borderColor: '#2563EB', // Blue 600
                        backgroundColor: gradientBlue,
                        borderWidth: 3,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#2563EB',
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
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            titleFont: { size: 13, family: "'Inter', sans-serif" },
                            bodyFont: { size: 14, weight: 'bold', family: "'Inter', sans-serif" },
                            padding: 12,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    return ' Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#f1f5f9', drawBorder: false },
                            ticks: {
                                color: '#64748b',
                                font: { family: "'Inter', sans-serif", size: 11 },
                                callback: function(value) {
                                    if (value >= 1000000) return 'Rp ' + (value / 1000000) + 'M';
                                    if (value >= 1000) return 'Rp ' + (value / 1000) + 'K';
                                    return value;
                                }
                            }
                        },
                        x: {
                            grid: { display: false, drawBorder: false },
                            ticks: { color: '#64748b', font: { family: "'Inter', sans-serif", size: 12 } }
                        }
                    }
                }
            });

            // Periode Distribution Chart
            const periodeCtx = document.getElementById('periodeChart').getContext('2d');
            new Chart(periodeCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($chartPeriodeLabels) !!},
                    datasets: [{
                        data: {!! json_encode($chartPeriodeData) !!},
                        backgroundColor: [
                            '#10B981', // Emerald 500 (Harian)
                            '#F59E0B', // Amber 500 (Mingguan)
                            '#8B5CF6', // Violet 500 (Bulanan)
                            '#3B82F6'  // Blue 500 (Lainnya)
                        ],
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
                                font: { family: "'Inter', sans-serif", size: 12, weight: '500' },
                                color: '#475569'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            titleFont: { size: 13, family: "'Inter', sans-serif" },
                            bodyFont: { size: 14, weight: 'bold', family: "'Inter', sans-serif" },
                            padding: 12,
                            cornerRadius: 8
                        }
                    }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
