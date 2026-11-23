<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stock Opname - {{ $stockOpname->opname_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header h2 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
        }
        .header p {
            margin: 2px 0 0;
            font-size: 11px;
            color: #555;
        }
        .info-table {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 4px;
            vertical-align: top;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table th, .items-table td {
            border: 1px solid #777;
            padding: 5px;
        }
        .items-table th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-danger { color: #d9534f; }
        .text-success { color: #5cb85c; }
        .sign-table {
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
        }
        .sign-table td {
            text-align: center;
            width: 50%;
            padding: 10px;
        }
        .sign-space {
            height: 60px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>SITOK - SISTEM INFORMASI TRACKING & OPERASI KETERSEDIAAN</h2>
        <p>BERITA ACARA & LAPORAN HASIL STOCK OPNAME</p>
        <p>Nomor: <strong>{{ $stockOpname->opname_number }}</strong></p>
    </div>

    <table class="info-table">
        <tr>
            <td width="20%"><strong>Periode</strong></td>
            <td width="30%">: {{ $stockOpname->period_name }}</td>
            <td width="20%"><strong>Tanggal Pelaksanaan</strong></td>
            <td width="30%">: {{ \Carbon\Carbon::parse($stockOpname->start_date)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td><strong>Lokasi Gudang</strong></td>
            <td>: {{ $stockOpname->location->name ?? 'Semua Lokasi' }}</td>
            <td><strong>Status Dokumen</strong></td>
            <td>: {{ strtoupper($stockOpname->status) }}</td>
        </tr>
        <tr>
            <td><strong>Kategori</strong></td>
            <td>: {{ $stockOpname->category->name ?? 'Semua Kategori' }}</td>
            <td><strong>Dicatat Oleh</strong></td>
            <td>: {{ $stockOpname->creator->name ?? '-' }}</td>
        </tr>
        @if($stockOpname->approval_notes)
        <tr>
            <td><strong>Catatan Approval</strong></td>
            <td colspan="3">: {{ $stockOpname->approval_notes }}</td>
        </tr>
        @endif
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="14%">Kode Barang</th>
                <th>Nama Barang</th>
                <th width="12%">Lokasi</th>
                <th width="10%">Stok Sistem</th>
                <th width="10%">Fisik Aktual</th>
                <th width="10%">Selisih</th>
                <th width="14%">Nilai Selisih (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stockOpname->lines as $index => $line)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $line->item->code }}</td>
                <td>{{ $line->item->name }}</td>
                <td>{{ $line->item->location->name ?? '-' }}</td>
                <td class="text-center">{{ number_format($line->system_stock, 0, ',', '.') }} {{ $line->item->unit->name ?? '' }}</td>
                <td class="text-center">{{ number_format($line->physical_stock, 0, ',', '.') }} {{ $line->item->unit->name ?? '' }}</td>
                <td class="text-center" style="{{ $line->difference != 0 ? 'font-weight:bold; color:#d9534f;' : '' }}">
                    {{ $line->difference > 0 ? '+'.$line->difference : $line->difference }}
                </td>
                <td class="text-right">
                    Rp {{ number_format($line->total_difference_value, 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f7f7f7; font-weight: bold;">
                <td colspan="7" class="text-right">TOTAL NILAI SELISIH:</td>
                <td class="text-right">Rp {{ number_format($stockOpname->lines->sum('total_difference_value'), 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <table class="sign-table">
        <tr>
            <td>
                Pelaksana / Admin Gudang,
                <div class="sign-space"></div>
                <strong>( {{ $stockOpname->creator->name ?? '....................................' }} )</strong>
            </td>
            <td>
                Owner / Pimpinan Menyetujui,
                <div class="sign-space"></div>
                <strong>( {{ $stockOpname->approver->name ?? '....................................' }} )</strong>
            </td>
        </tr>
    </table>
</body>
</html>
