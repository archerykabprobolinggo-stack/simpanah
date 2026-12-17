@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-xl md:text-2xl font-black text-arkab-purple tracking-tight">Detail Profil Atlet</h2>
            <p class="text-xs text-slate-500 mt-0.5">Informasi lengkap identitas, kelengkapan berkas, spesifikasi peralatan, dan status pembinaan atlet.</p>
        </div>
        <div class="flex items-center gap-2 sm:gap-3">
            <a href="{{ route('admin.atlet.edit', $atlet->id) }}" class="bg-arkab-purple/10 text-arkab-purple hover:bg-arkab-purple hover:text-white text-xs font-bold px-4 py-2 rounded-xl transition">
                Edit Data
            </a>
            <a href="{{ route('admin.atlet.index') }}" class="text-xs font-bold text-slate-500 hover:text-arkab-purple transition">
                &larr; Kembali
            </a>
        </div>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-2xl md:rounded-3xl p-5 md:p-8 shadow-sm border border-slate-200/80 space-y-6 md:space-y-8">
        
        <!-- Profile Banner / Header Info -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 p-5 md:p-6 bg-slate-50 rounded-2xl border border-slate-200/80">
            <div class="flex items-center gap-4">
                @if($atlet->photo)
                    <img src="{{ asset('storage/' . $atlet->photo) }}" alt="{{ $atlet->name }}" class="w-14 h-14 md:w-16 md:h-16 rounded-full object-cover border-2 border-arkab-purple shadow-md shrink-0">
                @else
                    <div class="w-14 h-14 md:w-16 md:h-16 rounded-full bg-arkab-purple text-white font-black text-lg md:text-xl flex items-center justify-center shadow-md shrink-0">
                        {{ strtoupper(substr($atlet->name, 0, 2)) }}
                    </div>
                @endif
                <div>
                    <h3 class="text-base md:text-lg font-black text-slate-800 leading-snug">{{ $atlet->name }}</h3>
                    <p class="text-xs text-slate-500 mt-1">
                        Username: <span class="font-mono font-bold text-arkab-purple">{{ $atlet->username ?? '-' }}</span> 
                        <span class="mx-1 hidden sm:inline">|</span> 
                        <br class="sm:hidden">
                        NIK: <span class="font-bold text-slate-700">{{ $atlet->nik ?? '-' }}</span>
                    </p>
                </div>
            </div>
            <div>
                @php
                    $statusClasses = [
                        'aktif' => 'bg-emerald-100 text-emerald-800',
                        'nonaktif' => 'bg-rose-100 text-rose-800',
                        'alumni' => 'bg-amber-100 text-amber-800',
                    ];
                    $currentStatus = strtolower($atlet->status ?? 'aktif');
                @endphp
                <span class="inline-flex items-center font-bold text-xs px-3 py-1 rounded-full {{ $statusClasses[$currentStatus] ?? 'bg-slate-100 text-slate-700' }}">
                    Status: {{ ucfirst($currentStatus) }}
                </span>
            </div>
        </div>

        <!-- Detail Information Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
            
            <!-- SEKSI 1: IDENTITAS DEMOGRAFI -->
            <div class="space-y-4">
                <h4 class="font-bold text-arkab-purple uppercase tracking-wider text-[11px] border-b border-slate-100 pb-2">Identitas & Demografi</h4>
                
                <div>
                    <span class="text-slate-400 block font-medium">Jenis Kelamin</span>
                    <span class="font-bold text-slate-700 text-sm">{{ $atlet->gender == 'L' ? 'Laki-laki' : ($atlet->gender == 'P' ? 'Perempuan' : '-') }}</span>
                </div>

                <div>
                    <span class="text-slate-400 block font-medium">Tempat, Tanggal Lahir</span>
                    <span class="font-bold text-slate-700 text-sm">
                        {{ $atlet->pob ? $atlet->pob . ', ' : '' }}
                        {{ $atlet->birth_date ? (\Carbon\Carbon::parse($atlet->birth_date)->format('d F Y')) : '-' }}
                    </span>
                </div>

                <div>
                    <span class="text-slate-400 block font-medium">Usia & Kelompok Usia</span>
                    <div class="mt-0.5">
                        <span class="font-bold text-slate-700 text-sm">{{ $atlet->age ?? '-' }} Tahun</span>
                        @if($atlet->category_age)
                            <span class="ml-1 bg-purple-100 text-arkab-purple font-bold text-[10px] px-2 py-0.5 rounded-full inline-block">
                                {{ $atlet->category_age }}
                            </span>
                        @endif
                    </div>
                </div>

                <div>
                    <span class="text-slate-400 block font-medium">Email Registrasi</span>
                    <span class="font-bold text-slate-700 text-sm break-all">{{ $atlet->email }}</span>
                </div>

                <div>
                    <span class="text-slate-400 block font-medium">No. HP / WhatsApp</span>
                    <span class="font-bold text-slate-700 text-sm">{{ $atlet->phone ?? '-' }}</span>
                </div>

                <div>
                    <span class="text-slate-400 block font-medium">Alamat Domisili</span>
                    <span class="font-bold text-slate-700 text-sm leading-relaxed">{{ $atlet->address ?? '-' }}</span>
                </div>
            </div>

            <!-- SEKSI 2: PEMBINAAN & KATEGORI -->
            <div class="space-y-4">
                <h4 class="font-bold text-arkab-purple uppercase tracking-wider text-[11px] border-b border-slate-100 pb-2">Pembinaan & Divisi</h4>

                <div>
                    <span class="text-slate-400 block font-medium">Tahun Bergabung</span>
                    <span class="font-bold text-slate-700 text-sm">{{ $atlet->join_year ?? '-' }}</span>
                </div>

                <div>
                    <span class="text-slate-400 block font-medium">Divisi Panahan</span>
                    <span class="font-bold text-slate-700 text-sm">{{ $atlet->division ?? '-' }}</span>
                </div>

                <div>
                    <span class="text-slate-400 block font-medium">Kategori Tanding</span>
                    <span class="font-bold text-slate-700 text-sm">{{ $atlet->category ?? '-' }}</span>
                </div>

                <div>
                    <span class="text-slate-400 block font-medium">Jarak Tembak Utama</span>
                    <span class="font-bold text-slate-700 text-sm">{{ $atlet->distance ?? '-' }}</span>
                </div>
            </div>

            <!-- SEKSI 3: KELENGKAPAN BERKAS -->
            <div class="space-y-4">
                <h4 class="font-bold text-arkab-purple uppercase tracking-wider text-[11px] border-b border-slate-100 pb-2">Berkas Dokumen</h4>

                <!-- Kartu Keluarga -->
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/80 flex items-center justify-between">
                    <div>
                        <span class="text-slate-500 font-bold block text-xs">Kartu Keluarga (KK)</span>
                        <span class="text-[10px] {{ $atlet->doc_kk ? 'text-emerald-600 font-semibold' : 'text-slate-400' }}">
                            {{ $atlet->doc_kk ? 'Tersedia' : 'Belum diunggah' }}
                        </span>
                    </div>
                    @if($atlet->doc_kk)
                        <a href="{{ asset('storage/' . $atlet->doc_kk) }}" target="_blank" class="bg-white border border-slate-200 text-arkab-purple font-bold text-[10px] px-3 py-1.5 rounded-lg hover:bg-arkab-purple hover:text-white transition">
                            Lihat File
                        </a>
                    @endif
                </div>

                <!-- KTP / KIA -->
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/80 flex items-center justify-between">
                    <div>
                        <span class="text-slate-500 font-bold block text-xs">KTP / KIA</span>
                        <span class="text-[10px] {{ $atlet->doc_ktp_kia ? 'text-emerald-600 font-semibold' : 'text-slate-400' }}">
                            {{ $atlet->doc_ktp_kia ? 'Tersedia' : 'Belum diunggah' }}
                        </span>
                    </div>
                    @if($atlet->doc_ktp_kia)
                        <a href="{{ asset('storage/' . $atlet->doc_ktp_kia) }}" target="_blank" class="bg-white border border-slate-200 text-arkab-purple font-bold text-[10px] px-3 py-1.5 rounded-lg hover:bg-arkab-purple hover:text-white transition">
                            Lihat File
                        </a>
                    @endif
                </div>

                <!-- Akte Kelahiran -->
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/80 flex items-center justify-between">
                    <div>
                        <span class="text-slate-500 font-bold block text-xs">Akte Kelahiran</span>
                        <span class="text-[10px] {{ $atlet->doc_akte ? 'text-emerald-600 font-semibold' : 'text-slate-400' }}">
                            {{ $atlet->doc_akte ? 'Tersedia' : 'Belum diunggah' }}
                        </span>
                    </div>
                    @if($atlet->doc_akte)
                        <a href="{{ asset('storage/' . $atlet->doc_akte) }}" target="_blank" class="bg-white border border-slate-200 text-arkab-purple font-bold text-[10px] px-3 py-1.5 rounded-lg hover:bg-arkab-purple hover:text-white transition">
                            Lihat File
                        </a>
                    @endif
                </div>

            </div>

        </div>

        <!-- SEKSI 4: SPESIFIKASI & ATRIBUT PERALATAN (EQUIPMENT) -->
        <div class="pt-6 border-t border-slate-100 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-2">
                <h4 class="font-bold text-arkab-purple uppercase tracking-wider text-[11px]">Spesifikasi & Atribut Peralatan Busur</h4>
                @php
                    $readinessBadge = [
                        'Siap' => 'bg-emerald-100 text-emerald-800',
                        'Perlu Perbaikan' => 'bg-amber-100 text-amber-800',
                        'Belum Lengkap' => 'bg-rose-100 text-rose-800',
                    ];
                    $readiness = $atlet->gear_readiness ?? 'Belum Lengkap';
                @endphp
                <span class="inline-flex items-center text-[10px] font-bold px-2.5 py-0.5 rounded-full {{ $readinessBadge[$readiness] ?? 'bg-slate-100 text-slate-700' }}">
                    Kesiapan Alat: {{ $readiness }}
                </span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3 md:gap-4 text-xs">
                <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Riser / Handle</span>
                    <span class="font-bold text-slate-800 text-xs mt-0.5 block truncate" title="{{ $atlet->riser_handle ?? '-' }}">
                        {{ $atlet->riser_handle ?? '-' }}
                    </span>
                </div>

                <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Limbs & Weight</span>
                    <span class="font-bold text-slate-800 text-xs mt-0.5 block truncate" title="{{ $atlet->limbs ?? '-' }}">
                        {{ $atlet->limbs ?? '-' }}
                    </span>
                </div>

                <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Visir / Sight</span>
                    <span class="font-bold text-slate-800 text-xs mt-0.5 block truncate" title="{{ $atlet->sight ?? '-' }}">
                        {{ $atlet->sight ?? '-' }}
                    </span>
                </div>

                <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Stabilizer Set</span>
                    <span class="font-bold text-slate-800 text-xs mt-0.5 block truncate" title="{{ $atlet->stabilizer ?? '-' }}">
                        {{ $atlet->stabilizer ?? '-' }}
                    </span>
                </div>

                <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Spine Arrow</span>
                    <span class="font-bold text-slate-800 text-xs mt-0.5 block truncate" title="{{ $atlet->arrow_spine ?? '-' }}">
                        {{ $atlet->arrow_spine ?? '-' }}
                    </span>
                </div>

                <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Jumlah Arrow</span>
                    <span class="font-bold text-slate-800 text-xs mt-0.5 block">
                        {{ $atlet->arrow_count ?? 0 }} Batang
                    </span>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection