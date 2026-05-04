<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('lokasi.index') }}" class="text-gray-400 hover:text-dishub transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Lokasi Parkir</h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl p-6">

                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                        <p class="font-semibold mb-1">Terdapat kesalahan pada input:</p>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('lokasi.update', $lokasiParkir) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="nama_lokasi" class="block text-sm font-medium text-gray-700 mb-1">Nama Lokasi <span class="text-red-500">*</span></label>
                        <input type="text" id="nama_lokasi" name="nama_lokasi"
                            value="{{ old('nama_lokasi', $lokasiParkir->nama_lokasi) }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-dishub focus:border-dishub text-sm @error('nama_lokasi') border-red-400 @enderror">
                        @error('nama_lokasi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                        <textarea id="alamat" name="alamat" rows="3"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-dishub focus:border-dishub text-sm @error('alamat') border-red-400 @enderror">{{ old('alamat', $lokasiParkir->alamat) }}</textarea>
                        @error('alamat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="kelurahan" class="block text-sm font-medium text-gray-700 mb-1">Kelurahan <span class="text-red-500">*</span></label>
                            <input type="text" id="kelurahan" name="kelurahan"
                                value="{{ old('kelurahan', $lokasiParkir->kelurahan) }}"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-dishub focus:border-dishub text-sm @error('kelurahan') border-red-400 @enderror">
                            @error('kelurahan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="kecamatan" class="block text-sm font-medium text-gray-700 mb-1">Kecamatan <span class="text-red-500">*</span></label>
                            <input type="text" id="kecamatan" name="kecamatan"
                                value="{{ old('kecamatan', $lokasiParkir->kecamatan) }}"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-dishub focus:border-dishub text-sm @error('kecamatan') border-red-400 @enderror">
                            @error('kecamatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="jenis_kendaraan" class="block text-sm font-medium text-gray-700 mb-1">Jenis Kendaraan <span class="text-red-500">*</span></label>
                            <select id="jenis_kendaraan" name="jenis_kendaraan"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-dishub focus:border-dishub text-sm @error('jenis_kendaraan') border-red-400 @enderror">
                                <option value="motor" {{ old('jenis_kendaraan', $lokasiParkir->jenis_kendaraan) === 'motor' ? 'selected' : '' }}>Motor</option>
                                <option value="mobil" {{ old('jenis_kendaraan', $lokasiParkir->jenis_kendaraan) === 'mobil' ? 'selected' : '' }}>Mobil</option>
                                <option value="campuran" {{ old('jenis_kendaraan', $lokasiParkir->jenis_kendaraan) === 'campuran' ? 'selected' : '' }}>Campuran</option>
                            </select>
                            @error('jenis_kendaraan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="kapasitas" class="block text-sm font-medium text-gray-700 mb-1">Kapasitas (kendaraan)</label>
                            <input type="number" id="kapasitas" name="kapasitas" min="0"
                                value="{{ old('kapasitas', $lokasiParkir->kapasitas) }}"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-dishub focus:border-dishub text-sm @error('kapasitas') border-red-400 @enderror">
                            @error('kapasitas') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Map Section -->
                    <div class="border-t border-gray-100 pt-4 mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Titik Koordinat (Otomatis)</label>
                        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                        
                        <div class="flex gap-2 mb-3">
                            <button type="button" id="btn-detect-gps" class="bg-blue-100 text-blue-700 px-3 py-2 rounded-lg text-sm font-medium hover:bg-blue-200 transition flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                Deteksi GPS Saat Ini
                            </button>
                            <button type="button" id="btn-detect-address" class="bg-green-100 text-green-700 px-3 py-2 rounded-lg text-sm font-medium hover:bg-green-200 transition flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                Deteksi dari Alamat
                            </button>
                        </div>

                        <div id="map" class="w-full h-64 rounded-lg border border-gray-300 mb-3 z-0" style="z-index: 1;"></div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="latitude" class="block text-sm font-medium text-gray-700 mb-1">Lintang (Latitude)</label>
                                <input type="text" id="latitude" name="latitude" value="{{ old('latitude', $lokasiParkir->latitude) }}" readonly
                                    class="w-full bg-gray-100 text-gray-500 cursor-not-allowed rounded-lg border-gray-300 shadow-sm text-sm @error('latitude') border-red-400 @enderror">
                                @error('latitude') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="longitude" class="block text-sm font-medium text-gray-700 mb-1">Bujur (Longitude)</label>
                                <input type="text" id="longitude" name="longitude" value="{{ old('longitude', $lokasiParkir->longitude) }}" readonly
                                    class="w-full bg-gray-100 text-gray-500 cursor-not-allowed rounded-lg border-gray-300 shadow-sm text-sm @error('longitude') border-red-400 @enderror">
                                @error('longitude') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-3 mt-3 border-t border-gray-100">
                        <input type="checkbox" id="is_active" name="is_active"
                            {{ old('is_active', $lokasiParkir->is_active) ? 'checked' : '' }}
                            class="w-4 h-4 rounded text-dishub border-gray-300 focus:ring-dishub">
                        <label for="is_active" class="text-sm text-gray-700">Lokasi <strong>Aktif</strong></label>
                    </div>

                    <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
                        <button type="submit"
                            class="bg-dishub text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-blue-800 transition">
                            Perbarui Data
                        </button>
                        <a href="{{ route('lokasi.index') }}"
                            class="text-gray-500 hover:text-gray-700 text-sm">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var existingLat = "{{ old('latitude', $lokasiParkir->latitude) }}";
            var existingLng = "{{ old('longitude', $lokasiParkir->longitude) }}";
            
            // Default ke Jakarta jika kosong
            var initialLat = existingLat ? parseFloat(existingLat) : -6.200000;
            var initialLng = existingLng ? parseFloat(existingLng) : 106.816666;
            var zoom = existingLat ? 16 : 12;
            
            var map = L.map('map').setView([initialLat, initialLng], zoom);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);

            var marker;

            if (existingLat && existingLng) {
                marker = L.marker([initialLat, initialLng]).addTo(map);
            }

            function updateInputsAndMap(lat, lng, defaultZoom = 16) {
                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;
                
                var newLatLng = new L.LatLng(lat, lng);
                if (marker) {
                    marker.setLatLng(newLatLng);
                } else {
                    marker = L.marker(newLatLng).addTo(map);
                }
                map.setView(newLatLng, defaultZoom);
            }

            // GPS Auto Detect
            document.getElementById('btn-detect-gps').addEventListener('click', function() {
                var btn = this;
                var originalText = btn.innerHTML;
                btn.innerHTML = 'Mendeteksi...';
                
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function(position) {
                        var lat = position.coords.latitude.toFixed(6);
                        var lng = position.coords.longitude.toFixed(6);
                        updateInputsAndMap(lat, lng, 18);
                        btn.innerHTML = originalText;
                        alert('Lokasi berhasil dideteksi dari GPS.');
                    }, function(error) {
                        btn.innerHTML = originalText;
                        alert('Gagal mendapatkan lokasi GPS: ' + error.message);
                    }, { enableHighAccuracy: true });
                } else {
                    btn.innerHTML = originalText;
                    alert('Browser anda tidak mendukung Geolocation.');
                }
            });

            // Address Auto Detect (Geocoding via Nominatim)
            document.getElementById('btn-detect-address').addEventListener('click', function() {
                var alamat = document.getElementById('alamat').value;
                var kelurahan = document.getElementById('kelurahan').value;
                var kecamatan = document.getElementById('kecamatan').value;
                
                var btn = this;
                var originalText = btn.innerHTML;
                
                if (!alamat && !kecamatan) {
                    alert('Mohon isi Alamat atau Kecamatan terlebih dahulu untuk mendeteksi lokasi.');
                    return;
                }

                btn.innerHTML = 'Mencari...';
                
                var query = [];
                if (alamat) query.push(alamat);
                if (kelurahan) query.push(kelurahan);
                if (kecamatan) query.push(kecamatan);
                query.push("Jakarta");
                
                var searchQuery = encodeURIComponent(query.join(", "));
                
                fetch('https://nominatim.openstreetmap.org/search?format=json&q=' + searchQuery)
                    .then(response => response.json())
                    .then(data => {
                        btn.innerHTML = originalText;
                        if (data && data.length > 0) {
                            var result = data[0];
                            updateInputsAndMap(parseFloat(result.lat).toFixed(6), parseFloat(result.lon).toFixed(6), 16);
                            alert('Lokasi ditemukan berdasarkan alamat.');
                        } else {
                            alert('Pencarian koordinat dari alamat tidak ditemukan. Coba perjelas alamat Anda.');
                        }
                    })
                    .catch(err => {
                        btn.innerHTML = originalText;
                        alert('Terjadi kesalahan saat mencari alamat.');
                    });
            });

            // User disabled manual click
        });
    </script>
    @endpush
</x-app-layout>
