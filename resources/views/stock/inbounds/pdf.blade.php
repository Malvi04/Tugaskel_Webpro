<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inbound - {{ $inbound->document_number }}</title>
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
                    <h2 style="margin: 0; font-size: 16px; color: #333;">BUKTI PENERIMAAN BARANG</h2>
                    <div style="font-size: 11px; font-weight: bold; color: #1e3c72;">{{ $inbound->document_number }}</div>
                </td>
            </tr>
        </table>
    </div>

    <table class="doc-info">
        <tr>
            <td style="width: 55%;">
                <strong>Tanggal Masuk:</strong> {{ $inbound->date->translatedFormat('d F Y') }}<br>
                <strong>Petugas Penerima:</strong> {{ $inbound->user->name }}<br>
                <strong>Catatan:</strong> {{ $inbound->notes ?? '-' }}
            </td>
            <td style="width: 45%;">
                <strong>Supplier / Vendor:</strong><br>
                <strong>{{ $inbound->supplier?->name ?? '-' }}</strong><br>
                PIC: {{ $inbound->supplier?->contact_person ?? '-' }} ({{ $inbound->supplier?->phone ?? '-' }})<br>
                Alamat: {{ $inbound->supplier?->address ?? '-' }}
            </td>
        </tr>
    </table>

    <table class="table">
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th class="text-right">Qty</th>
                <th>Lokasi Simpan</th>
                <th class="text-right">Harga Satuan</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inbound->items as $idx => $line)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $line->item->code }}</td>
                    <td><strong>{{ $line->item->name }}</strong></td>
                    <td class="text-right">{{ number_format($line->quantity, 0, ',', '.') }} {{ $line->item->unit->name }}</td>
                    <td>{{ $line->location?->full_location ?? $line->item->location?->full_location ?? '-' }}</td>
                    <td class="text-right">Rp {{ number_format($line->unit_price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($line->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f9f9f9; font-weight: bold;">
                <td colspan="6" class="text-right">TOTAL NILAI PEMBELIAN:</td>
                <td class="text-right">Rp {{ number_format($inbound->total_amount, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <table class="signatures">
        <tr>
            <td>
                Pengirim / Supplier,<br>
                <div class="sig-space"></div>
                ( <strong>{{ $inbound->supplier?->contact_person ?? '..................................' }}</strong> )
            </td>
            <td>
                Petugas Gudang Penerima,<br>
                <div class="sig-space"></div>
                ( <strong>{{ $inbound->user->name }}</strong> )
            </td>
        </tr>
    </table>
</body>
</html>
