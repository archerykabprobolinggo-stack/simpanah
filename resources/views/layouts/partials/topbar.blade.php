<!-- TOPBAR NAVIGATION -->
<header class="bg-[#2D1540] text-white shadow-md border-b border-white/10 sticky top-0 z-30 px-3 sm:px-6 py-2.5">
    <div class="flex items-center justify-between gap-2">
        
        <!-- SISI KIRI: Toggle Sidebar & Brand -->
        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
            <button @click="sidebarOpen = !sidebarOpen" 
                    class="md:hidden p-1.5 rounded-lg text-slate-200 hover:text-white hover:bg-white/10 focus:outline-none transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <span class="text-sm sm:text-base font-bold text-white tracking-wide">
                SIMPANAH
            </span>
        </div>

        <!-- SISI KANAN: Profil User -->
        <div class="flex items-center gap-2 sm:gap-4 shrink-0">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-amber-400/20 text-amber-300 border border-amber-300/40 flex items-center justify-center font-bold text-xs shrink-0">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
                <span class="hidden sm:inline text-xs font-medium text-slate-200 truncate max-w-[140px]">
                    <strong class="text-white">{{ auth()->user()->name ?? 'User' }}</strong>
                </span>
            </div>
        </div>

    </div>
</header>