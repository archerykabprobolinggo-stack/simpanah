<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Scoring;
use App\Models\Division;

class AthleteController extends Controller
{
    /**
     * Menampilkan card perkembangan scoring per atlet.
     */
    public function index()
    {
        $athletes = User::whereIn('role', ['atlet', 'athlete'])
            ->with(['scorings' => function ($query) {
                $query->orderBy('created_at', 'desc');
            }])
            ->orderBy('name')
            ->get()
            ->map(function ($atlet) {
                $scorings = $atlet->scorings ?? collect();
                $latest = $scorings->first();
                $previous = $scorings->skip(1)->first();

                $atlet->total_sessions = $scorings->count();
                $atlet->latest_score = $latest->total_score ?? null;
                $atlet->latest_date = $latest->created_at ?? null;
                $atlet->personal_best = $scorings->max('total_score') ?? 0;
                $atlet->average_score = $scorings->count() > 0 ? round($scorings->avg('total_score'), 1) : 0;
                $atlet->score_delta = ($latest && $previous)
                    ? ((int) $latest->total_score - (int) $previous->total_score)
                    : null;

                return $atlet;
            });

        return view('coach.athletes.index', compact('athletes'));
    }

    /**
     * Menampilkan detail pemantauan performa atlet & form update data teknis.
     */
    public function show($id)
    {
        $atlet = User::findOrFail($id);

        $scorings = Scoring::where('user_id', $atlet->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $divisions = class_exists('App\Models\Division') ? Division::all() : collect();

        $personalBest = $scorings->max('total_score') ?? 0;
        $averageScore = $scorings->count() > 0 ? round($scorings->avg('total_score'), 1) : 0;
        $avgPerSeri = $scorings->count() > 0 ? round($averageScore / 12, 1) : 0;

        $chartScorings = $scorings->sortBy('created_at')->take(10);
        $chartLabels = $chartScorings->map(fn($item) => $item->created_at->format('d M Y'))->values()->toArray();
        $chartScores = $chartScorings->pluck('total_score')->values()->toArray();

        return view('coach.athletes.show', compact(
            'atlet',
            'scorings',
            'divisions',
            'personalBest',
            'averageScore',
            'avgPerSeri',
            'chartLabels',
            'chartScores'
        ));
    }

    /**
     * Memperbarui data teknis atlet.
     */
    public function updateTechnical(Request $request, $id)
    {
        $request->validate([
            'division_id' => 'nullable',
            'category'    => 'nullable|string',
            'lbs'         => 'nullable|numeric',
            'draw_length' => 'nullable|numeric',
            'arrow_spine' => 'nullable|string',
        ]);

        $atlet = User::findOrFail($id);
        $atlet->update([
            'division_id' => $request->division_id,
            'category'    => $request->category,
            'lbs'         => $request->lbs,
            'draw_length' => $request->draw_length,
            'arrow_spine' => $request->arrow_spine,
        ]);

        return redirect()->back()->with('success', 'Data teknis atlet berhasil diperbarui!');
    }
}