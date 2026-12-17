<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $itemsAG = Item::where('group_type', 'AG')->latest()->get();
        $itemsGEN = Item::where('group_type', 'GEN')->latest()->get();
        $athletes = User::where('role', 'atlet')->where('status', 'aktif')->get();

        return view('admin.item.index', compact('itemsAG', 'itemsGEN', 'athletes'));
    }

    // API untuk Generate Kode Otomatis via AJAX
    public function generateCode(Request $request)
    {
        $group = strtoupper((string) $request->query('group_type', 'AG'));
        $catCode = strtoupper((string) $request->query('category_code', 'BSR'));

        $prefix = "{$group}-{$catCode}-";

        // Cari item terakhir dengan prefix yang sama
        $lastItem = Item::where('code', 'LIKE', "{$prefix}%")
            ->orderBy('code', 'desc')
            ->first();

        if ($lastItem) {
            $lastNumber = (int) substr($lastItem->code, strrpos($lastItem->code, '-') + 1);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $autoCode = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return response()->json(['code' => $autoCode]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'group_type'    => 'required|in:AG,GEN',
            'category_code' => 'required|string',
            'code'          => 'required|string|unique:items,code',
            'name'          => 'required|string|max:150',
            'quantity'      => 'required|integer|min:1',
            'condition'     => 'required|string',
        ]);

        Item::create($request->all());

        return redirect()->back()->with('success', 'Barang inventaris berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $request->validate([
            'name'      => 'required|string|max:150',
            'quantity'  => 'required|integer|min:1',
            'condition' => 'required|string',
        ]);

        $item->update($request->all());

        return redirect()->back()->with('success', 'Data inventaris berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Item::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Barang inventaris berhasil dihapus.');
    }

    // Cetak stiker untuk 1 barang tertentu
    public function printStickerItem(Request $request, $id)
    {
        $item = Item::findOrFail($id);
        $perPcs = $request->boolean('per_pcs', false);

        $stickers = $this->buildStickerEntries([$item], $perPcs);

        return view('admin.item.stiker', [
            'stickers' => $stickers,
            'title'    => 'Stiker Inventaris - ' . $item->code,
        ]);
    }

    // Cetak lembaran stiker massal (semua / per group_type AG atau GEN)
    public function printStickers(Request $request)
    {
        $group = strtoupper((string) $request->query('group_type', ''));
        $perPcs = $request->boolean('per_pcs', false);

        $query = Item::orderBy('group_type')->orderBy('code');
        if (in_array($group, ['AG', 'GEN'], true)) {
            $query->where('group_type', $group);
        }

        $items = $query->get();
        $stickers = $this->buildStickerEntries($items, $perPcs);

        $groupLabel = match ($group) {
            'AG'    => 'Peralatan Panahan (AG)',
            'GEN'   => 'Fasilitas / Umum (GEN)',
            default => 'Semua Inventaris',
        };

        return view('admin.item.stiker', [
            'stickers' => $stickers,
            'title'    => 'Cetak Stiker - ' . $groupLabel,
        ]);
    }

    /**
     * Menyusun daftar stiker berdasarkan jumlah salinan (1 per jenis atau 1 per pcs).
     */
    private function buildStickerEntries(iterable $items, bool $perPcs): array
    {
        $stickers = [];

        foreach ($items as $item) {
            $copies = $perPcs ? max(1, (int) $item->quantity) : 1;

            for ($i = 1; $i <= $copies; $i++) {
                $stickers[] = [
                    'code'         => $item->code,
                    'name'         => $item->name,
                    'brand'        => $item->brand,
                    'sub_category' => $item->sub_category,
                    'group_type'   => $item->group_type,
                    'unit_label'   => ($perPcs && $copies > 1) ? "{$i}/{$copies}" : null,
                ];
            }
        }

        return $stickers;
    }
}