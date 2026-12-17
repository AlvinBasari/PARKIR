<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- PWA Meta (Android & iOS Installable) -->
        <meta name="theme-color" content="#0A1A44">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="apple-mobile-web-app-title" content="UPP Parkir">
        <link rel="manifest" href="/manifest.json">
        <link rel="apple-touch-icon" sizes="180x180" href="/images/icons/apple-touch-icon.png">
        <link rel="icon" type="image/png" sizes="192x192" href="/images/icons/icon-192x192.png">

        <!-- Fonts: Plus Jakarta Sans (Tipografi Resmi Jakarta) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <script>
            /* Synchronous check to avoid any layout flash or transition on page reload */
            (function() {
                try {
                    if (localStorage.getItem('sidebar_minimized') === 'true') {
                        document.documentElement.classList.add('sidebar-is-minimized');
                    }
                } catch(e) {}
            })();
        </script>
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            [x-cloak] { display: none !important; }

            /* Immediate zero-shift layout if sidebar is minimized */
            html.sidebar-is-minimized #mainSidebar {
                width: 5rem !important; /* w-20 */
            }

            /* Custom Ultra-Thin Translucent Scrollbar for Sidebar Navigation */
            .sidebar-scroll::-webkit-scrollbar {
                width: 4px;
            }
            .sidebar-scroll::-webkit-scrollbar-track {
                background: transparent;
            }
            .sidebar-scroll::-webkit-scrollbar-thumb {
                background: rgba(148, 163, 184, 0.2);
                border-radius: 9999px;
            }
            .sidebar-scroll::-webkit-scrollbar-thumb:hover {
                background: rgba(148, 163, 184, 0.4);
            }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Additional Styles -->
        @stack('styles')
    </head>
    <body class="antialiased overflow-hidden text-gray-800">
        <div x-data="{ 
            sidebarMinimized: localStorage.getItem('sidebar_minimized') === 'true',
            toggleSidebar() {
                this.sidebarMinimized = !this.sidebarMinimized;
                localStorage.setItem('sidebar_minimized', this.sidebarMinimized);
                if (this.sidebarMinimized) {
                    document.documentElement.classList.add('sidebar-is-minimized');
                } else {
                    document.documentElement.classList.remove('sidebar-is-minimized');
                }
            }
        }" 
        @toggle-sidebar.window="toggleSidebar()"
        class="h-screen bg-gray-100 flex overflow-hidden">
            <!-- Sidebar: Fixed 3-Zone Architecture with Minimize / Collapsible Capability -->
            <aside id="mainSidebar"
                   :class="sidebarMinimized ? 'w-20' : 'w-64 xl:w-72'" 
                   class="w-64 xl:w-72 bg-[#0B132B] text-slate-200 flex-shrink-0 hidden md:flex flex-col h-screen border-r border-slate-800/80 shadow-2xl z-30 select-none relative transition-[width] duration-300 ease-in-out">
                
                <!-- Zone 1: Fixed Agency Header (Dual Logos Gandeng DKI + Dishub) -->
                <div class="p-5 gap-2.5 border-b border-white/[0.08] flex flex-col items-center flex-shrink-0 bg-[#0B132B] relative"
                     :class="sidebarMinimized ? 'p-3 gap-2' : 'p-5 gap-2.5'">
                    
                    <!-- Top Agency Label -->
                    <div class="w-full flex items-center justify-center" x-show="!sidebarMinimized">
                        <span class="text-[9px] font-extrabold text-slate-400 uppercase tracking-widest">Dishub DKI Jakarta</span>
                    </div>
                    
                    <!-- Dual Official Logos (Gandeng) on White Badge Plate -->
                    <div :class="sidebarMinimized ? 'flex-col gap-1.5 p-2' : 'flex-row gap-3 px-4 py-2.5'" 
                         class="flex-row gap-3 px-4 py-2.5 flex items-center justify-center bg-white rounded-2xl shadow-lg border border-white/20">
                        <img src="{{ asset('images/logo-dki.svg') }}" alt="Logo DKI Jakarta" 
                             :class="sidebarMinimized ? 'h-6 w-auto' : 'h-9 w-auto'" class="h-9 w-auto object-contain" title="Pemerintah Provinsi DKI Jakarta">
                        <div x-show="!sidebarMinimized" class="h-6 w-px bg-slate-200"></div>
                        <img src="{{ asset('images/dishub-logo.png') }}" alt="Logo Dishub" 
                             :class="sidebarMinimized ? 'h-6 w-auto' : 'h-9 w-auto'" class="h-9 w-auto object-contain" title="Dinas Perhubungan">
                    </div>

                    <div class="text-center mt-0.5" x-show="!sidebarMinimized">
                        <h1 class="font-bold text-base leading-tight tracking-wide text-white">UPP Dishub</h1>
                        <p class="text-blue-300 text-xs font-semibold uppercase tracking-wider">Jakarta Timur</p>
                    </div>
                </div>

                <!-- Zone 2: Navigation Menu List (The Only Scrollable Region with Custom Scrollbar) -->
                <nav class="px-3 flex-1 overflow-y-auto py-4 space-y-5 sidebar-scroll"
                     :class="sidebarMinimized ? 'px-2' : 'px-3'">
                    
                    <!-- GROUP 1: UTAMA -->
                    <div>
                        <div x-show="!sidebarMinimized" class="px-3 mb-2">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Navigasi Utama</p>
                        </div>
                        <div x-show="sidebarMinimized" class="my-2 border-t border-white/[0.06] mx-2" x-cloak></div>
                        
                        <div class="space-y-1">
                            @if(Auth::user()->role === 'admin')
                            <a href="{{ route('dashboard') }}"
                               title="Dashboard Admin"
                               :class="sidebarMinimized ? 'justify-center px-2 py-2.5' : 'gap-3 px-3 py-2'"
                               class="gap-3 px-3 py-2 flex items-center rounded-xl text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/40' : 'text-slate-300 hover:text-white hover:bg-white/[0.06]' }}">
                                <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                <span x-show="!sidebarMinimized" class="truncate">Dashboard Admin</span>
                            </a>
                            @else
                            <a href="{{ route('staf.dashboard') }}"
                               title="Beranda Staf"
                               :class="sidebarMinimized ? 'justify-center px-2 py-2.5' : 'gap-3 px-3 py-2'"
                               class="gap-3 px-3 py-2 flex items-center rounded-xl text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('staf.dashboard') ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/40' : 'text-slate-300 hover:text-white hover:bg-white/[0.06]' }}">
                                <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('staf.dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                <span x-show="!sidebarMinimized" class="truncate">Beranda Staf</span>
                            </a>
                            @endif

                            <!-- Map Monitor (Tepat di bawah Dashboard) -->
                            <a href="{{ route('map.monitor') }}"
                               title="Map Monitor (GIS)"
                               :class="sidebarMinimized ? 'justify-center px-2 py-2.5' : 'justify-between px-3 py-2'"
                               class="justify-between px-3 py-2 flex items-center rounded-xl text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('map.monitor') ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/40' : 'text-slate-300 hover:text-white hover:bg-white/[0.06]' }}">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('map.monitor') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                    </svg>
                                    <span x-show="!sidebarMinimized" class="truncate">Map Monitor</span>
                                </div>
                                <span x-show="!sidebarMinimized" class="px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase {{ request()->routeIs('map.monitor') ? 'bg-white/20 text-white' : 'bg-blue-500/20 text-blue-300 border border-blue-400/30' }}">GIS</span>
                            </a>

                            @if(Auth::user()->role === 'admin')
                            <!-- Pemetaan Awal & Disposisi Laporan (Khusus Admin) -->
                            <a href="{{ route('map.kepler') }}"
                               title="Pemetaan Awal & Disposisi Laporan"
                               :class="sidebarMinimized ? 'justify-center px-2 py-2.5' : 'justify-between px-3 py-2'"
                               class="justify-between px-3 py-2 flex items-center rounded-xl text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('map.kepler') ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/40' : 'text-slate-300 hover:text-white hover:bg-white/[0.06]' }}">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('map.kepler') ? 'text-white' : 'text-indigo-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                                    </svg>
                                    <span x-show="!sidebarMinimized" class="truncate">Pemetaan Awal</span>
                                </div>
                                <span x-show="!sidebarMinimized" class="px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase {{ request()->routeIs('map.kepler') ? 'bg-white/20 text-white' : 'bg-indigo-500/20 text-indigo-300 border border-indigo-400/30' }}">Draf</span>
                            </a>
                            @endif
                        </div>
                    </div>

                    <!-- GROUP 2: OPERASIONAL & PENGAWASAN -->
                    <div>
                        <div x-show="!sidebarMinimized" class="px-3 mb-2">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                {{ Auth::user()->role === 'admin' ? 'Supervisi & Data' : 'Tugas Lapangan' }}
                            </p>
                        </div>
                        <div x-show="sidebarMinimized" class="my-2 border-t border-white/[0.06] mx-2" x-cloak></div>

                        <div class="space-y-1">
                            @if(Auth::user()->role === 'admin')
                            <!-- Persetujuan Lokasi Survei (Approval) -->
                            @php
                                $pendingCount = \App\Models\LokasiParkir::where('status_verifikasi', 'menunggu_persetujuan')->count();
                            @endphp
                            <a href="{{ route('lokasi.approvals') }}"
                               title="Persetujuan Lokasi ({{ $pendingCount }} Menunggu)"
                               :class="sidebarMinimized ? 'justify-center px-2 py-2.5 relative' : 'justify-between px-3 py-2'"
                               class="justify-between px-3 py-2 flex items-center rounded-xl text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('lokasi.approvals') ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/40' : 'text-slate-300 hover:text-white hover:bg-white/[0.06]' }}">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('lokasi.approvals') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span x-show="!sidebarMinimized" class="truncate">Persetujuan Lokasi</span>
                                </div>
                                @if($pendingCount > 0)
                                <span x-show="!sidebarMinimized" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 animate-pulse">
                                    {{ $pendingCount }}
                                </span>
                                <span x-show="sidebarMinimized" class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-amber-400 shadow-sm shadow-amber-400/50 animate-pulse"></span>
                                @endif
                            </a>

                            <a href="{{ route('lokasi.index') }}"
                               title="Data Lokasi Parkir"
                               :class="sidebarMinimized ? 'justify-center px-2 py-2.5' : 'gap-3 px-3 py-2'"
                               class="gap-3 px-3 py-2 flex items-center rounded-xl text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('lokasi.index') || request()->routeIs('lokasi.show') ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/40' : 'text-slate-300 hover:text-white hover:bg-white/[0.06]' }}">
                                <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('lokasi.index') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span x-show="!sidebarMinimized" class="truncate">Data Lokasi Parkir</span>
                            </a>

                            <a href="{{ route('jukir.index') }}"
                               title="Data Juru Parkir"
                               :class="sidebarMinimized ? 'justify-center px-2 py-2.5' : 'gap-3 px-3 py-2'"
                               class="gap-3 px-3 py-2 flex items-center rounded-xl text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('jukir.*') ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/40' : 'text-slate-300 hover:text-white hover:bg-white/[0.06]' }}">
                                <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('jukir.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span x-show="!sidebarMinimized" class="truncate">Data Juru Parkir</span>
                            </a>

                            <a href="{{ route('setoran.index') }}"
                               title="Catatan Setoran"
                               :class="sidebarMinimized ? 'justify-center px-2 py-2.5' : 'gap-3 px-3 py-2'"
                               class="gap-3 px-3 py-2 flex items-center rounded-xl text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('setoran.*') ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/40' : 'text-slate-300 hover:text-white hover:bg-white/[0.06]' }}">
                                <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('setoran.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <span x-show="!sidebarMinimized" class="truncate">Catatan Setoran</span>
                            </a>
                            @else
                            <!-- Staf Lapangan Tasks -->
                            <a href="{{ route('staf.survei.create') }}"
                               title="Survei Titik Baru"
                               :class="sidebarMinimized ? 'justify-center px-2 py-2.5' : 'gap-3 px-3 py-2'"
                               class="gap-3 px-3 py-2 flex items-center rounded-xl text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('staf.survei.*') ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/40' : 'text-slate-300 hover:text-white hover:bg-white/[0.06]' }}">
                                <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('staf.survei.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span x-show="!sidebarMinimized" class="truncate">Survei Titik Baru</span>
                            </a>

                            <a href="{{ route('staf.scanner') }}"
                               title="Scan QR Jukir"
                               :class="sidebarMinimized ? 'justify-center px-2 py-2.5' : 'gap-3 px-3 py-2'"
                               class="gap-3 px-3 py-2 flex items-center rounded-xl text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('staf.scanner') ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/40' : 'text-slate-300 hover:text-white hover:bg-white/[0.06]' }}">
                                <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('staf.scanner') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                </svg>
                                <span x-show="!sidebarMinimized" class="truncate">Scan QR Jukir</span>
                            </a>

                            <a href="{{ route('staf.tarik-setoran') }}"
                               title="Tarik Setoran"
                               :class="sidebarMinimized ? 'justify-center px-2 py-2.5' : 'gap-3 px-3 py-2'"
                               class="gap-3 px-3 py-2 flex items-center rounded-xl text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('staf.tarik-setoran*') ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/40' : 'text-slate-300 hover:text-white hover:bg-white/[0.06]' }}">
                                <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('staf.tarik-setoran*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <span x-show="!sidebarMinimized" class="truncate">Tarik Setoran</span>
                            </a>
                            @endif
                        </div>
                    </div>

                    @if(Auth::user()->role === 'admin')
                    <!-- GROUP 3: SPK MULTIKRITERIA (KHUSUS ADMIN) -->
                    <div>
                        <div x-show="!sidebarMinimized" class="px-3 mb-2">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Sistem Keputusan (SPK)</p>
                        </div>
                        <div x-show="sidebarMinimized" class="my-2 border-t border-white/[0.06] mx-2" x-cloak></div>

                        <div class="space-y-1">
                            <a href="{{ route('spk.index') }}"
                               title="Prioritas TOPSIS"
                               :class="sidebarMinimized ? 'justify-center px-2 py-2.5' : 'gap-3 px-3 py-2'"
                               class="gap-3 px-3 py-2 flex items-center rounded-xl text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('spk.index') ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/40' : 'text-slate-300 hover:text-white hover:bg-white/[0.06]' }}">
                                <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('spk.index') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                <span x-show="!sidebarMinimized" class="truncate">Prioritas TOPSIS</span>
                            </a>

                            <a href="{{ route('spk.ahp') }}"
                               title="Matriks Bobot AHP"
                               :class="sidebarMinimized ? 'justify-center px-2 py-2.5' : 'gap-3 px-3 py-2'"
                               class="gap-3 px-3 py-2 flex items-center rounded-xl text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('spk.ahp*') ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/40' : 'text-slate-300 hover:text-white hover:bg-white/[0.06]' }}">
                                <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('spk.ahp*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>
                                </svg>
                                <span x-show="!sidebarMinimized" class="truncate">Matriks Bobot AHP</span>
                            </a>
                        </div>
                    </div>

                    <!-- GROUP 4: ADMINISTRATOR -->
                    <div>
                        <div x-show="!sidebarMinimized" class="px-3 mb-2">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Pengaturan</p>
                        </div>
                        <div x-show="sidebarMinimized" class="my-2 border-t border-white/[0.06] mx-2" x-cloak></div>

                        <div class="space-y-1">
                            <a href="{{ route('users.index') }}"
                               title="Kelola Akun"
                               :class="sidebarMinimized ? 'justify-center px-2 py-2.5' : 'gap-3 px-3 py-2'"
                               class="gap-3 px-3 py-2 flex items-center rounded-xl text-xs font-semibold transition-colors duration-150 {{ request()->routeIs('users.*') ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/40' : 'text-slate-300 hover:text-white hover:bg-white/[0.06]' }}">
                                <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('users.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <span x-show="!sidebarMinimized" class="truncate">Kelola Akun</span>
                            </a>
                        </div>
                    </div>
                    @endif

                </nav>

                <!-- Zone 3: Fixed Bottom Profile & Logout Bar -->
                <div class="p-3 border-t border-white/[0.08] flex-shrink-0 bg-[#0B132B]"
                     :class="sidebarMinimized ? 'p-2' : 'p-3'">
                    <div class="p-2 flex items-center justify-between rounded-xl bg-white/[0.04] border border-white/[0.06] hover:bg-white/[0.07] transition-colors"
                         :class="sidebarMinimized ? 'p-2 flex flex-col items-center gap-2' : 'p-2 flex items-center justify-between'">
                        <div class="flex items-center overflow-hidden" 
                             :class="sidebarMinimized ? 'justify-center' : 'gap-2.5'"
                             title="{{ Auth::user()->name ?? 'Pengguna' }} ({{ Auth::user()->role === 'admin' ? 'Super Admin' : 'Staf Lapangan' }})">
                            <div class="relative flex-shrink-0">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-blue-600 to-indigo-500 flex items-center justify-center text-white font-extrabold text-xs shadow-sm">
                                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                                </div>
                                <span class="absolute -bottom-0.5 -right-0.5 w-2 h-2 rounded-full bg-emerald-500 border border-[#0B132B]"></span>
                            </div>
                            <div class="overflow-hidden" x-show="!sidebarMinimized">
                                <p class="text-xs font-bold text-white truncate leading-tight">{{ Auth::user()->name ?? 'Pengguna' }}</p>
                                <p class="text-[10px] text-slate-400 truncate capitalize font-medium">{{ Auth::user()->role === 'admin' ? 'Super Admin' : 'Staf Lapangan' }}</p>
                            </div>
                        </div>
                        
                        <!-- Logout Button -->
                        <form method="POST" action="{{ route('logout') }}" :class="sidebarMinimized ? 'w-full flex justify-center pt-1 border-t border-white/[0.06]' : ''">
                            @csrf
                            <button type="submit" class="p-1.5 text-slate-400 hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-colors focus:outline-none" title="Keluar (Log Out)">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>

            </aside>

            <!-- Main Content -->
            <div class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto">
                @include('layouts.navigation')

                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white shadow-sm border-b border-gray-200">
                        <div class="py-4 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="p-4 sm:p-6 flex-1 bg-gray-50 {{ Auth::check() && Auth::user()->role === 'staf' ? 'pb-24 md:pb-6' : '' }}">
                    <div class="w-full">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>

        @if(Auth::check() && Auth::user()->role === 'staf')
        <!-- Mobile Bottom Navigation Bar (Native App Experience for Staf PWA) -->
        <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-[#0B132B]/95 backdrop-blur-md border-t border-white/10 shadow-[0_-4px_20px_rgba(0,0,0,0.25)]">
            <div class="grid grid-cols-4 h-16 max-w-lg mx-auto">
                <a href="{{ route('staf.dashboard') }}"
                   class="flex flex-col items-center justify-center gap-1 text-[10px] font-bold transition {{ request()->routeIs('staf.dashboard') || request()->routeIs('dashboard') ? 'text-blue-400' : 'text-slate-400 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('staf.survei.create') }}"
                   class="flex flex-col items-center justify-center gap-1 text-[10px] font-bold transition {{ request()->routeIs('staf.survei.*') ? 'text-blue-400' : 'text-slate-400 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Survei</span>
                </a>
                <a href="{{ route('staf.scanner') }}"
                   class="flex flex-col items-center justify-center gap-1 text-[10px] font-bold transition {{ request()->routeIs('staf.scanner') ? 'text-blue-400' : 'text-slate-400 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                    </svg>
                    <span>Scan QR</span>
                </a>
                <a href="{{ route('staf.tarik-setoran') }}"
                   class="flex flex-col items-center justify-center gap-1 text-[10px] font-bold transition {{ request()->routeIs('staf.tarik-setoran*') ? 'text-emerald-400' : 'text-slate-400 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>Setoran</span>
                </a>
            </div>
        </nav>
        @endif

        @stack('scripts')
        <script>
            // Global PWA Install Prompt Handler
            window.deferredPwaPrompt = null;
            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                window.deferredPwaPrompt = e;
                window.dispatchEvent(new CustomEvent('pwa-install-available'));
            });
            window.addEventListener('appinstalled', () => {
                window.deferredPwaPrompt = null;
                window.dispatchEvent(new CustomEvent('pwa-installed'));
            });

            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(() => {});
                });
            }
        </script>
    </body>
</html>
