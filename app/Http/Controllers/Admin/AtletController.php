<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AtletController extends Controller
{
    /**
     * Menampilkan daftar atlet dengan fitur filter & pencarian.
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'atlet');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('division')) {
            $query->where('division', $request->division);
        }

        $atlets = $query->latest()->get();

        return view('admin.atlet.index', compact('atlets'));
    }

    /**
     * Menampilkan form tambah atlet baru.
     */
    public function create()
    {
        return view('admin.atlet.create');
    }

    /**
     * Menyimpan data atlet baru ke database.
     */
    public function store(Request $request)
    {
        $nik = $request->filled('nik') ? trim((string) $request->nik) : null;

        $request->merge([
            'nik' => $nik,
        ]);

        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|string|email|max:255|unique:users,email',
            'username'   => 'required|string|max:50|unique:users,username',
            'nik'        => 'nullable|numeric|digits:16|unique:users,nik',
            'birth_date' => 'required|date',
            'gender'     => 'required|in:L,P',
            'status'     => 'required|in:aktif,nonaktif,alumni',
            'division'   => 'required|string',
        ]);

        $birthDate = Carbon::parse($request->birth_date);
        $age = $birthDate->age;
        $categoryAge = $this->getCategoryAge($age);

        $division = $request->division;
        $category = $categoryAge . ' ' . $division;
        $distance = $this->resolveDistance($division, $categoryAge);

        $data = [
            'name'           => $request->name,
            'nik'            => $nik,
            'email'          => $request->email,
            'username'       => trim($request->username),
            'password'       => Hash::make('arkabpro'),
            'role'           => 'atlet',
            'gender'         => $request->gender,
            'pob'            => $request->pob,
            'birth_date'     => $birthDate->toDateString(),
            'phone'          => $request->phone,
            'address'        => $request->address,
            'join_year'      => $request->filled('join_year') ? (int) $request->join_year : (int) date('Y'),
            'status'         => $request->status,
            'division'       => $division,
            'category'       => $category,
            'distance'       => $distance,
            'age'            => $age,
            'category_age'   => $categoryAge,
            'riser_handle'   => $request->riser_handle,
            'limbs'          => $request->limbs,
            'sight'          => $request->sight,
            'stabilizer'     => $request->stabilizer,
            'arrow_spine'    => $request->arrow_spine,
            'arrow_count'    => $request->filled('arrow_count') ? (int) $request->arrow_count : 0,
            'gear_readiness' => $request->gear_readiness ?? 'Belum Lengkap',
        ];

        $uploadMap = [
            'photo'       => 'atlet/photos',
            'doc_kk'      => 'atlet/docs',
            'doc_ktp_kia' => 'atlet/docs',
            'doc_akte'    => 'atlet/docs',
        ];

        foreach ($uploadMap as $field => $folder) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store($folder, 'public');
            }
        }

        $columns = Schema::getColumnListing('users');
        $data = array_intersect_key($data, array_flip($columns));

        try {
            User::create($data);
        } catch (\Throwable $e) {
            Log::error('Gagal simpan atlet di store()', [
                'message' => $e->getMessage(),
                'keys'    => array_keys($data),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data atlet: ' . $e->getMessage());
        }

        return redirect()->route('admin.atlet.index')->with('success', 'Atlet berhasil ditambahkan dengan password default: arkabpro');
    }

    /**
     * Menampilkan detail profil atlet.
     */
    public function show($id)
    {
        $atlet = User::where('role', 'atlet')->findOrFail($id);

        return view('admin.atlet.show', compact('atlet'));
    }

    /**
     * Menampilkan form edit atlet.
     */
    public function edit($id)
    {
        $atlet = User::where('role', 'atlet')->findOrFail($id);

        return view('admin.atlet.edit', compact('atlet'));
    }

    /**
     * Memperbarui data atlet dan mengganti file lama jika ada berkas baru.
     */
    public function update(Request $request, $id)
    {
        $atlet = User::where('role', 'atlet')->findOrFail($id);

        $nik = $request->filled('nik') ? trim((string) $request->nik) : null;

        $request->merge([
            'nik' => $nik,
        ]);

        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|string|email|max:255|unique:users,email,' . $id,
            'username'   => 'required|string|max:50|unique:users,username,' . $id,
            'nik'        => 'nullable|numeric|digits:16|unique:users,nik,' . $id,
            'birth_date' => 'required|date',
            'gender'     => 'required|in:L,P',
            'status'     => 'required|in:aktif,nonaktif,alumni',
            'division'   => 'required|string',
        ]);

        $birthDate = Carbon::parse($request->birth_date);
        $age = $birthDate->age;
        $categoryAge = $this->getCategoryAge($age);

        $division = $request->division;
        $category = $categoryAge . ' ' . $division;
        $distance = $this->resolveDistance($division, $categoryAge);

        $data = [
            'name'           => $request->name,
            'nik'            => $nik,
            'email'          => $request->email,
            'username'       => trim($request->username),
            'gender'         => $request->gender,
            'pob'            => $request->pob,
            'birth_date'     => $birthDate->toDateString(),
            'phone'          => $request->phone,
            'address'        => $request->address,
            'join_year'      => $request->filled('join_year') ? (int) $request->join_year : $atlet->join_year,
            'status'         => $request->status,
            'division'       => $division,
            'category'       => $category,
            'distance'       => $distance,
            'age'            => $age,
            'category_age'   => $categoryAge,
            'riser_handle'   => $request->riser_handle,
            'limbs'          => $request->limbs,
            'sight'          => $request->sight,
            'stabilizer'     => $request->stabilizer,
            'arrow_spine'    => $request->arrow_spine,
            'arrow_count'    => $request->filled('arrow_count') ? (int) $request->arrow_count : 0,
            'gear_readiness' => $request->gear_readiness ?? 'Belum Lengkap',
        ];

        $uploadMap = [
            'photo'       => 'atlet/photos',
            'doc_kk'      => 'atlet/docs',
            'doc_ktp_kia' => 'atlet/docs',
            'doc_akte'    => 'atlet/docs',
        ];

        foreach ($uploadMap as $field => $folder) {
            if ($request->hasFile($field)) {
                if ($atlet->{$field} && Storage::disk('public')->exists($atlet->{$field})) {
                    Storage::disk('public')->delete($atlet->{$field});
                }
                $data[$field] = $request->file($field)->store($folder, 'public');
            }
        }

        $columns = Schema::getColumnListing('users');
        $data = array_intersect_key($data, array_flip($columns));

        try {
            $atlet->update($data);
        } catch (\Throwable $e) {
            Log::error('Gagal update atlet di update()', [
                'id'      => $atlet->id,
                'message' => $e->getMessage(),
                'keys'    => array_keys($data),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data atlet: ' . $e->getMessage());
        }

        return redirect()->route('admin.atlet.show', $atlet->id)->with('success', 'Data atlet berhasil diperbarui.');
    }

    /**
     * Menghapus data atlet beserta berkas terupload dari storage.
     */
    public function destroy($id)
    {
        $atlet = User::where('role', 'atlet')->findOrFail($id);

        $files = [$atlet->photo, $atlet->doc_kk, $atlet->doc_ktp_kia, $atlet->doc_akte];
        foreach ($files as $file) {
            if ($file && Storage::disk('public')->exists($file)) {
                Storage::disk('public')->delete($file);
            }
        }

        $atlet->delete();

        return redirect()->route('admin.atlet.index')->with('success', 'Data atlet berhasil dihapus.');
    }

    /**
     * Mengunduh berkas atlet (Pas Foto, KK, KIA, Akte) menjadi 1 file PDF.
     */
    public function downloadBerkas($id)
    {
        $atlet = User::where('role', 'atlet')->findOrFail($id);

        $docFields = [
            'PAS FOTO'       => ['photo', 'pas_foto', 'foto', 'avatar'],
            'KARTU KELUARGA' => ['doc_kk', 'kk_file', 'file_kk', 'kk'],
            'KTP / KIA'      => ['doc_ktp_kia', 'kia_file', 'file_kia', 'kia'],
            'AKTE KELAHIRAN' => ['doc_akte', 'akte_file', 'file_akte', 'akte'],
        ];

        $collected = [];

        foreach ($docFields as $label => $candidates) {
            foreach ($candidates as $col) {
                $rawPath = $atlet->{$col} ?? null;
                if (!empty($rawPath)) {
                    $resolvedPath = $this->resolveFilePath((string) $rawPath);
                    if ($resolvedPath && file_exists($resolvedPath)) {
                        $collected[] = [
                            'label' => $label,
                            'path'  => $resolvedPath,
                        ];
                        break;
                    }
                }
            }
        }

        if (empty($collected)) {
            return redirect()->back()->with('error', 'Belum ada berkas (KK, Akte, KIA, atau Pas Foto) yang tersimpan untuk atlet ini.');
        }

        $safeName = Str::slug($atlet->name ?? 'atlet-' . $atlet->id, '_');
        $pdfFileName = 'Berkas_' . strtoupper($safeName) . '.pdf';

        $pdfBinary = $this->buildPdfFromImages($atlet, $collected);

        return response($pdfBinary, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $pdfFileName . '"',
            'Cache-Control'       => 'private, max-age=0, must-revalidate',
            'Pragma'              => 'public',
        ]);
    }

    private function resolveFilePath(string $path): ?string
    {
        $cleanPath = ltrim(str_replace(['storage/', 'public/'], '', $path), '/');

        if (Storage::disk('public')->exists($cleanPath)) {
            return Storage::disk('public')->path($cleanPath);
        }

        if (file_exists(public_path($path))) {
            return public_path($path);
        }

        if (file_exists(public_path('storage/' . $cleanPath))) {
            return public_path('storage/' . $cleanPath);
        }

        return null;
    }

    /**
     * Membuat dokumen PDF A4 berisi identitas singkat atlet dan halaman tiap berkas.
     */
    private function buildPdfFromImages(User $atlet, array $collected): string
    {
        $tempDir = storage_path('app/temp_pdf_' . uniqid());
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $jpegPages = [];

        foreach ($collected as $index => $item) {
            $jpegPath = $this->convertImageToTempJpeg($item['path'], $tempDir . DIRECTORY_SEPARATOR . 'page_' . $index . '.jpg');
            if ($jpegPath && file_exists($jpegPath)) {
                $info = @getimagesize($jpegPath);
                if ($info && !empty($info[0]) && !empty($info[1])) {
                    $jpegPages[] = [
                        'label'  => $item['label'],
                        'file'   => $jpegPath,
                        'width'  => (int) $info[0],
                        'height' => (int) $info[1],
                        'data'   => file_get_contents($jpegPath),
                    ];
                }
            }
        }

        foreach ($jpegPages as $p) {
            @unlink($p['file']);
        }
        @rmdir($tempDir);

        if (empty($jpegPages)) {
            return $this->buildSimpleTextPdf(
                'Berkas Atlet: ' . ($atlet->name ?? '-'),
                'File berkas tidak dapat dikonversi ke gambar PDF secara otomatis.'
            );
        }

        $pageW = 595.28;
        $pageH = 841.89;
        $margin = 36.0;
        $headerH = 54.0;

        $objects = [];
        $pageObjectIds = [];

        $fontObjId = 3;
        $objects[$fontObjId] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";
        $fontBoldObjId = 4;
        $objects[$fontBoldObjId] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>";

        $nextObjId = 5;

        foreach ($jpegPages as $page) {
            $imgObjId = $nextObjId++;
            $contentObjId = $nextObjId++;
            $pageObjId = $nextObjId++;

            $imgStream = $page['data'];
            $imgLen = strlen($imgStream);

            $objects[$imgObjId] = "<< /Type /XObject /Subtype /Image /Width {$page['width']} /Height {$page['height']} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length {$imgLen} >>\nstream\n" . $imgStream . "\nendstream";

            $availW = $pageW - ($margin * 2);
            $availH = $pageH - ($margin * 2) - $headerH - 12;

            $scale = min($availW / $page['width'], $availH / $page['height']);
            $drawW = $page['width'] * $scale;
            $drawH = $page['height'] * $scale;

            $drawX = $margin + (($availW - $drawW) / 2);
            $drawY = $margin + (($availH - $drawH) / 2);

            $atletNameEsc = $this->escapePdfText((string) ($atlet->name ?? 'Atlet'));
            $labelEsc = $this->escapePdfText((string) $page['label']);
            $nikText = !empty($atlet->nik) ? ' | NIK: ' . $this->escapePdfText((string) $atlet->nik) : '';

            $topTitleY = $pageH - $margin - 14;
            $subTitleY = $pageH - $margin - 30;

            $streamContent = "BT\n"
                . "/F2 13 Tf\n"
                . "1 0 0 1 {$margin} {$topTitleY} Tj\n"
                . "({$labelEsc} - {$atletNameEsc}) Tj\n"
                . "/F1 9.5 Tf\n"
                . "1 0 0 1 {$margin} {$subTitleY} Tj\n"
                . "(Dokumen Administrasi Atlet{$nikText}) Tj\n"
                . "ET\n"
                . "q\n"
                . round($drawW, 2) . " 0 0 " . round($drawH, 2) . " " . round($drawX, 2) . " " . round($drawY, 2) . " cm\n"
                . "/Im{$imgObjId} Do\n"
                . "Q\n";

            $streamLen = strlen($streamContent);
            $objects[$contentObjId] = "<< /Length {$streamLen} >>\nstream\n" . $streamContent . "\nendstream";

            $objects[$pageObjId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {$pageW} {$pageH}] "
                . "/Resources << /Font << /F1 {$fontObjId} 0 R /F2 {$fontBoldObjId} 0 R >> "
                . "/XObject << /Im{$imgObjId} {$imgObjId} 0 R >> >> "
                . "/Contents {$contentObjId} 0 R >>";

            $pageObjectIds[] = $pageObjId;
        }

        $kidsStr = implode(' ', array_map(fn ($id) => "{$id} 0 R", $pageObjectIds));
        $pageCount = count($pageObjectIds);

        $objects[2] = "<< /Type /Pages /Kids [ {$kidsStr} ] /Count {$pageCount} >>";
        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";

        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $objId => $body) {
            $offsets[$objId] = strlen($pdf);
            $pdf .= "{$objId} 0 obj\n{$body}\nendobj\n";
        }

        $xrefPos = strlen($pdf);
        $maxId = max(array_keys($objects));

        $pdf .= "xref\n0 " . ($maxId + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i <= $maxId; $i++) {
            $off = $offsets[$i] ?? 0;
            $pdf .= sprintf("%010d 00000 n \n", $off);
        }

        $pdf .= "trailer\n<< /Size " . ($maxId + 1) . " /Root 1 0 R >>\nstartxref\n{$xrefPos}\n%%EOF";

        return $pdf;
    }

    /**
     * Mengonversi file gambar (JPG/PNG/WEBP) ke JPEG standar agar siap disematkan ke PDF.
     */
    private function convertImageToTempJpeg(string $sourcePath, string $destJpegPath): ?string
    {
        $ext = strtolower(pathinfo($sourcePath, PATHINFO_EXTENSION));

        if (in_array($ext, ['jpg', 'jpeg']) && !function_exists('imagecreatefromjpeg')) {
            copy($sourcePath, $destJpegPath);
            return $destJpegPath;
        }

        if (!function_exists('imagecreatefromstring') || !function_exists('imagejpeg')) {
            return in_array($ext, ['jpg', 'jpeg']) ? $sourcePath : null;
        }

        $raw = @file_get_contents($sourcePath);
        if ($raw === false) {
            return null;
        }

        $img = @imagecreatefromstring($raw);
        if (!$img) {
            return null;
        }

        $w = imagesx($img);
        $h = imagesy($img);

        $canvas = imagecreatetruecolor($w, $h);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);
        imagecopy($canvas, $img, 0, 0, 0, 0, $w, $h);

        imagejpeg($canvas, $destJpegPath, 88);

        imagedestroy($img);
        imagedestroy($canvas);

        return $destJpegPath;
    }

    private function buildSimpleTextPdf(string $title, string $message): string
    {
        $t = $this->escapePdfText($title);
        $m = $this->escapePdfText($message);
        $stream = "BT\n/F1 12 Tf\n1 0 0 1 40 780 Tj\n({$t}) Tj\n1 0 0 1 40 755 Tj\n({$m}) Tj\nET\n";
        $len = strlen($stream);

        $objs = [
            1 => "<< /Type /Catalog /Pages 2 0 R >>",
            2 => "<< /Type /Pages /Kids [3 0 R] /Count 1 >>",
            3 => "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595.28 841.89] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>",
            4 => "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>",
            5 => "<< /Length {$len} >>\nstream\n{$stream}\nendstream",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objs as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 6\n0000000000 65535 f \n";
        for ($i = 1; $i <= 5; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";

        return $pdf;
    }

    private function escapePdfText(string $text): string
    {
        $ascii = preg_replace('/[^\x20-\x7E]/', ' ', $text) ?? $text;
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $ascii);
    }

    private function getCategoryAge(int $age): string
    {
        if ($age <= 10) return 'U-10';
        if ($age <= 13) return 'U-13';
        if ($age <= 15) return 'U-15';
        if ($age <= 18) return 'U-18';
        if ($age <= 21) return 'U-21';

        return 'Umum';
    }

    private function resolveDistance(string $division, string $categoryAge): string
    {
        if ($division === 'Barebow') {
            return in_array($categoryAge, ['U-10', 'U-13']) ? '20 Meter' : '50 Meter';
        }
        if ($division === 'Recurve') {
            return '70 Meter';
        }
        if ($division === 'Compound') {
            return '50 Meter';
        }
        if ($division === 'Standar Nasional' || $division === 'National') {
            return match ($categoryAge) {
                'U-10'  => '10 Meter',
                'U-13'  => '20 Meter',
                'U-15'  => '30 Meter',
                default => '40 Meter',
            };
        }

        return '20 Meter';
    }

    /**
     * Mengunduh seluruh data atlet ke file CSV/Excel dengan kolom yang dibutuhkan.
     */
    public function exportExcel(Request $request)
    {
        $query = User::where('role', 'atlet');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('division')) {
            $query->where('division', $request->division);
        }

        $atlets = $query->orderBy('name')->get();
        $fileName = 'Data_Atlet_' . date('Y-m-d') . '.csv';

        Carbon::setLocale('id');

        $handle = fopen('php://temp', 'r+');
        fwrite($handle, "\xEF\xBB\xBF");

        $delimiter = ';';
        fputcsv($handle, ['No', 'Nama', 'NIK', 'Tempat Tanggal Lahir', 'JK', 'Divisi', 'Alamat'], $delimiter);

        foreach ($atlets as $index => $atlet) {
            $pob = trim((string) ($atlet->pob ?? ''));
            $dobFormatted = '-';

            if (!empty($atlet->birth_date)) {
                try {
                    $dobFormatted = Carbon::parse($atlet->birth_date)->translatedFormat('d F Y');
                } catch (\Throwable $e) {
                    $dobFormatted = (string) $atlet->birth_date;
                }
            }

            $ttl = ($pob !== '' ? $pob . ', ' : '') . $dobFormatted;

            $jkRaw = strtolower(trim((string) ($atlet->gender ?? '')));
            $jk = match ($jkRaw) {
                'l', 'laki-laki', 'male' => 'Laki-laki',
                'p', 'perempuan', 'female' => 'Perempuan',
                default => ($atlet->gender ?? '-'),
            };

            $nik = !empty($atlet->nik) ? "\t" . $atlet->nik : '-';

            fputcsv($handle, [
                $index + 1,
                $atlet->name ?? '-',
                $nik,
                $ttl,
                $jk,
                $atlet->division ?? '-',
                $atlet->address ?? '-',
            ], $delimiter);
        }

        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);

        return response($csvContent, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Cache-Control'       => 'private, max-age=0, must-revalidate',
            'Pragma'              => 'public',
        ]);
    }
}