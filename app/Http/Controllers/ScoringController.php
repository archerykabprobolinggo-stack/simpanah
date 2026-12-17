<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ScoringSession;
use App\Models\ScoringDetail;
use App\Services\AtlasEngineService;

class ScoringController extends Controller
{
    protected $atlasService;

    public function __construct(AtlasEngineService $atlasService)
    {
        $this->atlasService = $atlasService;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'athlete_id'   => 'required|exists:athletes,id',
            'tanggal'      => 'required|date',
            'jarak_tembak' => 'required|string',
            'score_sesi_1' => 'required|integer',
            'score_sesi_2' => 'required|integer',
        ]);

        $score1 = $validated['score_sesi_1'];
        $score2 = $validated['score_sesi_2'];
        $total = $score1 + $score2;
        $sd = $score2 - $score1; // Kalkulasi Stabilitas

        // 1. Simpan Ringkasan Sesi Skoring
        $session = ScoringSession::create([
            'athlete_id'   => $validated['athlete_id'],
            'tanggal'      => $validated['tanggal'],
            'jarak_tembak' => $validated['jarak_tembak'],
            'score_sesi_1' => $score1,
            'score_sesi_2' => $score2,
            'total_score'  => $total,
            'sd_value'     => $sd,
        ]);

        // 2. Trigger Otomatis Mesin ATLAS Engine
        $this->atlasService->generateRecommendation($session);

        return redirect()->back()->with('success', 'Skor berhasil disimpan dan Rekomendasi ATLAS telah diproses untuk ditinjau pelatih.');
    }
    // Pelatih melihat semua riwayat skoring atlet
    public function showAthleteScoring($athleteId)
    {
        $scorings = Scoring::where('user_id', $athleteId)->latest()->get();

        return view('coach.scoring.index', compact('scorings'));
    }
}