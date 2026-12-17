<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemetaan Awal & Disposisi Laporan Parkir - Dishub Jakarta Timur</title>

    <!-- PWA & Favicon -->
    <meta name="theme-color" content="#0B132B">
    <link rel="apple-touch-icon" href="/images/dishub-logo.png">

    <!-- Fonts: Uber Fonts & Plus Jakarta Sans -->
    <link rel="stylesheet" href="https://d1a3f4spazzrp4.cloudfront.net/kepler.gl/uber-fonts/4.0.0/superfine.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <!-- SheetJS for Client-side Excel (.xlsx / .xls / .csv) Parsing -->
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

    <style>
        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #0B132B;
            color: #ffffff;
        }

        #kepler-canvas {
            width: 100vw;
            height: 100vh;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1;
            background: #0B132B;
        }
        /* Dark Mode filter untuk OpenStreetMap agar tampil gelap ala Kepler tanpa perlu API Key */
        #kepler-canvas.kepler-dark-tiles .leaflet-tile-pane {
            filter: invert(100%) hue-rotate(180deg) brightness(92%) contrast(92%) saturate(75%);
        }

        /* Glassmorphism Panel Component */
        .glass-panel {
            background: rgba(11, 19, 43, 0.90);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 12px 30px -5px rgba(0, 0, 0, 0.6);
            border-radius: 14px;
            pointer-events: auto;
        }

        /* Top Executive Header Strip */
        .executive-header {
            position: absolute;
            top: 14px;
            left: 14px;
            z-index: 1100;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 7px 14px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 11px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
        .back-btn:hover {
            background: #2563EB;
            border-color: #3B82F6;
        }

        .header-title-box {
            display: flex;
            flex-direction: column;
        }
        .header-title {
            color: #ffffff;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: -0.01em;
            line-height: 1.2;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .header-subtitle {
            color: #94A3B8;
            font-size: 10px;
            font-weight: 600;
        }

        /* Top Right Action Controls */
        .top-action-bar {
            position: absolute;
            top: 14px;
            right: 14px;
            z-index: 1100;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 13px;
            border-radius: 11px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            border: none;
            outline: none;
        }
        .btn-excel {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #ffffff;
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .btn-excel:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(5, 150, 105, 0.6);
        }
        .btn-draw {
            background: linear-gradient(135deg, #4F46E5 0%, #3730A3 100%);
            color: #ffffff;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .btn-draw:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.6);
        }
        .btn-triage {
            background: rgba(245, 158, 11, 0.15);
            color: #FBBF24;
            border: 1px solid rgba(245, 158, 11, 0.35);
        }
        .btn-triage:hover {
            background: rgba(245, 158, 11, 0.25);
            color: #FDE68A;
        }
        .btn-toggle-kepler {
            background: rgba(255, 255, 255, 0.08);
            color: #E2E8F0;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        .btn-toggle-kepler:hover {
            background: rgba(255, 255, 255, 0.16);
            color: #ffffff;
        }

        /* KEPLER NATIVE LEFT SIDEBAR PANEL */
        .kepler-side-panel {
            position: absolute;
            top: 68px;
            left: 14px;
            bottom: 24px;
            width: 320px;
            z-index: 1000;
            background: #1E2430;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.7);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.25s ease;
        }
        .kepler-side-panel.collapsed {
            transform: translateX(-340px);
            opacity: 0;
            pointer-events: none;
        }

        .kepler-tab-nav {
            display: flex;
            background: #111722;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 4px;
            gap: 2px;
        }
        .kepler-tab-btn {
            flex: 1;
            padding: 8px 4px;
            font-size: 11px;
            font-weight: 700;
            color: #6A7485;
            background: none;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            transition: all 0.15s ease;
        }
        .kepler-tab-btn.active {
            background: #1E2430;
            color: #ffffff;
        }
        .kepler-tab-btn:hover { color: #CBD5E1; }

        .kepler-panel-body {
            flex: 1;
            overflow-y: auto;
            padding: 14px;
        }
        .kepler-tab-content { display: none; }
        .kepler-tab-content.active { display: block; }

        /* Right Floating Tool Bar (Kepler Toolbar) */
        .kepler-right-toolbar {
            position: absolute;
            top: 70px;
            right: 14px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .kepler-tool-btn {
            width: 38px;
            height: 38px;
            background: #1E2430;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 10px;
            color: #CBD5E1;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
            transition: all 0.15s ease;
        }
        .kepler-tool-btn:hover, .kepler-tool-btn.active {
            background: #2563EB;
            color: #ffffff;
            border-color: #3B82F6;
        }

        /* Bottom Floating Stats Bar */
        .bottom-stats-bar {
            position: absolute;
            bottom: 18px;
            left: 350px;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 16px;
            transition: left 0.3s ease;
        }
        .kepler-side-panel.collapsed ~ .bottom-stats-bar {
            left: 14px;
        }
        .stat-badge {
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .stat-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }
        .stat-label {
            font-size: 10px;
            font-weight: 600;
            color: #94A3B8;
            text-transform: uppercase;
        }
        .stat-val {
            font-size: 12px;
            font-weight: 800;
            color: #ffffff;
            font-family: monospace;
        }

        /* Drawing Mode HUD Overlay Bar */
        .drawing-hud-bar {
            position: absolute;
            top: 68px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2500;
            background: #1E1B4B;
            border: 2px solid #6366F1;
            border-radius: 14px;
            padding: 10px 18px;
            display: none;
            align-items: center;
            gap: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.7);
            color: #ffffff;
            animation: fadeInDown 0.25s ease;
        }
        .drawing-hud-bar.active { display: flex; }

        /* Modals & Drawers */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.75);
            z-index: 3000;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.25s ease;
            backdrop-filter: blur(6px);
            padding: 16px;
        }
        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        .modal-card {
            width: 720px;
            max-width: 95vw;
            max-height: 90vh;
            overflow-y: auto;
            background: #111722;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 18px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.8);
            transform: scale(0.96);
            transition: transform 0.25s ease;
        }
        .modal-overlay.active .modal-card { transform: scale(1); }

        .drawer-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 2000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            backdrop-filter: blur(4px);
        }
        .drawer-overlay.active { opacity: 1; visibility: visible; }
        .drawer-content {
            position: absolute;
            top: 0;
            right: 0;
            width: 460px;
            max-width: 92vw;
            height: 100vh;
            background: #111722;
            border-left: 1px solid rgba(255, 255, 255, 0.12);
            z-index: 2001;
            transform: translateX(100%);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            box-shadow: -15px 0 35px rgba(0, 0, 0, 0.7);
        }
        .drawer-overlay.active .drawer-content { transform: translateX(0); }

        /* Form Inputs Dark */
        .form-input-dark {
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border-radius: 9px;
            padding: 8px 12px;
            font-size: 12px;
            outline: none;
        }
        .form-input-dark:focus {
            border-color: #3B82F6;
            background: rgba(255, 255, 255, 0.08);
        }
        .form-select-dark {
            width: 100%;
            background: #1E2430;
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border-radius: 9px;
            padding: 8px 12px;
            font-size: 12px;
            outline: none;
        }

        .table-dark {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            text-align: left;
        }
        .table-dark th {
            background: #1E2430;
            color: #94A3B8;
            padding: 8px 10px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .table-dark td {
            padding: 8px 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            color: #CBD5E1;
        }

        .toast-notif {
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 5000;
            background: #059669;
            color: white;
            padding: 10px 20px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 10px 25px rgba(5, 150, 105, 0.4);
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: fadeInDown 0.3s ease;
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translate(-50%, -10px); }
            to { opacity: 1; transform: translate(-50%, 0); }
        }

        .pulse-marker-alert {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #EF4444;
            border: 3px solid #ffffff;
            box-shadow: 0 0 12px #EF4444;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 900;
            color: #fff;
            cursor: pointer;
            animation: pulse-ring 1.8s infinite;
        }
        .pulse-marker-done {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #6366F1;
            border: 2px solid #ffffff;
            box-shadow: 0 0 10px #6366F1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 800;
            color: #fff;
            cursor: pointer;
        }
        @keyframes pulse-ring {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { box-shadow: 0 0 0 14px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        .corridor-label {
            background: rgba(15, 23, 42, 0.95);
            border: 1px solid #6366F1;
            color: #C7D2FE;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 6px;
        }

        .dropzone {
            border: 2px dashed rgba(255, 255, 255, 0.2);
            border-radius: 14px;
            padding: 22px 16px;
            text-align: center;
            background: rgba(255, 255, 255, 0.02);
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .dropzone:hover, .dropzone.dragover {
            border-color: #10B981;
            background: rgba(16, 185, 129, 0.08);
        }
    </style>
</head>
<body>

    @if(session('success'))
    <div id="toastNotif" class="toast-notif">
        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
        <span>{{ session('success') }}</span>
    </div>
    <script>
        setTimeout(function() {
            var t = document.getElementById('toastNotif');
            if (t) { t.style.opacity = '0'; setTimeout(() => t.remove(), 400); }
        }, 4000);
    </script>
    @endif

    <!-- Fullscreen Map Canvas -->
    <div id="kepler-canvas"></div>

    <!-- Top Left Header -->
    <div class="executive-header glass-panel">
        <a href="{{ route('map.monitor') }}" class="back-btn" title="Kembali ke WebGIS Utama">
            <svg style="width: 13px; height: 13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            <span>WebGIS</span>
        </a>

        <div style="width: 1px; height: 20px; background: rgba(255, 255, 255, 0.15);"></div>

        <div class="header-title-box">
            <span class="header-title">
                <span>Pemetaan Awal Lokasi Parkir</span>
                <span style="font-size: 9px; padding: 2px 6px; border-radius: 5px; background: #2563EB; font-weight: 800;">DRAF</span>
            </span>
            <span class="header-subtitle">Unit Pengelola Perparkiran • Jakarta Timur</span>
        </div>
    </div>

    <!-- Top Right Action Controls -->
    <div class="top-action-bar">
        <!-- 1. Tombol ON / OFF Sistem Bawaan Kepler -->
        <button type="button" id="btnToggleKeplerPanel" class="btn-action btn-toggle-kepler glass-panel" title="Tampilkan / Sembunyikan Panel Kontrol Kepler Bawaan">
            <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" /></svg>
            <span>Sistem Kepler:</span>
            <span id="txtKeplerStatus" style="color: #34D399; font-weight: 800;">ON</span>
        </button>

        <!-- 2. Tombol Tarik Garis (Drawing Tool) -->
        <button type="button" id="btnStartDraw" class="btn-action btn-draw" title="Tarik garis / buat poligon draf koridor langsung di peta">
            <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
            <span>Tarik Garis Koridor</span>
        </button>

        <!-- 3. Tombol Upload Rekap Excel / CSV (Bulk Ingestion) -->
        <button type="button" id="btnOpenModalBulk" class="btn-action btn-excel" title="Upload rekap laporan banyak lokasi sekaligus via Excel atau CSV">
            <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            <span>Upload Rekap Excel (Bulk)</span>
        </button>

        <!-- 4. Tombol Buka Drawer Disposisi -->
        <button type="button" id="btnOpenDrawer" class="btn-action btn-triage glass-panel">
            <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
            <span>Draf Laporan ({{ $drafts->count() }})</span>
        </button>
    </div>

    <!-- HUD PENGINGAT MODE TARIK GARIS -->
    <div id="drawingHud" class="drawing-hud-bar">
        <div style="display: flex; align-items: center; gap: 8px;">
            <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: #818CF8; animation: pulse-ring 1.5s infinite;"></span>
            <span id="lblDrawingTarget" style="font-size: 12px; font-weight: 800;">Mode Tarik Garis Aktif:</span>
            <span style="font-size: 11px; color: #C7D2FE;">Klik sudut-sudut jalan / batas fisik parkiran. Dobel klik untuk selesai.</span>
        </div>

        <div style="display: flex; align-items: center; gap: 6px;">
            <span id="txtDrawLength" style="font-size: 11px; font-family: monospace; background: rgba(0,0,0,0.3); padding: 3px 7px; border-radius: 6px;">0 Titik</span>
            <button type="button" id="btnFinishDraw" style="padding: 5px 12px; background: #10B981; border: none; border-radius: 7px; color: white; font-size: 11px; font-weight: 800; cursor: pointer;">Selesai</button>
            <button type="button" id="btnCancelDraw" style="padding: 5px 10px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 7px; color: #E2E8F0; font-size: 11px; cursor: pointer;">Batal</button>
        </div>
    </div>

    <!-- KEPLER NATIVE LEFT SIDEBAR (ELEMEN BAWAAN ASLI KEPLER) -->
    <div id="keplerSidePanel" class="kepler-side-panel">
        <div class="kepler-tab-nav">
            <button type="button" class="kepler-tab-btn active" data-tab="tabLayers" title="Layer Spasial">
                <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                <span>Layers</span>
            </button>
            <button type="button" class="kepler-tab-btn" data-tab="tabFilters" title="Filter Data">
                <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                <span>Filters</span>
            </button>
            <button type="button" class="kepler-tab-btn" data-tab="tabBasemap" title="Base Map Style">
                <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" /></svg>
                <span>Base map</span>
            </button>
            <button type="button" class="kepler-tab-btn" data-tab="tabInteract" title="Interaksi">
                <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122" /></svg>
                <span>Interact</span>
            </button>
        </div>

        <div class="kepler-panel-body">
            <!-- TAB 1: LAYERS -->
            <div id="tabLayers" class="kepler-tab-content active">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <span style="font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase;">Daftar Layer Spasial</span>
                    <button type="button" onclick="document.getElementById('btnStartDraw').click()" style="padding: 3px 8px; font-size: 10px; font-weight: 700; background: rgba(79, 70, 229, 0.2); color: #A5B4FC; border: 1px solid rgba(79, 70, 229, 0.4); border-radius: 6px; cursor: pointer;">+ Tarik Garis</button>
                </div>

                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <!-- Layer 1: Titik Resmi -->
                    <div style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 8px; padding: 10px;">
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 11px; font-weight: 700; cursor: pointer;">
                                <input type="checkbox" id="chkOfficialPoints" checked style="accent-color: #059669;">
                                <span>Titik Resmi Dishub ({{ $lokasis->count() }})</span>
                            </label>
                            <span style="width: 8px; height: 8px; border-radius: 50%; background: #059669;"></span>
                        </div>
                    </div>

                    <!-- Layer 2: Draf Laporan Masuk -->
                    <div style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 8px; padding: 10px;">
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 11px; font-weight: 700; cursor: pointer;">
                                <input type="checkbox" id="chkDraftPoints" checked style="accent-color: #F59E0B;">
                                <span>Draf Laporan Rekap ({{ $drafts->count() }})</span>
                            </label>
                            <span style="font-size: 9px; padding: 1px 5px; border-radius: 4px; background: rgba(239, 68, 68, 0.2); color: #FCA5A5;">
                                {{ $drafts->whereNull('draf_polygon_koordinat')->count() }} Perlu Garis
                            </span>
                        </div>
                    </div>

                    <!-- Layer 3: Garis Koridor Hasil Tarik Garis -->
                    <div style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 8px; padding: 10px;">
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 11px; font-weight: 700; cursor: pointer;">
                                <input type="checkbox" id="chkDraftCorridors" checked style="accent-color: #6366F1;">
                                <span>Garis Koridor Ditarik ({{ $drafts->whereNotNull('draf_polygon_koordinat')->count() }})</span>
                            </label>
                            <span style="width: 8px; height: 8px; border-radius: 50%; background: #6366F1;"></span>
                        </div>
                    </div>

                    <!-- Layer 4: Zona Buffer Fasum -->
                    <div style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 8px; padding: 10px;">
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 11px; font-weight: 700; cursor: pointer;">
                                <input type="checkbox" id="chkBufferZones" checked style="accent-color: #06B6D4;">
                                <span>Zona Buffer Fasum (50m)</span>
                            </label>
                            <span style="width: 8px; height: 8px; border-radius: 50%; background: #06B6D4;"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: FILTERS -->
            <div id="tabFilters" class="kepler-tab-content">
                <span style="font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; display: block; margin-bottom: 12px;">Filter Spasial Data</span>
                <div style="display: flex; flex-direction: column; gap: 10px; font-size: 11px;">
                    <div>
                        <label style="display: block; color: #CBD5E1; margin-bottom: 4px; font-weight: 700;">Status Tarik Garis Koridor</label>
                        <select id="filterCorridorStatus" class="form-select-dark">
                            <option value="all">Semua Titik Draf Laporan</option>
                            <option value="needs_line">⚠️ Hanya yang Belum Ditarik Garis</option>
                            <option value="has_line">✅ Hanya yang Sudah Ada Garis</option>
                        </select>
                    </div>

                    <div>
                        <label style="display: block; color: #CBD5E1; margin-bottom: 4px; font-weight: 700;">Tipologi Tempat Parkir</label>
                        <select id="filterTipologi" class="form-select-dark">
                            <option value="all">Semua Tipologi</option>
                            <option value="tepi_jalan">Hanya Tepi Jalan (On-Street)</option>
                            <option value="pelataran_usaha">Hanya Pelataran Ruko/Minimarket</option>
                            <option value="dalam_gedung">Hanya Dalam Gedung (Off-Street)</option>
                        </select>
                    </div>

                    <div>
                        <label style="display: block; color: #CBD5E1; margin-bottom: 4px; font-weight: 700;">Status Penugasan Draf</label>
                        <select id="filterStatusAlur" class="form-select-dark">
                            <option value="all">Semua Status Draf</option>
                            <option value="draft_laporan">Hanya Belum Ditugaskan</option>
                            <option value="ditugaskan">Hanya Sudah Ditugaskan ke Staf</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- TAB 3: BASEMAP (KEPLER STYLES) -->
            <div id="tabBasemap" class="kepler-tab-content">
                <span style="font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; display: block; margin-bottom: 12px;">Map Style</span>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 14px;">
                    <button type="button" id="btnStyleDark" style="padding: 10px 6px; font-size: 10px; font-weight: 700; border-radius: 8px; border: 1px solid #3B82F6; background: #2563EB; color: white; cursor: pointer; text-align: center;">Dark Matter</button>
                    <button type="button" id="btnStyleSatellite" style="padding: 10px 6px; font-size: 10px; font-weight: 700; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.06); color: #CBD5E1; cursor: pointer; text-align: center;">Satellite HD</button>
                    <button type="button" id="btnStylePositron" style="padding: 10px 6px; font-size: 10px; font-weight: 700; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.06); color: #CBD5E1; cursor: pointer; text-align: center;">Positron Light</button>
                    <button type="button" id="btnStyleOsm" style="padding: 10px 6px; font-size: 10px; font-weight: 700; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.06); color: #CBD5E1; cursor: pointer; text-align: center;">OpenStreetMap</button>
                </div>
            </div>

            <!-- TAB 4: INTERACTION -->
            <div id="tabInteract" class="kepler-tab-content">
                <span style="font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; display: block; margin-bottom: 12px;">Pengaturan Interaksi</span>
                <p style="font-size: 11px; color: #94A3B8; line-height: 1.4;">
                    Admin dapat mengklik pin untuk melihat detail atau menarik garis koridor manual.
                </p>
            </div>
        </div>
    </div>

    <!-- Right Kepler Toolbar -->
    <div class="kepler-right-toolbar">
        <button type="button" class="kepler-tool-btn" onclick="document.getElementById('btnStartDraw').click()" title="Tarik Garis / Gambar Poligon">
            <svg style="width: 17px; height: 17px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
        </button>

        <button type="button" class="kepler-tool-btn" id="btnCenterJaktim" title="Pusatkan Kamera ke Jakarta Timur">
            <svg style="width: 17px; height: 17px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
        </button>
    </div>

    <!-- Bottom Floating Stats Bar -->
    <div class="bottom-stats-bar glass-panel">
        <div class="stat-badge">
            <span class="stat-dot" style="background: #059669; box-shadow: 0 0 8px #059669;"></span>
            <div><span class="stat-label">Titik Resmi</span><span class="stat-val" style="margin-left: 4px;">{{ $lokasis->count() }}</span></div>
        </div>

        <div style="width: 1px; height: 16px; background: rgba(255, 255, 255, 0.15);"></div>

        <div class="stat-badge">
            <span class="stat-dot" style="background: #EF4444; box-shadow: 0 0 8px #EF4444;"></span>
            <div><span class="stat-label">Perlu Ditarik Garis</span><span class="stat-val" style="margin-left: 4px; color: #FCA5A5;">{{ $drafts->whereNull('draf_polygon_koordinat')->count() }}</span></div>
        </div>

        <div style="width: 1px; height: 16px; background: rgba(255, 255, 255, 0.15);"></div>

        <div class="stat-badge">
            <span class="stat-dot" style="background: #6366F1; box-shadow: 0 0 8px #6366F1;"></span>
            <div><span class="stat-label">Garis Ditarik</span><span class="stat-val" style="margin-left: 4px; color: #C7D2FE;">{{ $drafts->whereNotNull('draf_polygon_koordinat')->count() }}</span></div>
        </div>

        <div style="width: 1px; height: 16px; background: rgba(255, 255, 255, 0.15);"></div>

        <div class="stat-badge">
            <span class="stat-dot" style="background: #3B82F6; box-shadow: 0 0 8px #3B82F6;"></span>
            <div><span class="stat-label">Ditugaskan Staf</span><span class="stat-val" style="margin-left: 4px;">{{ $drafts->where('status_alur', 'ditugaskan')->count() }}</span></div>
        </div>
    </div>

    <!-- MODAL 1: UPLOAD REKAP EXCEL / CSV (BULK INGESTION BANYAK LOKASI) -->
    <div id="modalBulkOverlay" class="modal-overlay">
        <div class="modal-card">
            <div style="padding: 16px 22px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <span style="font-size: 9px; font-weight: 800; background: #059669; color: white; padding: 2px 7px; border-radius: 5px; text-transform: uppercase;">Bulk Ingestion • Excel & CSV</span>
                    <h3 style="margin: 4px 0 0 0; font-size: 15px; font-weight: 800; color: #ffffff;">Import Rekap Laporan Banyak Lokasi Sekaligus</h3>
                </div>
                <button type="button" id="btnCloseModalBulk" style="background: none; border: none; color: #94A3B8; cursor: pointer; font-size: 20px;">✕</button>
            </div>

            <div style="padding: 20px 22px;">
                <div id="dropzoneExcel" class="dropzone" style="margin-bottom: 14px;">
                    <svg style="width: 36px; height: 36px; color: #10B981; margin: 0 auto 8px auto;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" /></svg>
                    <div style="font-size: 13px; font-weight: 700; color: #ffffff;">Tarik & Letakkan File Excel / CSV di sini</div>
                    <div style="font-size: 11px; color: #94A3B8; margin-top: 2px;">Format .xlsx, .xls, atau .csv. Titik akan diimpor dan siap ditarik garis manual oleh Admin.</div>
                    <input type="file" id="fileExcelInput" accept=".xlsx, .xls, .csv" style="display: none;">
                    <button type="button" onclick="document.getElementById('fileExcelInput').click()" style="margin-top: 10px; padding: 6px 14px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 8px; color: white; font-size: 11px; font-weight: 700; cursor: pointer;">
                        Pilih File dari Komputer
                    </button>
                </div>

                <div style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 10px; padding: 10px 14px; margin-bottom: 14px; font-size: 11px;">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <span style="font-weight: 700; color: #FBBF24;">Contoh Kolom Header:</span>
                        <button type="button" id="btnLoadSampleData" style="background: none; border: none; color: #60A5FA; font-weight: 700; cursor: pointer; text-decoration: underline;">
                            Isi dengan 5 Contoh Baris Laporan
                        </button>
                    </div>
                    <div style="color: #94A3B8; margin-top: 4px; font-family: monospace; font-size: 10px;">
                        Kolom: <strong>nama_lokasi | alamat | latitude | longitude | kategori (tepi_jalan / pelataran_usaha / dalam_gedung)</strong>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 14px;">
                    <div>
                        <label style="display: block; font-size: 10px; font-weight: 700; color: #94A3B8; text-transform: uppercase; margin-bottom: 4px;">Disposisikan Massal ke Staf (Opsional):</label>
                        <select id="bulkStafSelect" class="form-select-dark">
                            <option value="">-- Simpan Sebagai Draf Belum Ditugaskan --</option>
                            @foreach($stafs as $staf)
                                <option value="{{ $staf->id }}">{{ $staf->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-size: 10px; font-weight: 700; color: #94A3B8; text-transform: uppercase; margin-bottom: 4px;">Instruksi Default:</label>
                        <input type="text" id="bulkInstruksiInput" class="form-input-dark" value="Harap verifikasi langsung ke lokasi fisik sesuai batas garis koridor, dan rekam foto riil.">
                    </div>
                </div>

                <div id="boxPreviewTable" style="display: none;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                        <span style="font-size: 11px; font-weight: 800; color: #34D399;">
                            Hasil Pembacaan: <span id="txtCountDetected">0</span> Lokasi Siap Diimpor
                        </span>
                        <span style="font-size: 10px; color: #F59E0B;">Admin dapat menarik garis manual untuk tiap titik di peta</span>
                    </div>

                    <div style="max-height: 200px; overflow-y: auto; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px;">
                        <table class="table-dark">
                            <thead>
                                <tr><th>Nama Lokasi</th><th>Alamat</th><th>Tipologi</th><th>Lat, Lng</th></tr>
                            </thead>
                            <tbody id="previewTableBody"></tbody>
                        </table>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 10px; margin-top: 18px; padding-top: 12px; border-top: 1px solid rgba(255, 255, 255, 0.1);">
                    <button type="button" id="btnCancelModalBulk" style="padding: 8px 16px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 9px; color: #CBD5E1; font-size: 11px; font-weight: 700; cursor: pointer;">Batal</button>
                    <button type="button" id="btnSubmitBulk" disabled style="padding: 9px 20px; background: #059669; border: 1px solid #10B981; border-radius: 9px; color: white; font-size: 11px; font-weight: 800; cursor: pointer; opacity: 0.5;">
                        Import Semua Lokasi ke Sistem
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 2: SIMPAN / KONFIRMASI GARIS KORIDOR -->
    <div id="modalSaveDrawOverlay" class="modal-overlay">
        <div class="modal-card" style="width: 480px;">
            <div style="padding: 16px 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <span style="font-size: 9px; font-weight: 800; background: #6366F1; color: white; padding: 2px 7px; border-radius: 5px; text-transform: uppercase;">Drawing Tool</span>
                    <h3 id="txtModalSaveTitle" style="margin: 4px 0 0 0; font-size: 14px; font-weight: 800; color: #ffffff;">Simpan Garis Koridor Manual</h3>
                </div>
                <button type="button" id="btnCloseModalDraw" style="background: none; border: none; color: #94A3B8; cursor: pointer; font-size: 18px;">✕</button>
            </div>

            <div style="padding: 18px 20px;">
                <p style="font-size: 11px; color: #94A3B8; margin-top: 0; margin-bottom: 14px;">
                    Garis ditarik dengan <strong id="lblDrawCount" style="color: #ffffff;">0</strong> titik sudut. Estimasi luas: <strong id="lblDrawArea" style="color: #60A5FA;">0 m²</strong>.
                </p>

                <div id="boxTargetDraftAlert" style="display: none; background: rgba(99, 102, 241, 0.15); border: 1px solid rgba(99, 102, 241, 0.4); border-radius: 8px; padding: 10px; margin-bottom: 12px;">
                    <div style="font-size: 10px; font-weight: 800; color: #A5B4FC; text-transform: uppercase;">Menyimpan Garis untuk Titik:</div>
                    <div id="txtTargetDraftName" style="font-size: 12px; font-weight: 800; color: #ffffff; margin-top: 2px;">-</div>
                </div>

                <div id="boxFreeDrawOptions" style="display: flex; flex-direction: column; gap: 10px;">
                    <div>
                        <label style="display: block; font-size: 10px; font-weight: 700; color: #94A3B8; text-transform: uppercase; margin-bottom: 4px;">Nama Titik / Aduan:</label>
                        <input type="text" id="drawNamaInput" placeholder="Contoh: Bahu Jalan Tikungan Otista" class="form-input-dark">
                    </div>
                    <div>
                        <label style="display: block; font-size: 10px; font-weight: 700; color: #94A3B8; text-transform: uppercase; margin-bottom: 4px;">Alamat / Patokan:</label>
                        <input type="text" id="drawAlamatInput" placeholder="Jl. Raya..." class="form-input-dark">
                    </div>
                    <div>
                        <label style="display: block; font-size: 10px; font-weight: 700; color: #94A3B8; text-transform: uppercase; margin-bottom: 4px;">Tipologi Parkir:</label>
                        <select id="drawKategoriSelect" class="form-select-dark">
                            <option value="tepi_jalan" selected>Tepi / Bahu Jalan (On-Street)</option>
                            <option value="pelataran_usaha">Pelataran Usaha / Minimarket</option>
                            <option value="dalam_gedung">Dalam Gedung / Off-Street</option>
                        </select>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px; margin-top: 18px; padding-top: 12px; border-top: 1px solid rgba(255, 255, 255, 0.1);">
                    <button type="button" id="btnCancelModalDraw" style="padding: 7px 14px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 8px; color: #CBD5E1; font-size: 11px; cursor: pointer;">Batal</button>
                    <button type="button" id="btnConfirmSaveDraw" style="padding: 8px 18px; background: #4F46E5; border: 1px solid #6366F1; border-radius: 8px; color: white; font-size: 11px; font-weight: 800; cursor: pointer;">
                        Simpan Garis Koridor
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- DRAWER: DAFTAR DRAF LAPORAN & DISPOSISI -->
    <div id="drawerOverlay" class="drawer-overlay">
        <div class="drawer-content">
            <div style="padding: 16px 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <h3 style="margin: 0; font-size: 14px; font-weight: 800; color: #ffffff;">Draf Laporan Masuk (Alur 2)</h3>
                    <p style="margin: 2px 0 0 0; font-size: 11px; color: #94A3B8;">Tarik garis batas manual lalu disposisikan ke staf</p>
                </div>
                <button type="button" id="btnCloseDrawer" style="background: none; border: none; color: #94A3B8; cursor: pointer; font-size: 18px;">✕</button>
            </div>

            <div style="padding: 12px 20px 6px 20px;">
                <input type="text" id="inputSearchDraft" placeholder="Cari nama titik atau jalan..." class="form-input-dark">
            </div>

            <div style="padding: 12px 20px; overflow-y: auto; flex: 1;">
                @forelse($drafts as $draft)
                <div class="draft-card" id="drawerCard_{{ $draft->id }}" data-search="{{ strtolower($draft->nama_lokasi . ' ' . $draft->alamat) }}" data-has-line="{{ !empty($draft->draf_polygon_koordinat) ? 'yes' : 'no' }}" style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 12px; padding: 12px; margin-bottom: 12px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                        <span style="font-size: 9px; font-weight: 800; padding: 2px 6px; border-radius: 5px; text-transform: uppercase;
                            @if($draft->kategori_tempat_parkir == 'tepi_jalan') background: rgba(244, 63, 94, 0.2); color: #FDA4AF; border: 1px solid rgba(244, 63, 94, 0.4);
                            @elseif($draft->kategori_tempat_parkir == 'pelataran_usaha') background: rgba(245, 158, 11, 0.2); color: #FDE68A; border: 1px solid rgba(245, 158, 11, 0.4);
                            @else background: rgba(59, 130, 246, 0.2); color: #BFDBFE; border: 1px solid rgba(59, 130, 246, 0.4); @endif">
                            {{ $draft->kategori_label }}
                        </span>

                        <!-- Status Garis -->
                        @if(!empty($draft->draf_polygon_koordinat))
                            <span style="font-size: 10px; font-weight: 800; color: #818CF8; display: flex; align-items: center; gap: 4px;">
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #818CF8;"></span>
                                Garis Ditarik ({{ count($draft->draf_polygon_koordinat) }} sudut)
                            </span>
                        @else
                            <span style="font-size: 10px; font-weight: 800; color: #EF4444; display: flex; align-items: center; gap: 4px;">
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #EF4444;"></span>
                                Belum Ditarik Garis
                            </span>
                        @endif
                    </div>

                    <h4 style="margin: 0; font-size: 12px; font-weight: 800; color: #ffffff;">{{ $draft->nama_lokasi }}</h4>
                    <p style="margin: 3px 0 8px 0; font-size: 11px; color: #94A3B8; line-height: 1.3;">{{ $draft->alamat }}</p>

                    <!-- Status Petugas -->
                    <div style="font-size: 10px; color: #CBD5E1; margin-bottom: 8px;">
                        <strong>Petugas:</strong> {{ $draft->staf ? $draft->staf->name : 'Belum Ditugaskan' }}
                    </div>

                    <!-- Action Buttons -->
                    <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                        <button type="button" onclick="focusOnDraft({{ $draft->id }}, {{ $draft->latitude }}, {{ $draft->longitude }})" style="padding: 5px 9px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 7px; color: white; font-size: 10px; font-weight: 700; cursor: pointer;">
                            🎯 Fokus Peta
                        </button>

                        @if(empty($draft->draf_polygon_koordinat))
                            <button type="button" onclick="startDrawingForDraft({{ $draft->id }}, '{{ addslashes($draft->nama_lokasi) }}', {{ $draft->latitude }}, {{ $draft->longitude }})" style="padding: 5px 9px; background: #4F46E5; border: 1px solid #6366F1; border-radius: 7px; color: white; font-size: 10px; font-weight: 800; cursor: pointer;">
                                ✏️ Tarik Garis Manual
                            </button>
                        @else
                            <button type="button" onclick="startDrawingForDraft({{ $draft->id }}, '{{ addslashes($draft->nama_lokasi) }}', {{ $draft->latitude }}, {{ $draft->longitude }})" style="padding: 5px 9px; background: rgba(99, 102, 241, 0.25); border: 1px solid #6366F1; border-radius: 7px; color: #C7D2FE; font-size: 10px; font-weight: 700; cursor: pointer;" title="Gambar ulang garis koridor ini">
                                ✏️ Ubah Garis
                            </button>
                            <button type="button" onclick="deleteCorridor({{ $draft->id }}, '{{ addslashes($draft->nama_lokasi) }}')" style="padding: 5px 9px; background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.4); border-radius: 7px; color: #FCA5A5; font-size: 10px; font-weight: 700; cursor: pointer;" title="Hapus garis koridor ini">
                                🗑️ Hapus Garis
                            </button>
                        @endif

                        <button type="button" onclick="toggleAssignForm({{ $draft->id }})" style="padding: 5px 9px; background: #2563EB; border: 1px solid #3B82F6; border-radius: 7px; color: white; font-size: 10px; font-weight: 700; cursor: pointer;">
                            Disposisi
                        </button>
                    </div>

                    <!-- Inline Assign Form -->
                    <div id="assignForm_{{ $draft->id }}" style="display: none; margin-top: 10px; padding-top: 10px; border-top: 1px solid rgba(255,255,255,0.1);">
                        <form action="{{ route('map.kepler.assign', $draft->id) }}" method="POST">
                            @csrf
                            <label style="display: block; font-size: 10px; font-weight: 700; color: #94A3B8; margin-bottom: 4px;">Pilih Staf Lapangan:</label>
                            <select name="staf_id" required class="form-select-dark" style="margin-bottom: 6px;">
                                <option value="">-- Pilih Staf --</option>
                                @foreach($stafs as $staf)
                                    <option value="{{ $staf->id }}" {{ $draft->staf_id == $staf->id ? 'selected' : '' }}>{{ $staf->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" style="width: 100%; padding: 7px; background: #059669; border: 1px solid #10B981; border-radius: 8px; color: white; font-size: 11px; font-weight: 800; cursor: pointer;">
                                Kirim Tugas ke HP Staf
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <div style="text-align: center; padding: 30px 10px; color: #64748B; font-size: 12px;">
                    Belum ada draf laporan masuk.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const lokasisOfficial = @json($lokasis);
            const draftsData      = @json($drafts);
            const fasilitasData   = @json($fasilitas);
            const csrfToken       = '{{ csrf_token() }}';

            // Inisialisasi Leaflet
            const map = L.map('kepler-canvas', {
                zoomControl: false,
                attributionControl: false
            }).setView([-6.2250, 106.8850], 13);

            L.control.zoom({ position: 'bottomright' }).addTo(map);

            // Basemap Layers (100% Gratis Tanpa API Key)
            const mapContainer = document.getElementById('kepler-canvas');
            const tileDarkOsm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
            const tileSat = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19 });
            const tileEsriStreet = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19 });
            const tileOsm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 });

            // Aktifkan tema gelap default
            mapContainer.classList.add('kepler-dark-tiles');

            const styleButtons = {
                dark: document.getElementById('btnStyleDark'),
                sat: document.getElementById('btnStyleSatellite'),
                light: document.getElementById('btnStylePositron'),
                osm: document.getElementById('btnStyleOsm')
            };

            let currentTile = tileDarkOsm;
            function switchTile(newTile, isDark, activeKey) {
                map.removeLayer(currentTile);
                map.addLayer(newTile);
                currentTile = newTile;

                if (isDark) mapContainer.classList.add('kepler-dark-tiles');
                else mapContainer.classList.remove('kepler-dark-tiles');

                Object.keys(styleButtons).forEach(k => {
                    const btn = styleButtons[k];
                    if (k === activeKey) {
                        btn.style.background = '#2563EB';
                        btn.style.borderColor = '#3B82F6';
                        btn.style.color = '#ffffff';
                    } else {
                        btn.style.background = 'rgba(255,255,255,0.06)';
                        btn.style.borderColor = 'rgba(255,255,255,0.2)';
                        btn.style.color = '#CBD5E1';
                    }
                });
            }

            styleButtons.dark.addEventListener('click', () => switchTile(tileDarkOsm, true, 'dark'));
            styleButtons.sat.addEventListener('click', () => switchTile(tileSat, false, 'sat'));
            styleButtons.light.addEventListener('click', () => switchTile(tileEsriStreet, false, 'light'));
            styleButtons.osm.addEventListener('click', () => switchTile(tileOsm, false, 'osm'));

            // Layer Groups
            const layerOfficialPoints = L.layerGroup().addTo(map);
            const layerDraftPoints    = L.layerGroup().addTo(map);
            const layerDraftCorridors = L.layerGroup().addTo(map);
            const layerBufferZones    = L.layerGroup().addTo(map);

            window.draftMarkersMap = {};
            window.corridorLayersMap = {};

            // 1. RENDER TITIK RESMI DISHUB
            lokasisOfficial.forEach(function (loc) {
                if (!loc.latitude || !loc.longitude) return;

                let color = '#2563EB';
                let alertBadge = 'Normal';
                if (loc.rekomendasi_topsis === 'penertiban_segera') { color = '#E11D48'; alertBadge = 'Prioritas 1: Penertiban'; }
                else if (loc.rekomendasi_topsis === 'pengawasan_berkala') { color = '#F59E0B'; alertBadge = 'Prioritas 2: Pengawasan'; }
                else if (loc.rekomendasi_topsis === 'rekomendasi_mitra') { color = '#059669'; alertBadge = 'Prioritas 3: Mitra'; }

                const m = L.circleMarker([loc.latitude, loc.longitude], {
                    radius: 8,
                    fillColor: color,
                    color: '#ffffff',
                    weight: 2,
                    opacity: 0.9,
                    fillOpacity: 0.85
                });

                m.bindPopup(`
                    <div style="font-size: 11px;">
                        <span style="font-size: 9px; font-weight: 800; padding: 2px 6px; border-radius: 4px; background: ${color}; color: white;">${alertBadge}</span>
                        <h4 style="margin: 6px 0 2px 0; font-size: 13px; font-weight: 800; color: #fff;">${loc.nama_lokasi}</h4>
                        <p style="margin: 0 0 6px 0; color: #94A3B8; font-size: 10px;">${loc.alamat || '-'}</p>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4px; font-size: 10px; background: rgba(255,255,255,0.06); padding: 6px; border-radius: 6px;">
                            <div><strong>Kapasitas:</strong> ${loc.kapasitas} SRP</div>
                            <div><strong>Tipologi:</strong> ${loc.kategori_label || '-'}</div>
                            <div><strong>Skor TOPSIS:</strong> ${loc.skor_topsis ? Number(loc.skor_topsis).toFixed(3) : '-'}</div>
                            <div><strong>Status Buffer:</strong> ${loc.is_violating_buffer ? '⚠️ Melanggar' : '✅ Aman'}</div>
                        </div>
                    </div>
                `);
                layerOfficialPoints.addLayer(m);
            });

            // 2. RENDER ZONA BUFFER FASUM (50M)
            fasilitasData.forEach(function (fasum) {
                if (!fasum.latitude || !fasum.longitude) return;
                const bufferCircle = L.circle([fasum.latitude, fasum.longitude], {
                    radius: fasum.radius_buffer_meter || 50,
                    color: '#06B6D4',
                    weight: 1.5,
                    fillColor: '#06B6D4',
                    fillOpacity: 0.12,
                    dashArray: '4, 4'
                });
                bufferCircle.bindTooltip(`Fasum: ${fasum.nama_fasilitas} (Buffer 50m)`, { sticky: true, className: 'corridor-label' });
                layerBufferZones.addLayer(bufferCircle);
            });

            // 3. RENDER DRAF LAPORAN & GARIS MANUAL CORRIDORS
            draftsData.forEach(function (draft) {
                if (!draft.latitude || !draft.longitude) return;

                const hasLine = draft.draf_polygon_koordinat && Array.isArray(draft.draf_polygon_koordinat) && draft.draf_polygon_koordinat.length >= 3;

                // Icon: Merah berkedip jika belum ditarik garis, Indigo jika sudah
                const draftIcon = L.divIcon({
                    className: 'custom-draft-icon',
                    html: hasLine
                        ? `<div class="pulse-marker-done" title="Garis Ditarik: ${draft.nama_lokasi}">✓</div>`
                        : `<div class="pulse-marker-alert" title="Perlu Ditarik Garis: ${draft.nama_lokasi}">!</div>`,
                    iconSize: [24, 24],
                    iconAnchor: [12, 12]
                });

                const draftMarker = L.marker([draft.latitude, draft.longitude], { icon: draftIcon });
                draftMarker.draftId = draft.id;
                window.draftMarkersMap[draft.id] = draftMarker;

                let actionBtns = '';
                if (!hasLine) {
                    actionBtns = `
                        <button onclick="startDrawingForDraft(${draft.id}, '${draft.nama_lokasi.replace(/'/g, "\\'")}', ${draft.latitude}, ${draft.longitude})" style="width: 100%; padding: 7px; background: #4F46E5; border: 1px solid #6366F1; border-radius: 6px; color: white; font-size: 11px; font-weight: 800; cursor: pointer; margin-bottom: 6px;">
                            ✏️ Tarik Garis Koridor Manual
                        </button>
                    `;
                } else {
                    actionBtns = `
                        <div style="display: flex; gap: 4px; margin-bottom: 6px;">
                            <button onclick="startDrawingForDraft(${draft.id}, '${draft.nama_lokasi.replace(/'/g, "\\'")}', ${draft.latitude}, ${draft.longitude})" style="flex: 1; padding: 6px; background: rgba(99, 102, 241, 0.25); border: 1px solid #6366F1; border-radius: 6px; color: #C7D2FE; font-size: 10px; font-weight: 700; cursor: pointer;">
                                ✏️ Gambar Ulang
                            </button>
                            <button onclick="deleteCorridor(${draft.id}, '${draft.nama_lokasi.replace(/'/g, "\\'")}')" style="flex: 1; padding: 6px; background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.4); border-radius: 6px; color: #FCA5A5; font-size: 10px; font-weight: 700; cursor: pointer;">
                                🗑️ Hapus Garis
                            </button>
                        </div>
                    `;
                }

                draftMarker.bindPopup(`
                    <div style="font-size: 11px; min-width: 230px;">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;">
                            <span style="font-size: 9px; font-weight: 800; padding: 2px 6px; border-radius: 4px; ${hasLine ? 'background: #6366F1; color: white;' : 'background: #EF4444; color: white;'}">
                                ${hasLine ? 'Garis Ditarik' : '⚠️ Perlu Ditarik Garis'}
                            </span>
                            <span style="font-size: 9px; color: #94A3B8;">#${draft.id}</span>
                        </div>
                        <h4 style="margin: 4px 0 2px 0; font-size: 13px; font-weight: 800; color: #fff;">${draft.nama_lokasi}</h4>
                        <p style="margin: 0 0 6px 0; color: #CBD5E1; font-size: 10px;">${draft.alamat || '-'}</p>
                        <div style="background: rgba(255,255,255,0.06); padding: 6px; border-radius: 6px; margin-bottom: 8px; font-size: 10px;">
                            <div><strong>Tipologi:</strong> ${draft.kategori_label || '-'}</div>
                            <div><strong>Petugas:</strong> ${draft.staf ? draft.staf.name : 'Belum Ditugaskan'}</div>
                        </div>
                        ${actionBtns}
                        <button onclick="toggleAssignForm(${draft.id}); openDrawer();" style="width: 100%; padding: 6px; background: #2563EB; border: 1px solid #3B82F6; border-radius: 6px; color: white; font-size: 10px; font-weight: 800; cursor: pointer;">
                            Disposisikan ke Staf
                        </button>
                    </div>
                `);
                layerDraftPoints.addLayer(draftMarker);

                // Poligon Garis Koridor jika sudah ada
                if (hasLine) {
                    const corridorPoly = L.polygon(draft.draf_polygon_koordinat, {
                        color: '#6366F1',
                        weight: 2.5,
                        dashArray: '6, 6',
                        fillColor: '#818CF8',
                        fillOpacity: 0.25
                    });

                    corridorPoly.bindTooltip(`Garis Koridor: ${draft.nama_lokasi}`, { sticky: true, className: 'corridor-label' });
                    corridorPoly.on('click', () => draftMarker.openPopup());
                    layerDraftCorridors.addLayer(corridorPoly);
                    window.corridorLayersMap[draft.id] = corridorPoly;
                }
            });

            // Layer Checkboxes in Kepler Sidebar
            document.getElementById('chkOfficialPoints').addEventListener('change', (e) => e.target.checked ? map.addLayer(layerOfficialPoints) : map.removeLayer(layerOfficialPoints));
            document.getElementById('chkDraftPoints').addEventListener('change', (e) => e.target.checked ? map.addLayer(layerDraftPoints) : map.removeLayer(layerDraftPoints));
            document.getElementById('chkDraftCorridors').addEventListener('change', (e) => e.target.checked ? map.addLayer(layerDraftCorridors) : map.removeLayer(layerDraftCorridors));
            document.getElementById('chkBufferZones').addEventListener('change', (e) => e.target.checked ? map.addLayer(layerBufferZones) : map.removeLayer(layerBufferZones));

            // FILTER: FILTER BY STATUS GARIS & TIPOLOGI
            const filterCorridorStatus = document.getElementById('filterCorridorStatus');
            const filterTipologi       = document.getElementById('filterTipologi');
            const filterStatusAlur     = document.getElementById('filterStatusAlur');

            function applyFilters() {
                const corrFilter = filterCorridorStatus.value;
                const cards = document.querySelectorAll('.draft-card');

                cards.forEach(card => {
                    const hasLine = card.getAttribute('data-has-line');
                    let show = true;
                    if (corrFilter === 'needs_line' && hasLine !== 'no') show = false;
                    if (corrFilter === 'has_line' && hasLine !== 'yes') show = false;
                    card.style.display = show ? 'block' : 'none';
                });
            }

            filterCorridorStatus.addEventListener('change', applyFilters);

            // TOMBOL ON / OFF SISTEM BAWAAN KEPLER (TOGGLE PANEL)
            const keplerSidePanel     = document.getElementById('keplerSidePanel');
            const btnToggleKeplerPanel = document.getElementById('btnToggleKeplerPanel');
            const txtKeplerStatus      = document.getElementById('txtKeplerStatus');
            let keplerPanelVisible     = true;

            btnToggleKeplerPanel.addEventListener('click', function() {
                keplerPanelVisible = !keplerPanelVisible;
                if (keplerPanelVisible) {
                    keplerSidePanel.classList.remove('collapsed');
                    txtKeplerStatus.innerText = "ON";
                    txtKeplerStatus.style.color = "#34D399";
                } else {
                    keplerSidePanel.classList.add('collapsed');
                    txtKeplerStatus.innerText = "OFF";
                    txtKeplerStatus.style.color = "#F87171";
                }
            });

            // Kepler Tabs (Layers, Filters, Base map, Interact)
            const tabBtns = document.querySelectorAll('.kepler-tab-btn');
            tabBtns.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    tabBtns.forEach(b => b.classList.remove('active'));
                    document.querySelectorAll('.kepler-tab-content').forEach(c => c.classList.remove('active'));
                    btn.classList.add('active');
                    const target = btn.getAttribute('data-tab');
                    const content = document.getElementById(target);
                    if (content) content.classList.add('active');
                });
            });

            // FITUR DRAWING: ADMIN TARIK GARIS SECARA MANUAL
            let isDrawing = false;
            let drawPoints = [];
            let drawPolyline = null;
            let drawMarkers = [];
            let currentTargetDraftId = null;
            let currentTargetDraftName = null;

            const drawingHud = document.getElementById('drawingHud');
            const lblDrawingTarget = document.getElementById('lblDrawingTarget');
            const btnStartDraw = document.getElementById('btnStartDraw');
            const btnFinishDraw = document.getElementById('btnFinishDraw');
            const btnCancelDraw = document.getElementById('btnCancelDraw');
            const txtDrawLength = document.getElementById('txtDrawLength');

            // 1. Tarik Garis Bebas (Tanpa Target Spesifik)
            btnStartDraw.addEventListener('click', function() {
                startDrawingMode(null, null);
            });

            // 2. Tarik Garis Terfokus untuk Draf Tertentu
            window.startDrawingForDraft = function(id, name, lat, lng) {
                window.closeDrawer();
                map.flyTo([lat, lng], 18, { duration: 1.0 });

                // Hapus poligon lama di peta sementara jika sedang digambar ulang
                if (window.corridorLayersMap[id]) {
                    map.removeLayer(window.corridorLayersMap[id]);
                }

                setTimeout(() => {
                    startDrawingMode(id, name);
                }, 1050);
            };

            function startDrawingMode(draftId, draftName) {
                isDrawing = true;
                drawPoints = [];
                currentTargetDraftId = draftId;
                currentTargetDraftName = draftName;

                if (draftId && draftName) {
                    lblDrawingTarget.innerText = `Menarik Garis untuk: "${draftName}"`;
                } else {
                    lblDrawingTarget.innerText = `Mode Tarik Garis Bebas:`;
                }

                drawingHud.classList.add('active');
                map.getContainer().style.cursor = 'crosshair';
                txtDrawLength.innerText = '0 Titik';
            }

            function cancelDrawingMode() {
                isDrawing = false;
                drawingHud.classList.remove('active');
                map.getContainer().style.cursor = '';
                if (drawPolyline) map.removeLayer(drawPolyline);
                drawMarkers.forEach(m => map.removeLayer(m));
                drawPoints = [];
                drawMarkers = [];
                drawPolyline = null;
                currentTargetDraftId = null;
                currentTargetDraftName = null;
            }

            btnCancelDraw.addEventListener('click', cancelDrawingMode);

            map.on('click', function(e) {
                if (!isDrawing) return;

                const lat = e.latlng.lat;
                const lng = e.latlng.lng;
                drawPoints.push([lat, lng]);

                const marker = L.circleMarker([lat, lng], {
                    radius: 5,
                    color: '#6366F1',
                    fillColor: '#818CF8',
                    fillOpacity: 1
                }).addTo(map);
                drawMarkers.push(marker);

                if (drawPoints.length >= 2) {
                    if (drawPolyline) map.removeLayer(drawPolyline);
                    drawPolyline = L.polyline(drawPoints, {
                        color: '#818CF8',
                        weight: 3,
                        dashArray: '6, 6'
                    }).addTo(map);
                }

                txtDrawLength.innerText = `${drawPoints.length} Sudut`;
            });

            map.on('dblclick', function(e) {
                if (isDrawing && drawPoints.length >= 3) {
                    L.DomEvent.stop(e);
                    finishDrawing();
                }
            });

            btnFinishDraw.addEventListener('click', finishDrawing);

            function finishDrawing() {
                if (drawPoints.length < 3) {
                    alert('Silakan klik minimal 3 titik sudut pada peta untuk membentuk koridor pemetaan lahan parkir!');
                    return;
                }

                // Hitung estimasi luas Shoelace
                let area = 0;
                const R = 6371000;
                const meanLat = drawPoints.reduce((s, p) => s + p[0], 0) / drawPoints.length;
                const radMeanLat = meanLat * Math.PI / 180;
                const coords = drawPoints.map(p => [
                    R * (p[1] * Math.PI / 180) * Math.cos(radMeanLat),
                    R * (p[0] * Math.PI / 180)
                ]);
                for (let i = 0; i < coords.length; i++) {
                    const j = (i + 1) % coords.length;
                    area += coords[i][0] * coords[j][1] - coords[j][0] * coords[i][1];
                }
                const areaM2 = Math.round(Math.abs(area) / 2);

                document.getElementById('lblDrawCount').innerText = `${drawPoints.length} Sudut`;
                document.getElementById('lblDrawArea').innerText = `±${areaM2} m²`;

                // Jika sudah ada target draft, simpan langsung atau konfirmasi
                if (currentTargetDraftId) {
                    document.getElementById('txtModalSaveTitle').innerText = 'Simpan Garis untuk Draf #' + currentTargetDraftId;
                    document.getElementById('boxTargetDraftAlert').style.display = 'block';
                    document.getElementById('txtTargetDraftName').innerText = currentTargetDraftName;
                    document.getElementById('boxFreeDrawOptions').style.display = 'none';
                } else {
                    document.getElementById('txtModalSaveTitle').innerText = 'Simpan Garis sebagai Draf Baru';
                    document.getElementById('boxTargetDraftAlert').style.display = 'none';
                    document.getElementById('boxFreeDrawOptions').style.display = 'flex';
                }

                document.getElementById('modalSaveDrawOverlay').classList.add('active');
            }

            document.getElementById('btnCloseModalDraw').addEventListener('click', () => document.getElementById('modalSaveDrawOverlay').classList.remove('active'));
            document.getElementById('btnCancelModalDraw').addEventListener('click', () => document.getElementById('modalSaveDrawOverlay').classList.remove('active'));

            document.getElementById('btnConfirmSaveDraw').addEventListener('click', function() {
                const payload = {
                    _token: csrfToken,
                    polygon_koordinat: drawPoints,
                    draft_id: currentTargetDraftId,
                    nama_lokasi: document.getElementById('drawNamaInput').value,
                    alamat: document.getElementById('drawAlamatInput').value,
                    kategori_tempat_parkir: document.getElementById('drawKategoriSelect').value
                };

                fetch('{{ route("map.kepler.save-custom-corridor") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload)
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        alert(res.message);
                        window.location.reload();
                    } else {
                        alert('Gagal: ' + res.message);
                    }
                })
                .catch(err => alert('Terjadi kesalahan koneksi server: ' + err.message));
            });

            // HAPUS GARIS KORIDOR (KEMBALI KE STATUS BELUM DITARIK GARIS)
            window.deleteCorridor = function(id, name) {
                if (!confirm(`Hapus garis koridor untuk "${name}"? Titik akan kembali berstatus 'Belum Ditarik Garis'.`)) {
                    return;
                }

                fetch(`/map-kepler/${id}/delete-corridor`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        alert(res.message);
                        window.location.reload();
                    } else {
                        alert('Gagal: ' + res.message);
                    }
                })
                .catch(err => alert('Error: ' + err.message));
            };

            // UPLOAD REKAP EXCEL / CSV (BULK INGESTION BANYAK LOKASI)
            const modalBulkOverlay    = document.getElementById('modalBulkOverlay');
            const btnOpenModalBulk    = document.getElementById('btnOpenModalBulk');
            const btnCloseModalBulk   = document.getElementById('btnCloseModalBulk');
            const btnCancelModalBulk  = document.getElementById('btnCancelModalBulk');
            const fileExcelInput      = document.getElementById('fileExcelInput');
            const dropzoneExcel       = document.getElementById('dropzoneExcel');
            const boxPreviewTable     = document.getElementById('boxPreviewTable');
            const previewTableBody    = document.getElementById('previewTableBody');
            const txtCountDetected    = document.getElementById('txtCountDetected');
            const btnSubmitBulk       = document.getElementById('btnSubmitBulk');
            let parsedExcelRows       = [];

            btnOpenModalBulk.addEventListener('click', () => modalBulkOverlay.classList.add('active'));
            function closeBulkModal() { modalBulkOverlay.classList.remove('active'); }
            btnCloseModalBulk.addEventListener('click', closeBulkModal);
            btnCancelModalBulk.addEventListener('click', closeBulkModal);

            dropzoneExcel.addEventListener('dragover', (e) => { e.preventDefault(); dropzoneExcel.classList.add('dragover'); });
            dropzoneExcel.addEventListener('dragleave', () => dropzoneExcel.classList.remove('dragover'));
            dropzoneExcel.addEventListener('drop', function(e) {
                e.preventDefault();
                dropzoneExcel.classList.remove('dragover');
                if (e.dataTransfer.files.length) handleExcelFile(e.dataTransfer.files[0]);
            });
            fileExcelInput.addEventListener('change', function(e) {
                if (e.target.files.length) handleExcelFile(e.target.files[0]);
            });

            function handleExcelFile(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const data = new Uint8Array(e.target.result);
                    const workbook = XLSX.read(data, { type: 'array' });
                    const sheetName = workbook.SheetNames[0];
                    const sheet = workbook.Sheets[sheetName];
                    const json = XLSX.utils.sheet_to_json(sheet, { header: 1 });
                    processRawExcelRows(json);
                };
                reader.readAsArrayBuffer(file);
            }

            function processRawExcelRows(rows) {
                if (!rows || rows.length < 2) {
                    alert('File Excel/CSV tidak memiliki baris data.');
                    return;
                }

                const header = rows[0].map(h => String(h || '').toLowerCase().trim());
                let idxNama = -1, idxAlamat = -1, idxLat = -1, idxLng = -1, idxKategori = -1;

                header.forEach((h, i) => {
                    if (h.includes('nama') || h.includes('lokasi') || h.includes('titik') || h.includes('landmark')) idxNama = i;
                    else if (h.includes('alamat') || h.includes('jalan')) idxAlamat = i;
                    else if (h.includes('lat') || h.includes('latitude') || h.includes('garis lintang')) idxLat = i;
                    else if (h.includes('lng') || h.includes('lon') || h.includes('longitude') || h.includes('garis bujur')) idxLng = i;
                    else if (h.includes('kategori') || h.includes('tipe') || h.includes('jenis')) idxKategori = i;
                });

                if (idxLat === -1 || idxLng === -1) {
                    for (let c = 0; c < rows[1].length; c++) {
                        const val = parseFloat(rows[1][c]);
                        if (!isNaN(val)) {
                            if (val >= -7 && val <= -5) idxLat = c;
                            if (val >= 105 && val <= 108) idxLng = c;
                        }
                    }
                }
                if (idxNama === -1) idxNama = 0;
                if (idxAlamat === -1) idxAlamat = 1;

                parsedExcelRows = [];
                for (let r = 1; r < rows.length; r++) {
                    const row = rows[r];
                    if (!row || !row[idxNama]) continue;

                    const nama = String(row[idxNama] || '').trim();
                    const alamat = idxAlamat !== -1 && row[idxAlamat] ? String(row[idxAlamat]).trim() : nama;
                    const lat = parseFloat(row[idxLat]);
                    const lng = parseFloat(row[idxLng]);
                    const kat = idxKategori !== -1 && row[idxKategori] ? String(row[idxKategori]).trim() : 'tepi_jalan';

                    if (!isNaN(lat) && !isNaN(lng)) {
                        parsedExcelRows.push({
                            nama_lokasi: nama,
                            alamat: alamat,
                            latitude: lat,
                            longitude: lng,
                            kategori: kat
                        });
                    }
                }

                renderPreviewTable(parsedExcelRows);
            }

            function renderPreviewTable(items) {
                previewTableBody.innerHTML = '';
                txtCountDetected.innerText = items.length;

                if (items.length === 0) {
                    alert('Tidak ada baris koordinat valid yang dapat dibaca.');
                    btnSubmitBulk.setAttribute('disabled', 'disabled');
                    btnSubmitBulk.style.opacity = '0.5';
                    boxPreviewTable.style.display = 'none';
                    return;
                }

                items.slice(0, 15).forEach(item => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td style="font-weight: 700; color: #fff;">${item.nama_lokasi}</td>
                        <td>${item.alamat}</td>
                        <td><span style="font-size: 9px; padding: 1px 5px; border-radius: 4px; background: rgba(255,255,255,0.08);">${item.kategori}</span></td>
                        <td style="font-family: monospace; font-size: 10px;">${item.latitude.toFixed(5)}, ${item.longitude.toFixed(5)}</td>
                    `;
                    previewTableBody.appendChild(tr);
                });

                boxPreviewTable.style.display = 'block';
                btnSubmitBulk.removeAttribute('disabled');
                btnSubmitBulk.style.opacity = '1';
            }

            // 5 Contoh Data Rekap Laporan
            document.getElementById('btnLoadSampleData').addEventListener('click', function() {
                const sampleRows = [
                    ['nama_lokasi', 'alamat', 'latitude', 'longitude', 'kategori'],
                    ['Aduan CRM #1101: Bahu Jalan Tikungan Otista Raya', 'Jl. Otto Iskandardinata No. 55', -6.223400, 106.871200, 'tepi_jalan'],
                    ['Pelataran Indomaret Fresh Raden Inten', 'Jl. Radin Inten II No. 18, Duren Sawit', -6.229500, 106.908200, 'pelataran_usaha'],
                    ['Bahu Jalan Depan RS Premier Jatinegara', 'Jl. Jatinegara Timur No. 85', -6.216312, 106.870421, 'tepi_jalan'],
                    ['Parkir Liar Sekitar Pintu Stasiun Cakung', 'Jl. Stasiun Cakung, Pulogebang', -6.219800, 106.953400, 'tepi_jalan'],
                    ['Pelataran Ruko Sentra Bisnis Pulogadung', 'Jl. Raya Bekasi KM 21', -6.192300, 106.912500, 'pelataran_usaha']
                ];
                processRawExcelRows(sampleRows);
            });

            // Submit Bulk Excel ke Backend
            btnSubmitBulk.addEventListener('click', function() {
                if (parsedExcelRows.length === 0) return;

                btnSubmitBulk.innerText = 'Mengimpor ' + parsedExcelRows.length + ' Lokasi...';
                btnSubmitBulk.setAttribute('disabled', 'disabled');

                const payload = {
                    _token: csrfToken,
                    rows: parsedExcelRows,
                    staf_id: document.getElementById('bulkStafSelect').value,
                    instruksi_verifikasi: document.getElementById('bulkInstruksiInput').value
                };

                fetch('{{ route("map.kepler.import-batch") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload)
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        alert(res.message);
                        window.location.reload();
                    } else {
                        alert('Gagal: ' + res.message);
                        btnSubmitBulk.innerText = 'Import Semua Lokasi ke Sistem';
                        btnSubmitBulk.removeAttribute('disabled');
                    }
                })
                .catch(err => {
                    alert('Terjadi kesalahan import: ' + err.message);
                    btnSubmitBulk.innerText = 'Import Semua Lokasi ke Sistem';
                    btnSubmitBulk.removeAttribute('disabled');
                });
            });

            // Right Toolbar Actions
            document.getElementById('btnCenterJaktim').addEventListener('click', () => map.flyTo([-6.2250, 106.8850], 13));
            
            // Drawer Logic
            const btnOpenDrawer  = document.getElementById('btnOpenDrawer');
            const btnCloseDrawer = document.getElementById('btnCloseDrawer');
            const drawerOverlay  = document.getElementById('drawerOverlay');

            window.openDrawer = () => drawerOverlay.classList.add('active');
            window.closeDrawer = () => drawerOverlay.classList.remove('active');

            btnOpenDrawer.addEventListener('click', window.openDrawer);
            btnCloseDrawer.addEventListener('click', window.closeDrawer);
            drawerOverlay.addEventListener('click', (e) => { if (e.target === drawerOverlay) window.closeDrawer(); });

            document.getElementById('inputSearchDraft').addEventListener('input', function(e) {
                const q = e.target.value.toLowerCase().trim();
                document.querySelectorAll('.draft-card').forEach(card => {
                    const txt = card.getAttribute('data-search') || '';
                    card.style.display = txt.includes(q) ? 'block' : 'none';
                });
            });

            // Global Helpers
            window.focusOnDraft = function(id, lat, lng) {
                map.flyTo([lat, lng], 18, { duration: 1.2 });
                window.closeDrawer();
                setTimeout(() => {
                    if (window.draftMarkersMap[id]) window.draftMarkersMap[id].openPopup();
                }, 1300);
            };

            window.toggleAssignForm = function(id) {
                const el = document.getElementById('assignForm_' + id);
                if (el) el.style.display = el.style.display === 'none' ? 'block' : 'none';
            };
        });
    </script>
</body>
</html>
