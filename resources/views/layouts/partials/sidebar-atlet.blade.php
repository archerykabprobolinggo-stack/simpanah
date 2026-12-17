<p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2 px-3">
    MENU ATLET
</p>

<!-- Dashboard / Riwayat Skoring -->
<a href="{{ route('athlete.dashboard') }}" 
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('athlete.dashboard') ? 'bg-white text-arkab-purple shadow-md font-bold' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 012-2h2a2 2 0 012 2v6m-6 0h6m2 0h3a2 2 0 002-2v-5a2 2 0 00-2-2h-2a2 2 0 00-2 2v7zm-8 0H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2v12z" />
    </svg>
    <span>Riwayat & Dashboard</span>
</a>

<!-- Input Scoring -->
<a href="{{ route('athlete.scoring.create') }}" 
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('athlete.scoring.create') ? 'bg-white text-arkab-purple shadow-md font-bold' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
    </svg>
    <span>Input Scoring</span>
</a>