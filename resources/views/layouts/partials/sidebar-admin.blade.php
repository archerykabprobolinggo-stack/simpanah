<div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-3 mb-2">Main Menu</div>

<!-- 1. Dashboard -->
<a href="{{ route('admin.dashboard') }}" 
   class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold rounded-2xl transition duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-white text-arkab-purple shadow-md font-bold' : 'text-slate-300 hover:bg-arkab-purpleHover hover:text-white' }}">
    <svg class="w-4 h-4 {{ request()->routeIs('admin.dashboard') ? 'text-arkab-purple' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
    <span>Dashboard</span>
</a>

<div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-3 mt-4 mb-2">Manajemen Pembinaan</div>

<!-- 2. Data Atlet -->
<a href="{{ route('admin.atlet.index') }}" 
   class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold rounded-2xl transition duration-200 {{ request()->routeIs('admin.atlet.*') ? 'bg-white text-arkab-purple shadow-md font-bold' : 'text-slate-300 hover:bg-arkab-purpleHover hover:text-white' }}">
    <svg class="w-4 h-4 {{ request()->routeIs('admin.atlet.*') ? 'text-arkab-purple' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
    <span>Data Atlet</span>
</a>

<!-- 3. Data Pelatih -->
<a href="{{ route('admin.pelatih.index') }}" 
   class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold rounded-2xl transition duration-200 {{ request()->routeIs('admin.pelatih.*') ? 'bg-white text-arkab-purple shadow-md font-bold' : 'text-slate-300 hover:bg-arkab-purpleHover hover:text-white' }}">
    <svg class="w-4 h-4 {{ request()->routeIs('admin.pelatih.*') ? 'text-arkab-purple' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
    <span>Data Pelatih</span>
</a>

<div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-3 mt-4 mb-2">Aset & Akun</div>

<!-- 4. Peralatan & Inventaris -->
<a href="{{ route('admin.peralatan.index') }}" 
   class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold rounded-2xl transition duration-200 {{ request()->routeIs('admin.peralatan.*') ? 'bg-white text-arkab-purple shadow-md font-bold' : 'text-slate-300 hover:bg-arkab-purpleHover hover:text-white' }}">
    <svg class="w-4 h-4 {{ request()->routeIs('admin.peralatan.*') ? 'text-arkab-purple' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
    <span>Peralatan & Inventaris</span>
</a>

<!-- 5. Akun & Role User -->
<a href="{{ route('admin.users.index') }}" 
   class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold rounded-2xl transition duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-white text-arkab-purple shadow-md font-bold' : 'text-slate-300 hover:bg-arkab-purpleHover hover:text-white' }}">
    <svg class="w-4 h-4 {{ request()->routeIs('admin.users.*') ? 'text-arkab-purple' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
    <span>Akun & Role User</span>
</a>