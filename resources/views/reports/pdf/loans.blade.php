<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Aset</title>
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
        <p>LAPORAN SIRKULASI & HISTORI PEMINJAMAN ASET</p>
        <p>Dicetak Pada: {{ now()->translatedFormat('d F Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="14%">No. Peminjaman</th>
                <th width="12%">Kode Aset</th>
                <th>Nama Aset</th>
                <th width="14%">Peminjam</th>
                <th width="12%">Departemen</th>
                <th width="10%">Tgl Pinjam</th>
                <th width="10%">Batas Kembali</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($loans as $index => $ln)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="font-bold">{{ $ln->loan_number }}</td>
                <td>{{ $ln->asset->asset_code ?? '-' }}</td>
                <td>{{ $ln->asset->name ?? '-' }}</td>
                <td>{{ $ln->borrower->name ?? '-' }}</td>
                <td>{{ $ln->department->name ?? '-' }}</td>
                <td class="text-center">{{ $ln->loan_date ? $ln->loan_date->format('d/m/Y') : '-' }}</td>
                <td class="text-center">{{ $ln->expected_return_date ? $ln->expected_return_date->format('d/m/Y') : '-' }}</td>
                <td class="text-center font-bold">{{ $ln->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
