<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kartu Stok - {{ $selectedItem->code }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
            margin: 20px;
        }
        .header {
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #1e3c72;
            margin: 0;
        }
        .subtitle {
            font-size: 11px;
            color: #666;
            margin-top: 2px;
        }
        .item-info {
            width: 100%;
            margin-bottom: 15px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 8px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th, .table td {
            border: 1px solid #cbd5e1;
            padding: 5px 7px;
        }
        .table th {
            background-color: #f1f5f9;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <table style="width: 100%;">
            <tr>
                <td>
                    <h1 class="title">SITOK</h1>
                    <div class="subtitle">Sistem Informasi Tracking & Operasi Ketersediaan</div>
                </td>
                <td class="text-right">
                    <h2 style="margin: 0; font-size: 15px; color: #333;">KARTU RIWAYAT STOK</h2>
                    <div style="font-size: 11px; color: #666;">
                        Periode: {{ $startDate ? date('d/m/Y', strtotime($startDate)) : 'Awal' }} s/d {{ $endDate ? date('d/m/Y', strtotime($endDate)) : date('d/m/Y') }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <table class="item-info">
        <tr>
            <td style="width: 50%;">
                <strong>Kode Barang:</strong> {{ $selectedItem->code }}<br>
                <strong>Nama Barang:</strong> {{ $selectedItem->name }}<br>
                <strong>Kategori:</strong> {{ $selectedItem->category->name }}
            </td>
            <td style="width: 50%;">
                <strong>Satuan:</strong> {{ $selectedItem->unit->name }}<br>
                <strong>Lokasi / Rak:</strong> {{ $selectedItem->location?->full_location ?? 'Gudang Utama' }}<br>
                <strong>Batas Minimum (ROP):</strong> {{ (int)$selectedItem->min_stock }} {{ $selectedItem->unit->name }}<br>
                <strong>Stok Terkini:</strong> <strong>{{ (int)$selectedItem->current_stock }} {{ $selectedItem->unit->name }}</strong>
            </td>
        </tr>
    </table>

    <table class="table">
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th>Tanggal & Waktu</th>
                <th>Jenis Transaksi</th>
                <th class="text-right">Saldo Awal</th>
                <th class="text-right">Masuk (+)</th>
                <th class="text-right">Keluar (-)</th>
                <th class="text-right">Saldo Akhir</th>
                <th>Petugas</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movements as $idx => $m)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $m->type_label }}</td>
                    <td class="text-right">{{ number_format($m->balance_before, 0, ',', '.') }}</td>
                    <td class="text-right">
                        {{ in_array($m->type, ['in', 'adjustment_in']) ? number_format($m->quantity, 0, ',', '.') : '-' }}
                    </td>
                    <td class="text-right">
                        {{ in_array($m->type, ['out', 'adjustment_out']) ? number_format($m->quantity, 0, ',', '.') : '-' }}
                    </td>
                    <td class="text-right font-weight-bold">
                        <strong>{{ number_format($m->balance_after, 0, ',', '.') }}</strong>
                    </td>
                    <td>{{ $m->user?->name ?? 'Sistem' }}</td>
                    <td>{{ $m->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada catatan transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
