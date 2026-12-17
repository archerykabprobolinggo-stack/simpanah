@extends('layouts.app')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-6 pb-12">

    <!-- Header Dashboard -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-arkab-purple tracking-tight">Ringkasan Admin 🎯</h2>
            <p class="text-xs text-slate-500 mt-0.5">Rekap data atlet, pelatih, aset inventaris, dan ringkasan umum scoring SIMPANAH.</p>
        </div>
        <span class="bg-arkab-purple/10 text-arkab-purple text-xs font-bold px-3.5 py-1.5 rounded-full border border-arkab-purple/20 w-fit">
            Admin Center
        </span>
    </div>

    <!-- 1. STAT CARDS UTAMA -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Atlet</p>
                <h3 class="text-2xl font-black text-slate-800 mt-0.5">{{ $totalAtlet }}</h3>
                <p class="text-[10px] text-emerald-600 font-bold mt-1">Atlet Terdata</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-50 flex items-center justify-center text-xl border border-purple-100 shrink-0">
                🏹
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Pelatih</p>
                <h3 class="text-2xl font-black text-slate-800 mt-0.5">{{ $totalPelatih }}</h3>
                <p class="text-[10px] text-indigo-600 font-bold mt-1">Pelatih Terdata</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center text-xl border border-amber-100 shrink-0">
                👨‍🏫
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Aset / Inventaris</p>
                <h3 class="text-2xl font-black text-slate-800 mt-0.5">{{ $totalInventaris }}</h3>
                <p class="text-[10px] text-sky-600 font-bold mt-1">Total Unit Aset</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-sky-50 flex items-center justify-center text-xl border border-sky-100 shrink-0">
                📦
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Ringkasan Scoring</p>
                <h3 class="text-2xl font-black text-slate-800 mt-0.5">{{ number_format($rataRataSkorKlub, 1) }}</h3>
                <p class="text-[10px] text-emerald-600 font-bold mt-1">Rata-rata dari {{ $totalSesiScoring }} sesi</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center text-xl border border-emerald-100 shrink-0">
                📊
            </div>
        </div>
    </div>

    <!-- 2. RATA-RATA SKOR PER DIVISI -->
    <div>
        <h3 class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2.5">Rata-Rata Skor Per Divisi</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @forelse($avgSkorPerDivisi as $divName => $avgScore)
                <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[11px] font-bold text-slate-500">{{ $divName }}</span>
                        <span class="w-2.5 h-2.5 rounded-full bg-arkab-purple"></span>
                    </div>
                    <h4 class="text-xl font-black text-slate-800">{{ number_format($avgScore, 1) }}</h4>
                    <p class="text-[10px] text-slate-400 font-medium">Rata-Rata Skor</p>
                </div>
            @empty
                <div class="col-span-4 bg-white p-4 rounded-2xl border border-slate-200/80 text-center text-xs text-slate-400 italic">
                    Belum ada divisi terdaftar.
                </div>
            @endforelse
        </div>
    </div>

    <!-- 3. GRAFIK TREN & KOMPOSISI DIVISI -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-800 text-sm">Tren Perkembangan Skor per Divisi</h3>
                    <p class="text-[11px] text-slate-400">Ringkasan rata-rata skor bulanan per divisi.</p>
                </div>
                <span class="text-xs font-bold text-arkab-purple bg-purple-50 px-2.5 py-1 rounded-lg">2026</span>
            </div>
            <div class="h-64 relative">
                <canvas id="divisionTrendChart"></canvas>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm space-y-4">
            <div>
                <h3 class="font-bold text-slate-800 text-sm">Komposisi Atlet per Divisi</h3>
                <p class="text-[11px] text-slate-400">Sebaran jumlah atlet tiap divisi.</p>
            </div>
            <div class="h-56 relative flex items-center justify-center">
                <canvas id="divisiPieChart"></canvas>
            </div>
        </div>
    </div>

    <!-- 4. AKUN TERBARU & PINTASAN UTAMA -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="font-bold text-slate-800 text-sm">Akun Pengguna Terbaru</h3>
                    <p class="text-[11px] text-slate-400">Pengguna yang baru terdaftar di sistem.</p>
                </div>
                <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-arkab-purple hover:underline">Lihat Semua &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px]">
                        <tr>
                            <th class="p-3">Nama</th>
                            <th class="p-3">Username</th>
                            <th class="p-3">Role</th>
                            <th class="p-3 text-right">Tanggal Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentUsers as $user)
                            @php
                                $roleLower = strtolower($user->role);
                            @endphp
                            <tr class="hover:bg-slate-50/50">
                                <td class="p-3 font-bold text-slate-800">{{ $user->name }}</td>
                                <td class="p-3 text-slate-500 font-mono">{{ $user->username ?? '-' }}</td>
                                <td class="p-3">
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded-md
                                        {{ $roleLower === 'admin' ? 'bg-purple-100 text-purple-700' :
                                           (in_array($roleLower, ['coach', 'pelatih']) ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700') }}">
                                        {{ strtoupper($user->role) }}
                                    </span>
                                </td>
                                <td class="p-3 text-right text-slate-400 text-[11px]">
                                    {{ $user->created_at ? $user->created_at->format('d M Y, H:i') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-4 text-center text-slate-400 italic">Belum ada data pengguna.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="p-6 bg-white rounded-3xl border border-slate-200/80 shadow-sm space-y-3 h-fit">
            <h3 class="font-bold text-slate-800 text-sm">Akses Pintasan</h3>
            <div class="space-y-2 text-xs font-semibold">
                <a href="{{ route('admin.atlet.index') }}" class="block p-2.5 bg-slate-50 hover:bg-purple-50 text-slate-700 hover:text-arkab-purple rounded-xl border border-slate-200/60 transition">
                    🏹 Kelola Data Atlet
                </a>
                <a href="{{ route('admin.pelatih.index') }}" class="block p-2.5 bg-slate-50 hover:bg-purple-50 text-slate-700 hover:text-arkab-purple rounded-xl border border-slate-200/60 transition">
                    👨‍🏫 Kelola Data Pelatih
                </a>
                <a href="{{ route('admin.peralatan.index') }}" class="block p-2.5 bg-slate-50 hover:bg-purple-50 text-slate-700 hover:text-arkab-purple rounded-xl border border-slate-200/60 transition">
                    📦 Inventaris Aset Panahan
                </a>
                <a href="{{ route('admin.users.index') }}" class="block p-2.5 bg-slate-50 hover:bg-purple-50 text-slate-700 hover:text-arkab-purple rounded-xl border border-slate-200/60 transition">
                    👤 Akun & Role User
                </a>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const colors = ['#7e22ce', '#d97706', '#0284c7', '#059669', '#ec4899', '#6366f1'];

        const rawDatasets = @json($scoreTrendDatasets);
        const chartDatasets = [];
        let colorIdx = 0;

        for (const [divName, dataPoints] of Object.entries(rawDatasets)) {
            const currentColor = colors[colorIdx % colors.length];
            chartDatasets.push({
                label: divName,
                data: dataPoints,
                borderColor: currentColor,
                backgroundColor: 'transparent',
                tension: 0.3,
                borderWidth: 2.5,
                pointBackgroundColor: currentColor,
                pointRadius: 4
            });
            colorIdx++;
        }

        const ctxTrend = document.getElementById('divisionTrendChart').getContext('2d');
        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: @json($chartMonths),
                datasets: chartDatasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { boxWidth: 12, font: { size: 11 } }
                    }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { precision: 0 } },
                    x: { grid: { display: false } }
                }
            }
        });

        const ctxDivisi = document.getElementById('divisiPieChart').getContext('2d');
        new Chart(ctxDivisi, {
            type: 'doughnut',
            data: {
                labels: @json($divisiLabels),
                datasets: [{
                    data: @json($divisiData),
                    backgroundColor: colors.slice(0, @json(count($divisiLabels))),
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 10 } } }
                },
                cutout: '70%'
            }
        });
    });
</script>
@endsection