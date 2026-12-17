<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Dashboard Administrator') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-[#2D1540] to-[#4A1D24] overflow-hidden shadow-xl sm:rounded-2xl p-6 text-white flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h3 class="text-xl font-black">Selamat Datang, {{ Auth::user()->name }}! 👋</h3>
                    <p class="text-xs text-slate-200 mt-1">Panel kontrol utama manajemen club panahan ARKABPRO. Anda memiliki hak akses penuh sebagai Administrator.</p>
                </div>
                <div class="shrink-0">
                    <a href="{{ route('admin.settings.index') }}" class="bg-yellow-400 hover:bg-yellow-500 text-[#2D1540] font-bold text-xs px-4 py-2.5 rounded-xl transition shadow flex items-center gap-2">
                        <span>⚙️ Kelola Landing Page</span>
                    </a>
                </div>
            </div>

            <!-- Quick Stats / Info Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status Sistem</p>
                    <h4 class="text-lg font-black text-slate-800 mt-1">Aktif & Normal</h4>
                    <p class="text-xs text-emerald-600 font-semibold mt-1">ATLAS Engine Terintegrasi</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Peran Akun</p>
                    <h4 class="text-lg font-black text-slate-800 mt-1 capitalize">{{ Auth::user()->role }}</h4>
                    <p class="text-xs text-indigo-600 font-semibold mt-1">Hak Akses Penuh</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Waktu Sistem</p>
                    <h4 class="text-lg font-black text-slate-800 mt-1">{{ date('d M Y') }}</h4>
                    <p class="text-xs text-slate-500 font-semibold mt-1">Standar Waktu WIB</p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>