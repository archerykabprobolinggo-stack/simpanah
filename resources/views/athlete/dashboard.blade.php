@extends('layouts.app')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-6 pb-12">

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold rounded-2xl">
            {{ session('success') }}
        </div>
    @endif

    <!-- Header Dashboard -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-arkab-purple tracking-tight">
                Selamat Datang, {{ Auth::user()->name }}! 🎯
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Pantau perkembangan skor latihan dan pertandingan Anda secara real-time.
            </p>
        </div>
        <div>
            <a href="{{ route('athlete.scoring.create') }}" class="inline-flex items-center gap-2 bg-arkab-purple text-white text-xs font-bold px-4 py-2.5 rounded-2xl shadow-sm hover:bg-purple-950 transition">
                <span>+</span> Input Skoring Baru
            </a>
        </div>
    </div>

    @if($latestScoringToday)
        <!-- KARTU STATISTIK SKORING HARI INI -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Skor (2 Sesi)</p>
                <h3 class="text-3xl font-black text-slate-800 mt-1">
                    {{ $latestScoringToday->total_score ?? 0 }}
                    <span class="text-xs text-slate-400 font-normal">/ 720</span>
                </h3>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Skor Sesi 1</p>
                <h3 class="text-2xl font-black text-slate-800 mt-1">
                    {{ $latestScoringToday->session_1_score ?? '-' }}
                    <span class="text-xs text-slate-400 font-normal">/ 360</span>
                </h3>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Skor Sesi 2</p>
                <h3 class="text-2xl font-black text-slate-800 mt-1">
                    {{ $latestScoringToday->session_2_score ?? '-' }}
                    <span class="text-xs text-slate-400 font-normal">/ 360</span>
                </h3>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total X & 10</p>
                <h3 class="text-xl font-black text-emerald-600 mt-1">
                    X: {{ $latestScoringToday->total_x ?? 0 }} &nbsp;
                    10: {{ $latestScoringToday->total_ten ?? 0 }}
                </h3>
            </div>
        </div>

        <!-- BANNER WAKTU INPUT WIB -->
        <div class="p-4 bg-emerald-50 rounded-2xl border border-emerald-200/60 flex items-center justify-between text-xs text-emerald-800">
            <div class="flex items-center gap-2">
                <span>⏱️</span>
                <span>
                    Skoring aktif diinput pada:
                    <strong>{{ \Carbon\Carbon::parse($latestScoringToday->created_at)->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB</strong>
                </span>
            </div>
            <span class="bg-emerald-600 text-white font-bold text-[10px] px-2.5 py-1 rounded-lg uppercase tracking-wider">Terbaru Hari Ini</span>
        </div>
    @else
        <!-- BILA BELUM INPUT HARI INI -->
        <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm text-center space-y-4 my-4">
            <div class="w-16 h-16 bg-purple-50 text-arkab-purple rounded-full flex items-center justify-center text-3xl mx-auto border border-purple-100">
                🎯
            </div>
            <div class="max-w-md mx-auto space-y-1">
                <h3 class="text-base font-black text-slate-800">Anda belum melakukan skoring hari ini</h3>
                <p class="text-xs text-slate-500">
                    Catatan harian otomatis diperbarui setiap pukul 24:00 WIB. Mulai latihan dan catat performa Anda hari ini!
                </p>
            </div>
            <div>
                <a href="{{ route('athlete.scoring.create') }}" class="inline-flex items-center gap-2 bg-arkab-purple text-white text-xs font-bold px-5 py-2.5 rounded-2xl shadow-md hover:bg-purple-950 transition">
                    🚀 Yuk, Mulai Skoring Sekarang
                </a>
            </div>
        </div>
    @endif

    <!-- GRAFIK PERKEMBANGAN SKOR ATLET -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-800 text-sm">Grafik Perkembangan Skor Atlet</h3>
                <p class="text-[11px] text-slate-400">Riwayat performa total skor panahan Anda dari sesi pertama hingga terbaru.</p>
            </div>
            <span class="text-xs font-bold text-arkab-purple bg-purple-50 px-2.5 py-1 rounded-lg">Riwayat Skoring</span>
        </div>

        @if(count($chartScores) > 0)
            <div class="h-64 relative">
                <canvas id="athleteProgressChart"></canvas>
            </div>
        @else
            <div class="p-8 text-center text-xs text-slate-400 italic">
                Belum ada data skoring untuk ditampilkan pada grafik.
            </div>
        @endif
    </div>

</div>

@if(count($chartScores) > 0)
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('athleteProgressChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Total Skor (Max 720)',
                    data: @json($chartScores),
                    borderColor: '#4c1d95',
                    backgroundColor: 'rgba(76, 29, 149, 0.08)',
                    fill: true,
                    tension: 0.2,
                    borderWidth: 3,
                    pointBackgroundColor: '#d97706',
                    pointHoverBackgroundColor: '#4c1d95',
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' Total Skor: ' + context.parsed.y + ' / 720';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 720,
                        grid: { color: '#f1f5f9' },
                        ticks: { precision: 0 }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });
    });
</script>
@endif
@endsection