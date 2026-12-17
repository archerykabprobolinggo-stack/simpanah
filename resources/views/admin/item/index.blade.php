@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- Header -->
    <div>
        <h2 class="text-xl md:text-2xl font-black text-arkab-purple tracking-tight">Peralatan & Inventaris Klub</h2>
        <p class="text-xs text-slate-500 mt-0.5">Kelola aset peralatan panahan (Archery Gear) dan fasilitas umum (General Assets).</p>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Form Tambah Inventaris -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-4 h-fit">
            <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-2">+ Tambah Inventaris Baru</h3>

            <form action="{{ route('admin.peralatan.store') }}" method="POST" class="space-y-3">
                @csrf

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Kelompok Inventaris *</label>
                    <select id="group_type" name="group_type" onchange="updateCategories()" required class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
                        <option value="AG">Peralatan Panahan (Archery Gear)</option>
                        <option value="GEN">Non-Panahan / Fasilitas (General)</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Kategori *</label>
                        <select id="category_code" name="category_code" onchange="updateSubCategories()" required class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple"></select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Sub-Kategori</label>
                        <select id="sub_category" name="sub_category" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple"></select>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Kode Barang (Otomatis)</label>
                    <input type="text" id="auto_code" name="code" readonly required class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-slate-100 font-extrabold text-arkab-purple focus:outline-none">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Nama Barang *</label>
                    <input type="text" name="name" placeholder="contoh: Terpal Area Latihan 4x6m" required class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Jumlah *</label>
                        <input type="number" name="quantity" value="1" min="1" required class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Kondisi Alat *</label>
                        <select name="condition" required class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
                            <option value="baik">Baik (Siap Pakai)</option>
                            <option value="perlu_perbaikan">Perlu Perbaikan</option>
                            <option value="rusak">Rusak</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Merek / Brand</label>
                    <input type="text" name="brand" placeholder="contoh: Cartel / Local" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Spesifikasi Detail</label>
                    <textarea name="specification" rows="2" placeholder="Detail spesifikasi barang..." class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple"></textarea>
                </div>

                <button type="submit" class="w-full bg-arkab-purple hover:bg-arkab-purpleHover text-white text-xs font-bold py-2.5 rounded-xl transition">
                    Simpan Inventaris
                </button>
            </form>
        </div>

        <!-- Tab & Daftar Inventaris -->
        <div class="lg:col-span-2 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">

            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div class="flex gap-2">
                    <button type="button" onclick="switchTab('AG')" id="tab-AG" class="px-4 py-2 text-xs font-bold rounded-xl transition bg-arkab-purple text-white">
                        Peralatan Panahan ({{ $itemsAG->count() }})
                    </button>
                    <button type="button" onclick="switchTab('GEN')" id="tab-GEN" class="px-4 py-2 text-xs font-bold rounded-xl transition bg-slate-100 text-slate-600 hover:bg-slate-200">
                        Fasilitas / Umum ({{ $itemsGEN->count() }})
                    </button>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.peralatan.stiker.cetak', ['group_type' => 'AG']) }}" target="_blank" class="px-3 py-1.5 text-[11px] font-bold rounded-xl bg-purple-50 text-arkab-purple hover:bg-purple-100 transition">
                        🏷️ Stiker Panahan
                    </a>
                    <a href="{{ route('admin.peralatan.stiker.cetak', ['group_type' => 'GEN']) }}" target="_blank" class="px-3 py-1.5 text-[11px] font-bold rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                        🏷️ Stiker Fasilitas
                    </a>
                    <a href="{{ route('admin.peralatan.stiker.cetak') }}" target="_blank" class="px-3 py-1.5 text-[11px] font-bold rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 transition">
                        🏷️ Semua Stiker
                    </a>
                </div>
            </div>

            <!-- Table AG -->
            <div id="content-AG" class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px]">
                        <tr>
                            <th class="p-2.5">Kode</th>
                            <th class="p-2.5">Nama & Merek</th>
                            <th class="p-2.5">Sub-Kategori</th>
                            <th class="p-2.5">Jumlah</th>
                            <th class="p-2.5">Kondisi</th>
                            <th class="p-2.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($itemsAG as $rowAG)
                            <tr class="hover:bg-slate-50/50">
                                <td class="p-2.5 font-extrabold text-arkab-purple">{{ $rowAG->code }}</td>
                                <td class="p-2.5">
                                    <div class="font-bold text-slate-800">{{ $rowAG->name }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $rowAG->brand ?? '-' }}</div>
                                </td>
                                <td class="p-2.5 text-slate-600 font-medium">{{ $rowAG->sub_category ?? '-' }}</td>
                                <td class="p-2.5 font-bold text-slate-700">{{ $rowAG->quantity }} Pcs</td>
                                <td class="p-2.5">
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded {{ $rowAG->condition === 'baik' ? 'bg-emerald-100 text-emerald-700' : ($rowAG->condition === 'perlu_perbaikan' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                                        {{ ucfirst($rowAG->condition) }}
                                    </span>
                                </td>
                                <td class="p-2.5 text-center">
                                    <div class="flex justify-center items-center gap-2">
                                        <a href="{{ route('admin.peralatan.stiker.item', $rowAG->id) }}" target="_blank" class="text-arkab-purple hover:underline font-bold text-[11px]">
                                            Stiker
                                        </a>
                                        <button type="button"
                                                class="btn-edit text-amber-600 hover:text-amber-800 font-bold text-[11px]"
                                                data-id="{{ $rowAG->id }}"
                                                data-code="{{ $rowAG->code }}"
                                                data-name="{{ $rowAG->name }}"
                                                data-quantity="{{ $rowAG->quantity }}"
                                                data-brand="{{ $rowAG->brand }}"
                                                data-condition="{{ $rowAG->condition }}"
                                                data-specification="{{ $rowAG->specification }}">
                                            Edit
                                        </button>
                                        <form action="{{ route('admin.peralatan.destroy', $rowAG->id) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold text-[11px]">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-4 text-center text-slate-400 italic">Belum ada data peralatan panahan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Table GEN -->
            <div id="content-GEN" class="overflow-x-auto hidden">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px]">
                        <tr>
                            <th class="p-2.5">Kode</th>
                            <th class="p-2.5">Nama & Merek</th>
                            <th class="p-2.5">Sub-Kategori</th>
                            <th class="p-2.5">Jumlah</th>
                            <th class="p-2.5">Kondisi</th>
                            <th class="p-2.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($itemsGEN as $rowGEN)
                            <tr class="hover:bg-slate-50/50">
                                <td class="p-2.5 font-extrabold text-arkab-purple">{{ $rowGEN->code }}</td>
                                <td class="p-2.5">
                                    <div class="font-bold text-slate-800">{{ $rowGEN->name }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $rowGEN->brand ?? '-' }}</div>
                                </td>
                                <td class="p-2.5 text-slate-600 font-medium">{{ $rowGEN->sub_category ?? '-' }}</td>
                                <td class="p-2.5 font-bold text-slate-700">{{ $rowGEN->quantity }} Pcs</td>
                                <td class="p-2.5">
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded {{ $rowGEN->condition === 'baik' ? 'bg-emerald-100 text-emerald-700' : ($rowGEN->condition === 'perlu_perbaikan' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                                        {{ ucfirst($rowGEN->condition) }}
                                    </span>
                                </td>
                                <td class="p-2.5 text-center">
                                    <div class="flex justify-center items-center gap-2">
                                        <a href="{{ route('admin.peralatan.stiker.item', $rowGEN->id) }}" target="_blank" class="text-arkab-purple hover:underline font-bold text-[11px]">
                                            Stiker
                                        </a>
                                        <button type="button"
                                                class="btn-edit text-amber-600 hover:text-amber-800 font-bold text-[11px]"
                                                data-id="{{ $rowGEN->id }}"
                                                data-code="{{ $rowGEN->code }}"
                                                data-name="{{ $rowGEN->name }}"
                                                data-quantity="{{ $rowGEN->quantity }}"
                                                data-brand="{{ $rowGEN->brand }}"
                                                data-condition="{{ $rowGEN->condition }}"
                                                data-specification="{{ $rowGEN->specification }}">
                                            Edit
                                        </button>
                                        <form action="{{ route('admin.peralatan.destroy', $rowGEN->id) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold text-[11px]">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-4 text-center text-slate-400 italic">Belum ada data fasilitas/non-panahan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>

</div>

<!-- Modal Edit -->
<div id="editModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-xl">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <h3 class="font-bold text-slate-800 text-sm">Edit Data Inventaris</h3>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
        </div>

        <form id="editForm" method="POST" class="space-y-3">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Kode Barang</label>
                <input type="text" id="edit_code" readonly class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 bg-slate-100 font-extrabold text-arkab-purple">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Nama Barang *</label>
                <input type="text" id="edit_name" name="name" required class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
            </div>

            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Jumlah *</label>
                    <input type="number" id="edit_quantity" name="quantity" min="1" required class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Kondisi Alat *</label>
                    <select id="edit_condition" name="condition" required class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
                        <option value="baik">Baik (Siap Pakai)</option>
                        <option value="perlu_perbaikan">Perlu Perbaikan</option>
                        <option value="rusak">Rusak</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Merek / Brand</label>
                <input type="text" id="edit_brand" name="brand" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Spesifikasi Detail</label>
                <textarea id="edit_specification" name="specification" rows="2" class="w-full text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-arkab-purple"></textarea>
            </div>

            <div class="flex gap-2 pt-2">
                <button type="button" onclick="closeEditModal()" class="w-1/2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold py-2.5 rounded-xl transition">Batal</button>
                <button type="submit" class="w-1/2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold py-2.5 rounded-xl transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Load JS Terpisah -->
<script src="{{ asset('js/inventory.js') }}"></script>
@endsection