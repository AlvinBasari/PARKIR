<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Dashboard Monitoring Petugas dan Lokasi Parkir - Dishub Jaktim</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Outfit', sans-serif; }
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
    </style>
</head>
<body class="antialiased bg-gray-50 text-gray-800 selection:bg-blue-500 selection:text-white">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Left Side: Branding & Visuals -->
        <div class="hidden md:flex md:w-1/2 lg:w-7/12 bg-[#0A1A44] relative items-center justify-center overflow-hidden">
            <!-- Background Image/Gradient with Overlay -->
            <div class="absolute inset-0 bg-gradient-to-br from-[#0A1A44] via-[#102B6D] to-[#040C22] z-0"></div>
            
            <!-- Decorative Elements -->
            <div class="absolute top-0 left-0 w-full h-full opacity-5 pointer-events-none z-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
            
            <!-- Glassmorphism Card for Branding -->
            <div class="relative z-10 w-full max-w-2xl p-12 mx-8 backdrop-blur-md bg-white/5 rounded-3xl border border-white/10 shadow-2xl">
                <div class="flex items-center space-x-6 mb-8">
                    <div class="bg-white p-3 rounded-2xl shadow-xl">
                        <img src="{{ asset('images/dishub-logo.png') }}" alt="Logo Dishub" class="w-16 h-16 object-contain">
                    </div>
                    <div class="h-14 w-px bg-white/20"></div>
                    <div>
                        <h2 class="text-white/90 text-lg font-semibold tracking-wide uppercase">Unit Pengelola Perparkiran</h2>
                        <h3 class="text-blue-300 text-sm font-medium tracking-wider">Dinas Perhubungan DKI Jakarta Timur</h3>
                    </div>
                </div>
                
                <h1 class="text-4xl lg:text-5xl font-extrabold text-white leading-tight mb-6">
                    Dashboard Monitoring <br/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300">Petugas & Lokasi Parkir</span>
                </h1>
                
                <p class="text-blue-100/70 text-lg leading-relaxed max-w-xl font-light">
                    Sistem informasi terpadu untuk pendataan jukir, monitoring setoran pendapatan, dan evaluasi juru parkir di wilayah administratif Jakarta Timur.
                </p>
                
                <div class="mt-12 flex items-center space-x-4 text-white/40 text-sm font-medium">
                    <span>&copy; {{ date('Y') }} Unit Pengelola Perparkiran</span>
                    <span>&bull;</span>
                    <span>Versi 1.0.0</span>
                </div>
            </div>
            
            <!-- Glowing Orbs Background -->
            <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-blue-600 rounded-full mix-blend-screen filter blur-[100px] opacity-40 animate-blob"></div>
            <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-cyan-600 rounded-full mix-blend-screen filter blur-[100px] opacity-40 animate-blob animation-delay-2000"></div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="w-full md:w-1/2 lg:w-5/12 flex items-center justify-center p-8 sm:p-12 lg:p-24 bg-white relative">
            <div class="w-full max-w-md space-y-8 relative z-10">
                <!-- Mobile Only Header -->
                <div class="md:hidden text-center mb-10">
                    <div class="inline-block bg-white p-3 rounded-2xl shadow-md border border-gray-100 mb-4">
                        <img src="{{ asset('images/dishub-logo.png') }}" alt="Logo Dishub" class="w-16 h-16 object-contain">
                    </div>
                    <h2 class="text-2xl font-extrabold text-gray-900">UPP Dishub Jaktim</h2>
                    <p class="text-gray-500 text-sm mt-1">Sistem Monitoring Petugas Parkir</p>
                </div>

                <div class="text-center md:text-left">
                    <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Selamat Datang</h2>
                    <p class="mt-2 text-sm text-gray-500 font-medium">Silakan masuk menggunakan akun Anda untuk melanjutkan.</p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="mt-10 space-y-6">
                    @csrf

                    <!-- Email Address -->
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-semibold text-gray-700">Alamat Email</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400 group-focus-within:text-blue-500 transition-colors">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                </svg>
                            </div>
                            <input id="email" name="email" type="email" required autofocus autocomplete="username" value="{{ old('email', 'admin@dishub.test') }}"
                                class="appearance-none block w-full pl-11 px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 text-gray-900 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white sm:text-sm transition-all duration-200 ease-in-out" 
                                placeholder="nama@dishub.jakarta.go.id">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-xs font-medium" />
                    </div>

                    <!-- Password -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-sm font-semibold text-gray-700">Kata Sandi</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700 transition-colors">
                                    Lupa sandi?
                                </a>
                            @endif
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400 group-focus-within:text-blue-500 transition-colors">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input id="password" name="password" type="password" required autocomplete="current-password" value="password"
                                class="appearance-none block w-full pl-11 px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 text-gray-900 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white sm:text-sm transition-all duration-200 ease-in-out" 
                                placeholder="••••••••">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-xs font-medium" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center mt-6">
                        <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded transition duration-150 ease-in-out cursor-pointer">
                        <label for="remember_me" class="ml-2.5 block text-sm font-medium text-gray-600 cursor-pointer select-none">
                            Ingat saya di perangkat ini
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full flex justify-center items-center py-3.5 px-4 border border-transparent rounded-xl shadow-lg shadow-blue-500/30 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 transform hover:-translate-y-0.5 active:translate-y-0">
                            Masuk ke Dashboard
                            <svg class="ml-2 -mr-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Minimal decorative element on the right side -->
            <div class="absolute bottom-0 right-0 p-8 hidden lg:block opacity-[0.03] pointer-events-none">
                <svg width="200" height="200" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="100" cy="100" r="99" stroke="#1D4ED8" stroke-width="2" stroke-dasharray="8 8"/>
                    <circle cx="100" cy="100" r="69" stroke="#1D4ED8" stroke-width="2" stroke-dasharray="4 4"/>
                    <circle cx="100" cy="100" r="39" stroke="#1D4ED8" stroke-width="2"/>
                </svg>
            </div>
        </div>
    </div>
</body>
</html>
