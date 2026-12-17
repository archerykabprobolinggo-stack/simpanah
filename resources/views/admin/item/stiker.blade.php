<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Cetak Stiker Inventaris' }}</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, Helvetica, sans-serif;
            background: #f8fafc;
            color: #0f172a;
        }
        .toolbar {
            max-width: 960px;
            margin: 0 auto 20px auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #ffffff;
            padding: 14px 18px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .toolbar-title {
            font-size: 14px;
            font-weight: 700;
        }
        .toolbar-sub {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }
        .toolbar-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        .btn-primary {
            background: #4c1d95;
            color: #ffffff;
        }
        .btn-secondary {
            background: #e2e8f0;
            color: #1e293b;
        }
        .btn-outline {
            background: #ffffff;
            color: #334155;
            border: 1px solid #cbd5e1;
        }
        .sticker-grid {
            max-width: 960px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        .sticker-card {
            background: #ffffff;
            border: 1.5px dashed #475569;
            border-radius: 8px;
            padding: 10px 12px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 98px;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .sticker-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #475569;
            text-transform: uppercase;
        }
        .sticker-code {
            font-size: 18px;
            font-weight: 900;
            letter-spacing: 0.6px;
            color: #0f172a;
            margin: 5px 0 3px 0;
            word-break: break-all;
        }
        .sticker-name {
            font-size: 11px;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.25;
        }
        .sticker-meta {
            font-size: 9.5px;
            color: #64748b;
            margin-top: 2px;
        }
        .empty-state {
            max-width: 960px;
            margin: 40px auto;
            text-align: center;
            background: #ffffff;
            padding: 32px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            font-size: 13px;
            color: #64748b;
        }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .toolbar {
                display: none !important;
            }
            .sticker-grid {
                max-width: 100%;
                grid-template-columns: repeat(3, 1fr);
                gap: 8px;
            }
            .sticker-card {
                border: 1px dashed #64748b;
                padding: 8px 10px;
            }
        }
    </style>
</head>
<body>

    <div class="toolbar">
        <div>
            <div class="toolbar-title">{{ $title ?? 'Cetak Stiker Inventaris' }}</div>
            <div class="toolbar-sub">Total label siap cetak: <strong>{{ count($stickers) }} stiker</strong></div>
        </div>
        <div class="toolbar-actions">
            <a href="{{ request()->fullUrlWithQuery(['per_pcs' => request()->boolean('per_pcs') ? 0 : 1]) }}" class="btn btn-outline">
                {{ request()->boolean('per_pcs') ? 'Mode: 1 Stiker / Jenis' : 'Mode: 1 Stiker / Pcs' }}
            </a>
            <button type="button" onclick="window.print()" class="btn btn-primary">
                Cetak / Simpan PDF
            </button>
            <a href="{{ route('admin.peralatan.index') }}" class="btn btn-secondary">
                ← Kembali
            </a>
        </div>
    </div>

    @if(empty($stickers))
        <div class="empty-state">
            Belum ada data barang inventaris untuk dicetak stikernya.
        </div>
    @else
        <div class="sticker-grid">
            @foreach($stickers as $st)
                <div class="sticker-card">
                    <div class="sticker-top">
                        <span>ARKABPRO • SIMPANAH</span>
                        <span>
                            {{ $st['group_type'] }}
                            @if(!empty($st['unit_label']))
                                • #{{ $st['unit_label'] }}
                            @endif
                        </span>
                    </div>
                    <div class="sticker-code">{{ $st['code'] }}</div>
                    <div>
                        <div class="sticker-name">{{ $st['name'] }}</div>
                        <div class="sticker-meta">
                            {{ $st['brand'] ?: '-' }}
                            @if(!empty($st['sub_category']))
                                • {{ $st['sub_category'] }}
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</body>
</html>