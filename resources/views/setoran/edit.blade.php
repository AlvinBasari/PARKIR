<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('setoran.index') }}" class="text-gray-400 hover:text-dishub transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Data Setoran</h2>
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

                <form action="{{ route('setoran.update', $setoran) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Juru Parkir <span class="text-red-500">*</span></label>
                        <select name="jukir_id"
                            class="w-full rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub @error('jukir_id') border-red-400 @enderror">
                            @foreach ($jukirs as $j)
                                <option value="{{ $j->id }}" {{ old('jukir_id', $setoran->jukir_id) == $j->id ? 'selected' : '' }}>
                                    {{ $j->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                        @error('jukir_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Parkir <span class="text-red-500">*</span></label>
                        <select name="lokasi_id"
                            class="w-full rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub @error('lokasi_id') border-red-400 @enderror">
                            @foreach ($lokasis as $lok)
                                <option value="{{ $lok->id }}" {{ old('lokasi_id', $setoran->lokasi_id) == $lok->id ? 'selected' : '' }}>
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
                                value="{{ old('tanggal_setoran', $setoran->tanggal_setoran) }}"
                                class="w-full rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub @error('tanggal_setoran') border-red-400 @enderror">
                            @error('tanggal_setoran') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Periode <span class="text-red-500">*</span></label>
                            <select name="periode"
                                class="w-full rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub @error('periode') border-red-400 @enderror">
                                @foreach (['harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan'] as $val => $label)
                                    <option value="{{ $val }}" {{ old('periode', $setoran->periode) === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('periode') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Setoran (Rp) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">Rp</span>
                            <input type="number" name="jumlah" min="0" step="500"
                                value="{{ old('jumlah', $setoran->jumlah) }}"
                                class="w-full pl-10 rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub @error('jumlah') border-red-400 @enderror">
                        </div>
                        @error('jumlah') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                        <textarea name="catatan" rows="2"
                            class="w-full rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub">{{ old('catatan', $setoran->catatan) }}</textarea>
                    </div>

                    <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
                        <button type="submit"
                            class="bg-dishub text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-blue-800 transition">
                            Perbarui Setoran
                        </button>
                        <a href="{{ route('setoran.index') }}" class="text-gray-500 hover:text-gray-700 text-sm">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
