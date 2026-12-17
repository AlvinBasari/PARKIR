<x-app-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-xl mx-auto min-h-screen">
        
        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <a href="{{ route('staf.dashboard') }}" class="text-xs font-bold text-blue-600 hover:underline flex items-center gap-1 mb-1">
                    ← Kembali ke Beranda Staf
                </a>
                <h2 class="text-2xl font-black text-[#0A1A44] tracking-tight">Pencatatan Tarik Setoran</h2>
                <p class="text-xs text-gray-500">Penarikan setoran retribusi parkir langsung dari jukir di lapangan</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>

        @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-2xl text-xs text-red-700 space-y-1">
            <span class="font-bold block">Terjadi kesalahan pengisian form:</span>
            @foreach($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form action="{{ route('staf.tarik-setoran.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
            @csrf

            <!-- 1. Pilih Juru Parkir -->
            <div>
                <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Pilih Juru Parkir</label>
                <select name="jukir_id" required class="w-full border border-gray-200 rounded-xl text-xs p-3 bg-white focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Pilih Juru Parkir Terdata --</option>
                    @foreach($jukirs as $jukir)
                        <option value="{{ $jukir->id }}" {{ (old('jukir_id', $selectedJukir?->id) == $jukir->id) ? 'selected' : '' }}>
                            {{ $jukir->nama_lengkap }} ({{ $jukir->kode_jukir ?? 'NIK: ' . $jukir->nik }}) - Pos: {{ $jukir->lokasiParkir?->nama_lokasi ?? 'Umum' }}
                        </option>
                    @endforeach
                </select>
                <div class="flex justify-between items-center mt-1">
                    <span class="text-[10px] text-gray-400">Atau gunakan scanner kamera:</span>
                    <a href="{{ route('staf.scanner') }}" class="text-[10px] text-blue-600 font-bold hover:underline flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                        </svg>
                        Scan QR Kartu
                    </a>
                </div>
            </div>

            <!-- 2. Nominal Setoran -->
            <div>
                <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Nominal Setoran (Rupiah)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-xs font-bold text-gray-400">Rp</span>
                    <input type="number" name="jumlah" step="1000" min="1000" placeholder="Misal: 50000" value="{{ old('jumlah') }}" required class="w-full border border-gray-200 rounded-xl text-sm font-bold p-3 pl-10 focus:ring-emerald-500 focus:border-emerald-500">
                </div>
            </div>

            <!-- 3. Tanggal Penarikan -->
            <div>
                <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Tanggal Penarikan</label>
                <input type="date" name="tanggal_setoran" value="{{ old('tanggal_setoran', date('Y-m-d')) }}" required class="w-full border border-gray-200 rounded-xl text-xs p-3">
            </div>

            <!-- 4. Foto Bukti Penyerahan / Tanda Terima -->
            <div>
                <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Foto Kwitansi / Bukti Fisik</label>
                <input type="file" name="bukti_setoran" accept="image/*" capture="environment" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-gray-200 rounded-xl p-1.5">
            </div>

            <!-- 5. Catatan Tambahan -->
            <div>
                <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Catatan Tambahan (Opsional)</label>
                <textarea name="catatan" rows="2" placeholder="Misal: Setoran shift pagi, kondisi parkiran ramai lancar" class="w-full border border-gray-200 rounded-xl text-xs p-3">{{ old('catatan') }}</textarea>
            </div>

            <!-- Submit Button -->
            <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('staf.dashboard') }}" class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-xs font-bold uppercase transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold uppercase tracking-wider shadow-sm transition">
                    Simpan Penarikan Setoran
                </button>
            </div>
        </form>

    </div>
</x-app-layout>
