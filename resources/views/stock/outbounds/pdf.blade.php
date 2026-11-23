<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Jalan - {{ $outbound->document_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 20px;
        }
        .header {
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .title {
            font-size: 20px;
            font-weight: bold;
            color: #1e3c72;
            margin: 0;
        }
        .subtitle {
            font-size: 11px;
            color: #666;
            margin-top: 3px;
        }
        .doc-info {
            width: 100%;
            margin-bottom: 20px;
        }
        .doc-info td {
            vertical-align: top;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 7px;
        }
        .table th {
            background-color: #f2f4f8;
            font-weight: bold;
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .signatures {
            width: 100%;
            margin-top: 40px;
        }
        .signatures td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }
        .sig-space {
            height: 60px;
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
                    <h2 style="margin: 0; font-size: 16px; color: #333;">SURAT JALAN PENGELUARAN BARANG</h2>
                    <div style="font-size: 11px; font-weight: bold; color: #1e3c72;">{{ $outbound->document_number }}</div>
                </td>
            </tr>
        </table>
    </div>

    <table class="doc-info">
        <tr>
            <td style="width: 55%;">
                <strong>Tanggal Keluar:</strong> {{ $outbound->date->translatedFormat('d F Y') }}<br>
                <strong>Petugas Gudang:</strong> {{ $outbound->user->name }}<br>
                @if($outbound->itemRequest)
                    <strong>Ref. No. Permintaan:</strong> {{ $outbound->itemRequest->request_number }} ({{ $outbound->itemRequest->purpose }})<br>
                @endif
                <strong>Catatan:</strong> {{ $outbound->notes ?? '-' }}
            </td>
            <td style="width: 45%;">
                <strong>Penerima Barang:</strong><br>
                <strong>{{ $outbound->recipient?->name ?? 'Internal / Staf' }}</strong><br>
                Departemen: {{ $outbound->recipient?->department?->name ?? 'Umum' }}<br>
                Email: {{ $outbound->recipient?->email ?? '-' }}
            </td>
        </tr>
    </table>

    <table class="table">
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Lokasi Asal</th>
                <th class="text-right">Jumlah Keluar</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($outbound->items as $idx => $line)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $line->item->code }}</td>
                    <td><strong>{{ $line->item->name }}</strong></td>
                    <td>{{ $line->item->location?->full_location ?? 'Gudang Utama' }}</td>
                    <td class="text-right"><strong>{{ number_format($line->quantity, 0, ',', '.') }} {{ $line->item->unit->name }}</strong></td>
                    <td>{{ $line->notes ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="signatures">
        <tr>
            <td>
                Petugas Gudang Pengirim,<br>
                <div class="sig-space"></div>
                ( <strong>{{ $outbound->user->name }}</strong> )
            </td>
            <td>
                Penerima Barang,<br>
                <div class="sig-space"></div>
                ( <strong>{{ $outbound->recipient?->name ?? '..................................' }}</strong> )
            </td>
        </tr>
    </table>
</body>
</html>
