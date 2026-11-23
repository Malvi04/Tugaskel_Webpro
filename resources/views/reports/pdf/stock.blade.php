<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Saldo Persediaan Barang</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; color: #333; line-height: 1.4; }
        .header { text-align: center; border-bottom: 2px solid #222; padding-bottom: 8px; margin-bottom: 12px; }
        .header h2 { margin: 0; font-size: 15px; text-transform: uppercase; }
        .header p { margin: 2px 0 0; font-size: 10px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { border: 1px solid #777; padding: 4px; }
        th { background-color: #f2f2f2; text-align: center; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .text-danger { color: #d9534f; }
    </style>
</head>
<body>
    <div class="header">
        <h2>SITOK - SISTEM INFORMASI TRACKING & OPERASI KETERSEDIAAN</h2>
        <p>LAPORAN POSISI SALDO & NILAI PERSEDIAAN BARANG HABIS PAKAI</p>
        <p>Dicetak Pada: {{ now()->translatedFormat('d F Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="14%">Kode Barang</th>
                <th>Nama Barang</th>
                <th width="14%">Kategori</th>
                <th width="12%">Lokasi Rak</th>
                <th width="10%">Stok Fisik</th>
                <th width="14%">Harga Satuan</th>
                <th width="16%">Total Nilai Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $index => $item)
            @php $val = (float)$item->current_stock * (float)$item->price; @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="font-bold">{{ $item->code }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->category->name ?? '-' }}</td>
                <td>{{ $item->location->name ?? '-' }}</td>
                <td class="text-center font-bold {{ $item->current_stock <= $item->min_stock ? 'text-danger' : '' }}">
                    {{ number_format($item->current_stock, 0, ',', '.') }} {{ $item->unit->name ?? '' }}
                </td>
                <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="text-right font-bold">Rp {{ number_format($val, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f7f7f7; font-weight: bold;">
                <td colspan="7" class="text-right">TOTAL NILAI KESELURUHAN PERSEDIAAN:</td>
                <td class="text-right">Rp {{ number_format($totalStockValue, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
