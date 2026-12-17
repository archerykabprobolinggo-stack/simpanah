<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARKABPRO — Archery Club</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        arkab: {
                            purple: '#2D1540',
                            purpleHover: '#3D1C57',
                            gold: '#FACC15',
                            green: '#15803D',
                            maroon: '#4A1D24',
                            bg: '#F8FAFC'
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-arkab-bg min-h-screen font-sans flex antialiased" x-data="{ sidebarOpen: false }">

    <!-- Container Full Screen -->
    <div class="w-full min-h-screen flex flex-col md:flex-row overflow-hidden relative">

        <!-- ================= BACKDROP OVERLAY (Mobile) ================= -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false" 
             class="fixed inset-0 bg-black/60 z-30 md:hidden"
             x-cloak>
        </div>

        <!-- ================= SIDEBAR (DESKTOP & MOBILE DRAWER) ================= -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'" 
               class="fixed md:static inset-y-0 left-0 w-64 bg-arkab-purple text-white p-6 flex flex-col justify-between shrink-0 shadow-2xl md:shadow-xl z-50 transform transition-transform duration-300 ease-in-out h-full overflow-y-auto">
            
            <div>
                <!-- Brand Logo (Ukuran Logo Diperbesar Sesuai Kotak) -->
                <div class="mb-8 flex items-center gap-3.5 group">
                    <div class="w-12 h-12 rounded-2xl bg-white/10 p-1 flex items-center justify-center shrink-0 border border-white/20 shadow-lg backdrop-blur-sm group-hover:scale-105 transition duration-300 overflow-hidden">
                        <img src="{{ asset('images/logo_club_display.png') }}" 
                            alt="Logo ARKABPRO" 
                            class="w-full h-full object-contain scale-110 drop-shadow-md"
                            onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=ARKABPRO&background=FACC15&color=2D1540&size=128';">
                    </div>
                    <div>
                        <h1 class="text-lg font-black tracking-wider text-white leading-tight">ARKABPRO</h1>
                        <p class="text-[10px] font-semibold text-arkab-gold/90 tracking-wider uppercase">Archery Club</p>
                    </div>
                </div>

                <!-- Navigation Sidebar -->
                <nav class="space-y-1.5" @click="sidebarOpen = false">
                    @if((auth()->user()->role ?? '') === 'admin')
                        @include('layouts.partials.sidebar-admin')
                    @elseif((auth()->user()->role ?? '') === 'pelatih' || (auth()->user()->role ?? '') === 'coach')
                        @include('layouts.partials.sidebar-pelatih')
                    @else
                        @include('layouts.partials.sidebar-atlet')
                    @endif
                </nav>
            </div>

            <!-- Profile & Logout Section (Foto Profil Dinamis) -->
            <div class="pt-5 border-t border-white/10 mt-6 shrink-0 overflow-hidden">
                <div class="flex items-center justify-between gap-2 min-w-0">
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        <!-- Foto Profil User -->
                        <div class="w-10 h-10 rounded-full bg-arkab-gold/20 border-2 border-arkab-gold/60 flex items-center justify-center shrink-0 overflow-hidden shadow-sm">
                            @php
                                $userPhoto = auth()->user()->profile_photo_path ?? auth()->user()->photo ?? null;
                            @endphp

                            @if($userPhoto)
                                <img src="{{ asset('storage/' . $userPhoto) }}" 
                                     alt="{{ auth()->user()->name }}" 
                                     class="w-full h-full object-cover"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <span class="hidden font-black text-arkab-gold text-sm">
                                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                                </span>
                            @else
                                <span class="font-black text-arkab-gold text-sm">
                                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                                </span>
                            @endif
                        </div>

                        <!-- Data User & Role -->
                        <div class="text-xs min-w-0 flex-1">
                            <p class="font-bold text-white truncate leading-snug" title="{{ auth()->user()->name ?? 'User' }}">
                                {{ auth()->user()->name ?? 'User' }}
                            </p>
                            <span class="inline-block px-2 py-0.5 mt-0.5 text-[9px] font-bold uppercase tracking-wider rounded-md bg-white/10 text-arkab-gold border border-white/10">
                                {{ auth()->user()->role ?? 'User' }}
                            </span>
                        </div>
                    </div>

                    <!-- Tombol Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit" title="Logout" class="p-2 text-slate-300 hover:text-red-400 hover:bg-white/10 rounded-xl transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- ================= AREA KONTEN UTAMA & TOPBAR ================= -->
        <div class="flex-1 flex flex-col justify-between bg-slate-50 overflow-y-auto h-screen w-full">
            
            <!-- 1. TOPBAR -->
            @include('layouts.partials.topbar')

            <!-- 2. KONTEN HALAMAN UTAMA -->
            <main class="p-4 sm:p-6 md:p-8 lg:p-10 flex-1">
                @yield('content')
            </main>

            <!-- 3. FOOTER -->
            <footer class="p-4 px-6 md:px-8 border-t border-slate-200/80 bg-white text-center md:text-right shrink-0">
                <p class="text-[11px] text-slate-500 font-medium">
                    <span class="font-bold text-arkab-purple">ARKABPRO</span> v1.0.0 &copy; {{ date('Y') }} — Dikembangkan oleh <strong class="text-slate-700">Ferdi Candra Aditiya</strong>
                </p>
            </footer>

        </div>

    </div>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</body>
</html>