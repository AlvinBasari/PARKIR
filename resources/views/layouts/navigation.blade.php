<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-xl border-b border-gray-100 sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Left Side: Breadcrumb / Title & Mobile Menu Button -->
            <div class="flex items-center gap-4 flex-1">
                <!-- Hamburger (Mobile Only) -->
                <div class="-ms-2 flex items-center md:hidden">
                    <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-xl text-gray-400 hover:text-blue-600 hover:bg-blue-50 focus:outline-none focus:bg-blue-50 focus:text-blue-600 transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Desktop Sidebar Toggle Button -->
                <button @click="$dispatch('toggle-sidebar')" 
                        type="button"
                        class="hidden md:inline-flex items-center justify-center p-2 rounded-xl text-gray-500 hover:text-blue-600 hover:bg-blue-50 transition duration-150 ease-in-out focus:outline-none" 
                        title="Perkecil / Perluas Sidebar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                    </svg>
                </button>

                <!-- Page Title / Breadcrumb -->
                <div class="hidden sm:flex items-center gap-2 text-sm font-medium text-gray-500">
                    <span class="text-blue-700 bg-blue-50 px-2.5 py-1 rounded-md font-extrabold tracking-wide border border-blue-100">
                        UPP Dishub
                    </span>
                    <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span class="text-gray-800 font-bold">
                        @if(request()->routeIs('dashboard'))
                            Dashboard Admin
                        @elseif(request()->routeIs('lokasi.*'))
                            Manajemen Lokasi Parkir
                        @elseif(request()->routeIs('jukir.*'))
                            Data Juru Parkir
                        @elseif(request()->routeIs('setoran.*'))
                            Catatan Setoran
                        @elseif(request()->routeIs('map.kepler'))
                            Pemetaan Awal (Draf Laporan)
                        @elseif(request()->routeIs('map.*'))
                            Map Monitor (GIS)
                        @elseif(request()->routeIs('spk.index'))
                            SPK Prioritas Penertiban (TOPSIS)
                        @elseif(request()->routeIs('spk.ahp*'))
                            SPK Matriks Bobot Kriteria (AHP)
                        @elseif(request()->routeIs('profile.*'))
                            Pengaturan Profil
                        @else
                            Halaman
                        @endif
                    </span>
                </div>
            </div>

            <!-- Center Side: App Name & Developer -->
            <div class="hidden lg:flex flex-1 flex-col items-center justify-center">
                <span class="font-extrabold text-[#0A1A44] uppercase tracking-widest text-sm leading-tight">
                    Dashboard Monitoring Parkir
                </span>
                <span class="text-[10px] text-gray-500 font-medium tracking-wide mt-0.5">
                    Developed by <span class="font-bold text-blue-600">Asep Permadi</span>
                </span>
            </div>

            <!-- Right Side: Actions & Profile -->
            <div class="flex items-center justify-end gap-3 sm:gap-5 flex-1">
                <!-- Vertical Divider -->
                <div class="h-8 w-px bg-gray-200 hidden sm:block"></div>

                <!-- Settings Dropdown -->
                <div class="flex items-center">
                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button
                                class="flex items-center gap-2 p-1 border border-transparent text-sm leading-4 font-medium rounded-full text-gray-500 bg-white hover:bg-gray-50 focus:outline-none transition ease-in-out duration-150">
                                <div
                                    class="w-9 h-9 rounded-full bg-gradient-to-br from-[#0A1A44] to-[#16388A] flex items-center justify-center text-white font-bold shadow-md border-2 border-white">
                                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                                </div>
                                <div class="hidden sm:block text-left mr-1">
                                    <p class="text-sm font-extrabold text-gray-800 leading-none">
                                        {{ Auth::user()->name }}</p>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-1">
                                        {{ Auth::user()->role ?? 'Admin' }}</p>
                                </div>
                                <div class="hidden sm:block">
                                    <svg class="fill-current h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/50">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-0.5">Masuk
                                    sebagai</p>
                                <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->email }}</p>
                            </div>

                            <div class="py-1">
                                <x-dropdown-link :href="route('profile.edit')"
                                    class="flex items-center gap-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 font-medium transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                        </path>
                                    </svg>
                                    {{ __('Pengaturan Profil') }}
                                </x-dropdown-link>
                            </div>

                            <div class="border-t border-gray-100 py-1">
                                <!-- Authentication -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                        class="flex items-center gap-2 text-red-600 hover:text-red-700 hover:bg-red-50 font-bold transition-colors"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                            </path>
                                        </svg>
                                        {{ __('Keluar (Log Out)') }}
                                    </x-dropdown-link>
                                </form>
                            </div>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}"
        class="hidden md:hidden border-t border-gray-100 bg-white shadow-lg absolute w-full z-50">
        <div class="pt-2 pb-3 space-y-1 px-2">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                class="rounded-lg">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-400' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    {{ __('Dashboard') }}
                </div>
            </x-responsive-nav-link>

            <!-- Map Monitor Tepat di Bawah Dashboard -->
            <x-responsive-nav-link :href="route('map.monitor')" :active="request()->routeIs('map.*')"
                class="rounded-lg">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 {{ request()->routeIs('map.*') ? 'text-blue-600' : 'text-gray-400' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                    </svg>
                    {{ __('Map Monitor') }}
                </div>
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('lokasi.index')" :active="request()->routeIs('lokasi.*')"
                class="rounded-lg">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 {{ request()->routeIs('lokasi.*') ? 'text-blue-600' : 'text-gray-400' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    {{ __('Lokasi Parkir') }}
                </div>
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('jukir.index')" :active="request()->routeIs('jukir.*')"
                class="rounded-lg">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 {{ request()->routeIs('jukir.*') ? 'text-blue-600' : 'text-gray-400' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    {{ __('Juru Parkir') }}
                </div>
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('setoran.index')" :active="request()->routeIs('setoran.*')"
                class="rounded-lg">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 {{ request()->routeIs('setoran.*') ? 'text-blue-600' : 'text-gray-400' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    {{ __('Catatan Setoran') }}
                </div>
            </x-responsive-nav-link>

            @if(Auth::user()->role === 'admin')
            <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')"
                class="rounded-lg">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 {{ request()->routeIs('users.*') ? 'text-blue-600' : 'text-gray-400' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    {{ __('Kelola Akun') }}
                </div>
            </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-4 border-t border-gray-200 bg-gray-50">
            <div class="px-4 flex items-center gap-4">
                <div
                    class="w-12 h-12 rounded-full bg-gradient-to-br from-[#0A1A44] to-[#16388A] flex items-center justify-center text-white font-bold shadow-md border-2 border-white">
                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                </div>
                <div>
                    <div class="font-extrabold text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-4 space-y-1 px-2">
                <x-responsive-nav-link :href="route('profile.edit')" class="rounded-lg flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    {{ __('Pengaturan Profil') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        class="rounded-lg flex items-center gap-2 text-red-600 font-bold"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                            </path>
                        </svg>
                        {{ __('Keluar (Log Out)') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>