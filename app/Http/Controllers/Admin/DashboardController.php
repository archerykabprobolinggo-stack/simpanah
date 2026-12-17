<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Rekap Jumlah Atlet & Pelatih
        $totalAtlet = User::whereIn(DB::raw('LOWER(role)'), ['atlet', 'athlete'])->count();
        $totalPelatih = User::whereIn(DB::raw('LOWER(role)'), ['coach', 'pelatih'])->count();

        // 2. Rekap Total Kuantitas Inventaris / Aset Panahan
        $totalInventaris = 0;
        $inventoryTables = ['items', 'inventories', 'equipment', 'equipments', 'peralatans', 'assets'];
        $foundTable = null;

        foreach ($inventoryTables as $tbl) {
            if (Schema::hasTable($tbl)) {
                $foundTable = $tbl;
                break;
            }
        }

        if ($foundTable) {
            $qtyCol = null;
            foreach (['jumlah', 'quantity', 'qty', 'total_unit', 'stock'] as $col) {
                if (Schema::hasColumn($foundTable, $col)) {
                    $qtyCol = $col;
                    break;
                }
            }

            if ($qtyCol) {
                $totalInventaris = (int) DB::table($foundTable)->sum($qtyCol);
            } else {
                $totalInventaris = (int) DB::table($foundTable)->count();
            }
        }

        // 3. Rekap Ringkas Scoring Umum (Total Sesi & Rata-Rata Skor Klub)
        $totalSesiScoring = Schema::hasTable('scorings') ? (int) DB::table('scorings')->count() : 0;
        $rataRataSkorKlub = Schema::hasTable('scorings') && $totalSesiScoring > 0
            ? round((float) DB::table('scorings')->avg('total_score'), 1)
            : 0.0;

        // 4. Master Divisi & Pencocokan Nama Divisi
        $avgSkorPerDivisi = [];
        $divisionMap = [];

        if (Schema::hasTable('divisions')) {
            $divs = DB::table('divisions')->get();
            foreach ($divs as $d) {
                $dName = $d->name ?? $d->nama_divisi ?? 'Divisi ' . $d->id;
                $avgSkorPerDivisi[$dName] = 0.0;
                $divisionMap[$d->id] = $dName;
                $divisionMap[strtolower(trim($dName))] = $dName;
            }
        }

        if (empty($avgSkorPerDivisi)) {
            $defaultDivs = ['Standar Nasional', 'Recurve', 'Compound', 'Barebow'];
            foreach ($defaultDivs as $dName) {
                $avgSkorPerDivisi[$dName] = 0.0;
                $divisionMap[strtolower(trim($dName))] = $dName;
            }
        }

        $resolveDivName = function ($inputDiv) use ($divisionMap, $avgSkorPerDivisi) {
            if (!$inputDiv) {
                return null;
            }

            if (isset($divisionMap[$inputDiv])) {
                return $divisionMap[$inputDiv];
            }

            $cleanInput = strtolower(trim($inputDiv));
            if (isset($divisionMap[$cleanInput])) {
                return $divisionMap[$cleanInput];
            }

            foreach ($avgSkorPerDivisi as $masterName => $val) {
                $cleanMaster = strtolower($masterName);
                if (strpos($cleanInput, $cleanMaster) !== false || strpos($cleanMaster, $cleanInput) !== false) {
                    return $masterName;
                }
            }

            return null;
        };

        // 5. Rata-Rata Skor per Divisi (Kompatibel SQLite & MySQL)
        if (Schema::hasTable('scorings') && Schema::hasColumn('users', 'division')) {
            $scorings = DB::table('scorings')
                ->join('users', 'scorings.user_id', '=', 'users.id')
                ->select(
                    'users.division as user_div',
                    'users.id as user_id',
                    DB::raw('AVG(scorings.total_score) as avg_score')
                )
                ->groupBy('users.id', 'users.division')
                ->get();

            $divScoreSums = [];
            $divScoreCounts = [];

            foreach ($scorings as $row) {
                $matchedDiv = $resolveDivName($row->user_div);
                if ($matchedDiv) {
                    $divScoreSums[$matchedDiv] = ($divScoreSums[$matchedDiv] ?? 0) + (float) $row->avg_score;
                    $divScoreCounts[$matchedDiv] = ($divScoreCounts[$matchedDiv] ?? 0) + 1;
                }
            }

            foreach ($divScoreSums as $divName => $sum) {
                if (isset($avgSkorPerDivisi[$divName]) && $divScoreCounts[$divName] > 0) {
                    $avgSkorPerDivisi[$divName] = round($sum / $divScoreCounts[$divName], 1);
                }
            }
        }

        // 6. Grafik Tren Perkembangan Skor Bulanan (Kompatibel SQLite & MySQL)
        $chartMonths = ['Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt'];
        $scoreTrendDatasets = [];

        foreach ($avgSkorPerDivisi as $divName => $val) {
            $scoreTrendDatasets[$divName] = array_fill(0, count($chartMonths), 0);
        }

        if (Schema::hasTable('scorings') && Schema::hasColumn('users', 'division')) {
            $driver = DB::connection()->getDriverName();
            $monthExpr = $driver === 'sqlite'
                ? "CAST(strftime('%m', scorings.created_at) AS INTEGER)"
                : 'MONTH(scorings.created_at)';

            $monthlyScores = DB::table('scorings')
                ->join('users', 'scorings.user_id', '=', 'users.id')
                ->select(
                    'users.division as user_div',
                    DB::raw($monthExpr . ' as month_num'),
                    DB::raw('AVG(scorings.total_score) as avg_score')
                )
                ->groupBy('users.division', DB::raw($monthExpr))
                ->get();

            foreach ($monthlyScores as $row) {
                $mIndex = ((int) $row->month_num) - 5;
                if ($mIndex >= 0 && $mIndex < count($chartMonths)) {
                    $matchedDiv = $resolveDivName($row->user_div);
                    if ($matchedDiv && isset($scoreTrendDatasets[$matchedDiv])) {
                        $scoreTrendDatasets[$matchedDiv][$mIndex] = round((float) $row->avg_score, 1);
                    }
                }
            }
        }

        // 7. Komposisi Atlet per Divisi
        $divisiLabels = array_keys($avgSkorPerDivisi);
        $divisiData = array_fill(0, count($divisiLabels), 0);

        if (Schema::hasColumn('users', 'division')) {
            $atletList = DB::table('users')
                ->whereIn(DB::raw('LOWER(role)'), ['atlet', 'athlete'])
                ->select('division')
                ->get();

            foreach ($atletList as $atlet) {
                $matchedDiv = $resolveDivName($atlet->division);
                if ($matchedDiv) {
                    $idx = array_search($matchedDiv, $divisiLabels);
                    if ($idx !== false) {
                        $divisiData[$idx] += 1;
                    }
                }
            }
        }

        // 8. Akun Pengguna Terbaru
        $recentUsers = User::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalAtlet',
            'totalPelatih',
            'totalInventaris',
            'totalSesiScoring',
            'rataRataSkorKlub',
            'avgSkorPerDivisi',
            'chartMonths',
            'scoreTrendDatasets',
            'divisiLabels',
            'divisiData',
            'recentUsers'
        ));
    }
}