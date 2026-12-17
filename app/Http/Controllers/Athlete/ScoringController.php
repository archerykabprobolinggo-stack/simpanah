<?php

namespace App\Http\Controllers\Athlete;

use App\Http\Controllers\Controller;
use App\Models\Scoring;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ScoringController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        Carbon::setLocale('id');

        // 1. Ambil skoring terbaru HARI INI saja
        $latestScoringToday = Scoring::where('user_id', $user->id)
            ->whereDate('created_at', Carbon::today('Asia/Jakarta'))
            ->orderBy('created_at', 'desc')
            ->first();

        // 2. Ambil seluruh riwayat skoring untuk Grafik
        $scoringHistory = Scoring::where('user_id', $user->id)
            ->orderBy('created_at', 'asc')
            ->get();

        $chartLabels = $scoringHistory->map(function ($scoring) {
            return Carbon::parse($scoring->created_at)
                ->timezone('Asia/Jakarta')
                ->translatedFormat('d M Y (H:i)');
        })->toArray();

        $chartScores = $scoringHistory->pluck('total_score')->toArray();

        return view('athlete.dashboard', compact(
            'latestScoringToday',
            'chartLabels',
            'chartScores'
        ));
    }

    public function create()
    {
        return view('athlete.scoring.create');
    }

    /**
     * Menyimpan data skoring atlet (6x6 per sesi / total 72 panah).
     */
    public function store(Request $request)
    {
        $s1 = (int) $request->input('session_1_score', 0);
        $s2 = (int) $request->input('session_2_score', 0);

        $totalScore = $request->filled('total_score')
            ? (int) $request->input('total_score')
            : ($s1 + $s2);

        $sessionType = $request->input('session_type', 'Latihan Rutin');

        Scoring::create([
            'user_id'         => Auth::id(),
            'session_type'    => $sessionType,
            'distance'        => $request->input('distance'),
            'target_face'     => $request->input('target_face'),
            'session_1_score' => $s1,
            'session_2_score' => $s2,
            'session_1_data'  => $request->input('session_1_data'),
            'session_2_data'  => $request->input('session_2_data'),
            'total_x'         => (int) $request->input('total_x', 0),
            'total_ten'       => (int) $request->input('total_ten', 0),
            'total_score'     => $totalScore,
        ]);

        return redirect()->route('athlete.dashboard')
            ->with('success', 'Skoring berhasil disimpan!');
    }
}