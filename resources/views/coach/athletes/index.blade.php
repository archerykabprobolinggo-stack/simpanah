@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-12">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Perkembangan Scoring Atlet 🎯</h1>
            <p class="text-xs text-slate-500 mt-0.5">Pantau perkembangan skor masing-masing atlet melalui ringkasan card per atlet.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 bg-purple-50 text-arkab-purple text-xs font-bold rounded-xl border border-purple-100">
                👥 {{ $athletes->count() }} Atlet Terdaftar
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-2xl flex items-center gap-2 shadow-sm">
            <span>✅</span>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <!-- GRID CARD PER ATLET -->
    @if($athletes->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($athletes as $atlet)
                <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm hover:border-purple-200 transition flex flex-col justify-between space-y-5">
                    
                    <!-- Identitas Atlet -->
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-11 h-11 rounded-2xl bg-purple-100 text-arkab-purple font-black flex items-center justify-center text-sm shrink-0">
                                {{ strtoupper(substr($atlet->name ?? 'A', 0, 2)) }}
                            </div>
                            <div class="min-w-0">
                                <h2 class="text-sm font-black text-slate-800 truncate">{{ $atlet->name ?? 'Tanpa Nama' }}</h2>
                                <p class="text-[11px] text-slate-400 truncate">
                                    {{ $atlet->division->name ?? ($atlet->division ?? 'Divisi Umum') }}
                                    @if(!empty($atlet->category))
                                        • {{ $atlet->category }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        <span class="px-2.5 py-1 bg-slate-100 text-slate-600 font-bold text-[10px] rounded-lg shrink-0">
                            {{ $atlet->total_sessions }} Sesi
                        </span>
                    </div>

                    <!-- Ringkasan Perkembangan Skor -->
                    <div class="bg-slate-50/90 rounded-2xl p-4 border border-slate-100 space-y-3">
                        <div class="flex items-end justify-between gap-2">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Skor Terakhir</p>
                                @if(!is_null($atlet->latest_score))
                                    <p class="text-2xl font-black text-arkab-purple mt-0.5">
                                        {{ $atlet->latest_score }}
                                        <span class="text-xs font-normal text-slate-400">/ 720</span>
                                    </p>
                                @else
                                    <p class="text-sm font-bold text-slate-400 mt-1">Belum ada skor</p>
                                @endif
                            </div>

                            @if(!is_null($atlet->score_delta))
                                @if($atlet->score_delta > 0)
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-100 text-emerald-700">
                                        +{{ $atlet->score_delta }} vs sesi lalu
                                    </span>
                                @elseif($atlet->score_delta < 0)
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-rose-100 text-rose-700">
                                        {{ $atlet->score_delta }} vs sesi lalu
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-200 text-slate-700">
                                        0 vs sesi lalu
                                    </span>
                                @endif
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-200/70 text-xs">
                            <div>
                                <span class="text-[10px] text-slate-400 block">Rata-Rata Skor</span>
                                <span class="font-extrabold text-slate-700">{{ $atlet->average_score }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 block">Personal Best</span>
                                <span class="font-extrabold text-slate-700">{{ $atlet->personal_best }}</span>
                            </div>
                        </div>

                        @if($atlet->latest_date)
                            <p class="text-[10px] text-slate-400">
                                Update terakhir: {{ \Carbon\Carbon::parse($atlet->latest_date)->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                            </p>
                        @endif
                    </div>

                    <!-- Footer Card -->
                    <div class="flex items-center justify-between pt-1">
                        <span class="text-[11px] font-semibold text-slate-500">
                            ⚡ {{ $atlet->lbs ?? '-' }} Lbs
                        </span>
                        <a href="{{ route('coach.athletes.show', $atlet->id) }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-arkab-purple hover:bg-purple-950 text-white text-xs font-bold rounded-xl transition shadow-sm">
                            <span>Detail & Grafik</span>
                            <span>&rarr;</span>
                        </a>
                    </div>

                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-3xl p-12 border border-slate-200/80 text-center space-y-2">
            <div class="text-3xl">🏹</div>
            <p class="text-sm font-bold text-slate-700">Belum Ada Atlet Terdaftar</p>
            <p class="text-xs text-slate-400">Data atlet akan muncul di sini setelah ditambahkan oleh Admin.</p>
        </div>
    @endif

</div>
@endsection