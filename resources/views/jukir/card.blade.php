<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Card - {{ $jukir->nama_lengkap }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @page {
            size: 54mm 86mm; /* Standard CR80 Card Size portrait */
            margin: 0;
        }
        body {
            margin: 0;
            padding: 0;
            background-color: #f3f4f6; /* bg-gray-100 */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .id-card {
            width: 54mm;
            height: 86mm;
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            font-family: 'Instrument Sans', sans-serif;
            border: 1px solid #e5e7eb;
        }
        @media print {
            body {
                background: none;
                min-height: auto;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            .id-card {
                box-shadow: none;
                border: none;
            }
            .no-print {
                display: none !important;
            }
        }
        .header-bg {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            height: 30mm;
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1;
        }
        .content {
            position: relative;
            z-index: 2;
            padding: 4mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100%;
            box-sizing: border-box;
        }
        .logo-text {
            color: white;
            font-size: 10px;
            font-weight: 700;
            text-align: center;
            margin-top: 2mm;
            margin-bottom: 3mm;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .photo-container {
            width: 25mm;
            height: 30mm;
            border-radius: 4px;
            background: white;
            padding: 2px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
            margin-bottom: 3mm;
            border: 1px solid #e5e7eb;
        }
        .photo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 2px;
        }
        .photo-placeholder {
            width: 100%;
            height: 100%;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            border-radius: 2px;
        }
        .name {
            font-size: 11px;
            font-weight: 800;
            color: #1f2937;
            text-align: center;
            line-height: 1.2;
            margin-bottom: 1mm;
            text-transform: uppercase;
        }
        .role {
            font-size: 8px;
            font-weight: 600;
            color: #ef4444; /* red-500 */
            text-align: center;
            text-transform: uppercase;
            margin-bottom: 2mm;
            letter-spacing: 0.5px;
        }
        .info-grid {
            width: 100%;
            display: grid;
            grid-template-columns: 14mm 1fr;
            gap: 1mm;
            font-size: 7px;
            margin-bottom: auto;
        }
        .info-label {
            color: #6b7280;
            font-weight: 600;
        }
        .info-value {
            color: #374151;
            font-weight: 700;
        }
        .barcode-container {
            width: 100%;
            text-align: center;
            margin-top: 3mm;
            padding-top: 2mm;
            border-top: 1px dashed #d1d5db;
        }
        .barcode-svg {
            width: 100%;
            height: 8mm;
        }
        .barcode-text {
            font-size: 7px;
            font-family: monospace;
            color: #4b5563;
            margin-top: 1mm;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

    <div class="fixed top-4 right-4 no-print flex gap-2">
        <button onclick="window.close()" class="px-4 py-2 bg-white text-gray-700 border border-gray-300 rounded-lg shadow-sm text-sm font-medium hover:bg-gray-50">
            Tutup
        </button>
        <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow-sm text-sm font-medium hover:bg-blue-700">
            Cetak (Ctrl+P)
        </button>
    </div>

    <div class="id-card">
        <div class="header-bg"></div>
        <div class="content">
            <div class="logo-text">
                Dinas Perhubungan<br>
                <span style="font-size: 7px; font-weight: 500; opacity: 0.9;">Kota Administrasi</span>
            </div>
            
            <div class="photo-container">
                @if ($jukir->foto)
                    <img src="{{ asset('storage/' . $jukir->foto) }}" alt="Foto">
                @else
                    <div class="photo-placeholder">
                        <svg style="width: 15mm; height: 15mm;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                @endif
            </div>

            <div class="name">{{ $jukir->nama_lengkap }}</div>
            <div class="role">Juru Parkir Resmi</div>

            <div class="info-grid">
                <div class="info-label">ID Jukir</div>
                <div class="info-value">: {{ $jukir->kode_jukir }}</div>

                <div class="info-label">Lokasi</div>
                <div class="info-value">: {{ \Illuminate\Support\Str::limit($jukir->lokasiParkir->nama_lokasi ?? '-', 20) }}</div>

                <div class="info-label">P. Jawab</div>
                <div class="info-value">: {{ $jukir->staf->name ?? '-' }}</div>
            </div>

            <div class="barcode-container flex items-center justify-between px-2 pt-1">
                <div class="text-left">
                    @php
                        $generator = new Picqer\Barcode\BarcodeGeneratorSVG();
                    @endphp
                    <div class="barcode-svg" style="width: 25mm; height: 7mm;">
                        {!! $generator->getBarcode($jukir->kode_jukir ?? 'UNKNOWN', $generator::TYPE_CODE_128, 1, 25) !!}
                    </div>
                    <div class="barcode-text" style="font-size: 6px;">{{ $jukir->kode_jukir }}</div>
                </div>

                <div class="qr-container" style="width: 12mm; height: 12mm; flex-shrink: 0;">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode($jukir->kode_jukir ?? $jukir->nik) }}" alt="QR Code" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
            </div>
        </div>
    </div>

</body>
</html>
