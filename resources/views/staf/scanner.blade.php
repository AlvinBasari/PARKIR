<x-app-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-xl mx-auto min-h-screen">
        
        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <a href="{{ route('staf.dashboard') }}" class="text-xs font-semibold text-blue-700 hover:text-blue-900 flex items-center gap-1.5 mb-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Beranda Staf
                </a>
                <h2 class="text-2xl font-bold text-[#0A1A44] tracking-tight">Pemindai QR Kartu Jukir</h2>
                <p class="text-xs text-gray-500">Pindai QR Code pada kartu tanda pengenal fisik juru parkir</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-100 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                </svg>
            </div>
        </div>

        <!-- Scanner Card -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200/80 overflow-hidden mb-6">
            <div id="reader" class="w-full rounded-xl overflow-hidden bg-slate-900 min-h-[300px]"></div>

            <div class="mt-4 p-3 bg-blue-50 rounded-lg border border-blue-100 text-xs text-blue-900 flex items-start gap-2.5">
                <svg class="w-4 h-4 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Arahkan kamera tepat ke QR Code kartu fisik jukir. Sistem akan memverifikasi keabsahan identitas secara otomatis.</span>
            </div>

            <!-- Manual Input Fallback -->
            <div class="mt-4 pt-4 border-t border-gray-100">
                <span class="text-[11px] text-gray-500 block font-medium mb-1.5">Atau masukkan Kode Jukir / NIK manual jika kamera terkendala:</span>
                <div class="flex gap-2">
                    <input type="text" id="manualCode" placeholder="Contoh: JKR-001 atau NIK 16 digit" class="flex-1 border border-gray-200 rounded-lg text-xs p-2.5 focus:ring-blue-600 focus:border-blue-600">
                    <button type="button" id="btnManualSearch" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-lg text-xs font-semibold transition">
                        Cari
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal Hasil Scan Jukir -->
        <div id="scanResultModal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl p-6 max-w-sm w-full shadow-2xl border border-gray-100 relative">
                <div class="text-center">
                    <div class="w-20 h-20 rounded-full bg-gray-100 mx-auto mb-3 overflow-hidden border-2 border-gray-200 shadow-sm">
                        <img id="modalFoto" src="" alt="Foto Jukir" class="w-full h-full object-cover">
                    </div>
                    <span id="modalStatusBadge" class="px-3 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider"></span>
                    <h3 id="modalNama" class="text-lg font-bold text-[#0A1A44] mt-2"></h3>
                    <p id="modalNik" class="text-xs text-gray-500 font-mono"></p>

                    <div class="mt-4 p-3 bg-gray-50 rounded-xl border border-gray-100 text-left text-xs space-y-1.5">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Kode Jukir:</span>
                            <span id="modalKode" class="font-bold text-gray-800 font-mono"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Lokasi Tugas:</span>
                            <span id="modalLokasi" class="font-bold text-blue-700"></span>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-col gap-2">
                        <a id="btnTarikSetoran" href="#" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg text-xs uppercase tracking-wider shadow-sm transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Tarik Setoran Jukir Ini
                        </a>
                        <button type="button" id="btnCloseModal" class="w-full py-2 text-gray-600 hover:text-gray-800 font-semibold text-xs uppercase transition">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
    <script src="https://unpkg.com/html5-qrcode"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const html5QrCode = new Html5Qrcode("reader");

            function onScanSuccess(decodedText, decodedResult) {
                html5QrCode.stop().then(() => {
                    lookupJukir(decodedText);
                }).catch(err => {
                    lookupJukir(decodedText);
                });
            }

            function lookupJukir(code) {
                fetch(`/staf/jukir-lookup/${encodeURIComponent(code)}`)
                    .then(response => response.json())
                    .then(res => {
                        if (res.success) {
                            showModal(res.data);
                        } else {
                            alert(res.message);
                            startScanner();
                        }
                    })
                    .catch(err => {
                        alert("Terjadi kesalahan jaringan atau jukir tidak ditemukan.");
                        startScanner();
                    });
            }

            function showModal(data) {
                document.getElementById('modalNama').innerText = data.nama;
                document.getElementById('modalNik').innerText = "NIK: " + data.nik;
                document.getElementById('modalKode').innerText = data.kode_jukir || '-';
                document.getElementById('modalLokasi').innerText = data.lokasi;
                
                var badge = document.getElementById('modalStatusBadge');
                if (data.status === 'mitra_resmi') {
                    badge.className = "px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200";
                    badge.innerText = "Mitra Resmi Dishub";
                } else {
                    badge.className = "px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200";
                    badge.innerText = "Prospek Mitra";
                }

                var img = document.getElementById('modalFoto');
                img.src = data.foto ? data.foto : "https://ui-avatars.com/api/?name=" + encodeURIComponent(data.nama) + "&background=0D8ABC&color=fff";

                document.getElementById('btnTarikSetoran').href = `/staf/tarik-setoran?jukir_id=${data.id}`;
                document.getElementById('scanResultModal').classList.remove('hidden');
            }

            document.getElementById('btnCloseModal').addEventListener('click', function () {
                document.getElementById('scanResultModal').classList.add('hidden');
                startScanner();
            });

            document.getElementById('btnManualSearch').addEventListener('click', function () {
                var code = document.getElementById('manualCode').value.trim();
                if (code) lookupJukir(code);
            });

            function startScanner() {
                html5QrCode.start(
                    { facingMode: "environment" },
                    { fps: 10, qrbox: { width: 220, height: 220 } },
                    onScanSuccess
                ).catch(err => {
                    console.log("Kamera tidak aktif atau izin ditolak:", err);
                });
            }

            startScanner();
        });
    </script>
    @endpush
</x-app-layout>
