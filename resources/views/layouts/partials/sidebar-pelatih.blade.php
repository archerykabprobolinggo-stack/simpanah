<!-- MAIN MENU -->
<div class="px-4 py-2 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Main Menu</div>

<!-- Dashboard Perkembangan Atlet -->
<a href="{{ route('coach.dashboard') }}" 
   class="flex items-center gap-3 px-4 py-3 text-xs font-semibold rounded-2xl transition {{ request()->routeIs('coach.dashboard') || request()->routeIs('coach.athletes*') ? 'bg-white/10 text-white' : 'text-slate-400 hover:text-white' }}">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
    <span>Perkembangan Atlet</span>
</a>

<!-- Menu Laporan Scoring Atlet -->
<a href="{{ route('coach.reports.index') }}" 
   class="flex items-center gap-3 px-4 py-3 text-xs font-semibold rounded-2xl transition {{ request()->routeIs('coach.reports*') ? 'bg-white/10 text-white' : 'text-slate-400 hover:text-white' }}">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
    <span>Laporan</span>
</a>