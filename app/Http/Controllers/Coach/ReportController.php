<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Scoring;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        Carbon::setLocale('id');

        [$startDate, $endDate] = $this->resolveDateRange($request);

        $scorings = $this->queryScorings($startDate, $endDate)->get();

        // Kelompokkan per atlet untuk ditampilkan grafiknya masing-masing
        $athleteCharts = $scorings
            ->groupBy('user_id')
            ->map(function ($rows) {
                $first = $rows->first();
                $athlete = $first->user;
                $sorted = $rows->sortBy('created_at')->values();

                return [
                    'athlete_id'   => $athlete->id ?? $first->user_id,
                    'name'         => $athlete->name ?? 'Tanpa Nama',
                    'division'     => $this->resolveDivisionName($athlete),
                    'session_count'=> $sorted->count(),
                    'latest_score' => (int) ($sorted->last()->total_score ?? 0),
                    'avg_score'    => round($sorted->avg('total_score') ?? 0, 1),
                    'labels'       => $sorted->map(function ($item) {
                        return Carbon::parse($item->created_at)
                            ->timezone('Asia/Jakarta')
                            ->translatedFormat('d M Y');
                    })->toArray(),
                    'scores'       => $sorted->map(fn ($item) => (int) $item->total_score)->toArray(),
                ];
            })
            ->sortBy('name')
            ->values();

        return view('coach.reports.index', compact(
            'scorings',
            'athleteCharts',
            'startDate',
            'endDate'
        ));
    }

    public function exportExcel(Request $request)
    {
        Carbon::setLocale('id');

        [$startDate, $endDate] = $this->resolveDateRange($request);

        $scorings = $this->queryScorings($startDate, $endDate)->get();

        // Kelompokkan baris scoring berdasarkan Divisi atlet
        $groupedByDivision = $scorings->groupBy(function ($scoring) {
            return $this->resolveDivisionName($scoring->user);
        });

        if ($groupedByDivision->isEmpty()) {
            $groupedByDivision = collect([
                'Tanpa Divisi' => collect(),
            ]);
        }

        $usedSheetNames = [];
        $sheetsXml = '';

        foreach ($groupedByDivision as $divisionName => $rows) {
            $sheetName = $this->makeSafeSheetName((string) $divisionName, $usedSheetNames);

            $sheetsXml .= '<Worksheet ss:Name="' . $this->xmlEscape($sheetName) . '">';
            $sheetsXml .= '<Table>';

            // Judul / Periode di atas tabel sheet
            $sheetsXml .= '<Row>';
            $sheetsXml .= $this->xmlCell('Laporan Hasil Scoring Atlet - Divisi: ' . $divisionName, 'HeaderTitle');
            $sheetsXml .= '</Row>';

            $sheetsXml .= '<Row>';
            $sheetsXml .= $this->xmlCell('Periode: ' . $startDate . ' s/d ' . $endDate, 'SubTitle');
            $sheetsXml .= '</Row>';

            $sheetsXml .= '<Row></Row>';

            // Header kolom sesuai permintaan
            $headers = [
                'Nama',
                'Tanggal Scoring',
                'Jarak',
                'Nilai Sesi 1',
                'Nilai Sesi 2',
                'Total Sesi',
            ];

            $sheetsXml .= '<Row>';
            foreach ($headers as $header) {
                $sheetsXml .= $this->xmlCell($header, 'TableHeader');
            }
            $sheetsXml .= '</Row>';

            // Baris data
            foreach ($rows as $row) {
                $athleteName = $row->user->name ?? 'Tanpa Nama';
                $scoreDate = Carbon::parse($row->created_at)
                    ->timezone('Asia/Jakarta')
                    ->format('Y-m-d H:i');
                $distance = $row->distance !== null && $row->distance !== ''
                    ? $row->distance . 'm'
                    : '-';
                $s1 = (int) ($row->session_1_score ?? 0);
                $s2 = (int) ($row->session_2_score ?? 0);
                $total = (int) ($row->total_score ?? ($s1 + $s2));

                $sheetsXml .= '<Row>';
                $sheetsXml .= $this->xmlCell($athleteName, 'DataText');
                $sheetsXml .= $this->xmlCell($scoreDate, 'DataText');
                $sheetsXml .= $this->xmlCell($distance, 'DataCenter');
                $sheetsXml .= $this->xmlCell($s1, 'DataNumber', 'Number');
                $sheetsXml .= $this->xmlCell($s2, 'DataNumber', 'Number');
                $sheetsXml .= $this->xmlCell($total, 'DataBoldNumber', 'Number');
                $sheetsXml .= '</Row>';
            }

            $sheetsXml .= '</Table>';
            $sheetsXml .= '</Worksheet>';
        }

        $xmlContent = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<?mso-application progid="Excel.Sheet"?>' . "\n"
            . '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"' . "\n"
            . ' xmlns:o="urn:schemas-microsoft-com:office:office"' . "\n"
            . ' xmlns:x="urn:schemas-microsoft-com:office:excel"' . "\n"
            . ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"' . "\n"
            . ' xmlns:html="http://www.w3.org/TR/REC-html40">' . "\n"
            . '<Styles>'
            . '<Style ss:ID="Default" ss:Name="Normal"><Alignment ss:Vertical="Center"/></Style>'
            . '<Style ss:ID="HeaderTitle"><Font ss:Bold="1" ss:Size="13"/><Interior ss:Color="#EDE9FE" ss:Pattern="Solid"/></Style>'
            . '<Style ss:ID="SubTitle"><Font ss:Italic="1" ss:Size="10" ss:Color="#475569"/></Style>'
            . '<Style ss:ID="TableHeader"><Font ss:Bold="1" ss:Color="#FFFFFF"/><Interior ss:Color="#4C1D95" ss:Pattern="Solid"/><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/></Borders></Style>'
            . '<Style ss:ID="DataText"><Alignment ss:Horizontal="Left" ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>'
            . '<Style ss:ID="DataCenter"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>'
            . '<Style ss:ID="DataNumber"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>'
            . '<Style ss:ID="DataBoldNumber"><Font ss:Bold="1"/><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>'
            . '</Styles>'
            . $sheetsXml
            . '</Workbook>';

        $fileName = 'laporan-scoring-atlet-' . $startDate . '-sd-' . $endDate . '.xls';

        return response($xmlContent, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    private function resolveDateRange(Request $request): array
    {
        $now = Carbon::now('Asia/Jakarta');
        $defaultStart = $now->copy()->subDays(30)->toDateString();
        $defaultEnd = $now->toDateString();

        $startInput = $request->query('start_date', $defaultStart);
        $endInput = $request->query('end_date', $defaultEnd);

        try {
            $start = Carbon::parse($startInput, 'Asia/Jakarta')->startOfDay();
        } catch (\Throwable $e) {
            $start = Carbon::parse($defaultStart, 'Asia/Jakarta')->startOfDay();
        }

        try {
            $end = Carbon::parse($endInput, 'Asia/Jakarta')->endOfDay();
        } catch (\Throwable $e) {
            $end = Carbon::parse($defaultEnd, 'Asia/Jakarta')->endOfDay();
        }

        if ($start->gt($end)) {
            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
        }

        return [
            $start->toDateString(),
            $end->toDateString(),
        ];
    }

    private function queryScorings(string $startDate, string $endDate)
    {
        $startAt = Carbon::parse($startDate, 'Asia/Jakarta')->startOfDay()->timezone(config('app.timezone', 'UTC'));
        $endAt = Carbon::parse($endDate, 'Asia/Jakarta')->endOfDay()->timezone(config('app.timezone', 'UTC'));

        $query = Scoring::with(['user' => function ($q) {
            if (method_exists($q->getModel(), 'division')) {
                $q->with('division');
            }
        }])
            ->whereBetween('created_at', [$startAt, $endAt])
            ->orderBy('created_at', 'asc');

        return $query;
    }

    private function resolveDivisionName($user): string
    {
        if (!$user) {
            return 'Tanpa Divisi';
        }

        if (is_object($user->division ?? null) && !empty($user->division->name)) {
            return trim((string) $user->division->name);
        }

        if (is_string($user->division ?? null) && trim($user->division) !== '') {
            return trim($user->division);
        }

        if (!empty($user->category)) {
            return trim((string) $user->category);
        }

        return 'Tanpa Divisi';
    }

    private function makeSafeSheetName(string $rawName, array &$usedNames): string
    {
        $clean = preg_replace('/[\\\\\/\?\*\:\[\]]/', '-', trim($rawName));
        if ($clean === null || $clean === '') {
            $clean = 'Divisi';
        }

        $base = mb_substr($clean, 0, 31);
        $candidate = $base;
        $counter = 1;

        while (in_array(mb_strtolower($candidate), $usedNames, true)) {
            $suffix = '-' . $counter;
            $candidate = mb_substr($base, 0, 31 - mb_strlen($suffix)) . $suffix;
            $counter++;
        }

        $usedNames[] = mb_strtolower($candidate);

        return $candidate;
    }

    private function xmlCell($value, string $styleId, string $type = 'String'): string
    {
        $escaped = $this->xmlEscape((string) $value);
        return '<Cell ss:StyleID="' . $styleId . '"><Data ss:Type="' . $type . '">' . $escaped . '</Data></Cell>';
    }

    private function xmlEscape(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}