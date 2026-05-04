<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('setoran.index') }}" class="text-gray-400 hover:text-dishub transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catat Setoran Baru</h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl p-6">

                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                        <p class="font-semibold mb-1">Terdapat kesalahan:</p>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('setoran.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="mb-5 p-4 bg-blue-50 border border-blue-100 rounded-lg">
                        <label class="block text-sm font-semibold text-blue-800 mb-2">
                            <svg class="w-5 h-5 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                            Scan Barcode Identitas Jukir
                        </label>
                        <input type="text" id="scanner_input" class="w-full rounded-lg border-blue-200 shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500 font-mono" placeholder="Arahkan kursor ke sini dan scan barcode..." autofocus>
                        <p class="text-xs text-blue-600 mt-1">Otomatis memilih Juru Parkir di bawah setelah discan.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Juru Parkir <span class="text-red-500">*</span></label>
                        <select name="jukir_id" id="jukir_id"
                            class="w-full rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub @error('jukir_id') border-red-400 @enderror">
                            <option value="">-- Pilih Jukir --</option>
                            @foreach ($jukirs as $j)
                                <option value="{{ $j->id }}"
                                    data-lokasi="{{ $j->lokasi_id }}"
                                    data-kode="{{ $j->kode_jukir }}"
                                    {{ old('jukir_id') == $j->id ? 'selected' : '' }}>
                                    {{ $j->nama_lengkap }} — {{ $j->lokasiParkir->nama_lokasi ?? '-' }}
                                </option>
                            @endforeach
                        </select>
                        @error('jukir_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Parkir <span class="text-red-500">*</span></label>
                        <select name="lokasi_id" id="lokasi_id"
                            class="w-full rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub @error('lokasi_id') border-red-400 @enderror">
                            <option value="">-- Pilih Lokasi --</option>
                            @foreach ($lokasis as $lok)
                                <option value="{{ $lok->id }}" {{ old('lokasi_id') == $lok->id ? 'selected' : '' }}>
                                    {{ $lok->nama_lokasi }}
                                </option>
                            @endforeach
                        </select>
                        @error('lokasi_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Setoran <span class="text-red-500">*</span></label>
                            <input type="date" name="tanggal_setoran"
                                value="{{ old('tanggal_setoran', date('Y-m-d')) }}"
                                class="w-full rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub @error('tanggal_setoran') border-red-400 @enderror">
                            @error('tanggal_setoran') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Periode <span class="text-red-500">*</span></label>
                            <select name="periode"
                                class="w-full rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub @error('periode') border-red-400 @enderror">
                                <option value="harian"   {{ old('periode') === 'harian'   ? 'selected' : '' }}>Harian</option>
                                <option value="mingguan" {{ old('periode') === 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                                <option value="bulanan"  {{ old('periode') === 'bulanan'  ? 'selected' : '' }}>Bulanan</option>
                            </select>
                            @error('periode') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Setoran (Rp) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">Rp</span>
                            <input type="number" name="jumlah" value="{{ old('jumlah') }}" min="0" step="500"
                                class="w-full pl-10 rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub @error('jumlah') border-red-400 @enderror"
                                placeholder="0">
                        </div>
                        @error('jumlah') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                        <textarea name="catatan" rows="2"
                            class="w-full rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub"
                            placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea>
                    </div>

                    <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
                        <button type="submit"
                            class="bg-dishub text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-blue-800 transition">
                            Simpan Setoran
                        </button>
                        <a href="{{ route('setoran.index') }}" class="text-gray-500 hover:text-gray-700 text-sm">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Auto-fill lokasi when jukir is selected & Barcode Scanner handler --}}
    <script>
        document.getElementById('jukir_id').addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            const lokasiId = selected ? selected.dataset.lokasi : null;
            if (lokasiId) {
                document.getElementById('lokasi_id').value = lokasiId;
            }
        });

        // Barcode Scanner Listener
        const scannerInput = document.getElementById('scanner_input');
        const jukirSelect = document.getElementById('jukir_id');

        scannerInput.addEventListener('keydown', function(e) {
            // Scanner usually ends with an 'Enter' key
            if (e.key === 'Enter') {
                e.preventDefault(); // Prevent form submission
                
                const scannedCode = this.value.trim();
                let found = false;

                // Loop through options to find matching kode_jukir
                for(let i = 0; i < jukirSelect.options.length; i++) {
                    if (jukirSelect.options[i].dataset.kode === scannedCode) {
                        jukirSelect.selectedIndex = i;
                        // Trigger change event to auto-fill Lokasi
                        jukirSelect.dispatchEvent(new Event('change'));
                        found = true;
                        break;
                    }
                }

                if (!found && scannedCode !== "") {
                    alert('Juru Parkir dengan kode ' + scannedCode + ' tidak ditemukan.');
                }

                // Clear input ready for next scan if needed, or focus amount
                this.value = '';
                document.querySelector('input[name="jumlah"]').focus();
            }
        });
    </script>
</x-app-layout>
