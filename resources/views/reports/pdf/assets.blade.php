<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Buku Inventaris Aset</title>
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
    </style>
</head>
<body>
    <div class="header">
        <h2>SITOK - SISTEM INFORMASI TRACKING & OPERASI KETERSEDIAAN</h2>
        <p>BUKU REGISTER & LAPORAN INVENTARIS ASET TETAP</p>
        <p>Dicetak Pada: {{ now()->translatedFormat('d F Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="14%">Kode Aset</th>
                <th>Nama Aset</th>
                <th width="14%">Kategori</th>
                <th width="12%">Lokasi</th>
                <th width="12%">Departemen</th>
                <th width="10%">Tgl Beli</th>
                <th width="14%">Harga Beli</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assets as $index => $a)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="font-bold">{{ $a->asset_code }}</td>
                <td>{{ $a->name }}</td>
                <td>{{ $a->category->name ?? '-' }}</td>
                <td>{{ $a->location->name ?? '-' }}</td>
                <td>{{ $a->department->name ?? '-' }}</td>
                <td class="text-center">{{ $a->acquisition_date ? $a->acquisition_date->format('d/m/Y') : '-' }}</td>
                <td class="text-right">Rp {{ number_format($a->acquisition_value, 0, ',', '.') }}</td>
                <td class="text-center font-bold">{{ $a->status }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f7f7f7; font-weight: bold;">
                <td colspan="7" class="text-right">TOTAL NILAI PEROLEHAN ASET:</td>
                <td class="text-right">Rp {{ number_format($totalAssetValue, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
