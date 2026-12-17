@extends('layouts.app')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-6 pb-12">
    <!-- Navigasi Kembali & Header -->
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('coach.athletes.index') }}" class="text-xs font-bold text-slate-400 hover:text-arkab-purple transition flex items-center gap-1 mb-2">
                &larr; Kembali ke Daftar Atlet
            </a>
            <h1 class="text-2xl font-black text-slate-800">Pemantauan: {{ $atlet->name ?? 'Atlet' }}</h1>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <!-- KARTU RINGKASAN STATISTIK -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-arkab-purple text-white p-5 rounded-3xl shadow-md flex flex-col justify-between">
            <p class="text-[10px] font-bold text-arkab-gold uppercase tracking-wider">Personal Best (PB)</p>
            <p class="text-3xl font-black mt-2">{{ $personalBest }} <span class="text-xs font-normal text-purple-200">/ 720</span></p>
            <p class="text-[11px] text-purple-200/80 mt-1">Skor tertinggi atlet</p>
        </div>

        <div class="bg-white border border-slate-100 p-5 rounded-3xl shadow-sm flex flex-col justify-between">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Rata-Rata Total (720)</p>
            <p class="text-3xl font-black text-slate-800 mt-2">{{ $averageScore }} <span class="text-xs font-normal text-slate-400">/ 720</span></p>
            <p class="text-[11px] text-slate-400 mt-1">Akumulasi dari {{ $scorings->count() }} sesi</p>
        </div>

        <div class="bg-white border border-slate-100 p-5 rounded-3xl shadow-sm flex flex-col justify-between">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Rata-Rata Per Seri (End)</p>
            <p class="text-3xl font-black text-arkab-purple mt-2">{{ $avgPerSeri ?? round($averageScore / 12, 1) }} <span class="text-xs font-normal text-slate-400">/ 60</span></p>
            <p class="text-[11px] text-slate-400 mt-1">Rata-rata poin per 6 anak panah</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Edit Data Teknis (Kiri) -->
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 space-y-4 h-fit">
            <h2 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3">Update Spesifikasi Teknis</h2>

            <form action="{{ route('coach.athletes.updateTechnical', $atlet->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Divisi Panahan</label>
                    @if(isset($divisions) && $divisions->count() > 0)
                        <select name="division_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-arkab-purple">
                            <option value="">-- Pilih Divisi --</option>
                            @foreach($divisions as $div)
                                <option value="{{ $div->id }}" {{ ($atlet->division_id == $div->id) ? 'selected' : '' }}>
                                    {{ $div->name }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        <input type="text" name="division_id" value="{{ $atlet->division_id ?? $atlet->division }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-arkab-purple">
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Kategori (Jarak / Usia)</label>
                    <input type="text" name="category" value="{{ $atlet->category }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-arkab-purple">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Draw Weight (Lbs)</label>
                    <input type="number" step="0.5" name="lbs" value="{{ $atlet->lbs }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-arkab-purple">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Draw Length (Inci)</label>
                    <input type="number" step="0.25" name="draw_length" value="{{ $atlet->draw_length }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-arkab-purple">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Spesifikasi Arrow / Spine</label>
                    <input type="text" name="arrow_spine" value="{{ $atlet->arrow_spine }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-arkab-purple">
                </div>

                <button type="submit" class="w-full py-3 bg-arkab-purple text-white text-xs font-bold rounded-xl hover:bg-arkab-purpleHover transition shadow-md">
                    Simpan Perubahan
                </button>
            </form>
        </div>

        <!-- Area Grafik Tren & Riwayat Skoring (Kanan - 2 Kolom) -->
        <div class="lg:col-span-2 space-y-6">

            <!-- GRAFIK TREN PERKEMBANGAN SKOR -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-base font-bold text-slate-800">Grafik Perkembangan Skor (72 Panah)</h2>
                    <span class="text-xs text-slate-400">Tren Sesi ke Sesi</span>
                </div>
                @if(count($chartScores ?? []) > 0)
                    <div class="relative w-full h-64">
                        <canvas id="scoreTrendChart"></canvas>
                    </div>
                @else
                    <div class="py-12 text-center text-xs text-slate-400 italic">
                        Belum ada data skoring untuk menampilkan grafik.
                    </div>
                @endif
            </div>

            <!-- TABEL RIWAYAT SKORING -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 space-y-4">
                <h2 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3">Riwayat Skoring 72 Panah</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="text-xs text-slate-400 font-bold border-b border-slate-100">
                            <tr>
                                <th class="py-2">Tanggal</th>
                                <th class="py-2">Sesi / Jarak</th>
                                <th class="py-2 text-center">Total Skor</th>
                                <th class="py-2 text-center">Rata-Rata Seri</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($scorings as $scoring)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="py-3 text-xs">{{ \Carbon\Carbon::parse($scoring->created_at)->format('d M Y, H:i') }}</td>
                                    <td class="py-3 text-xs font-semibold text-slate-700">
                                        {{ $scoring->session_type ?? 'Latihan' }}
                                        <span class="text-slate-400 font-normal">({{ $scoring->distance ?? '-' }}m)</span>
                                    </td>
                                    <td class="py-3 font-bold text-center text-arkab-purple">{{ $scoring->total_score }} / 720</td>
                                    <td class="py-3 text-xs text-center font-semibold text-slate-700">{{ round($scoring->total_score / 12, 1) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-xs text-slate-400">Belum ada riwayat skoring terekam.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

@if(count($chartScores ?? []) > 0)
<script>
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('scoreTrendChart').getContext('2d');
    const labels = @json($chartLabels ?? []);
    const scores = @json($chartScores ?? []);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Total Skor',
                data: scores,
                borderColor: '#6b21a8',
                backgroundColor: 'rgba(107, 33, 168, 0.08)',
                borderWidth: 3,
                fill: true,
                tension: 0.3,
                pointBackgroundColor: '#6b21a8',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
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
                    min: 0,
                    max: 720,
                    grid: { color: 'rgba(226, 232, 240, 0.6)' },
                    ticks: { font: { size: 10 } }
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