@extends('layouts.app')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-6 pb-12">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Laporan Hasil Scoring Atlet 📊</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Pantau grafik perkembangan per atlet dan unduh rekap seluruh atlet per divisi dalam format Excel.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 bg-purple-50 text-arkab-purple text-xs font-bold rounded-xl border border-purple-100">
                {{ $scorings->count() }} Data Scoring
            </span>
        </div>
    </div>

    <!-- Filter Tanggal & Tombol Download Excel -->
    <div class="bg-white rounded-3xl p-5 md:p-6 border border-slate-200/80 shadow-sm">
        <form action="{{ route('coach.reports.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-4">
                <label for="start_date" class="block text-xs font-bold text-slate-600 mb-1.5">Dari Tanggal</label>
                <input type="date"
                       id="start_date"
                       name="start_date"
                       value="{{ $startDate }}"
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-700 focus:outline-none focus:border-arkab-purple">
            </div>

            <div class="md:col-span-4">
                <label for="end_date" class="block text-xs font-bold text-slate-600 mb-1.5">Sampai Tanggal</label>
                <input type="date"
                       id="end_date"
                       name="end_date"
                       value="{{ $endDate }}"
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-700 focus:outline-none focus:border-arkab-purple">
            </div>

            <div class="md:col-span-4 flex flex-wrap sm:flex-nowrap gap-2">
                <button type="submit"
                        class="w-full sm:w-auto flex-1 px-4 py-2.5 bg-arkab-purple hover:bg-purple-950 text-white text-xs font-bold rounded-xl transition shadow-sm">
                    Terapkan Filter
                </button>

                <a href="{{ route('coach.reports.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                   class="w-full sm:w-auto flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition shadow-sm">
                    <span>Download Excel</span>
                </a>
            </div>
        </form>
    </div>

    <!-- GRAFIK PER ATLET -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-black text-slate-800">Grafik Skor Per Atlet</h2>
            <span class="text-xs text-slate-400">
                Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}
            </span>
        </div>

        @if($athleteCharts->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach($athleteCharts as $index => $chart)
                    <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm space-y-4">
                        <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3">
                            <div>
                                <h3 class="text-sm font-black text-slate-800">{{ $chart['name'] }}</h3>
                                <p class="text-[11px] text-slate-400">{{ $chart['division'] }}</p>
                            </div>
                            <div class="text-right">
                                <span class="px-2.5 py-1 bg-purple-50 text-arkab-purple text-[10px] font-bold rounded-lg">
                                    {{ $chart['session_count'] }} Sesi
                                </span>
                                <p class="text-[11px] text-slate-500 mt-1">
                                    Rata-rata: <strong class="text-slate-700">{{ $chart['avg_score'] }}</strong>
                                </p>
                            </div>
                        </div>

                        <div class="relative w-full h-52">
                            <canvas id="athleteChart_{{ $index }}"></canvas>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-3xl p-10 border border-slate-200/80 text-center text-xs text-slate-400 italic">
                Tidak ada data scoring atlet pada rentang tanggal yang dipilih.
            </div>
        @endif
    </div>

    <!-- TABEL REKAP SELURUH ATLET -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-base font-black text-slate-800">Rekap Data Scoring Seluruh Atlet</h2>
            <span class="text-xs text-slate-400">Terpisah per sheet divisi saat diunduh ke Excel</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[10px] font-bold text-slate-400 uppercase border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-3">Nama</th>
                        <th class="py-3 px-3">Divisi</th>
                        <th class="py-3 px-3">Tanggal Scoring</th>
                        <th class="py-3 px-3 text-center">Jarak</th>
                        <th class="py-3 px-3 text-right">Nilai Sesi 1</th>
                        <th class="py-3 px-3 text-right">Nilai Sesi 2</th>
                        <th class="py-3 px-3 text-right">Total Sesi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($scorings as $row)
                        @php
                            $s1 = (int) ($row->session_1_score ?? 0);
                            $s2 = (int) ($row->session_2_score ?? 0);
                            $total = (int) ($row->total_score ?? ($s1 + $s2));
                            $divLabel = is_object($row->user->division ?? null)
                                ? ($row->user->division->name ?? '-')
                                : ($row->user->division ?? ($row->user->category ?? '-'));
                        @endphp
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-3 font-bold text-slate-800">{{ $row->user->name ?? 'Tanpa Nama' }}</td>
                            <td class="py-3 px-3 text-slate-500">{{ $divLabel }}</td>
                            <td class="py-3 px-3">
                                {{ \Carbon\Carbon::parse($row->created_at)->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td class="py-3 px-3 text-center font-semibold">
                                {{ !empty($row->distance) ? $row->distance . 'm' : '-' }}
                            </td>
                            <td class="py-3 px-3 text-right font-semibold">{{ $s1 }}</td>
                            <td class="py-3 px-3 text-right font-semibold">{{ $s2 }}</td>
                            <td class="py-3 px-3 text-right font-black text-arkab-purple">{{ $total }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400 italic">
                                Belum ada hasil scoring tercatat pada rentang tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@if($athleteCharts->count() > 0)
<script>
document.addEventListener("DOMContentLoaded", function () {
    const chartsData = @json($athleteCharts);

    chartsData.forEach(function (item, idx) {
        const canvas = document.getElementById('athleteChart_' + idx);
        if (!canvas) return;

        new Chart(canvas.getContext('2d'), {
            type: 'line',
            data: {
                labels: item.labels,
                datasets: [{
                    label: 'Total Skor',
                    data: item.scores,
                    borderColor: '#6b21a8',
                    backgroundColor: 'rgba(107, 33, 168, 0.08)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: '#6b21a8',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return ' Total Skor: ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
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
});
</script>
@endif
@endsection