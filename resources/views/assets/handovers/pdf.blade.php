<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Berita Acara - {{ $handover->document_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 25px;
            line-height: 1.5;
        }
        .header {
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #1e3c72;
            margin: 0;
            text-transform: uppercase;
        }
        .subtitle {
            font-size: 11px;
            color: #666;
            margin-top: 3px;
        }
        .doc-no {
            font-size: 13px;
            font-weight: bold;
            margin-top: 6px;
            color: #333;
        }
        .parties {
            width: 100%;
            margin-bottom: 20px;
        }
        .parties td {
            vertical-align: top;
            width: 50%;
            padding: 8px;
            border: 1px solid #ddd;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        .table th {
            background-color: #f2f4f8;
            font-weight: bold;
            text-align: left;
        }
        .signatures {
            width: 100%;
            margin-top: 50px;
        }
        .signatures td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }
        .sig-space {
            height: 70px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">BERITA ACARA {{ strtoupper($handover->type_label) }}</h1>
        <div class="doc-no">Nomor: {{ $handover->document_number }}</div>
        <div class="subtitle">SITOK - Sistem Informasi Tracking & Operasi Ketersediaan</div>
    </div>

    <p>Pada hari ini, <strong>{{ $handover->date->translatedFormat('l, d F Y') }}</strong>, telah dilakukan penyerahan / penerimaan aset operasional oleh dan kepada pihak-pihak di bawah ini:</p>

    <table class="parties">
        <tr>
            <td>
                <strong>PIHAK PERTAMA (Yang Menyerahkan):</strong><br>
                Nama: <strong>{{ $handover->handedBy->name }}</strong><br>
                Jabatan: {{ $handover->handedBy->role_label }}<br>
                Departemen: {{ $handover->handedBy->department?->name ?? 'Gudang' }}
            </td>
            <td>
                <strong>PIHAK KEDUA (Yang Menerima):</strong><br>
                Nama: <strong>{{ $handover->receivedBy->name }}</strong><br>
                Jabatan: {{ $handover->receivedBy->role_label }}<br>
                Departemen: {{ $handover->receivedBy->department?->name ?? 'Internal' }}
            </td>
        </tr>
    </table>

    @if($reference && $reference->asset)
        <p>Adapun rincian objek aset yang diserahterimakan adalah sebagai berikut:</p>
        <table class="table">
            <thead>
                <tr>
                    <th>Kode Aset</th>
                    <th>Nama Aset</th>
                    <th>Kategori</th>
                    <th>Merek / Model</th>
                    <th>Nomor Seri</th>
                    <th>Kondisi Fisik</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>{{ $reference->asset->asset_code }}</strong></td>
                    <td><strong>{{ $reference->asset->name }}</strong></td>
                    <td>{{ $reference->asset->category->name }}</td>
                    <td>{{ $reference->asset->brand_model ?? '-' }}</td>
                    <td>{{ $reference->asset->serial_number ?? '-' }}</td>
                    <td>{{ $reference->asset->condition }}</td>
                </tr>
            </tbody>
        </table>
    @endif

    <p><strong>Catatan:</strong> {{ $handover->notes ?? 'Aset diserahkan dalam kondisi lengkap dan telah dicek bersama.' }}</p>

    <p style="font-size: 11px; color: #555; margin-top: 20px;">
        Demikian Berita Acara ini dibuat dalam rangkap yang cukup dan memiliki kekuatan hukum serta administratif yang sah bagi kedua belah pihak.
    </p>

    <table class="signatures">
        <tr>
            <td>
                Yang Menyerahkan,<br>
                <div class="sig-space"></div>
                ( <strong>{{ $handover->handedBy->name }}</strong> )
            </td>
            <td>
                Yang Menerima,<br>
                <div class="sig-space"></div>
                ( <strong>{{ $handover->receivedBy->name }}</strong> )
            </td>
        </tr>
    </table>
</body>
</html>
