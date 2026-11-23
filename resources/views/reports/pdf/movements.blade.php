<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Mutasi Keluar/Masuk Barang</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; color: #333; line-height: 1.4; }
        .header { text-align: center; border-bottom: 2px solid #222; padding-bottom: 8px; margin-bottom: 12px; }
        .header h2 { margin: 0; font-size: 15px; text-transform: uppercase; }
        .header p { margin: 2px 0 0; font-size: 10px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { border: 1px solid #777; padding: 4px; }
        th { background-color: #f2f2f2; text-align: center; font-weight: bold; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>SITOK - SISTEM INFORMASI TRACKING & OPERASI KETERSEDIAAN</h2>
        <p>LAPORAN MUTASI KELUAR / MASUK BARANG (INBOUND & OUTBOUND)</p>
        <p>Dicetak Pada: {{ now()->translatedFormat('d F Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="14%">Waktu Transaksi</th>
                <th width="12%">Kode Barang</th>
                <th>Nama Barang</th>
                <th width="10%">Tipe Mutasi</th>
                <th width="8%">Jumlah</th>
                <th width="8%">Sebelum</th>
                <th width="8%">Sesudah</th>
                <th width="12%">Petugas</th>
                <th width="16%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movements as $index => $m)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                <td class="font-bold">{{ $m->item->code ?? '-' }}</td>
                <td>{{ $m->item->name ?? '-' }}</td>
                <td class="text-center font-bold">{{ strtoupper($m->type) }}</td>
                <td class="text-center font-bold">{{ $m->quantity }}</td>
                <td class="text-center">{{ $m->balance_before }}</td>
                <td class="text-center font-bold">{{ $m->balance_after }}</td>
                <td>{{ $m->user->name ?? '-' }}</td>
                <td><small>{{ $m->notes }}</small></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
