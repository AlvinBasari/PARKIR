<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('jukir.index') }}" class="text-gray-400 hover:text-dishub transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Data Jukir</h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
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

                <form action="{{ route('jukir.update', $jukir) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kode Jukir</label>
                            <input type="text" value="{{ $jukir->kode_jukir }}" readonly disabled
                                class="w-full rounded-lg border-gray-200 bg-gray-50 shadow-sm text-sm font-mono text-gray-500 cursor-not-allowed">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $jukir->nama_lengkap) }}"
                                class="w-full rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub @error('nama_lengkap') border-red-400 @enderror">
                            @error('nama_lengkap') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">NIK (16 digit) <span class="text-red-500">*</span></label>
                            <input type="text" name="nik" value="{{ old('nik', $jukir->nik) }}" maxlength="16"
                                class="w-full rounded-lg border-gray-300 shadow-sm text-sm font-mono focus:ring-dishub focus:border-dishub @error('nik') border-red-400 @enderror">
                            @error('nik') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">No. HP <span class="text-red-500">*</span></label>
                            <input type="text" name="no_hp" value="{{ old('no_hp', $jukir->no_hp) }}"
                                class="w-full rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub @error('no_hp') border-red-400 @enderror">
                            @error('no_hp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat <span class="text-red-500">*</span></label>
                            <textarea name="alamat" rows="2"
                                class="w-full rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub @error('alamat') border-red-400 @enderror">{{ old('alamat', $jukir->alamat) }}</textarea>
                            @error('alamat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Parkir <span class="text-red-500">*</span></label>
                            <select name="lokasi_id"
                                class="w-full rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub @error('lokasi_id') border-red-400 @enderror">
                                @foreach ($lokasis as $lok)
                                    <option value="{{ $lok->id }}" {{ old('lokasi_id', $jukir->lokasi_id) == $lok->id ? 'selected' : '' }}>
                                        {{ $lok->nama_lokasi }}
                                    </option>
                                @endforeach
                            </select>
                            @error('lokasi_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Keanggotaan <span class="text-red-500">*</span></label>
                            <select name="status"
                                class="w-full rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub @error('status') border-red-400 @enderror">
                                @foreach (['aktif' => 'Aktif', 'tidak_aktif' => 'Tidak Aktif', 'prospek_mitra' => 'Prospek Mitra', 'mitra_resmi' => 'Mitra Resmi'] as $val => $label)
                                    <option value="{{ $val }}" {{ old('status', $jukir->status) === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Penanggung Jawab <span class="text-red-500">*</span></label>
                            <select name="staf_id"
                                class="w-full rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub @error('staf_id') border-red-400 @enderror">
                                @foreach ($stafs as $staf)
                                    <option value="{{ $staf->id }}" {{ old('staf_id', $jukir->staf_id) == $staf->id ? 'selected' : '' }}>
                                        {{ $staf->name }} ({{ ucfirst($staf->role) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('staf_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Foto Jukir</label>
                            @if ($jukir->foto)
                                <div class="mb-2 flex items-center gap-3">
                                    <img src="{{ asset('storage/' . $jukir->foto) }}"
                                        class="w-16 h-16 rounded-lg object-cover border border-gray-200">
                                    <p class="text-xs text-gray-400">Foto saat ini. Upload baru untuk mengganti.</p>
                                </div>
                            @endif
                            <input type="file" name="foto" accept="image/jpg,image/jpeg,image/png"
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-dishub hover:file:bg-blue-100">
                            <p class="text-xs text-gray-400 mt-1">Format: JPG/PNG, maks. 2MB.</p>
                            @error('foto') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                            <textarea name="catatan" rows="2"
                                class="w-full rounded-lg border-gray-300 shadow-sm text-sm focus:ring-dishub focus:border-dishub">{{ old('catatan', $jukir->catatan) }}</textarea>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
                        <button type="submit"
                            class="bg-dishub text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-blue-800 transition">
                            Perbarui Data
                        </button>
                        <a href="{{ route('jukir.index') }}" class="text-gray-500 hover:text-gray-700 text-sm">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
