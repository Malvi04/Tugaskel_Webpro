<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Aset - {{ $asset->asset_code }}</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,600,700" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/bootstrap.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/fonts/feather/style.min.css') }}">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            padding: 20px 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .asset-scan-card {
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
            max-width: 480px;
            width: 100%;
        }
        .asset-header {
            background-color: #f8fafc;
            padding: 16px 20px;
            border-bottom: 1px solid #e2e8f0;
            text-align: center;
        }
        .badge-status {
            font-size: 13px;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="asset-scan-card">
    <div class="asset-header">
        <h6 class="text-uppercase text-muted font-weight-bold mb-1" style="font-size: 11px; letter-spacing: 1px;">SITOK &bull; Verifikasi Identitas Aset</h6>
        <h4 class="font-weight-bold text-primary mb-50">{{ $asset->name }}</h4>
        <div class="badge badge-primary font-medium-1 px-1 py-50">{{ $asset->asset_code }}</div>
    </div>

    @if($asset->photo_path)
        <div class="text-center bg-dark">
            <img src="{{ asset('storage/' . $asset->photo_path) }}" alt="{{ $asset->name }}" style="max-height: 220px; max-width: 100%; object-fit: contain;">
        </div>
    @endif

    <div class="p-3">
        <!-- Status & Condition Alert -->
        <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-light rounded">
            <div>
                <small class="text-muted d-block font-weight-bold">Status Aset:</small>
                <span class="badge {{ $asset->status_badge_class }} badge-status">{{ $asset->status }}</span>
            </div>
            <div class="text-right">
                <small class="text-muted d-block font-weight-bold">Kondisi:</small>
                <span class="badge badge-secondary badge-status">{{ $asset->condition }}</span>
            </div>
        </div>

        @if($asset->status === 'Dipinjam' && $asset->activeLoan)
            <div class="alert alert-warning mb-3">
                <i class="feather icon-user mr-1"></i> Sedang dipinjam oleh: <strong>{{ $asset->activeLoan->user->name }}</strong><br>
                <small>Batas pengembalian: <strong>{{ $asset->activeLoan->expected_return_date->translatedFormat('d M Y') }}</strong></small>
            </div>
        @endif

        <table class="table table-sm table-borderless mb-3">
            <tr>
                <td class="text-muted" style="width: 40%;">Kategori:</td>
                <td class="font-weight-bold">{{ $asset->category->name }}</td>
            </tr>
            <tr>
                <td class="text-muted">Merek / Model:</td>
                <td class="font-weight-bold">{{ $asset->brand_model ?? '-' }}</td>
            </tr>
            <tr>
                <td class="text-muted">Nomor Seri:</td>
                <td class="font-weight-bold">{{ $asset->serial_number ?? '-' }}</td>
            </tr>
            <tr>
                <td class="text-muted">Lokasi Rak:</td>
                <td class="font-weight-bold">{{ $asset->location?->full_location ?? '-' }}</td>
            </tr>
            <tr>
                <td class="text-muted">Departemen:</td>
                <td class="font-weight-bold">{{ $asset->department?->name ?? 'Umum' }}</td>
            </tr>
            <tr>
                <td class="text-muted">PIC:</td>
                <td class="font-weight-bold">{{ $asset->pic?->name ?? '-' }}</td>
            </tr>
        </table>

        @auth
            <a href="{{ route('assets.show', $asset->id) }}" class="btn btn-primary btn-block btn-lg shadow">
                <i class="feather icon-external-link mr-50"></i> Buka Detail Lengkap di SITOK
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-block">
                <i class="feather icon-log-in mr-50"></i> Masuk ke Sistem SITOK
            </a>
        @endauth
    </div>
</div>

</body>
</html>
