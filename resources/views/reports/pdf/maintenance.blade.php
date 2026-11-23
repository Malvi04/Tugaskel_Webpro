<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Biaya Perawatan & Servis</title>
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
        <p>LAPORAN REALISASI BIAYA PERAWATAN & PERBAIKAN ASET</p>
        <p>Dicetak Pada: {{ now()->translatedFormat('d F Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="14%">No. Tiket</th>
                <th width="12%">Kode Aset</th>
                <th>Nama Aset</th>
                <th width="14%">Teknisi</th>
                <th width="12%">Biaya Jasa</th>
                <th width="12%">Biaya Parts</th>
                <th width="14%">Total Biaya</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $index => $t)
            @php
                $partsCost = $t->parts->sum('total_price');
                $tot = (float)$t->cost + (float)$partsCost;
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="font-bold">{{ $t->ticket_number }}</td>
                <td>{{ $t->asset->asset_code ?? '-' }}</td>
                <td>{{ $t->asset->name ?? '-' }}</td>
                <td>{{ $t->technician->name ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format($t->cost, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($partsCost, 0, ',', '.') }}</td>
                <td class="text-right font-bold">Rp {{ number_format($tot, 0, ',', '.') }}</td>
                <td class="text-center">{{ $t->status }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f7f7f7; font-weight: bold;">
                <td colspan="7" class="text-right">TOTAL REALISASI BIAYA PERAWATAN:</td>
                <td class="text-right">Rp {{ number_format($totalCost, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
