@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-arkab-purple tracking-tight">Manajemen Data Pelatih</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola identitas, lisensi kepelatihan, dan status pembinaan pelatih.</p>
        </div>
        <a href="{{ route('admin.pelatih.create') }}" class="inline-flex items-center gap-2 bg-arkab-purple hover:bg-arkab-purpleHover text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md transition active:scale-95">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            <span>Tambah Pelatih Baru</span>
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium p-4 rounded-2xl shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Main Card Container -->
    <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-slate-200/80 min-h-[60vh]">
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="pb-3 px-4">Nama Pelatih</th>
                        <th class="pb-3 px-4">Tingkat Lisensi</th>
                        <th class="pb-3 px-4">Spesialisasi</th>
                        <th class="pb-3 px-4">Status Atlet</th>
                        <th class="pb-3 px-4">Status</th>
                        <th class="pb-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                    @forelse($pelatih as $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4 font-bold text-arkab-purple">
                                {{ $item->name }}
                                <span class="block text-[10px] font-normal text-slate-400">{{ $item->email }} | User: {{ $item->username ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-4 font-semibold">{{ $item->license_level }}</td>
                            <td class="py-3.5 px-4">{{ $item->coaching_specialization ?? '-' }}</td>
                            <td class="py-3.5 px-4">
                                @if($item->is_athlete)
                                    <span class="bg-amber-100 text-amber-800 font-bold text-[10px] px-2.5 py-1 rounded-full">
                                        Atlet Aktif
                                    </span>
                                @else
                                    <span class="text-slate-400 text-[11px]">Bukan Atlet</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2.5 py-1 rounded-full">
                                    {{ ucfirst($item->status ?? 'Aktif') }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center space-x-2">
                                <a href="{{ route('admin.pelatih.edit', $item->id) }}" class="text-slate-500 hover:text-arkab-purple font-bold px-1">Edit</a>
                                <a href="{{ route('admin.pelatih.show', $item->id) }}" class="text-slate-500 hover:text-blue-600 font-bold px-1">Detail</a>
                                <form action="{{ route('admin.pelatih.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pelatih ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-400 hover:text-red-500 font-bold px-1">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400">
                                Belum ada data pelatih terekam di sistem.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection