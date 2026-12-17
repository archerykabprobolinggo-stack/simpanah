@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-arkab-purple tracking-tight">Manajemen Data Atlet</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola identitas, kelompok usia otomatis, dan status pembinaan atlet.</p>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('admin.atlet.export-excel', request()->query()) }}"
            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition">
                <span>📊 Download Excel</span>
            </a>

            <a href="{{ route('admin.atlet.create') }}"
            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-arkab-purple hover:opacity-95 text-white font-bold text-xs shadow-sm transition">
                <span>+ Tambah Atlet Baru</span>
            </a>
        </div>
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
                        <th class="pb-3 px-4">Nama Atlet</th>
                        <th class="pb-3 px-4">Jenis Kelamin</th>
                        <th class="pb-3 px-4">Usia</th>
                        <th class="pb-3 px-4">Kategori Fisik</th>
                        <th class="pb-3 px-4">Status</th>
                        <th class="pb-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                    @forelse($atlets as $atlet)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4 font-bold text-arkab-purple">
                                {{ $atlet->name }}
                                <span class="block text-[10px] font-normal text-slate-400">{{ $atlet->email }} | User: {{ $atlet->username ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-4">{{ $atlet->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td class="py-3.5 px-4 font-semibold">{{ $atlet->age ? $atlet->age . ' Tahun' : '-' }}</td>
                            <td class="py-3.5 px-4">
                                <span class="bg-purple-100 text-arkab-purple font-bold text-[10px] px-2.5 py-1 rounded-full">
                                    {{ $atlet->category_age ?? 'Umum' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2.5 py-1 rounded-full">
                                    {{ ucfirst($atlet->status ?? 'Aktif') }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center space-x-2">
                                <a href="{{ route('admin.atlet.edit', $atlet->id) }}" class="text-slate-500 hover:text-arkab-purple font-bold px-1">Edit</a>
                                <a href="{{ route('admin.atlet.show', $atlet->id) }}" class="text-slate-500 hover:text-blue-600 font-bold px-1">Detail</a>
                                <form action="{{ route('admin.atlet.destroy', $atlet->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus atlet ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-400 hover:text-red-500 font-bold px-1">Hapus</button>
                                </form>
                                <a href="{{ route('admin.atlet.download-berkas', $atlet->id) }}"
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-purple-50 text-arkab-purple hover:bg-purple-100 font-bold text-[11px] transition"
                                title="Download Berkas PDF (Pas Foto, KK, KIA, Akte)">
                                    <span>📄 PDF</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400">
                                Belum ada data atlet terekam di sistem.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection