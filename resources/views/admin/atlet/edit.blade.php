@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-xl md:text-2xl font-black text-arkab-purple tracking-tight">Edit Data Atlet</h2>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui informasi identitas, dokumen, dan spesifikasi peralatan atlet.</p>
        </div>
        <a href="{{ route('admin.atlet.index') }}" class="text-xs font-bold text-slate-500 hover:text-arkab-purple transition flex items-center gap-1">
            &larr; Kembali ke Daftar
        </a>
    </div>

    <!-- Form Card -->
    <form action="{{ route('admin.atlet.update', $atlet->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- SECTION 1: IDENTITAS ATLET -->
        <div class="bg-white rounded-2xl md:rounded-3xl p-5 md:p-8 shadow-sm border border-slate-200/80 space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-black text-arkab-purple text-xs md:text-sm uppercase tracking-wider">1. Identitas Atlet</h3>
                <p class="text-[11px] text-slate-400">Data pribadi dasar atlet untuk kebutuhan administrasi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5">
                
                <!-- Nama Lengkap -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Nama Lengkap Atlet <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $atlet->name) }}" required
                        class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple">
                    @error('name') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- NIK -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">NIK (16 Digit)</label>
                    <input type="text" name="nik" value="{{ old('nik', $atlet->nik) }}" maxlength="16" placeholder="3513xxxxxxxxxxxx"
                        class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple">
                    @error('nik') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Email Atlet <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $atlet->email) }}" required
                        class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple">
                    @error('email') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Username -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Username Login <span class="text-red-500">*</span></label>
                    <input type="text" name="username" value="{{ old('username', $atlet->username) }}" required
                        class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple">
                    @error('username') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Jenis Kelamin -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Jenis Kelamin <span class="text-red-500">*</span></label>
                    <select name="gender" required class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple">
                        <option value="L" {{ old('gender', $atlet->gender) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('gender', $atlet->gender) == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('gender') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Tempat Lahir -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Tempat Lahir</label>
                    <input type="text" name="pob" value="{{ old('pob', $atlet->pob) }}" placeholder="Contoh: Probolinggo"
                        class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple">
                    @error('pob') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Tanggal Lahir -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Tanggal Lahir <span class="text-red-500">*</span></label>
                    <input type="date" name="birth_date" value="{{ old('birth_date', $atlet->birth_date ? (is_string($atlet->birth_date) ? $atlet->birth_date : $atlet->birth_date->format('Y-m-d')) : '') }}" required
                        class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple">
                    @error('birth_date') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- No. HP/WhatsApp -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">No. HP / WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone', $atlet->phone) }}" placeholder="081234567890"
                        class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple">
                    @error('phone') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Foto Profil Atlet -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Foto Profil Atlet</label>
                    <div class="mb-2 flex items-center gap-3">
                        <img id="photo-preview" src="{{ $atlet->photo ? asset('storage/' . $atlet->photo) : 'https://via.placeholder.com/150?text=No+Photo' }}" 
                             alt="Foto Atlet" class="w-12 h-12 rounded-full object-cover border border-slate-200 shadow-sm">
                        <span class="text-[10px] text-slate-500">{{ $atlet->photo ? 'Foto saat ini' : 'Belum ada foto' }}</span>
                    </div>
                    <input type="file" name="photo" id="photo-input" accept="image/*"
                        class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-arkab-purple hover:file:bg-purple-100">
                    <span class="text-[10px] text-slate-400 mt-1 block">Kosongkan jika tidak ingin mengganti foto (JPG, PNG max 2MB)</span>
                    @error('photo') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Alamat Lengkap -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Alamat Lengkap</label>
                    <textarea name="address" rows="2" placeholder="Masukkan alamat domisili atlet..."
                        class="w-full text-xs p-4 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple">{{ old('address', $atlet->address) }}</textarea>
                    @error('address') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

            </div>
        </div>

        <!-- SECTION 2: UPLOAD BERKAS DOKUMEN -->
        <div class="bg-white rounded-2xl md:rounded-3xl p-5 md:p-8 shadow-sm border border-slate-200/80 space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-black text-arkab-purple text-xs md:text-sm uppercase tracking-wider">2. Upload Berkas Dokumen</h3>
                <p class="text-[11px] text-slate-400">Pilih file baru jika ingin memperbarui dokumen (PDF/Gambar, Max 2MB).</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-5">
                
                <!-- Upload KK -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Kartu Keluarga (KK)</label>
                    @if($atlet->doc_kk)
                        <div class="mb-2">
                            <a href="{{ asset('storage/' . $atlet->doc_kk) }}" target="_blank" class="text-[10px] text-arkab-purple font-bold hover:underline flex items-center gap-1">
                                <span>✓</span> Lihat Berkas Terunggah
                            </a>
                        </div>
                    @endif
                    <input type="file" name="doc_kk" accept=".pdf,.jpg,.jpeg,.png"
                        class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-arkab-purple hover:file:bg-purple-100">
                    @error('doc_kk') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Upload KTP / KIA -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">KTP / KIA</label>
                    @if($atlet->doc_ktp_kia)
                        <div class="mb-2">
                            <a href="{{ asset('storage/' . $atlet->doc_ktp_kia) }}" target="_blank" class="text-[10px] text-arkab-purple font-bold hover:underline flex items-center gap-1">
                                <span>✓</span> Lihat Berkas Terunggah
                            </a>
                        </div>
                    @endif
                    <input type="file" name="doc_ktp_kia" accept=".pdf,.jpg,.jpeg,.png"
                        class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-arkab-purple hover:file:bg-purple-100">
                    @error('doc_ktp_kia') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Upload Akte Kelahiran -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Akte Kelahiran</label>
                    @if($atlet->doc_akte)
                        <div class="mb-2">
                            <a href="{{ asset('storage/' . $atlet->doc_akte) }}" target="_blank" class="text-[10px] text-arkab-purple font-bold hover:underline flex items-center gap-1">
                                <span>✓</span> Lihat Berkas Terunggah
                            </a>
                        </div>
                    @endif
                    <input type="file" name="doc_akte" accept=".pdf,.jpg,.jpeg,.png"
                        class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-arkab-purple hover:file:bg-purple-100">
                    @error('doc_akte') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

            </div>
        </div>

        <!-- SECTION 3: PEMBINAAN & DIVISI -->
        <div class="bg-white rounded-2xl md:rounded-3xl p-5 md:p-8 shadow-sm border border-slate-200/80 space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-black text-arkab-purple text-xs md:text-sm uppercase tracking-wider">3. Pembinaan & Divisi Panahan</h3>
                <p class="text-[11px] text-slate-400">Penetapan status keanggotaan dan divisi panahan atlet.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-5">
                
                <!-- Tahun Bergabung -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Tahun Bergabung <span class="text-red-500">*</span></label>
                    <input type="number" name="join_year" value="{{ old('join_year', $atlet->join_year ?? date('Y')) }}" placeholder="2024" min="2000" max="{{ date('Y') }}" required
                        class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple">
                    @error('join_year') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Status Pembinaan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Status Pembinaan <span class="text-red-500">*</span></label>
                    <select name="status" required class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple">
                        <option value="aktif" {{ old('status', $atlet->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $atlet->status) == 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
                        <option value="alumni" {{ old('status', $atlet->status) == 'alumni' ? 'selected' : '' }}>Alumni</option>
                    </select>
                    @error('status') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Divisi Panahan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Divisi Panahan <span class="text-red-500">*</span></label>
                    <select name="division" required class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple font-bold text-arkab-purple">
                        <option value="">-- Pilih Divisi --</option>
                        <option value="Standar Nasional" {{ old('division', $atlet->division) == 'Standar Nasional' || old('division', $atlet->division) == 'National' ? 'selected' : '' }}>Standar Nasional (SN)</option>
                        <option value="Recurve" {{ old('division', $atlet->division) == 'Recurve' ? 'selected' : '' }}>Recurve</option>
                        <option value="Compound" {{ old('division', $atlet->division) == 'Compound' ? 'selected' : '' }}>Compound</option>
                        <option value="Barebow" {{ old('division', $atlet->division) == 'Barebow' ? 'selected' : '' }}>Barebow</option>
                    </select>
                    @error('division') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

            </div>
        </div>

        <!-- SECTION 4: SPESIFIKASI & ATRIBUT ALAT (EQUIPMENT) -->
        <div class="bg-white rounded-2xl md:rounded-3xl p-5 md:p-8 shadow-sm border border-slate-200/80 space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-black text-arkab-purple text-xs md:text-sm uppercase tracking-wider">4. Spesifikasi & Atribut Peralatan Busur</h3>
                <p class="text-[11px] text-slate-400">Rincian komponen busur, spesifikasi anak panah, dan kesiapan alat atlet.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 md:gap-5">
                
                <!-- Riser / Handle -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Handle / Riser</label>
                    <input type="text" name="riser_handle" value="{{ old('riser_handle', $atlet->riser_handle) }}" placeholder="misal: Cartel Sirius / Hoyt Formula XD"
                        class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple">
                    @error('riser_handle') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Limbs & Poundage -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Limbs & Weight (lbs)</label>
                    <input type="text" name="limbs" value="{{ old('limbs', $atlet->limbs) }}" placeholder="misal: WNS Motive #36 / SF Axiom #28"
                        class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple">
                    @error('limbs') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Visir / Sight -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Visir / Sight</label>
                    <input type="text" name="sight" value="{{ old('sight', $atlet->sight) }}" placeholder="misal: Sanlida / Shibuya RC II"
                        class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple">
                    @error('sight') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Stabilizer Set -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Stabilizer Set</label>
                    <input type="text" name="stabilizer" value="{{ old('stabilizer', $atlet->stabilizer) }}" placeholder="misal: Cartel Dynamic / Wiawis"
                        class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple">
                    @error('stabilizer') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Spine Arrow -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Spesifikasi Arrow / Spine</label>
                    <input type="text" name="arrow_spine" value="{{ old('arrow_spine', $atlet->arrow_spine) }}" placeholder="misal: Musen 600 / Easton Platinum 1916"
                        class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple">
                    @error('arrow_spine') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Jumlah Arrow -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Jumlah Arrow Siap Pakai</label>
                    <input type="number" name="arrow_count" value="{{ old('arrow_count', $atlet->arrow_count ?? 0) }}" min="0" placeholder="Jumlah batang"
                        class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple">
                    @error('arrow_count') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Status Kesiapan Alat -->
                <div class="sm:col-span-2 md:col-span-3">
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Status Kesiapan Peralatan <span class="text-red-500">*</span></label>
                    <select name="gear_readiness" required class="w-full text-xs px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple focus:ring-1 focus:ring-arkab-purple font-bold">
                        <option value="Siap" {{ old('gear_readiness', $atlet->gear_readiness) == 'Siap' ? 'selected' : '' }}>Siap Tanding (Lengkap & Siap Pakai)</option>
                        <option value="Perlu Perbaikan" {{ old('gear_readiness', $atlet->gear_readiness) == 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan / Tuning</option>
                        <option value="Belum Lengkap" {{ old('gear_readiness', $atlet->gear_readiness) == 'Belum Lengkap' ? 'selected' : '' }}>Belum Lengkap</option>
                    </select>
                    @error('gear_readiness') <span class="text-[10px] text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

            </div>

            <!-- Submit Button -->
            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.atlet.index') }}" class="w-full sm:w-auto text-center px-5 py-2.5 text-xs font-bold text-slate-500 hover:bg-slate-100 rounded-xl transition">Batal</a>
                <button type="submit" class="w-full sm:w-auto bg-arkab-purple hover:bg-arkab-purpleHover text-white text-xs font-bold px-6 py-2.5 rounded-xl shadow-md transition active:scale-95">
                    Simpan Perubahan
                </button>
            </div>

        </div>

    </form>

</div>

<script>
    document.getElementById('photo-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('photo-preview').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection