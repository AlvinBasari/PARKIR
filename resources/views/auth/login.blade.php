<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Sistem Monitoring Parkir - UPP Dishub DKI Jakarta Timur</title>
    
    <!-- PWA Meta (Android & iOS Installable) -->
    <meta name="theme-color" content="#0A1A44">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="UPP Parkir">
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" sizes="180x180" href="/images/icons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/images/icons/icon-192x192.png">

    <!-- Official Typography: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="h-screen max-h-screen overflow-hidden bg-slate-900 text-slate-800 antialiased selection:bg-blue-600 selection:text-white">
    <div class="h-full w-full flex flex-col lg:flex-row overflow-hidden">
        
        <!-- ============================================================== -->
        <!-- LEFT SIDE (60%): BACKGROUND FOTO KOTA JAKARTA & IDENTITAS RESMI -->
        <!-- ============================================================== -->
        <div class="hidden lg:flex lg:w-7/12 xl:w-3/5 h-full relative flex-col justify-between p-8 xl:p-12 overflow-hidden bg-slate-950">
            
            <!-- Foto Skyline Jakarta Jelas (Vibrant & Natural) -->
            <div class="absolute inset-0 z-0">
                <img src="{{ asset('images/jakarta-bg.jpg') }}" alt="Skyline Kota Jakarta" 
                     class="w-full h-full object-cover object-center filter brightness-[0.78] contrast-[1.08]">
                <!-- Gradien lembut vertikal & horizontal agar foto tetap tajam & teks terbaca sempurna -->
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/40 to-slate-950/60"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-transparent to-slate-950/40"></div>
            </div>

            <!-- Top Header: Logo Ganda Resmi Pemprov DKI & Dishub -->
            <div class="relative z-10">
                <div class="flex items-center gap-3.5 bg-slate-950/60 backdrop-blur-md px-4 py-2.5 rounded-2xl border border-white/10 w-fit shadow-lg">
                    <img src="{{ asset('images/logo-dki.svg') }}" alt="Lambang Jaya Raya DKI Jakarta" class="h-10 w-auto object-contain" title="Pemerintah Provinsi DKI Jakarta">
                    <div class="h-7 w-px bg-white/20"></div>
                    <img src="{{ asset('images/dishub-logo.png') }}" alt="Logo Dinas Perhubungan" class="h-9 w-auto object-contain" title="Dinas Perhubungan">
                    
                    <div class="text-left pl-1">
                        <p class="text-white font-extrabold text-[11px] tracking-wider uppercase leading-tight">Pemerintah Provinsi DKI Jakarta</p>
                        <p class="text-blue-300 text-[11px] font-semibold leading-tight">Dinas Perhubungan • Unit Pengelola Perparkiran</p>
                    </div>
                </div>
            </div>

            <!-- Center Content: Judul & Informasi Sistem -->
            <div class="relative z-10 max-w-xl my-auto py-4">
                <h1 class="text-3xl xl:text-4xl font-black text-white leading-tight tracking-tight mb-3">
                    Monitoring & Penataan <br>
                    <span class="text-blue-300">Titik Lokasi Parkir</span>
                </h1>

                <p class="text-slate-300 text-xs xl:text-sm leading-relaxed mb-6 font-normal">
                    Sistem Informasi Geografis (GIS) terpadu Unit Pengelola Perparkiran untuk pemetaan dan pendataan titik parkir tepi jalan, pelataran usaha, serta dalam gedung, supervisi survei lapangan, dan penentuan prioritas penertiban berbasis AHP-TOPSIS di wilayah Jakarta Timur.
                </p>

                <!-- 3 Metric Info Strips -->
                <div class="grid grid-cols-3 gap-3">
                    <div class="bg-slate-950/60 backdrop-blur-md p-3 rounded-2xl border border-white/10 text-left">
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Cakupan Wilayah</p>
                        <p class="text-sm xl:text-base font-extrabold text-white mt-0.5">10 Kecamatan</p>
                        <p class="text-[10px] text-blue-300 mt-0.5">Jakarta Timur</p>
                    </div>

                    <div class="bg-slate-950/60 backdrop-blur-md p-3 rounded-2xl border border-white/10 text-left">
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Tipologi Parkir</p>
                        <p class="text-sm xl:text-base font-extrabold text-white mt-0.5">3 Kategori</p>
                        <p class="text-[10px] text-blue-300 mt-0.5">Jalan, Usaha & Gedung</p>
                    </div>

                    <div class="bg-slate-950/60 backdrop-blur-md p-3 rounded-2xl border border-white/10 text-left">
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Metode SPK</p>
                        <p class="text-sm xl:text-base font-extrabold text-white mt-0.5">AHP - TOPSIS</p>
                        <p class="text-[10px] text-blue-300 mt-0.5">Analisis Multikriteria</p>
                    </div>
                </div>
            </div>

            <!-- Bottom Left: Jam Operasional Live & Alamat Kantor -->
            <div class="relative z-10 flex items-center justify-between pt-4 border-t border-white/10 text-slate-300 text-[11px]">
                <div class="flex items-center gap-2">
                    <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Suku Dinas Perhubungan Jakarta Timur • Jl. Pegambiran No. 5, Rawamangun</span>
                </div>
                <div class="flex items-center gap-1.5 font-mono text-slate-300">
                    <span id="liveClock" class="font-bold text-white">00:00:00</span> WIB
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- RIGHT SIDE (40%): DEDICATED LOGIN PANEL (PADAT, RAPI, NO SCROLL)-->
        <!-- ============================================================== -->
        <div class="w-full lg:w-5/12 xl:w-2/5 h-full bg-white flex flex-col justify-between p-6 sm:p-8 xl:p-10 shadow-2xl relative z-10 overflow-hidden">
            
            <!-- Mobile Brand Header (Visible only on mobile) -->
            <div class="lg:hidden flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/logo-dki.svg') }}" alt="DKI Jakarta" class="h-8 w-auto">
                    <div class="h-6 w-px bg-slate-200"></div>
                    <img src="{{ asset('images/dishub-logo.png') }}" alt="Dishub" class="h-7 w-auto">
                    <div class="pl-1">
                        <p class="font-extrabold text-[11px] text-[#0A1A44] leading-tight">UPP Dishub Jaktim</p>
                        <p class="text-[9px] text-slate-400">Sistem Monitoring Parkir</p>
                    </div>
                </div>
                <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    Online
                </span>
            </div>

            <!-- Form Container Wrapper -->
            <div class="my-auto max-w-sm w-full mx-auto">
                
                <!-- Panel Header -->
                <div class="mb-5">
                    <h2 class="text-2xl font-black text-[#0A1A44] tracking-tight">
                        Masuk ke Akun Anda
                    </h2>
                    <p class="text-xs text-slate-500 mt-1 font-medium">
                        Masukkan akun terdaftar untuk mengakses dashboard supervisi atau modul staf lapangan.
                    </p>
                </div>

                <!-- Session Flash -->
                <x-auth-session-status class="mb-3" :status="session('status')" />

                <!-- Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-3.5">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Alamat Email
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-600 transition-colors">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"/>
                                </svg>
                            </div>
                            <input id="email" name="email" type="email" required autofocus autocomplete="username" 
                                value="{{ old('email', 'aseprohmanpermadi@gmail.com') }}"
                                class="appearance-none block w-full pl-10 pr-3.5 py-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent focus:bg-white transition-all font-semibold" 
                                placeholder="nama@dishub.jakarta.go.id">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-600 text-[11px] font-semibold" />
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                Kata Sandi
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-[11px] font-semibold text-blue-600 hover:text-blue-800 transition-colors">
                                    Lupa sandi?
                                </a>
                            @endif
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-600 transition-colors">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <input id="password" name="password" type="password" required autocomplete="current-password" value="password"
                                class="appearance-none block w-full pl-10 pr-3.5 py-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-900 text-xs focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent focus:bg-white transition-all font-semibold" 
                                placeholder="••••••••">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-600 text-[11px] font-semibold" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between pt-0.5">
                        <label for="remember_me" class="flex items-center cursor-pointer select-none">
                            <input id="remember_me" name="remember" type="checkbox" class="h-3.5 w-3.5 text-blue-600 focus:ring-blue-500 border-slate-300 rounded cursor-pointer">
                            <span class="ml-2 text-xs font-medium text-slate-600">
                                Ingat sesi perangkat ini
                            </span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-1.5">
                        <button type="submit" class="w-full flex justify-center items-center py-3 px-4 rounded-xl text-xs font-bold uppercase tracking-wider text-white bg-[#0A1A44] hover:bg-[#122A6E] active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#0A1A44] shadow-md transition-all duration-150 gap-2">
                            <span>Masuk ke Sistem</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </form>

                <!-- Quick Test Credentials Pills -->
                <div class="mt-4 pt-3.5 border-t border-slate-100">
                    <span class="text-[10px] font-bold uppercase text-slate-400 tracking-wider block mb-1.5 text-center">
                        Pilih Akun Demo Pengujian:
                    </span>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <button type="button" 
                                onclick="document.getElementById('email').value='aseprohmanpermadi@gmail.com';document.getElementById('password').value='password';" 
                                class="p-2 rounded-xl border border-blue-200 bg-blue-50/60 hover:bg-blue-100 text-left transition duration-150 group">
                            <span class="font-bold text-[#0A1A44] text-[11px] block group-hover:text-blue-700">Staf Lapangan (Asep)</span>
                            <span class="text-[9px] text-slate-500 leading-none">Survei, QR & Setoran</span>
                        </button>
                        <button type="button" 
                                onclick="document.getElementById('email').value='admin@dishub.test';document.getElementById('password').value='password';" 
                                class="p-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-left transition duration-150 group">
                            <span class="font-bold text-[#0A1A44] text-[11px] block group-hover:text-blue-700">Super Admin</span>
                            <span class="text-[9px] text-slate-500 leading-none">Supervisi & ACC</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Bottom Disclaimer Notice -->
            <div class="pt-3 border-t border-slate-100 text-center">
                <p class="text-[10px] text-slate-400 leading-tight">
                    Unit Pengelola Perparkiran Dinas Perhubungan DKI Jakarta • Perda No. 5/2012
                </p>
            </div>

        </div>

    </div>

    <!-- Live Clock Script (WIB) -->
    <script>
        function updateClock() {
            const now = new Date();
            const options = { 
                timeZone: 'Asia/Jakarta', 
                hour12: false, 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit' 
            };
            const clockEl = document.getElementById('liveClock');
            if (clockEl) {
                clockEl.textContent = now.toLocaleTimeString('id-ID', options);
            }
        }
        setInterval(updateClock, 1000);
        updateClock();

        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(() => {});
            });
        }
    </script>
</body>
</html>
