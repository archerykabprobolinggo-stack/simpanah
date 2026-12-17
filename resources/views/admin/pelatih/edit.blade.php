@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-black text-arkab-purple tracking-tight">Edit Data Pelatih</h2>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui informasi data pribadi dan sertifikasi pelatih {{ $pelatih->name }}.</p>
        </div>
        <a href="{{ route('admin.pelatih.index') }}" class="text-xs font-bold text-slate-500 hover:text-arkab-purple transition">
            ← Kembali
        </a>
    </div>

    <!-- Alert Error Validasi -->
    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold p-4 rounded-2xl">
            <p class="font-bold mb-1">Gagal Memperbarui Data:</p>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Container -->
    <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-slate-200/80">
        <form action="{{ route('admin.pelatih.update', $pelatih->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <h3 class="text-sm font-extrabold text-arkab-purple uppercase tracking-wider mb-4">1. Identitas Pelatih</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Nama Lengkap Pelatih *</label>
                        <input type="text" name="name" value="{{ old('name', $pelatih->name) }}" required class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tempat Lahir</label>
                        <input type="text" name="pob" value="{{ old('pob', $pelatih->pob) }}" placeholder="Contoh: Probolinggo" class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tanggal Lahir</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date', $pelatih->birth_date ? \Carbon\Carbon::parse($pelatih->birth_date)->format('Y-m-d') : '') }}" class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Username Login *</label>
                        <input type="text" name="username" value="{{ old('username', $pelatih->username) }}" required class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Email Pelatih *</label>
                        <input type="email" name="email" value="{{ old('email', $pelatih->email) }}" required class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">No. HP / WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone', $pelatih->phone) }}" class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Status Keanggotaan *</label>
                        <select name="status" required class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
                            <option value="aktif" {{ old('status', $pelatih->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status', $pelatih->status) == 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
                        </select>
                    </div>

                    <!-- Input Foto Profil (Tanpa tag <form> tambahan) -->
                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Foto Profil Pelatih</label>
                        <div class="flex items-center gap-4">
                            @if($pelatih->photo)
                                <img src="{{ asset('storage/' . $pelatih->photo) }}" alt="Foto Pelatih" class="w-12 h-12 rounded-xl object-cover border border-slate-200">
                            @endif
                            <input type="file" name="photo" accept="image/*" class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50">
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Alamat Lengkap</label>
                        <textarea name="address" rows="2" class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">{{ old('address', $pelatih->address) }}</textarea>
                    </div>

                    <!-- Checkbox Pelatih bertanding sebagai Atlet -->
                    <div class="md:col-span-2 bg-purple-50/50 p-4 rounded-xl border border-purple-100">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_athlete" value="1" id="is_athlete_checkbox" {{ old('is_athlete', $pelatih->is_athlete) ? 'checked' : '' }} class="rounded border-slate-300 text-arkab-purple focus:ring-arkab-purple">
                            <span class="text-xs font-bold text-slate-700">Pelatih ini juga bertanding sebagai Atlet Aktif</span>
                        </label>
                        
                        <div id="division_input_wrapper" class="mt-3 {{ old('is_athlete', $pelatih->is_athlete) ? '' : 'hidden' }}">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Divisi Panahan (Sebagai Atlet)</label>
                            <input type="text" name="division" value="{{ old('division', $pelatih->division) }}" placeholder="Contoh: Recurve / Compound / Barebow" class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
                        </div>
                    </div>
                </div>
            </div>

            <hr class="border-slate-100">

            <div>
                <h3 class="text-sm font-extrabold text-arkab-purple uppercase tracking-wider mb-4">2. Lisensi & Spesialisasi</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tingkat Lisensi *</label>
                        <select name="license_level" required class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
                            @foreach(['Tanpa Lisensi', 'Lisensi C (Kabupaten/Kota)', 'Lisensi B (Provinsi)', 'Lisensi A (Nasional)', 'International (World Archery)'] as $lvl)
                                <option value="{{ $lvl }}" {{ old('license_level', $pelatih->license_level) == $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Nomor Sertifikat Lisensi</label>
                        <input type="text" name="license_number" value="{{ old('license_number', $pelatih->license_number) }}" class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Spesialisasi Divisi Panahan</label>
                        <input type="text" name="coaching_specialization" value="{{ old('coaching_specialization', $pelatih->coaching_specialization) }}" class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Berkas Sertifikat (PDF / Gambar)</label>
                        <input type="file" name="doc_certificate" accept=".pdf,image/*" class="w-full text-xs px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50">
                        @if($pelatih->doc_certificate)
                            <a href="{{ asset('storage/' . $pelatih->doc_certificate) }}" target="_blank" class="inline-block mt-1 text-[11px] font-bold text-arkab-purple hover:underline">
                                Lihat Berkas Terlampir Saat Ini →
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.pelatih.index') }}" class="px-5 py-2.5 text-xs font-bold text-slate-500 bg-slate-100 hover:bg-slate-200 rounded-xl transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 text-xs font-bold text-white bg-arkab-purple hover:bg-arkab-purpleHover rounded-xl shadow-md transition active:scale-95">Perbarui Data Pelatih</button>
            </div>
        </form>
    </div>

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