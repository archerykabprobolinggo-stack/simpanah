@extends('layouts.app') {{-- Sesuaikan dengan layout kamu --}}

@section('content')
<div class="max-w-4xl mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Tambah Pelatih Baru</h1>
            <p class="text-xs text-slate-500">Isi identitas dan lisensi kepelatihan untuk mendaftarkan pelatih baru.</p>
        </div>
        <a href="{{ route('admin.pelatih.index') }}" class="text-xs text-slate-600 hover:text-slate-800">← Kembali</a>
    </div>

    {{-- Alert Error Validasi --}}
    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold p-4 rounded-2xl mb-6">
            <p class="font-bold mb-1">Gagal Menyimpan Data Pelatih:</p>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.pelatih.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-6">
        @csrf

        {{-- Section 1: Identitas --}}
        <div>
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4">1. Identitas Pelatih</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Nama Lengkap Pelatih *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-purple-600">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tempat Lahir</label>
                    <input type="text" name="pob" value="{{ old('pob') }}" placeholder="Contoh: Probolinggo" class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-purple-600">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tanggal Lahir</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date') }}" class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-purple-600">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Username Login *</label>
                    <input type="text" name="username" value="{{ old('username') }}" required class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-purple-600">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Email Pelatih *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-purple-600">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">No. HP / WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-purple-600">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Status Keanggotaan *</label>
                    <select name="status" required class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-purple-600">
                        <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Foto Profil Pelatih</label>
                    <input type="file" name="photo" accept="image/*" class="w-full text-xs px-4 py-2 rounded-xl border border-slate-200">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Alamat Lengkap</label>
                    <textarea name="address" rows="2" class="w-full text-xs p-3 rounded-xl border border-slate-200 focus:outline-none focus:border-purple-600">{{ old('address') }}</textarea>
                </div>

                {{-- Opsi Pelatih Bertanding Sebagai Atlet --}}
                <div class="md:col-span-2 bg-purple-50/50 p-4 rounded-xl border border-purple-100">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_athlete" value="1" id="is_athlete_checkbox" {{ old('is_athlete') ? 'checked' : '' }} class="rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                        <span class="text-xs font-bold text-slate-700">Pelatih ini juga bertanding sebagai Atlet Aktif</span>
                    </label>
                    
                    <div id="division_input_wrapper" class="mt-3 {{ old('is_athlete') ? '' : 'hidden' }}">
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Divisi Panahan (Sebagai Atlet)</label>
                        <input type="text" name="division" value="{{ old('division') }}" placeholder="Contoh: Recurve / Compound / Barebow" class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-purple-600">
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 2: Lisensi --}}
        <div>
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4">2. Lisensi & Spesialisasi</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tingkat Lisensi *</label>
                    <input type="text" name="license_level" value="{{ old('license_level') }}" required placeholder="Contoh: Nasional / Daerah / Klub" class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-purple-600">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Nomor Sertifikat Lisensi</label>
                    <input type="text" name="license_number" value="{{ old('license_number') }}" class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-purple-600">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Spesialisasi Kepelatihan</label>
                    <input type="text" name="coaching_specialization" value="{{ old('coaching_specialization') }}" placeholder="Contoh: Recurve Specialist / Fisik" class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-purple-600">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Dokumen Sertifikat (PDF/Gambar)</label>
                    <input type="file" name="doc_certificate" accept=".pdf,image/*" class="w-full text-xs px-4 py-2 rounded-xl border border-slate-200">
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <button type="submit" class="bg-purple-700 hover:bg-purple-800 text-white text-xs font-bold px-6 py-3 rounded-xl transition-all shadow-md">
                Simpan Data Pelatih
            </button>
        </div>
    </form>
</div>

<script>
    document.getElementById('is_athlete_checkbox')?.addEventListener('change', function() {
        const wrapper = document.getElementById('division_input_wrapper');
        if (this.checked) {
            wrapper.classList.remove('hidden');
        } else {
            wrapper.classList.add('hidden');
        }
    });
</script>
@endsection