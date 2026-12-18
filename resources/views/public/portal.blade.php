<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal Informasi Parkir Resmi - UPP Dishub DKI Jakarta Timur</title>

    <!-- PWA Meta -->
    <meta name="theme-color" content="#1A449C">
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/png" sizes="192x192" href="/images/icons/icon-192x192.png">

    <!-- Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; }
        .hero-civic-bg {
            background: radial-gradient(circle at 80% 35%, rgba(59, 130, 246, 0.14) 0%, rgba(237, 244, 252, 0.92) 45%, #F8FBFF 100%);
        }
        .suwon-banner {
            background: radial-gradient(circle at 20% 20%, #2563EB 0%, #1A449C 55%, #0F2964 100%);
        }
        .bg-dot-civic {
            background-color: #F8FBFF;
            background-image:
                radial-gradient(at 15% 20%, rgba(59, 130, 246, 0.10) 0px, transparent 48%),
                radial-gradient(at 88% 82%, rgba(14, 165, 233, 0.11) 0px, transparent 46%),
                radial-gradient(rgba(26, 68, 156, 0.09) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 22px 22px;
        }
        .bg-grid-civic {
            background-color: #F1F6FD;
            background-image:
                linear-gradient(to right, rgba(26, 68, 156, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(26, 68, 156, 0.05) 1px, transparent 1px),
                radial-gradient(at 85% 15%, rgba(37, 99, 235, 0.10) 0px, transparent 50%),
                radial-gradient(at 10% 90%, rgba(6, 182, 212, 0.08) 0px, transparent 50%);
            background-size: 36px 36px, 36px 36px, 100% 100%, 100% 100%;
        }
        .bg-soft-civic {
            background-color: #FAFDFE;
            background-image:
                radial-gradient(at 50% 0%, rgba(59, 130, 246, 0.09) 0px, transparent 55%),
                radial-gradient(at 90% 95%, rgba(244, 63, 94, 0.06) 0px, transparent 45%),
                radial-gradient(rgba(15, 23, 42, 0.05) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 26px 26px;
        }
        .leaflet-popup-content-wrapper {
            border-radius: 14px !important;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.18) !important;
            padding: 2px !important;
        }
        .leaflet-popup-content {
            margin: 12px 14px !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased">

    <!-- ================================================================ -->
    <!-- 1. STICKY TOP NAVBAR (CLEAN KOREAN CIVIC PORTAL STYLE)           -->
    <!-- ================================================================ -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <!-- Agency Identity -->
            <a href="{{ route('public.portal') }}" class="flex items-center gap-2.5 flex-shrink-0">
                <div class="flex items-center gap-1.5 bg-slate-50 px-2.5 py-1.5 rounded-xl border border-slate-200/80">
                    <img src="{{ asset('images/logo-dki.svg') }}" alt="DKI Jakarta" class="h-6 w-auto object-contain">
                    <div class="h-4 w-px bg-slate-200"></div>
                    <img src="{{ asset('images/dishub-logo.png') }}" alt="Dishub" class="h-6 w-auto object-contain">
                </div>
                <div class="leading-tight">
                    <span class="block text-sm font-extrabold text-[#1A449C] tracking-tight">Portal Parkir Resmi</span>
                    <span class="block text-[10px] font-semibold text-slate-400">UPP Dishub Jakarta Timur</span>
                </div>
            </a>

            <!-- Center Navigation -->
            <nav class="hidden md:flex items-center gap-6 text-xs font-bold text-slate-600">
                <a href="#beranda" class="hover:text-[#1A449C] transition">Beranda</a>
                <a href="#indikator" class="hover:text-[#1A449C] transition">Indikator</a>
                <a href="#statistik" class="hover:text-[#1A449C] transition">Statistik & Tarif</a>
                <a href="#direktori-peta" class="hover:text-[#1A449C] transition">Peta & Direktori</a>
                <a href="#cek-jukir" class="hover:text-[#1A449C] transition">Cek Jukir</a>
                <button type="button" onclick="openAduanModal()" class="text-rose-600 hover:text-rose-700 transition font-extrabold">
                    Lapor Aduan
                </button>
            </nav>

            <!-- Right CTA -->
            <div class="flex items-center gap-2">
                <button type="button" onclick="openAduanModal()"
                        class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    <span>Lapor</span>
                </button>

                @auth
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1A449C] hover:bg-blue-800 text-white text-xs font-bold shadow-xs transition">
                        <span>Dashboard Petugas</span>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1A449C] hover:bg-blue-800 text-white text-xs font-bold shadow-xs transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        <span>Login Petugas</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Flash Notification for Aduan Submission -->
    @if(session('aduan_success'))
    <div class="bg-emerald-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between gap-4 text-xs font-semibold">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('aduan_success') }}</span>
            </div>
            <button type="button" onclick="this.closest('div').parentElement.remove()" class="text-white/80 hover:text-white font-bold">✕</button>
        </div>
    </div>
    @endif

    @if($errors->any())
    <div class="bg-rose-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 text-xs font-semibold">
            <strong>Gagal mengirim aduan:</strong> {{ $errors->first() }}
        </div>
    </div>
    @endif

    <!-- ================================================================ -->
    <!-- 2. HERO SECTION (SUWON PORTAL + SKYLINE JAKARTA IDENTITY)        -->
    <!-- ================================================================ -->
    <section id="beranda" class="hero-civic-bg relative overflow-hidden border-b border-slate-200/70">
        <!-- Foto Skyline Jakarta yang jelas di sisi kanan & tetap menjaga keterbacaan teks di sisi kiri -->
        <div class="pointer-events-none absolute inset-0 z-0">
            <img src="{{ asset('images/jakarta-bg.jpg') }}" alt="Skyline Kota Jakarta"
                 class="w-full h-full object-cover object-center opacity-55">
            <div class="absolute inset-0 bg-gradient-to-r from-white via-white/85 via-45% to-[#0B132B]/25"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-white/90 via-transparent to-white/40"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <!-- Left Column: Title + Pill Search + 3 Quick Category Cards -->
                <div class="lg:col-span-6 space-y-6">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-blue-100/80 text-[#1A449C] border border-blue-200/80 mb-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                            Keterbukaan Informasi Publik • DKI Jakarta
                        </span>
                        <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-[1.15]">
                            Portal Data Parkir Resmi<br>
                            <span class="text-[#1A449C]">Jakarta Timur</span>
                        </h1>
                        <p class="text-sm text-slate-500 mt-3 leading-relaxed max-w-lg">
                            Temukan lokasi parkir resmi berizin, tarif transparan sesuai Pergub DKI, verifikasi keaslian juru parkir, dan laporkan pungli atau parkir liar secara langsung.
                        </p>
                    </div>

                    <!-- Pill Search Box -->
                    <div class="space-y-2.5">
                        <div class="flex items-center bg-white rounded-full p-1.5 shadow-md shadow-blue-900/5 border border-slate-200 focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-100 transition">
                            <div class="pl-3.5 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" id="heroSearchInput" placeholder="Cari lokasi parkir, nama jalan, kecamatan, atau jukir..."
                                   class="w-full border-0 bg-transparent text-xs sm:text-sm px-3 py-2 focus:outline-none focus:ring-0 text-slate-800 placeholder:text-slate-400">
                            <button type="button" id="btnHeroSearch"
                                    class="px-5 py-2.5 rounded-full bg-[#1A449C] hover:bg-blue-800 text-white text-xs font-bold transition flex-shrink-0">
                                Cari
                            </button>
                        </div>

                        <!-- Quick Hashtags -->
                        <div class="flex flex-wrap items-center gap-2 text-[11px] pl-2">
                            <span class="text-slate-400 font-semibold">Pencarian Populer:</span>
                            <button type="button" onclick="quickSearch('Jatinegara')" class="text-[#1A449C] hover:underline font-semibold">#Jatinegara</button>
                            <button type="button" onclick="quickSearch('Rawamangun')" class="text-[#1A449C] hover:underline font-semibold">#Rawamangun</button>
                            <button type="button" onclick="quickSearch('Pulogebang')" class="text-[#1A449C] hover:underline font-semibold">#ParkAndRide</button>
                            <button type="button" onclick="quickSearch('Indomaret')" class="text-[#1A449C] hover:underline font-semibold">#Minimarket</button>
                        </div>
                    </div>

                    <!-- 3 Quick Category Cards (Matching Suwon Hero Cards) -->
                    <div class="grid grid-cols-3 gap-3 pt-1">
                        <button type="button" onclick="filterByKategori('tepi_jalan')"
                                class="group text-left bg-white hover:bg-blue-50/70 p-4 rounded-2xl border border-slate-200/80 hover:border-blue-300 shadow-xs transition">
                            <span class="text-[10px] font-bold text-rose-600 uppercase tracking-wider">On-Street</span>
                            <div class="text-xs sm:text-sm font-extrabold text-slate-900 mt-0.5">Tepi Jalan</div>
                            <div class="mt-3 flex items-center justify-between">
                                <span class="text-lg font-black text-[#1A449C] font-mono">{{ $stats['tepi_jalan'] }}</span>
                                <span class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center group-hover:scale-105 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                </span>
                            </div>
                        </button>

                        <button type="button" onclick="filterByKategori('pelataran_usaha')"
                                class="group text-left bg-white hover:bg-blue-50/70 p-4 rounded-2xl border border-slate-200/80 hover:border-blue-300 shadow-xs transition">
                            <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider">Pelataran</span>
                            <div class="text-xs sm:text-sm font-extrabold text-slate-900 mt-0.5">Ruko / Toko</div>
                            <div class="mt-3 flex items-center justify-between">
                                <span class="text-lg font-black text-[#1A449C] font-mono">{{ $stats['pelataran_usaha'] }}</span>
                                <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:scale-105 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                </span>
                            </div>
                        </button>

                        <button type="button" onclick="filterByKategori('dalam_gedung')"
                                class="group text-left bg-white hover:bg-blue-50/70 p-4 rounded-2xl border border-slate-200/80 hover:border-blue-300 shadow-xs transition">
                            <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">Off-Street</span>
                            <div class="text-xs sm:text-sm font-extrabold text-slate-900 mt-0.5">Gedung Parkir</div>
                            <div class="mt-3 flex items-center justify-between">
                                <span class="text-lg font-black text-[#1A449C] font-mono">{{ $stats['dalam_gedung'] }}</span>
                                <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-105 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </span>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Right Column: District Visual Card (Suwon Floating Summary + Jakarta Identity) -->
                <div class="lg:col-span-6 relative">
                    <div class="bg-white/90 backdrop-blur-md rounded-3xl overflow-hidden border border-white/80 shadow-xl shadow-blue-900/10">
                        <!-- Mini Header Banner Skyline Jakarta + Monas Icon -->
                        <div class="relative bg-gradient-to-r from-[#0A1A44] via-[#1A449C] to-[#2563EB] px-6 py-4 text-white overflow-hidden">
                            <img src="{{ asset('images/jakarta-bg.jpg') }}" alt="" class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-25 mix-blend-luminosity">
                            <div class="relative z-10 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-white/15 backdrop-blur-xs border border-white/25 flex items-center justify-center flex-shrink-0">
                                        <!-- Mini Monas Icon -->
                                        <svg class="w-5 h-6 text-amber-300" viewBox="0 0 60 120" fill="currentColor">
                                            <path d="M30 4 C33 10, 34 15, 30 20 C26 15, 27 10, 30 4 Z"/>
                                            <rect x="24" y="20" width="12" height="4" rx="1"/>
                                            <polygon points="26,24 34,24 36,88 24,88"/>
                                            <polygon points="10,88 50,88 43,102 17,102"/>
                                            <rect x="6" y="102" width="48" height="14" rx="2"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold uppercase tracking-widest text-blue-200">Wilayah Administrasi • DKI Jakarta</span>
                                        <h2 class="text-base font-extrabold text-white leading-tight">Kota Administrasi Jakarta Timur</h2>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 bg-white/15 backdrop-blur-xs px-3.5 py-2 rounded-xl border border-white/20">
                                    <div>
                                        <span class="block text-[9px] font-semibold text-blue-100 uppercase">Titik Resmi</span>
                                        <span class="text-base font-black text-white font-mono">{{ $stats['total_lokasi'] }}</span>
                                    </div>
                                    <div class="h-6 w-px bg-white/25"></div>
                                    <div>
                                        <span class="block text-[9px] font-semibold text-blue-100 uppercase">Kapasitas</span>
                                        <span class="text-base font-black text-emerald-300 font-mono">{{ number_format($stats['total_kapasitas']) }} <span class="text-[9px] text-blue-100">SRP</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-6">
                        <!-- District Pills Grid -->
                        <div>
                            <span class="text-[11px] font-bold text-slate-500 block mb-3">Sebaran Titik Parkir Resmi per Kecamatan (Klik untuk filter peta):</span>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                @forelse($chartKecamatan as $kec => $jml)
                                <button type="button" onclick="filterByKecamatan('{{ addslashes($kec) }}')"
                                        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-blue-50/60 hover:bg-blue-100/80 border border-blue-100 transition text-left">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600 flex-shrink-0"></span>
                                        <span class="text-xs font-bold text-slate-800 truncate">{{ $kec }}</span>
                                    </div>
                                    <span class="text-xs font-black text-[#1A449C] font-mono ml-2">{{ $jml }}</span>
                                </button>
                                @empty
                                <p class="text-xs text-slate-400 col-span-3">Data sebaran kecamatan sedang disinkronkan.</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Official Tariff Quick Reference -->
                        <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs">
                            <span class="text-slate-500 font-semibold">Tarif Resmi Berlaku:</span>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-[#1A449C] font-bold border border-blue-100">Motor: Rp 2.000/jam</span>
                                <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-800 font-bold border border-indigo-100">Mobil: Rp 5.000/jam</span>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================ -->
    <!-- 3. INDIKATOR REAL-TIME (4 STAGGERED CARDS ALA SUWON PORTAL)      -->
    <!-- ================================================================ -->
    <section id="indikator" class="bg-dot-civic relative py-14 overflow-hidden border-b border-slate-200/60">
        <!-- Geometric Decorative Accents -->
        <div class="pointer-events-none absolute -left-8 top-10 w-44 h-44 rounded-3xl border-[20px] border-blue-200/45 rotate-12"></div>
        <div class="pointer-events-none absolute -right-10 bottom-6 w-52 h-52 rounded-full border-[24px] border-sky-200/45"></div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">Indikator Layanan Parkir Real-Time</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Data langsung dari basis data pemantauan UPP Dishub Jakarta Timur</p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 items-start">
                <!-- Card 1 -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-md shadow-slate-200/50 lg:mt-6">
                    <span class="text-xs font-bold text-slate-500">Titik Parkir Resmi</span>
                    <div class="text-3xl font-black text-slate-900 mt-1 font-mono">{{ $stats['total_lokasi'] }} <span class="text-xs font-bold text-slate-400">titik</span></div>
                    <p class="text-[11px] text-slate-400 mt-3 leading-relaxed">Lokasi berizin yang telah diverifikasi petugas lapangan & disetujui Admin.</p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-md shadow-slate-200/50">
                    <span class="text-xs font-bold text-slate-500">Jukir Resmi Terdaftar</span>
                    <div class="text-3xl font-black text-[#1A449C] mt-1 font-mono">{{ $stats['total_jukir'] }} <span class="text-xs font-bold text-slate-400">orang</span></div>
                    <p class="text-[11px] text-slate-400 mt-3 leading-relaxed">Juru parkir aktif & mitra resmi dengan kartu identitas ber-QR Dishub.</p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-md shadow-slate-200/50 lg:mt-6">
                    <span class="text-xs font-bold text-slate-500">Aduan Warga Masuk</span>
                    <div class="text-3xl font-black text-rose-600 mt-1 font-mono">{{ $stats['total_aduan'] }} <span class="text-xs font-bold text-slate-400">laporan</span></div>
                    <p class="text-[11px] text-slate-400 mt-3 leading-relaxed">Aspirasi warga yang menjadi bahan pengawasan & penertiban langsung Dishub.</p>
                </div>

                <!-- Card 4 -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-md shadow-slate-200/50">
                    <span class="text-xs font-bold text-slate-500">Zona Steril Fasum</span>
                    <div class="text-3xl font-black text-cyan-700 mt-1 font-mono">{{ $stats['total_fasum'] }} <span class="text-xs font-bold text-slate-400">simpul</span></div>
                    <p class="text-[11px] text-slate-400 mt-3 leading-relaxed">Stasiun, halte, terminal, & pasar vital yang dipantau radius buffernya.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================ -->
    <!-- 4. DEEP COBALT BLUE STATISTICS BANNER (WITH MONAS & GIGI BALANG) -->
    <!-- ================================================================ -->
    <section id="statistik" class="suwon-banner relative py-14 overflow-hidden">
        <!-- Subtle Skyline Jakarta Texture inside Banner -->
        <img src="{{ asset('images/jakarta-bg.jpg') }}" alt=""
             class="pointer-events-none select-none absolute inset-0 w-full h-full object-cover opacity-[0.12] mix-blend-luminosity">
        <!-- Subtle Grid Pattern -->
        <div class="pointer-events-none absolute inset-0 opacity-20"
             style="background-image: radial-gradient(rgba(255,255,255,0.45) 1px, transparent 1px); background-size: 24px 24px;"></div>
        <!-- Giant subtle watermark text -->
        <div class="pointer-events-none select-none absolute inset-x-0 top-4 text-center text-6xl sm:text-8xl font-black tracking-widest text-white/[0.05] uppercase whitespace-nowrap">
            Jakarta Timur Statistics
        </div>

        <!-- Siluet Monas Minimalis (Khas DKI Jakarta) -->
        <svg class="pointer-events-none select-none absolute right-6 bottom-0 h-56 sm:h-64 w-auto text-white/[0.07]" viewBox="0 0 120 260" fill="currentColor" aria-hidden="true">
            <!-- Lidah Api Monas -->
            <path d="M60 8 C64 16, 66 24, 60 32 C54 24, 56 16, 60 8 Z" />
            <!-- Pelataran Puncak -->
            <rect x="50" y="32" width="20" height="6" rx="1" />
            <rect x="46" y="38" width="28" height="4" rx="1" />
            <!-- Tugu Vertikal -->
            <polygon points="53,42 67,42 70,192 50,192" />
            <!-- Cawan Monas -->
            <polygon points="24,192 96,192 84,218 36,218" />
            <!-- Kaki / Pelataran Bawah -->
            <rect x="16" y="218" width="88" height="14" rx="2" />
            <rect x="6" y="232" width="108" height="28" rx="2" />
        </svg>

        <!-- Ornamen Tipis Gigi Balang Betawi di tepi bawah banner -->
        <div class="pointer-events-none absolute bottom-0 inset-x-0 h-2.5 opacity-25"
             style="background-image: linear-gradient(135deg, #FBBF24 25%, transparent 25%), linear-gradient(225deg, #FBBF24 25%, transparent 25%); background-size: 16px 16px; background-position: 0 0;"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center text-white mb-9">
                <h2 class="text-2xl font-black tracking-tight">Statistik & Transparansi Tarif Parkir</h2>
                <p class="text-xs sm:text-sm text-blue-200 mt-1">Referensi tarif resmi DKI Jakarta serta sebaran data perparkiran terbuka</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                <!-- White Card 1: Tarif Resmi DKI -->
                <div class="bg-white rounded-2xl p-5 shadow-lg flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xs font-extrabold text-slate-900">Tarif Resmi DKI</h3>
                            <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">Anti Pungli</span>
                        </div>
                        <div class="space-y-2.5 text-xs">
                            <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="font-bold text-slate-700">Sepeda Motor</span>
                                <span class="font-black text-[#1A449C] font-mono">Rp 2.000 / jam</span>
                            </div>
                            <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="font-bold text-slate-700">Mobil / Sedan</span>
                                <span class="font-black text-[#1A449C] font-mono">Rp 5.000 / jam</span>
                            </div>
                            <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="font-bold text-slate-700">Bus / Truk</span>
                                <span class="font-black text-[#1A449C] font-mono">Rp 7.500 / jam</span>
                            </div>
                        </div>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-3">Jika dimintai tarif di atas ketentuan tanpa karcis resmi, segera laporkan melalui kanal aduan.</p>
                </div>

                <!-- White Card 2: Sebaran Kecamatan -->
                <div class="bg-white rounded-2xl p-5 shadow-lg">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs font-extrabold text-slate-900">Sebaran per Kecamatan</h3>
                        <span class="text-[10px] font-semibold text-slate-400">Titik Resmi</span>
                    </div>
                    <div class="h-44">
                        <canvas id="publicKecamatanChart"></canvas>
                    </div>
                </div>

                <!-- White Card 3: Tipologi Parkir -->
                <div class="bg-white rounded-2xl p-5 shadow-lg">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs font-extrabold text-slate-900">Tipologi Lokasi Parkir</h3>
                        <span class="text-[10px] font-semibold text-slate-400">Proporsi</span>
                    </div>
                    <div class="h-44">
                        <canvas id="publicTipologiChart"></canvas>
                    </div>
                </div>

                <!-- White Card 4: Rekap Aduan Warga -->
                <div class="bg-white rounded-2xl p-5 shadow-lg">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs font-extrabold text-slate-900">Kategori Aduan Warga</h3>
                        <span class="text-[10px] font-semibold text-rose-500">Laporan Publik</span>
                    </div>
                    <div class="h-44">
                        <canvas id="publicAduanChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================ -->
    <!-- 5. PETA & DIREKTORI PARKIR RESMI (SWITCH: PETA ⇄ TABEL)          -->
    <!-- ================================================================ -->
    <section id="direktori-peta" class="bg-grid-civic py-14 border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Header + View Mode Switcher -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <span class="text-[11px] font-bold text-[#1A449C] uppercase tracking-wider">Direktori Spasial Terbuka</span>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight mt-0.5">Lokasi Parkir Resmi, Tarif & Juru Parkir</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Klik pin di peta untuk melihat detail tarif resmi & daftar juru parkir, atau alihkan ke tampilan tabel.</p>
                </div>

                <!-- SWITCH: PETA (DEFAULT) ⇄ TABEL -->
                <div class="inline-flex items-center p-1 bg-white rounded-2xl border border-slate-200 shadow-xs self-start md:self-auto">
                    <button type="button" id="btnModePeta"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-[#1A449C] text-white shadow-xs transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                        <span>Tampilan Peta</span>
                    </button>
                    <button type="button" id="btnModeTabel"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-900 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        <span>Tampilan Tabel</span>
                    </button>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-wrap items-center gap-3">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" id="filterSearchInput" placeholder="Filter nama lokasi, alamat, atau nama jukir..."
                           class="w-full text-xs border border-slate-200 rounded-xl px-3.5 py-2.5 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <select id="filterKecamatanSelect" class="text-xs border border-slate-200 rounded-xl px-3.5 py-2.5 bg-white font-semibold text-slate-700">
                    <option value="">Semua Kecamatan</option>
                    @foreach($listKecamatan as $kec)
                        <option value="{{ $kec }}">{{ $kec }}</option>
                    @endforeach
                </select>
                <select id="filterKategoriSelect" class="text-xs border border-slate-200 rounded-xl px-3.5 py-2.5 bg-white font-semibold text-slate-700">
                    <option value="">Semua Tipologi</option>
                    <option value="tepi_jalan">Tepi / Bahu Jalan</option>
                    <option value="pelataran_usaha">Minimarket / Ruko</option>
                    <option value="dalam_gedung">Dalam Gedung (Park & Ride)</option>
                </select>
                <button type="button" id="btnResetFilters" class="px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                    Reset
                </button>
                <span id="txtFilteredCount" class="text-xs font-bold text-[#1A449C] ml-auto font-mono">
                    {{ $lokasis->count() }} Lokasi Ditampilkan
                </span>
            </div>

            <!-- VIEW 1: PETA INTERAKTIF (DEFAULT) -->
            <div id="viewPetaContainer" class="bg-white rounded-2xl border border-slate-200/80 shadow-md overflow-hidden">
                <div class="relative">
                    <div id="public-parking-map" class="w-full h-[520px] z-0"></div>

                    <!-- Basemap Switcher (Peta Jalan vs Satelit HD) -->
                    <div class="absolute top-3 right-3 z-10 inline-flex items-center p-1 bg-white/95 backdrop-blur-md rounded-xl border border-slate-200 shadow-md text-[11px] font-bold">
                        <button type="button" id="btnPublicMapOsm"
                                class="px-3 py-1.5 rounded-lg bg-[#1A449C] text-white shadow-xs transition">
                            Peta Jalan
                        </button>
                        <button type="button" id="btnPublicMapSat"
                                class="px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition">
                            Satelit HD
                        </button>
                    </div>

                    <!-- Map Legend Overlay -->
                    <div class="absolute bottom-4 left-4 z-10 bg-white/95 backdrop-blur-md px-3.5 py-2.5 rounded-xl border border-slate-200 shadow-md flex flex-wrap items-center gap-3 text-[11px] font-bold text-slate-700">
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-rose-600 inline-block"></span> Tepi Jalan</span>
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span> Minimarket / Ruko</span>
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-emerald-600 inline-block"></span> Gedung Parkir</span>
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full border-2 border-cyan-500 bg-cyan-200/50 inline-block"></span> Buffer Fasum</span>
                        <span class="hidden sm:inline-block text-slate-300">|</span>
                        <label class="flex items-center gap-1.5 cursor-pointer select-none">
                            <input type="checkbox" id="chkPublicKecamatan" checked class="rounded border-slate-300 focus:ring-0 w-3.5 h-3.5" style="accent-color: #7C3AED;">
                            <span class="w-3.5 inline-block" style="height: 2.5px; background: #7C3AED;"></span> Kecamatan
                        </label>
                        <label class="flex items-center gap-1.5 cursor-pointer select-none">
                            <input type="checkbox" id="chkPublicKelurahan" checked class="rounded border-slate-300 focus:ring-0 w-3.5 h-3.5" style="accent-color: #0D9488;">
                            <span class="w-3.5 inline-block" style="border-top: 2px dashed #0D9488;"></span> Kelurahan
                        </label>
                    </div>
                </div>
            </div>

            <!-- VIEW 2: TABEL DAFTAR LOKASI PARKIR (HIDDEN BY DEFAULT, TOGGLED VIA SWITCH) -->
            <div id="viewTabelContainer" class="hidden bg-white rounded-2xl border border-slate-200/80 shadow-md overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-xs">
                        <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5 text-left">Lokasi Parkir & Alamat</th>
                                <th class="px-4 py-3.5 text-left">Tipologi</th>
                                <th class="px-4 py-3.5 text-left">Tarif Resmi</th>
                                <th class="px-4 py-3.5 text-center">Kapasitas</th>
                                <th class="px-4 py-3.5 text-left">Juru Parkir Resmi</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="publicTableBody" class="divide-y divide-slate-100 bg-white">
                            <!-- Populated dynamically via JS for instant filtering -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================ -->
    <!-- 6. VERIFIKASI KEASLIAN JUKIR RESMI DISHUB                        -->
    <!-- ================================================================ -->
    <section id="cek-jukir" class="bg-soft-civic py-14">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-slate-50 to-blue-50/50 rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                <div class="text-center mb-6">
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#1A449C]">Anti Jukir Liar</span>
                    <h2 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Cek Keaslian Juru Parkir Resmi Dishub</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Masukkan Kode ID pada kartu tanda pengenal juru parkir atau namanya untuk memverifikasi status resmi.</p>
                </div>

                <div class="flex flex-col sm:flex-row gap-2.5 max-w-xl mx-auto">
                    <input type="text" id="inputCekJukir" placeholder="Contoh: JKR-2026-001 atau nama jukir..."
                           class="flex-1 rounded-xl border border-slate-300 px-4 py-2.5 text-xs sm:text-sm bg-white focus:ring-blue-600 focus:border-blue-600">
                    <button type="button" id="btnCekJukir"
                            class="px-6 py-2.5 rounded-xl bg-[#1A449C] hover:bg-blue-800 text-white text-xs font-bold shadow-xs transition">
                        Verifikasi Jukir
                    </button>
                </div>

                <div id="hasilCekJukir" class="mt-5 hidden"></div>
            </div>
        </div>
    </section>

    <!-- ================================================================ -->
    <!-- 7. CTA BANNER KANAL ADUAN MASYARAKAT (CLEAN BLUE GRADIENT)       -->
    <!-- ================================================================ -->
    <section class="bg-soft-civic pb-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#1A449C] via-[#2563EB] to-[#56A0FA] shadow-xl shadow-blue-900/15">
                <!-- Siluet Tugu Monas putih sangat halus di kanan -->
                <svg class="pointer-events-none select-none absolute right-10 bottom-0 h-60 w-auto text-white/[0.12]" viewBox="0 0 120 260" fill="currentColor" aria-hidden="true">
                    <path d="M60 8 C64 16, 66 24, 60 32 C54 24, 56 16, 60 8 Z" />
                    <rect x="50" y="32" width="20" height="6" rx="1" />
                    <rect x="46" y="38" width="28" height="4" rx="1" />
                    <polygon points="53,42 67,42 70,192 50,192" />
                    <polygon points="24,192 96,192 84,218 36,218" />
                    <rect x="16" y="218" width="88" height="14" rx="2" />
                    <rect x="6" y="232" width="108" height="28" rx="2" />
                </svg>

                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center px-7 sm:px-10 pt-8 pb-8 lg:pb-0">
                    <!-- Left Copywriting -->
                    <div class="lg:col-span-8 text-white text-center lg:text-left lg:pb-8 space-y-3">
                        <div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-white/15 text-blue-50 border border-white/20 uppercase tracking-wider">
                                Suara Warga untuk Jakarta Lebih Baik
                            </span>
                        </div>
                        <h3 class="text-xl sm:text-2xl lg:text-3xl font-black tracking-tight leading-snug">
                            Laporan Anda Membantu Jakarta Timur<br class="hidden sm:inline"> Lebih Tertata, Aman, dan Nyaman
                        </h3>
                        <p class="text-xs sm:text-sm text-blue-100 leading-relaxed max-w-2xl">
                            Menemukan pungutan di atas tarif resmi, parkir liar yang mengganggu kelancaran lalu lintas, atau juru parkir tanpa identitas dan karcis resmi? Jangan ragu untuk melapor. Setiap laporan warga menjadi langkah nyata bersama Dishub Jakarta Timur dalam menertibkan ruang jalan dan menghadirkan layanan parkir yang jujur serta transparan bagi kita semua.
                        </p>
                        <div class="pt-2 flex flex-wrap items-center justify-center lg:justify-start gap-3">
                            <button type="button" onclick="openAduanModal()"
                                    class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white hover:bg-blue-50 text-[#1A449C] text-xs sm:text-sm font-extrabold shadow-md transition">
                                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                                <span>Sampaikan Laporan Sekarang</span>
                            </button>
                            <span class="text-[11px] text-blue-100/90 font-medium">Gratis • Tanpa Login • Identitas Terjaga</span>
                        </div>
                    </div>

                    <!-- Right Betawi Character (Clean on Bright Sky-Blue Gradient) -->
                    <div class="lg:col-span-4 flex justify-center lg:justify-end self-end">
                        <img src="{{ asset('images/ilustrasi-warga.png') }}?v=2"
                             alt="Warga Betawi Jakarta Melapor Parkir via Ponsel"
                             class="relative z-10 h-56 sm:h-64 lg:h-72 w-auto object-contain drop-shadow-[0_10px_20px_rgba(10,26,68,0.28)] select-none pointer-events-none">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================================ -->
    <!-- FOOTER                                                           -->
    <!-- ================================================================ -->
    <footer class="bg-slate-900 text-slate-400 py-8 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/dishub-logo.png') }}" alt="Dishub" class="h-7 w-auto bg-white p-1 rounded-lg">
                <div>
                    <div class="font-bold text-white">Unit Pengelola Perparkiran — Dishub DKI Jakarta Timur</div>
                    <div class="text-[11px] text-slate-400">Portal Transparansi Parkir Resmi & Pengaduan Masyarakat</div>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('login') }}" class="text-slate-300 hover:text-white font-semibold transition">Login Admin / Staf</a>
                <span class="text-slate-600">|</span>
                <span>&copy; {{ date('Y') }} UPP Dishub Jakarta Timur</span>
            </div>
        </div>
    </footer>

    <!-- ================================================================ -->
    <!-- MODAL KANAL ADUAN MASYARAKAT                                     -->
    <!-- ================================================================ -->
    <div id="modalAduan" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/65 backdrop-blur-xs p-4">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-xl max-h-[92vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-rose-600">Kanal Pengaduan Warga</span>
                    <h3 class="text-base font-extrabold text-slate-900">Laporkan Masalah Parkir</h3>
                </div>
                <button type="button" onclick="closeAduanModal()" class="text-slate-400 hover:text-slate-700 text-lg font-bold px-2">✕</button>
            </div>

            <form action="{{ route('public.aduan.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf

                <!-- Switcher Tipe Laporan -->
                <div class="grid grid-cols-2 gap-2 p-1 bg-slate-100 rounded-xl">
                    <label class="cursor-pointer">
                        <input type="radio" name="tipe_laporan" value="lokasi_terdaftar" checked onchange="toggleTipeAduan('lokasi_terdaftar')" class="sr-only peer">
                        <div class="text-center py-2 px-2 rounded-lg text-xs font-bold text-slate-600 peer-checked:bg-[#1A449C] peer-checked:text-white transition">
                            Lokasi Parkir Terdaftar
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="tipe_laporan" value="lokasi_baru" onchange="toggleTipeAduan('lokasi_baru')" class="sr-only peer">
                        <div class="text-center py-2 px-2 rounded-lg text-xs font-bold text-slate-600 peer-checked:bg-rose-600 peer-checked:text-white transition">
                            Parkir Liar Baru (Belum Terdata)
                        </div>
                    </label>
                </div>

                <!-- Pilihan Lokasi Terdaftar -->
                <div id="boxAduanTerdaftar">
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Pilih Lokasi Parkir *</label>
                    <select name="lokasi_id" id="aduanLokasiSelect" class="w-full border border-slate-200 rounded-xl text-xs p-2.5 bg-white">
                        <option value="">-- Pilih Lokasi Parkir --</option>
                        @foreach($lokasis as $loc)
                            <option value="{{ $loc->id }}">{{ $loc->nama_lokasi }} ({{ $loc->kecamatan }})</option>
                        @endforeach
                    </select>
                    <p class="text-[10px] text-blue-700 mt-1">Laporan Anda akan langsung diterima tim pengawasan UPP Dishub Jakarta Timur untuk segera ditindaklanjuti.</p>
                </div>

                <!-- Input Lokasi Liar Baru + Mini Map -->
                <div id="boxAduanBaru" class="hidden space-y-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Lokasi / Patokan Parkir Liar *</label>
                        <input type="text" name="nama_lokasi_baru" id="aduanNamaBaru" placeholder="Contoh: Bahu Jalan Depan RS / Tikungan Pasar..." class="w-full border border-slate-200 rounded-xl text-xs p-2.5">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Alamat Kejadian *</label>
                        <input type="text" name="alamat_kejadian" id="aduanAlamatBaru" placeholder="Nama jalan & kelurahan/kecamatan" class="w-full border border-slate-200 rounded-xl text-xs p-2.5">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Tandai Titik di Peta (Klik Peta) *</label>
                        <div id="aduan-mini-map" class="w-full h-44 rounded-xl border border-slate-300 z-0"></div>
                        <div class="grid grid-cols-2 gap-2 mt-2">
                            <input type="text" name="latitude" id="aduanLat" value="-6.225000" readonly class="bg-slate-50 border border-slate-200 rounded-lg text-[11px] font-mono p-1.5">
                            <input type="text" name="longitude" id="aduanLng" value="106.885000" readonly class="bg-slate-50 border border-slate-200 rounded-lg text-[11px] font-mono p-1.5">
                        </div>
                        <p class="text-[10px] text-rose-600 mt-1">Titik baru akan langsung masuk ke peta <strong>Pemetaan Awal</strong> Admin untuk ditindaklanjuti petugas.</p>
                    </div>
                </div>

                <!-- Kategori & Deskripsi -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Kategori Pengaduan *</label>
                    <select name="kategori_aduan" required class="w-full border border-slate-200 rounded-xl text-xs p-2.5 bg-white">
                        <option value="pungli_tarif">Pungli / Tarif Melebihi Ketentuan Resmi</option>
                        <option value="parkir_liar">Parkir Liar / Tanpa Izin</option>
                        <option value="kemacetan">Menyebabkan Kemacetan / Memakan Badan Jalan</option>
                        <option value="jukir_tidak_resmi">Jukir Tidak Resmi / Tidak Memberi Karcis</option>
                        <option value="meluber_fasum">Meluber ke Trotoar / Zona Fasilitas Umum</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Uraian Kejadian *</label>
                    <textarea name="deskripsi" rows="3" required minlength="10" placeholder="Jelaskan kronologi, jam kejadian, atau tarif yang diminta..." class="w-full border border-slate-200 rounded-xl text-xs p-2.5"></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Pelapor (Opsional)</label>
                        <input type="text" name="nama_pelapor" placeholder="Boleh dikosongkan (Anonim)" class="w-full border border-slate-200 rounded-xl text-xs p-2.5">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">No. WA / Email (Opsional)</label>
                        <input type="text" name="kontak_pelapor" placeholder="Untuk update tindak lanjut" class="w-full border border-slate-200 rounded-xl text-xs p-2.5">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Foto Bukti Lapangan (Opsional, maks. 5MB)</label>
                    <input type="file" name="foto_bukti" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 border border-slate-200 rounded-xl p-1.5">
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeAduanModal()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-sm transition">
                        Kirim Aduan Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripts: Leaflet + Chart.js -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ALL_LOKASIS = @json($lokasisJson);
        const ALL_FASUMS  = @json($fasilitas);

        let publicMap = null;
        let markerLayerGroup = null;
        let markersById = {};
        let currentViewMode = 'peta'; // default: peta

        // Helper warna berdasarkan tipologi
        function getKategoriColor(kat) {
            if (kat === 'dalam_gedung') return '#059669'; // emerald
            if (kat === 'pelataran_usaha') return '#D97706'; // amber
            return '#E11D48'; // rose (tepi_jalan)
        }

        function getKategoriBadge(kat, label) {
            if (kat === 'dalam_gedung') return `<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">${label}</span>`;
            if (kat === 'pelataran_usaha') return `<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">${label}</span>`;
            return `<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">${label}</span>`;
        }

        function buildPopupHtml(loc) {
            const jukirHtml = loc.jukirs.length > 0
                ? loc.jukirs.map(j => `
                    <div class="flex items-center justify-between bg-slate-50 px-2 py-1 rounded-lg border border-slate-100">
                        <div>
                            <div class="font-bold text-slate-800 text-[11px]">${j.nama}</div>
                            <div class="text-[10px] font-mono text-slate-400">${j.kode || 'ID Terdaftar'}</div>
                        </div>
                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-emerald-100 text-emerald-800">${j.status}</span>
                    </div>
                `).join('')
                : `<div class="text-[10px] text-slate-400 italic">Belum ada data jukir ditugaskan di titik ini.</div>`;

            return `
                <div style="min-width: 245px; max-width: 290px;">
                    <div class="mb-1">${getKategoriBadge(loc.kategori, loc.kategori_label)}</div>
                    <h4 class="font-extrabold text-sm text-slate-900 leading-snug mt-1">${loc.nama_lokasi}</h4>
                    <p class="text-[11px] text-slate-500 mt-0.5">${loc.alamat || '-'} ${loc.kecamatan ? '• ' + loc.kecamatan : ''}</p>

                    <div class="grid grid-cols-2 gap-1.5 my-2.5 text-[10px]">
                        <div class="bg-blue-50/70 p-2 rounded-lg border border-blue-100">
                            <span class="block text-slate-500">Tarif Motor</span>
                            <strong class="text-[#1A449C] font-mono">${loc.tarif_motor}</strong>
                        </div>
                        <div class="bg-indigo-50/70 p-2 rounded-lg border border-indigo-100">
                            <span class="block text-slate-500">Tarif Mobil</span>
                            <strong class="text-indigo-800 font-mono">${loc.tarif_mobil}</strong>
                        </div>
                    </div>

                    <div class="text-[10px] font-bold text-slate-600 uppercase tracking-wider mb-1">Juru Parkir Resmi (${loc.jukirs.length})</div>
                    <div class="space-y-1 mb-3">${jukirHtml}</div>

                    <div class="flex items-center gap-1.5 pt-2 border-t border-slate-100">
                        <a href="https://www.google.com/maps/dir/?api=1&destination=${loc.latitude},${loc.longitude}" target="_blank"
                           class="flex-1 text-center py-1.5 px-2 rounded-lg bg-[#1A449C] text-white text-[10px] font-bold no-underline">
                            Rute Maps
                        </a>
                        <button type="button" onclick="openAduanModal(${loc.id})"
                                class="flex-1 text-center py-1.5 px-2 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-bold cursor-pointer">
                            Laporkan
                        </button>
                    </div>
                </div>
            `;
        }

        function renderFilteredData() {
            const q   = (document.getElementById('filterSearchInput').value || '').toLowerCase().trim();
            const kec = document.getElementById('filterKecamatanSelect').value;
            const kat = document.getElementById('filterKategoriSelect').value;

            const filtered = ALL_LOKASIS.filter(loc => {
                if (kec && loc.kecamatan !== kec) return false;
                if (kat && loc.kategori !== kat) return false;
                if (q) {
                    const jukirNames = loc.jukirs.map(j => (j.nama + ' ' + (j.kode || '')).toLowerCase()).join(' ');
                    const hay = `${loc.nama_lokasi} ${loc.alamat || ''} ${loc.kecamatan || ''} ${loc.kelurahan || ''} ${jukirNames}`.toLowerCase();
                    if (!hay.includes(q)) return false;
                }
                return true;
            });

            document.getElementById('txtFilteredCount').innerText = `${filtered.length} Lokasi Ditampilkan`;

            // 1. Update Map Markers
            if (markerLayerGroup) {
                markerLayerGroup.clearLayers();
                markersById = {};
                filtered.forEach(loc => {
                    const color = getKategoriColor(loc.kategori);
                    const marker = L.circleMarker([loc.latitude, loc.longitude], {
                        radius: 9,
                        fillColor: color,
                        color: '#ffffff',
                        weight: 2.5,
                        opacity: 1,
                        fillOpacity: 0.9
                    });
                    marker.bindPopup(buildPopupHtml(loc));
                    marker.addTo(markerLayerGroup);
                    markersById[loc.id] = marker;
                });
            }

            // 2. Update Table Rows
            const tbody = document.getElementById('publicTableBody');
            if (filtered.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" class="px-5 py-10 text-center text-slate-400">Tidak ada lokasi parkir resmi yang sesuai filter.</td></tr>`;
                return;
            }

            tbody.innerHTML = filtered.map(loc => {
                const jukirList = loc.jukirs.length > 0
                    ? loc.jukirs.map(j => `<div class="text-[11px] font-semibold text-slate-800">${j.nama} <span class="text-[10px] font-mono text-slate-400">(${j.kode || 'Resmi'})</span></div>`).join('')
                    : `<span class="text-[11px] text-slate-400 italic">-</span>`;

                return `
                    <tr class="hover:bg-blue-50/40 transition">
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900">${loc.nama_lokasi}</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">${loc.alamat || '-'} ${loc.kecamatan ? '• Kec. ' + loc.kecamatan : ''}</div>
                        </td>
                        <td class="px-4 py-3.5">${getKategoriBadge(loc.kategori, loc.kategori_label)}</td>
                        <td class="px-4 py-3.5 font-mono text-[11px] text-slate-700">
                            <div>Motor: <strong>Rp 2.000</strong></div>
                            <div>Mobil: <strong>Rp 5.000</strong></div>
                        </td>
                        <td class="px-4 py-3.5 text-center font-mono font-bold text-slate-800">${loc.kapasitas} SRP</td>
                        <td class="px-4 py-3.5">${jukirList}</td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-1">
                            <button type="button" onclick="focusLocationOnMap(${loc.id}, ${loc.latitude}, ${loc.longitude})"
                                    class="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-[#1A449C] text-[11px] font-bold transition">
                                Peta
                            </button>
                            <button type="button" onclick="openAduanModal(${loc.id})"
                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-[11px] font-bold transition">
                                Lapor
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function switchViewMode(mode) {
            currentViewMode = mode;
            const btnPeta = document.getElementById('btnModePeta');
            const btnTabel = document.getElementById('btnModeTabel');
            const viewPeta = document.getElementById('viewPetaContainer');
            const viewTabel = document.getElementById('viewTabelContainer');

            if (mode === 'peta') {
                viewPeta.classList.remove('hidden');
                viewTabel.classList.add('hidden');
                btnPeta.className = 'inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-[#1A449C] text-white shadow-xs transition';
                btnTabel.className = 'inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-900 transition';
                if (publicMap) setTimeout(() => publicMap.invalidateSize(), 120);
            } else {
                viewPeta.classList.add('hidden');
                viewTabel.classList.remove('hidden');
                btnTabel.className = 'inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-[#1A449C] text-white shadow-xs transition';
                btnPeta.className = 'inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-900 transition';
            }
        }

        window.focusLocationOnMap = function(id, lat, lng) {
            switchViewMode('peta');
            document.getElementById('direktori-peta').scrollIntoView({ behavior: 'smooth' });
            setTimeout(() => {
                if (publicMap) {
                    publicMap.flyTo([lat, lng], 17, { duration: 0.9 });
                    setTimeout(() => {
                        if (markersById[id]) markersById[id].openPopup();
                    }, 950);
                }
            }, 200);
        };

        window.quickSearch = function(term) {
            document.getElementById('heroSearchInput').value = term;
            document.getElementById('filterSearchInput').value = term;
            renderFilteredData();
            document.getElementById('direktori-peta').scrollIntoView({ behavior: 'smooth' });
        };

        window.filterByKategori = function(kat) {
            document.getElementById('filterKategoriSelect').value = kat;
            renderFilteredData();
            document.getElementById('direktori-peta').scrollIntoView({ behavior: 'smooth' });
        };

        window.filterByKecamatan = function(kec) {
            document.getElementById('filterKecamatanSelect').value = kec;
            renderFilteredData();
            document.getElementById('direktori-peta').scrollIntoView({ behavior: 'smooth' });
        };

        // =============================================================
        // MODAL ADUAN & MINI MAP
        // =============================================================
        let aduanMiniMap = null;
        let aduanMiniMarker = null;

        window.openAduanModal = function(lokasiId = null) {
            const modal = document.getElementById('modalAduan');
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            if (lokasiId) {
                document.querySelector('input[name="tipe_laporan"][value="lokasi_terdaftar"]').checked = true;
                toggleTipeAduan('lokasi_terdaftar');
                document.getElementById('aduanLokasiSelect').value = lokasiId;
            }
        };

        window.closeAduanModal = function() {
            const modal = document.getElementById('modalAduan');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        window.toggleTipeAduan = function(tipe) {
            const boxTerdaftar = document.getElementById('boxAduanTerdaftar');
            const boxBaru = document.getElementById('boxAduanBaru');
            if (tipe === 'lokasi_baru') {
                boxTerdaftar.classList.add('hidden');
                boxBaru.classList.remove('hidden');
                setTimeout(() => {
                    if (!aduanMiniMap) {
                        aduanMiniMap = L.map('aduan-mini-map').setView([-6.2250, 106.8850], 13);
                        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(aduanMiniMap);
                        aduanMiniMarker = L.marker([-6.2250, 106.8850], { draggable: true }).addTo(aduanMiniMap);
                        aduanMiniMarker.on('dragend', () => {
                            const p = aduanMiniMarker.getLatLng();
                            document.getElementById('aduanLat').value = p.lat.toFixed(6);
                            document.getElementById('aduanLng').value = p.lng.toFixed(6);
                        });
                        aduanMiniMap.on('click', (e) => {
                            aduanMiniMarker.setLatLng(e.latlng);
                            document.getElementById('aduanLat').value = e.latlng.lat.toFixed(6);
                            document.getElementById('aduanLng').value = e.latlng.lng.toFixed(6);
                        });
                    }
                    aduanMiniMap.invalidateSize();
                }, 150);
            } else {
                boxTerdaftar.classList.remove('hidden');
                boxBaru.classList.add('hidden');
            }
        };

        document.addEventListener('DOMContentLoaded', function() {
            // Init Main Public Map (Fokus Jakarta Timur tanpa masking penutup)
            publicMap = L.map('public-parking-map').setView([-6.2450, 106.8950], 12);
            const publicOsmLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(publicMap);

            const publicSatLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                attribution: '&copy; Esri & Maxar'
            });

            // Basemap Switcher Handler (Peta Jalan vs Satelit HD)
            const btnPublicMapOsm = document.getElementById('btnPublicMapOsm');
            const btnPublicMapSat = document.getElementById('btnPublicMapSat');

            btnPublicMapOsm.addEventListener('click', function() {
                if (!publicMap.hasLayer(publicOsmLayer)) {
                    publicMap.removeLayer(publicSatLayer);
                    publicMap.addLayer(publicOsmLayer);
                    btnPublicMapOsm.className = 'px-3 py-1.5 rounded-lg bg-[#1A449C] text-white shadow-xs transition';
                    btnPublicMapSat.className = 'px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition';
                }
            });

            btnPublicMapSat.addEventListener('click', function() {
                if (!publicMap.hasLayer(publicSatLayer)) {
                    publicMap.removeLayer(publicOsmLayer);
                    publicMap.addLayer(publicSatLayer);
                    btnPublicMapSat.className = 'px-3 py-1.5 rounded-lg bg-[#1A449C] text-white shadow-xs transition';
                    btnPublicMapOsm.className = 'px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition';
                }
            });

            // Muat Garis Batas Administrasi Jakarta Timur (Kota, 10 Kecamatan, 64 Kelurahan — tanpa masking penutup)
            const publicKecLayerGroup = L.layerGroup().addTo(publicMap);
            const publicKelLayerGroup = L.layerGroup().addTo(publicMap);

            // 1. Batas 64 Kelurahan (Hijau Tosca / Teal putus-putus agar kontras & tidak nyaru dengan jalan oranye OSM)
            fetch('/geojson/jakarta_timur_kelurahan.geojson')
                .then(res => res.json())
                .then(data => {
                    L.geoJSON(data, {
                        style: {
                            color: '#0D9488',
                            weight: 1.4,
                            opacity: 0.82,
                            dashArray: '3, 3'
                        },
                        onEachFeature: function(feature, layer) {
                            if (feature.properties && feature.properties.name) {
                                layer.bindTooltip('Kel. ' + feature.properties.name, { sticky: true });
                            }
                        }
                    }).addTo(publicKelLayerGroup);
                })
                .catch(() => {});

            // 2. Batas 10 Kecamatan (Ungu Violet tegas agar beda jelas dari jalan & kelurahan)
            fetch('/geojson/jakarta_timur_kecamatan.geojson')
                .then(res => res.json())
                .then(data => {
                    L.geoJSON(data, {
                        style: {
                            color: '#7C3AED',
                            weight: 2.4,
                            opacity: 0.92,
                            dashArray: '8, 4'
                        },
                        onEachFeature: function(feature, layer) {
                            if (feature.properties && feature.properties.name) {
                                layer.bindTooltip('Kec. ' + feature.properties.name, { sticky: true });
                            }
                        }
                    }).addTo(publicKecLayerGroup);
                })
                .catch(() => {});

            // 3. Garis Batas Luar Kota Jakarta Timur (Navy Gelap Solid dengan Halo Putih)
            fetch('/geojson/jakarta_timur_mask.json')
                .then(res => res.json())
                .then(data => {
                    if (data.boundaryPoints) {
                        L.polyline(data.boundaryPoints, {
                            color: '#ffffff',
                            weight: 6,
                            opacity: 0.75,
                            interactive: false
                        }).addTo(publicMap);

                        L.polyline(data.boundaryPoints, {
                            color: '#0F172A',
                            weight: 3.2,
                            opacity: 0.95,
                            interactive: false
                        }).addTo(publicMap);
                    }
                })
                .catch(() => {});

            // Toggle Checkbox Batas Kecamatan & Kelurahan
            const chkPublicKec = document.getElementById('chkPublicKecamatan');
            const chkPublicKel = document.getElementById('chkPublicKelurahan');
            if (chkPublicKec) {
                chkPublicKec.addEventListener('change', function(e) {
                    if (e.target.checked) publicMap.addLayer(publicKecLayerGroup);
                    else publicMap.removeLayer(publicKecLayerGroup);
                });
            }
            if (chkPublicKel) {
                chkPublicKel.addEventListener('change', function(e) {
                    if (e.target.checked) publicMap.addLayer(publicKelLayerGroup);
                    else publicMap.removeLayer(publicKelLayerGroup);
                });
            }

            // Render Buffer Fasum
            ALL_FASUMS.forEach(f => {
                if (!f.latitude || !f.longitude) return;
                L.circle([f.latitude, f.longitude], {
                    radius: f.radius_buffer_meter || 50,
                    color: '#0891B2',
                    weight: 1.5,
                    fillColor: '#06B6D4',
                    fillOpacity: 0.14,
                    dashArray: '4, 4'
                }).bindTooltip(`Zona Buffer Fasum: ${f.nama_fasilitas} (${f.radius_buffer_meter || 50}m)`).addTo(publicMap);
            });

            markerLayerGroup = L.layerGroup().addTo(publicMap);
            renderFilteredData();

            // Event Listeners: Switch & Filters
            document.getElementById('btnModePeta').addEventListener('click', () => switchViewMode('peta'));
            document.getElementById('btnModeTabel').addEventListener('click', () => switchViewMode('tabel'));

            document.getElementById('filterSearchInput').addEventListener('input', renderFilteredData);
            document.getElementById('filterKecamatanSelect').addEventListener('change', renderFilteredData);
            document.getElementById('filterKategoriSelect').addEventListener('change', renderFilteredData);
            document.getElementById('btnResetFilters').addEventListener('click', () => {
                document.getElementById('filterSearchInput').value = '';
                document.getElementById('filterKecamatanSelect').value = '';
                document.getElementById('filterKategoriSelect').value = '';
                renderFilteredData();
            });

            document.getElementById('btnHeroSearch').addEventListener('click', () => {
                const v = document.getElementById('heroSearchInput').value;
                document.getElementById('filterSearchInput').value = v;
                renderFilteredData();
                document.getElementById('direktori-peta').scrollIntoView({ behavior: 'smooth' });
            });
            document.getElementById('heroSearchInput').addEventListener('keydown', (e) => {
                if (e.key === 'Enter') document.getElementById('btnHeroSearch').click();
            });

            // Cek Keaslian Jukir
            async function doCekJukir() {
                const q = document.getElementById('inputCekJukir').value.trim();
                const box = document.getElementById('hasilCekJukir');
                if (q.length < 2) {
                    box.classList.remove('hidden');
                    box.innerHTML = `<div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 text-center font-semibold">Masukkan minimal 2 karakter kode atau nama jukir.</div>`;
                    return;
                }
                box.classList.remove('hidden');
                box.innerHTML = `<div class="text-center text-xs text-slate-400 py-3">Memeriksa database Dishub...</div>`;
                try {
                    const res = await fetch(`{{ route('public.cek-jukir') }}?q=${encodeURIComponent(q)}`);
                    const json = await res.json();
                    if (!json.found) {
                        box.innerHTML = `
                            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-center space-y-2">
                                <div class="text-xs font-extrabold text-rose-700">Juru Parkir Tidak Ditemukan di Database Resmi Dishub</div>
                                <p class="text-[11px] text-rose-600">Waspada terhadap pungutan liar tanpa atribut atau karcis resmi.</p>
                                <button type="button" onclick="openAduanModal()" class="px-3.5 py-1.5 rounded-lg bg-rose-600 text-white text-[11px] font-bold">Laporkan Jukir Tidak Resmi</button>
                            </div>
                        `;
                        return;
                    }
                    box.innerHTML = `<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">` + json.data.map(j => `
                        <div class="p-3.5 rounded-xl bg-white border border-emerald-200 shadow-xs flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 font-extrabold flex items-center justify-center flex-shrink-0 border border-emerald-100">
                                ${j.nama.charAt(0).toUpperCase()}
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-xs font-extrabold text-slate-900 truncate">${j.nama}</span>
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-emerald-100 text-emerald-800">RESMI</span>
                                </div>
                                <div class="text-[10px] font-mono text-slate-500">${j.kode_jukir || '-'} • ${j.status}</div>
                                <div class="text-[11px] text-slate-600 truncate mt-0.5">${j.lokasi}</div>
                            </div>
                        </div>
                    `).join('') + `</div>`;
                } catch (err) {
                    box.innerHTML = `<div class="p-3 rounded-xl bg-rose-50 text-xs text-rose-700 text-center">Gagal menghubungi server verifikasi.</div>`;
                }
            }
            document.getElementById('btnCekJukir').addEventListener('click', doCekJukir);
            document.getElementById('inputCekJukir').addEventListener('keydown', (e) => { if (e.key === 'Enter') doCekJukir(); });

            // =========================================================
            // CHARTS (SUWON COBALT BANNER WHITE CARDS)
            // =========================================================
            const kecLabels = @json(array_keys($chartKecamatan));
            const kecVals   = @json(array_values($chartKecamatan));
            new Chart(document.getElementById('publicKecamatanChart'), {
                type: 'bar',
                data: {
                    labels: kecLabels,
                    datasets: [{ data: kecVals, backgroundColor: '#1A449C', borderRadius: 5, maxBarThickness: 20 }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 9 } }, grid: { color: '#f1f5f9' } },
                        x: { ticks: { font: { size: 9 } }, grid: { display: false } }
                    }
                }
            });

            new Chart(document.getElementById('publicTipologiChart'), {
                type: 'doughnut',
                data: {
                    labels: @json(array_keys($chartTipologi)),
                    datasets: [{ data: @json(array_values($chartTipologi)), backgroundColor: ['#E11D48', '#F59E0B', '#059669'], borderWidth: 2, borderColor: '#fff' }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false, cutout: '64%',
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 8, font: { size: 9 }, padding: 8 } } }
                }
            });

            const aduanVals = @json(array_values($chartAduan));
            const hasAduan = aduanVals.some(v => v > 0);
            new Chart(document.getElementById('publicAduanChart'), {
                type: 'doughnut',
                data: {
                    labels: hasAduan ? @json(array_keys($chartAduan)) : ['Belum Ada Aduan'],
                    datasets: [{
                        data: hasAduan ? aduanVals : [1],
                        backgroundColor: hasAduan ? ['#E11D48', '#F59E0B', '#3B82F6', '#8B5CF6', '#06B6D4'] : ['#E2E8F0'],
                        borderWidth: 2, borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false, cutout: '64%',
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 8, font: { size: 9 }, padding: 6 } } }
                }
            });
        });
    </script>
</body>
</html>
