@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-black text-arkab-purple tracking-tight">Detail Profil Pelatih</h2>
            <p class="text-xs text-slate-500 mt-0.5">Informasi lengkap identitas, kelengkapan berkas, dan lisensi pelatih.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.pelatih.edit', $pelatih->id) }}" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition">
                Edit Data
            </a>
            <a href="{{ route('admin.pelatih.index') }}" class="text-xs font-bold text-slate-500 hover:text-arkab-purple transition">
                ← Kembali
            </a>
        </div>
    </div>

    <!-- Top Card / Profile Header -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200/80 flex items-center justify-between">
        <div class="flex items-center gap-4">
            @if($pelatih->photo)
                <img src="{{ asset('storage/' . $pelatih->photo) }}" alt="{{ $pelatih->name }}" class="w-16 h-16 rounded-2xl object-cover border border-slate-100 shadow-sm">
            @else
                <div class="w-16 h-16 rounded-2xl bg-arkab-purple text-white flex items-center justify-center font-black text-xl shadow-inner">
                    {{ strtoupper(substr($pelatih->name, 0, 2)) }}
                </div>
            @endif
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="text-lg font-black text-slate-800">{{ $pelatih->name }}</h3>
                    @if($pelatih->is_athlete)
                        <span class="bg-purple-100 text-purple-700 text-[10px] font-extrabold px-2 py-0.5 rounded-md">
                            Pelatih & Atlet
                        </span>
                    @endif
                </div>

                <p class="text-xs text-slate-400 mt-0.5">Username: <span class="font-bold text-slate-600">{{ $pelatih->username }}</span></p>
            </div>
        </div>
        <div>
            <span class="{{ $pelatih->status == 'aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }} text-xs font-bold px-3 py-1.5 rounded-full">
                Status: {{ ucfirst($pelatih->status ?? 'Aktif') }}
            </span>
        </div>
    </div>

    <!-- Grid Details -->
    <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-slate-200/80 grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Col 1: Identitas & Demografi -->
        <div class="space-y-4">
            <h4 class="text-xs font-black text-slate-400 uppercase tracking-wider border-b border-slate-100 pb-2">Identitas & Demografi</h4>

            @php
                $pob = trim((string) ($pelatih->pob ?? ''));
                $dobText = '-';
                $ageText = null;

                if (!empty($pelatih->birth_date)) {
                    try {
                        \Carbon\Carbon::setLocale('id');
                        $parsedDob = \Carbon\Carbon::parse($pelatih->birth_date);
                        $dobText = $parsedDob->translatedFormat('d F Y');
                        $ageText = $parsedDob->age . ' Tahun';
                    } catch (\Throwable $e) {
                        $dobText = (string) $pelatih->birth_date;
                    }
                }

                $ttl = ($pob !== '' && $dobText !== '-')
                    ? $pob . ', ' . $dobText
                    : ($pob !== '' ? $pob : $dobText);
            @endphp

            <div>
                <span class="block text-[10px] text-slate-400 uppercase font-semibold">Tempat, Tanggal Lahir</span>
                <p class="text-xs font-bold text-slate-700 mt-0.5">
                    {{ $ttl }}
                    @if($ageText)
                        <span class="text-slate-400 font-semibold">({{ $ageText }})</span>
                    @endif
                </p>
            </div>

            <div>
                <span class="block text-[10px] text-slate-400 uppercase font-semibold">Email Registrasi</span>
                <p class="text-xs font-bold text-slate-700 mt-0.5">{{ $pelatih->email }}</p>
            </div>

            <div>
                <span class="block text-[10px] text-slate-400 uppercase font-semibold">No. HP / WhatsApp</span>
                <p class="text-xs font-bold text-slate-700 mt-0.5">{{ $pelatih->phone ?? '-' }}</p>
            </div>

            <div>
                <span class="block text-[10px] text-slate-400 uppercase font-semibold">Alamat Domisili</span>
                <p class="text-xs font-bold text-slate-700 mt-0.5">{{ $pelatih->address ?? '-' }}</p>
            </div>

            @if($pelatih->is_athlete)
                <div class="bg-purple-50 p-3 rounded-xl border border-purple-100">
                    <span class="block text-[10px] text-purple-600 uppercase font-bold">Divisi Tanding Atlet</span>
                    <p class="text-xs font-extrabold text-purple-900 mt-0.5">{{ strtoupper($pelatih->division ?? '-') }}</p>
                </div>
            @endif
        </div>

        <!-- Col 2: Lisensi Kepelatihan -->
        <div class="space-y-4">
            <h4 class="text-xs font-black text-slate-400 uppercase tracking-wider border-b border-slate-100 pb-2">Lisensi Kepelatihan</h4>

            <div>
                <span class="block text-[10px] text-slate-400 uppercase font-semibold">Tingkat Lisensi</span>
                <p class="text-xs font-bold text-slate-700 mt-0.5">{{ $pelatih->license_level }}</p>
            </div>

            <div>
                <span class="block text-[10px] text-slate-400 uppercase font-semibold">Nomor Sertifikat</span>
                <p class="text-xs font-bold text-slate-700 mt-0.5">{{ $pelatih->license_number ?? '-' }}</p>
            </div>

            <div>
                <span class="block text-[10px] text-slate-400 uppercase font-semibold">Spesialisasi Divisi</span>
                <p class="text-xs font-bold text-slate-700 mt-0.5">{{ $pelatih->coaching_specialization ?? 'Semua Divisi' }}</p>
            </div>
        </div>

        <!-- Col 3: Berkas Dokumen -->
        <div class="space-y-4">
            <h4 class="text-xs font-black text-slate-400 uppercase tracking-wider border-b border-slate-100 pb-2">Berkas Dokumen</h4>

            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-700">Sertifikat Lisensi</span>
                    @if($pelatih->doc_certificate)
                        <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">Tersedia</span>
                    @else
                        <span class="text-[10px] font-bold text-slate-400 bg-slate-200 px-2 py-0.5 rounded-md">Belum Unggah</span>
                    @endif
                </div>
                @if($pelatih->doc_certificate)
                    <a href="{{ asset('storage/' . $pelatih->doc_certificate) }}" target="_blank" class="block w-full text-center text-xs font-bold text-white bg-arkab-purple hover:bg-arkab-purpleHover py-2 rounded-xl transition mt-2">
                        Lihat Berkas Sertifikat
                    </a>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection