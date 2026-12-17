<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('lokasi.index') }}" class="p-2 text-gray-400 bg-white rounded-xl shadow-sm border border-gray-100 hover:text-blue-600 hover:bg-blue-50 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h2 class="font-extrabold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-[#0A1A44] to-[#2563EB] tracking-tight">
                    Tambah Lokasi Parkir Baru
                </h2>
                <p class="text-sm text-gray-500 font-medium mt-1">Lengkapi form di bawah ini untuk menambahkan titik lokasi parkir ke dalam sistem.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-xl shadow-sm border border-gray-100 rounded-3xl p-6 sm:p-10 relative overflow-hidden">
                <!-- Background Decoration -->
                <div class="absolute -right-20 -top-20 w-64 h-64 bg-blue-50 rounded-full blur-3xl opacity-50 pointer-events-none"></div>
                <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-indigo-50 rounded-full blur-3xl opacity-50 pointer-events-none"></div>

                <div class="relative z-10">
                    <div class="mb-6 p-4 rounded-2xl bg-amber-50 border border-amber-200 flex items-start gap-3">
                        <div class="text-xl">ℹ️</div>
                        <div class="text-xs text-amber-900 leading-relaxed">
                            <strong>Peran Supervisi Admin:</strong> Sesuai alur kerja operasional, penambahan titik lokasi baru direkomendasikan diajukan oleh <strong>Staf Lapangan</strong> melalui aplikasi survei PWA (dengan koordinat GPS dan foto bukti lapangan) lalu diverifikasi oleh Admin. Form manual ini hanya digunakan oleh Super Admin untuk input data master khusus.
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="mb-8 rounded-2xl bg-red-50 border border-red-100 p-5 flex gap-4 items-start">
                            <div class="p-2 bg-white rounded-full shadow-sm text-red-500 shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-red-800">Terdapat kesalahan pada input:</h3>
                                <ul class="mt-2 list-disc list-inside text-sm text-red-600 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('lokasi.store') }}" method="POST" class="space-y-8">
                        @csrf

                        <!-- Section: Data Dasar -->
                        <div>
                            <div class="flex items-center gap-2 mb-4 pb-2 border-b border-gray-100">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <h3 class="font-extrabold text-gray-800">Informasi Dasar</h3>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2">
                                    <label for="nama_lokasi" class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Nama Lokasi <span class="text-red-500">*</span></label>
                                    <input type="text" id="nama_lokasi" name="nama_lokasi" value="{{ old('nama_lokasi') }}"
                                        class="w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 text-sm @error('nama_lokasi') border-red-400 bg-red-50/50 @enderror"
                                        placeholder="Contoh: Parkir Jl. Pemuda">
                                    @error('nama_lokasi') <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                                </div>

                                <div class="md:col-span-2">
                                    <label for="alamat" class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Alamat Lengkap <span class="text-red-500">*</span></label>
                                    <textarea id="alamat" name="alamat" rows="3"
                                        class="w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 text-sm @error('alamat') border-red-400 bg-red-50/50 @enderror"
                                        placeholder="Masukkan alamat lengkap lokasi...">{{ old('alamat') }}</textarea>
                                    @error('alamat') <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="kecamatan" class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Kecamatan <span class="text-red-500">*</span></label>
                                    <input type="text" id="kecamatan" name="kecamatan" value="{{ old('kecamatan') }}" list="list-kecamatan" autocomplete="off"
                                        class="w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 text-sm @error('kecamatan') border-red-400 bg-red-50/50 @enderror"
                                        placeholder="Contoh: Pulo Gadung">
                                    <datalist id="list-kecamatan"></datalist>
                                    @error('kecamatan') <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="kelurahan" class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Kelurahan <span class="text-red-500">*</span></label>
                                    <input type="text" id="kelurahan" name="kelurahan" value="{{ old('kelurahan') }}" list="list-kelurahan" autocomplete="off"
                                        class="w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 text-sm @error('kelurahan') border-red-400 bg-red-50/50 @enderror"
                                        placeholder="Contoh: Rawamangun">
                                    <datalist id="list-kelurahan"></datalist>
                                    @error('kelurahan') <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="jenis_kendaraan" class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Jenis Kendaraan <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <select id="jenis_kendaraan" name="jenis_kendaraan"
                                            class="w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 text-sm appearance-none @error('jenis_kendaraan') border-red-400 bg-red-50/50 @enderror">
                                            <option value="">-- Pilih Kendaraan --</option>
                                            <option value="motor" {{ old('jenis_kendaraan') === 'motor' ? 'selected' : '' }}>Motor</option>
                                            <option value="mobil" {{ old('jenis_kendaraan') === 'mobil' ? 'selected' : '' }}>Mobil</option>
                                            <option value="campuran" {{ old('jenis_kendaraan') === 'campuran' ? 'selected' : '' }}>Campuran</option>
                                        </select>
                                    </div>
                                    @error('jenis_kendaraan') <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="kapasitas" class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Kapasitas <span class="text-gray-400 font-normal normal-case">(SRP)</span></label>
                                    <input type="number" id="kapasitas" name="kapasitas" value="{{ old('kapasitas') }}" min="0"
                                        class="w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 text-sm @error('kapasitas') border-red-400 bg-red-50/50 @enderror"
                                        placeholder="Contoh: 50">
                                    @error('kapasitas') <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section: Peta Lokasi -->
                        <div>
                            <div class="flex items-center gap-2 mb-4 pb-2 border-b border-gray-100">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <h3 class="font-extrabold text-gray-800">Koordinat Pemetaan</h3>
                            </div>
                            
                            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                            
                            <div class="flex flex-wrap gap-3 mb-4">
                                <button type="button" id="btn-detect-gps" class="flex-1 sm:flex-none justify-center bg-white border border-blue-200 text-blue-600 px-4 py-2.5 rounded-xl text-sm font-bold hover:bg-blue-50 hover:border-blue-300 transition-colors flex items-center gap-2 shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                                    Deteksi GPS Saat Ini
                                </button>
                                <button type="button" id="btn-detect-address" class="flex-1 sm:flex-none justify-center bg-white border border-green-200 text-green-600 px-4 py-2.5 rounded-xl text-sm font-bold hover:bg-green-50 hover:border-green-300 transition-colors flex items-center gap-2 shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                    Cari dari Alamat
                                </button>
                            </div>

                            <div class="bg-gray-100 rounded-2xl overflow-hidden border border-gray-200 shadow-inner mb-4 relative z-0">
                                <div id="map" class="w-full h-72 z-0" style="z-index: 1;"></div>
                            </div>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="latitude" class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Latitude</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <span class="text-gray-400 font-mono text-xs font-bold">LAT</span>
                                        </div>
                                        <input type="text" id="latitude" name="latitude" value="{{ old('latitude') }}" readonly
                                            class="w-full pl-14 pr-4 py-3 bg-gray-100 text-gray-500 cursor-not-allowed rounded-xl border-gray-200 shadow-sm text-sm font-mono @error('latitude') border-red-400 @enderror">
                                    </div>
                                    @error('latitude') <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="longitude" class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Longitude</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <span class="text-gray-400 font-mono text-xs font-bold">LNG</span>
                                        </div>
                                        <input type="text" id="longitude" name="longitude" value="{{ old('longitude') }}" readonly
                                            class="w-full pl-14 pr-4 py-3 bg-gray-100 text-gray-500 cursor-not-allowed rounded-xl border-gray-200 shadow-sm text-sm font-mono @error('longitude') border-red-400 @enderror">
                                    </div>
                                    @error('longitude') <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Status Aktif -->
                        <div class="bg-blue-50/50 p-5 rounded-2xl border border-blue-100 flex items-center gap-4">
                            <div class="relative flex items-center">
                                <input type="checkbox" id="is_active" name="is_active" checked
                                    class="peer w-6 h-6 rounded-lg text-[#2563EB] border-gray-300 focus:ring-[#2563EB] focus:ring-offset-2 cursor-pointer transition-colors shadow-sm">
                            </div>
                            <div>
                                <label for="is_active" class="text-sm font-bold text-gray-800 cursor-pointer block">Status Lokasi Aktif</label>
                                <p class="text-xs text-gray-500 mt-1">Lokasi parkir ini akan langsung tersedia dan dapat dikelola di dalam sistem.</p>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-100">
                            <a href="{{ route('lokasi.index') }}"
                                class="w-full sm:w-auto px-6 py-3.5 bg-white border border-gray-200 text-gray-700 rounded-xl text-sm font-bold hover:bg-gray-50 transition-colors text-center shadow-sm">
                                Batal
                            </a>
                            <button type="submit"
                                class="w-full sm:w-auto px-8 py-3.5 bg-gradient-to-r from-[#0A1A44] to-[#16388A] text-white rounded-xl text-sm font-bold hover:shadow-lg hover:shadow-blue-900/30 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Simpan Data Lokasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // ==========================================
            // AUTO SUGGEST KECAMATAN & KELURAHAN (JAKTIM)
            // ==========================================
            const wilayahJakartaTimur = {
                "Matraman": ["Pisangan Baru", "Utan Kayu Selatan", "Utan Kayu Utara", "Kayu Manis", "Pal Meriam", "Kebon Manggis"],
                "Pulo Gadung": ["Kayu Putih", "Jati", "Rawamangun", "Pisangan Timur", "Cipinang", "Jatinegara Kaum", "Pulo Gadung"],
                "Jatinegara": ["Bali Mester", "Kampung Melayu", "Bidara Cina", "Cipinang Cempedak", "Rawa Bunga", "Cipinang Besar Utara", "Cipinang Besar Selatan", "Cipinang Muara"],
                "Duren Sawit": ["Pondok Bambu", "Duren Sawit", "Pondok Kelapa", "Pondok Kopi", "Malaka Jaya", "Malaka Sari", "Klender"],
                "Kramat Jati": ["Kramat Jati", "Batu Ampar", "Balekambang", "Kampung Tengah", "Duku", "Cawang", "Cililitan"],
                "Makasar": ["Pinang Ranti", "Makasar", "Halim Perdanakusuma", "Cipinang Melayu", "Kebon Pala"],
                "Pasar Rebo": ["Pekayon", "Kampung Gedong", "Cijantung", "Kampung Baru", "Kalisari"],
                "Ciracas": ["Cibubur", "Kelapa Dua Wetan", "Ciracas", "Susukan", "Rambutan"],
                "Cipayung": ["Lubang Buaya", "Ceger", "Cipayung", "Munjul", "Pondok Ranggon", "Cilangkap", "Setu"],
                "Cakung": ["Cakung Barat", "Cakung Timur", "Rawa Terate", "Jatinegara", "Penggilingan", "Pulo Gebang", "Ujung Menteng"]
            };

            const kecInput = document.getElementById('kecamatan');
            const kelInput = document.getElementById('kelurahan');
            const kecList = document.getElementById('list-kecamatan');
            const kelList = document.getElementById('list-kelurahan');

            // Populate Kecamatan Datalist
            Object.keys(wilayahJakartaTimur).forEach(kec => {
                const option = document.createElement('option');
                option.value = kec;
                kecList.appendChild(option);
            });

            // Update Kelurahan Datalist when Kecamatan changes
            function updateKelurahan() {
                kelList.innerHTML = ''; // Clear previous
                const selectedKec = kecInput.value;
                if (wilayahJakartaTimur[selectedKec]) {
                    wilayahJakartaTimur[selectedKec].forEach(kel => {
                        const option = document.createElement('option');
                        option.value = kel;
                        kelList.appendChild(option);
                    });
                } else {
                    // Tampilkan semua kelurahan Jaktim jika kecamatan kosong/tidak cocok
                    Object.values(wilayahJakartaTimur).flat().forEach(kel => {
                        const option = document.createElement('option');
                        option.value = kel;
                        kelList.appendChild(option);
                    });
                }
            }

            kecInput.addEventListener('input', updateKelurahan);
            updateKelurahan(); // Run once on load


            // ==========================================
            // MAP IMPLEMENTATION
            // ==========================================
            // Default ke Jakarta
            var initialLat = -6.200000;
            var initialLng = 106.816666;
            
            var map = L.map('map').setView([initialLat, initialLng], 12);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);

            var marker;

            function updateInputsAndMap(lat, lng, zoom = 16) {
                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;
                
                var newLatLng = new L.LatLng(lat, lng);
                if (marker) {
                    marker.setLatLng(newLatLng);
                } else {
                    marker = L.marker(newLatLng).addTo(map);
                }
                map.setView(newLatLng, zoom);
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
                query.push("Jakarta"); // Scope to Jakarta
                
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

            // User disabled manual click as per request
            // map.on('click', function(e) { ... });
        });
    </script>
    @endpush
</x-app-layout>
