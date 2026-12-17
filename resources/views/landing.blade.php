<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARKABPRO — Archery Club & Performance System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans">

    <!-- Header / Navigation -->
    <header class="bg-[#2D1540] text-white sticky top-0 z-50 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/10 p-1 flex items-center justify-center border border-white/20 shadow-sm">
                    <img src="{{ asset('images/logo_club_display.png') }}" alt="Logo ARKABPRO" class="w-full h-full object-contain" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=ARKABPRO&background=FACC15&color=2D1540&size=128';">
                </div>
                <div>
                    <h1 class="text-lg font-black tracking-wider text-white">ARKABPRO</h1>
                    <p class="text-[9px] text-yellow-400 font-semibold uppercase tracking-widest">Archery Club Portal</p>
                </div>
            </div>
            
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium">
                <a href="#profil" class="hover:text-yellow-400 transition">Profil Club</a>
                <a href="#aktivitas" class="hover:text-yellow-400 transition">Aktivitas & Prestasi</a>
                <a href="#kontak" class="hover:text-yellow-400 transition">Narahubung</a>
            </nav>

            <div>
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="bg-yellow-400 hover:bg-yellow-500 text-[#2D1540] text-xs font-bold px-4 py-2.5 rounded-xl transition shadow">Dashboard Admin</a>
                    @elseif(Auth::user()->role === 'pelatih' || Auth::user()->role === 'coach')
                        <a href="{{ route('coach.simulasi.index') }}" class="bg-yellow-400 hover:bg-yellow-500 text-[#2D1540] text-xs font-bold px-4 py-2.5 rounded-xl transition shadow">Dashboard Pelatih</a>
                    @else
                        <a href="{{ route('athlete.dashboard') }}" class="bg-yellow-400 hover:bg-yellow-500 text-[#2D1540] text-xs font-bold px-4 py-2.5 rounded-xl transition shadow">Dashboard Atlet</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="bg-yellow-400 hover:bg-yellow-500 text-[#2D1540] text-xs font-bold px-5 py-2.5 rounded-xl transition shadow">Login Anggota</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section (Dinamis Dikontrol Admin) -->
    <section class="bg-gradient-to-br from-[#2D1540] via-[#1e0e2b] to-[#2D1540] text-white py-20 px-4">
        <div class="max-w-5xl mx-auto text-center space-y-6">
            <span class="bg-white/10 text-yellow-400 border border-yellow-400/30 text-xs font-semibold px-4 py-1.5 rounded-full uppercase tracking-wider">
                Official ARKABPRO Archery System
            </span>
            <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight leading-tight">
                {{ \App\Models\SiteSetting::where('key', 'hero_title')->value('value') ?? 'Mencetak Atlet Panahan Berprestasi & Terukur' }}
            </h2>
            <p class="text-slate-300 max-w-2xl mx-auto text-sm md:text-base leading-relaxed">
                {{ \App\Models\SiteSetting::where('key', 'hero_subtitle')->value('value') ?? 'Wadah pembinaan atlet panahan profesional berbasis analisis performa digital dan integrasi teknologi ATLAS Rule Engine.' }}
            </p>
            <div class="pt-4 flex justify-center gap-4">
                <a href="#kontak" class="bg-yellow-400 hover:bg-yellow-500 text-[#2D1540] text-xs font-bold px-6 py-3 rounded-xl transition shadow-lg">Gabung Club / Kerjasama</a>
                <a href="#profil" class="bg-white/10 hover:bg-white/20 text-slate-200 text-xs font-bold px-6 py-3 rounded-xl transition border border-white/20">Pelajari Lebih Lanjut</a>
            </div>
        </div>
    </section>

    <!-- Profil Section -->
    <section id="profil" class="py-16 px-4 max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h3 class="text-2xl font-bold text-slate-800">Profil & Fasilitas Club</h3>
            <p class="text-sm text-slate-500 mt-1">Standar pembinaan dengan pendekatan sains olahraga dan analisis data skoring.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <div class="text-3xl mb-3">🎯</div>
                <h4 class="font-bold text-slate-800 mb-2">Divisi Pembinaan</h4>
                <p class="text-xs text-slate-600 leading-relaxed">Pembinaan khusus kategori Standar Nasional, Recurve, dan Compound dari jenjang pemula hingga atlet kejuaraan regional.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <div class="text-3xl mb-3">📊</div>
                <h4 class="font-bold text-slate-800 mb-2">ATLAS Performance Engine</h4>
                <p class="text-xs text-slate-600 leading-relaxed">Sistem evaluasi otomatis untuk mengukur stabilitas persentase skor 72-arrow dan mengatur volume latihan fisik atlet.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <div class="text-3xl mb-3">👨‍🏫</div>
                <h4 class="font-bold text-slate-800 mb-2">Pelatih Berlisensi</h4>
                <p class="text-xs text-slate-600 leading-relaxed">Dampingan langsung oleh tim pelatih bersertifikasi dengan pengawasan teknik rilis, busur, dan kesiapan mental.</p>
            </div>
        </div>
    </section>

    <!-- Aktivitas & Galeri Section (Dinamis dari Admin) -->
    <section id="aktivitas" class="bg-slate-100 py-16 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h3 class="text-2xl font-bold text-slate-800">Aktivitas & Kejuaraan Terbaru</h3>
                <p class="text-sm text-slate-500 mt-1">Dokumentasi latihan rutin dan partisipasi di berbagai kejuaraan panahan.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- Aktivitas 1 -->
                <div class="bg-white rounded-xl overflow-hidden border border-slate-200 shadow-sm">
                    <div class="bg-slate-800 h-48 flex items-center justify-center text-slate-400 text-xs font-semibold overflow-hidden relative">
                        @php $img1 = \App\Models\SiteSetting::where('key', 'activity_image_1')->value('value'); @endphp
                        @if($img1)
                            <img src="{{ asset('storage/' . $img1) }}" class="w-full h-full object-cover">
                        @else
                            <span>[Foto Latihan Rutin 72-Arrow]</span>
                        @endif
                    </div>
                    <div class="p-5">
                        <span class="text-[10px] font-bold text-purple-700 uppercase tracking-wider">Latihan Rutin</span>
                        <h4 class="font-bold text-slate-800 text-sm mt-1">Simulasi Skoring Kualifikasi Kejurprov</h4>
                        <p class="text-xs text-slate-500 mt-2">Pengambilan data stabilitas rilis dan kalibrasi spine anak panah untuk persiapan kejuaraan.</p>
                    </div>
                </div>

                <!-- Aktivitas 2 -->
                <div class="bg-white rounded-xl overflow-hidden border border-slate-200 shadow-sm">
                    <div class="bg-slate-800 h-48 flex items-center justify-center text-slate-400 text-xs font-semibold overflow-hidden relative">
                        @php $img2 = \App\Models\SiteSetting::where('key', 'activity_image_2')->value('value'); @endphp
                        @if($img2)
                            <img src="{{ asset('storage/' . $img2) }}" class="w-full h-full object-cover">
                        @else
                            <span>[Foto Kejuaraan Panahan]</span>
                        @endif
                    </div>
                    <div class="p-5">
                        <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">Prestasi</span>
                        <h4 class="font-bold text-slate-800 text-sm mt-1">Kejuaraan Archery Open Regional</h4>
                        <p class="text-xs text-slate-500 mt-2">Tim atlet berhasil memboyong medali emas di divisi Recurve Aduan Individu.</p>
                    </div>
                </div>

                <!-- Aktivitas 3 -->
                <div class="bg-white rounded-xl overflow-hidden border border-slate-200 shadow-sm">
                    <div class="bg-slate-800 h-48 flex items-center justify-center text-slate-400 text-xs font-semibold overflow-hidden relative">
                        @php $img3 = \App\Models\SiteSetting::where('key', 'activity_image_3')->value('value'); @endphp
                        @if($img3)
                            <img src="{{ asset('storage/' . $img3) }}" class="w-full h-full object-cover">
                        @else
                            <span>[Foto Workshop Peralatan]</span>
                        @endif
                    </div>
                    <div class="p-5">
                        <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider">Coaching Clinic</span>
                        <h4 class="font-bold text-slate-800 text-sm mt-1">Tuning Busur & Set Up Clicker</h4>
                        <p class="text-xs text-slate-500 mt-2">Pemberian edukasi pemilihan poundage limbs dan pemeliharaan alat untuk atlet muda.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Narahubung / Contact Section (Dinamis Dikontrol Admin) -->
    <section id="kontak" class="py-16 px-4 max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-start">
            <div>
                <h3 class="text-2xl font-bold text-slate-800">Hubungi Kami</h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                    Tertarik bergabung sebagai anggota club, mengajukan undangan kejuaraan, atau informasi kemitraan? Silakan hubungi sekretariat kami melalui kontak di bawah atau isi formulir pesan.
                </p>
                <div class="mt-6 space-y-4 text-sm text-slate-700">
                    <div class="flex items-center gap-3">
                        <span class="bg-purple-100 text-purple-800 p-2 rounded-lg font-bold">📍</span>
                        <span>{{ \App\Models\SiteSetting::where('key', 'contact_address')->value('value') ?? 'Lapangan Panahan Club, Kabupaten Probolinggo' }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="bg-purple-100 text-purple-800 p-2 rounded-lg font-bold">📞</span>
                        <span>{{ \App\Models\SiteSetting::where('key', 'contact_phone')->value('value') ?? '+62 812-3456-7890' }} (Narahubung Official)</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="bg-purple-100 text-purple-800 p-2 rounded-lg font-bold">✉️</span>
                        <span>{{ \App\Models\SiteSetting::where('key', 'contact_email')->value('value') ?? 'info@simpanah-archery.or.id' }}</span>
                    </div>
                </div>
            </div>

            <!-- Form Pesan -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h4 class="font-bold text-slate-800 text-base mb-4">Kirim Pesan / Kirim Undangan</h4>
                <form action="#" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap / Instansi</label>
                        <input type="text" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-purple-500" placeholder="Masukkan nama Anda">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Email / No. WhatsApp</label>
                        <input type="text" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-purple-500" placeholder="0812xxxxxxxx">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Pesan / Keperluan</label>
                        <textarea rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-purple-500" placeholder="Tuliskan keperluan Anda..."></textarea>
                    </div>
                    <button type="button" class="w-full bg-[#2D1540] hover:bg-[#3D1C57] text-white font-bold text-xs py-3 rounded-xl transition shadow">
                        KIRIM PESAN
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#2D1540] text-slate-300 py-6 text-center text-xs border-t border-white/10">
        <p>&copy; 2026 ARKABPRO Archery System. Integrated with ATLAS Rule Engine. Developed by Ferdi Candra Aditiya.</p>
    </footer>

</body>
</html>