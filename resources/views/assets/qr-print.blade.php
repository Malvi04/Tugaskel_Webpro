<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Label QR Aset - SITOK</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,600,700" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Montserrat', Arial, sans-serif;
        }
        body {
            background-color: #f1f5f9;
            margin: 0;
            padding: 20px;
        }
        .no-print {
            background-color: #fff;
            padding: 15px 25px;
            margin-bottom: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn {
            padding: 8px 16px;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            font-size: 13px;
        }
        .btn-primary {
            background-color: #007bff;
            color: #fff;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: #fff;
            text-decoration: none;
            display: inline-block;
        }
        .label-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: flex-start;
        }
        /* Default Medium Label (70mm x 40mm) */
        .qr-label {
            width: 270px;
            height: 150px;
            border: 2px dashed #94a3b8;
            background-color: #ffffff;
            padding: 10px;
            display: flex;
            border-radius: 6px;
            position: relative;
            page-break-inside: avoid;
        }
        .qr-label.size-small {
            width: 210px;
            height: 120px;
            padding: 6px;
        }
        .qr-label.size-large {
            width: 350px;
            height: 190px;
            padding: 14px;
        }
        .qr-side {
            width: 40%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-right: 1px solid #e2e8f0;
            padding-right: 8px;
        }
        .qr-side img {
            width: 100%;
            max-width: 90px;
            height: auto;
        }
        .size-small .qr-side img {
            max-width: 70px;
        }
        .size-large .qr-side img {
            max-width: 120px;
        }
        .info-side {
            width: 60%;
            padding-left: 10px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .brand-tag {
            font-size: 9px;
            font-weight: 700;
            color: #10528b;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .asset-code {
            font-size: 13px;
            font-weight: 700;
            color: #000;
            margin: 2px 0;
        }
        .asset-name {
            font-size: 11px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 2px;
            line-height: 1.2;
            max-height: 2.4em;
            overflow: hidden;
        }
        .asset-meta {
            font-size: 9px;
            color: #64748b;
        }

        @media print {
            body {
                background-color: transparent;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .label-grid {
                gap: 10px;
            }
            .qr-label {
                border: 1px solid #cbd5e1;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <div>
            <h3 style="margin: 0; color: #10528b;">Cetak Label QR Identitas Aset</h3>
            <p style="margin: 5px 0 0 0; font-size: 12px; color: #64748b;">
                Menampilkan {{ $assets->count() }} label aset siap cetak.
            </p>
        </div>
        <div style="display: flex; gap: 10px; align-items: center;">
            <label style="font-size: 12px; font-weight: 600;">Ukuran Label:</label>
            <select id="sizeSelector" onchange="changeSize(this.value)" style="padding: 7px; border-radius: 4px; border: 1px solid #cbd5e1;">
                <option value="size-medium" selected>Sedang (70 x 40 mm)</option>
                <option value="size-small">Kecil (50 x 30 mm)</option>
                <option value="size-large">Besar (100 x 55 mm)</option>
            </select>
            <button onclick="window.print()" class="btn btn-primary">
                &#128438; Cetak Label Sekarang
            </button>
            <a href="{{ route('assets.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

    <div class="label-grid">
        @forelse($assets as $asset)
            <div class="qr-label size-medium">
                <div class="qr-side">
                    @if($asset->qr_path)
                        <img src="{{ asset('storage/' . $asset->qr_path) }}" alt="QR {{ $asset->asset_code }}">
                    @else
                        <div style="font-size: 9px; text-align: center; color: #999;">No QR</div>
                    @endif
                    <div style="font-size: 8px; color: #94a3b8; margin-top: 2px;">SCAN DENGAN HP</div>
                </div>
                <div class="info-side">
                    <div class="brand-tag">SITOK &bull; PROPERTY</div>
                    <div class="asset-code">{{ $asset->asset_code }}</div>
                    <div class="asset-name">{{ $asset->name }}</div>
                    <div class="asset-meta">
                        <div>{{ $asset->category->name }}</div>
                        <div>{{ $asset->location?->name ?? 'Gudang' }}</div>
                        @if($asset->serial_number)
                            <div>SN: {{ $asset->serial_number }}</div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div style="padding: 50px; text-align: center; width: 100%; color: #64748b;">
                Tidak ada aset yang dipilih untuk dicetak.
            </div>
        @endforelse
    </div>

    <script>
        function changeSize(sizeClass) {
            const labels = document.querySelectorAll('.qr-label');
            labels.forEach(l => {
                l.className = `qr-label ${sizeClass}`;
            });
        }
    </script>
</body>
</html>
