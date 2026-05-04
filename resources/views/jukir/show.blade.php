<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('jukir.index') }}" class="text-gray-400 hover:text-dishub transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Juru Parkir</h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">

            <div class="bg-white shadow-sm rounded-xl overflow-hidden">
                <div class="bg-dishub px-6 py-4 flex items-center gap-4">
                    @if ($jukir->foto)
                        <img src="{{ asset('storage/' . $jukir->foto) }}"
                            class="w-16 h-16 rounded-full object-cover border-2 border-white">
                    @else
                        <div class="w-16 h-16 rounded-full bg-blue-800 flex items-center justify-center border-2 border-white">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    @endif
                    <div>
                        <p class="text-white font-bold text-lg">{{ $jukir->nama_lengkap }}</p>
                        <p class="text-blue-200 text-sm font-mono">{{ $jukir->nik }}</p>
                    </div>
                    <div class="ml-auto">
                        @php
                            $statusColor = match($jukir->status) {
                                'aktif'         => 'bg-green-100 text-green-800',
                                'tidak_aktif'   => 'bg-red-100 text-red-800',
                                'prospek_mitra' => 'bg-yellow-100 text-yellow-800',
                                'mitra_resmi'   => 'bg-blue-100 text-blue-800',
                            };
                            $statusLabel = match($jukir->status) {
                                'aktif'         => 'Aktif',
                                'tidak_aktif'   => 'Tidak Aktif',
                                'prospek_mitra' => 'Prospek Mitra',
                                'mitra_resmi'   => 'Mitra Resmi',
                            };
                        @endphp
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $statusColor }}">
                            {{ $statusLabel }}
                        </span>
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-400 text-xs uppercase tracking-wide mb-1">No. HP</p>
                        <p class="font-medium text-gray-800">{{ $jukir->no_hp }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs uppercase tracking-wide mb-1">Lokasi Parkir</p>
                        <p class="font-medium text-gray-800">{{ $jukir->lokasiParkir->nama_lokasi ?? '-' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-gray-400 text-xs uppercase tracking-wide mb-1">Alamat</p>
                        <p class="font-medium text-gray-800">{{ $jukir->alamat }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs uppercase tracking-wide mb-1">Didaftarkan oleh</p>
                        <p class="font-medium text-gray-800">{{ $jukir->staf->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs uppercase tracking-wide mb-1">Tanggal Daftar</p>
                        <p class="font-medium text-gray-800">{{ $jukir->created_at->format('d M Y') }}</p>
                    </div>
                    @if ($jukir->catatan)
                    <div class="md:col-span-2">
                        <p class="text-gray-400 text-xs uppercase tracking-wide mb-1">Catatan</p>
                        <p class="text-gray-700">{{ $jukir->catatan }}</p>
                    </div>
                    @endif
                </div>

                <div class="px-6 pb-5 flex gap-2 border-t border-gray-100 pt-4">
                    <a href="{{ route('jukir.edit', $jukir) }}"
                        class="bg-dishub text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-800 transition">
                        Edit Data
                    </a>
                    <a href="{{ route('jukir.index') }}"
                        class="text-gray-500 hover:text-gray-700 text-sm px-4 py-2">Kembali</a>
                </div>
            </div>

            {{-- Riwayat Setoran --}}
            <div class="bg-white shadow-sm rounded-xl p-6">
                <h3 class="font-semibold text-gray-700 mb-3">Riwayat Setoran</h3>
                @if ($jukir->setorans->count())
                    <table class="min-w-full text-sm divide-y divide-gray-100">
                        <thead>
                            <tr class="text-left text-gray-500 text-xs uppercase tracking-wide">
                                <th class="pb-2">Tanggal</th>
                                <th class="pb-2">Periode</th>
                                <th class="pb-2 text-right">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach ($jukir->setorans as $s)
                                <tr>
                                    <td class="py-2">{{ \Carbon\Carbon::parse($s->tanggal_setoran)->format('d M Y') }}</td>
                                    <td class="py-2 capitalize">{{ $s->periode }}</td>
                                    <td class="py-2 text-right font-medium text-green-700">Rp {{ number_format($s->jumlah, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-400 text-sm">Belum ada riwayat setoran.</p>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
