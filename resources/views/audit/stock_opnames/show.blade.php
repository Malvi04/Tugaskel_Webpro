@extends('layouts.app')

@section('title', 'Detail Stock Opname #' . $stockOpname->opname_number)

@section('content')
<div class="content-header row mb-1">
    <div class="content-header-left col-md-7 col-12 mb-2">
        <h3 class="content-header-title">Detail Stock Opname</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('audit.stock-opnames.index') }}">Stock Opname</a></li>
                    <li class="breadcrumb-item active">{{ $stockOpname->opname_number }}</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="content-header-right col-md-5 col-12 text-md-right">
        <a href="{{ route('audit.stock-opnames.pdf', $stockOpname->id) }}" class="btn btn-outline-danger mr-1" target="_blank">
            <i class="feather icon-printer mr-1"></i> Cetak PDF
        </a>
        <a href="{{ route('audit.stock-opnames.index') }}" class="btn btn-outline-secondary">
            <i class="feather icon-arrow-left mr-1"></i> Kembali
        </a>
    </div>
</div>

<div class="content-body">
    <!-- Status & Overview -->
    <div class="card mb-2">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center">
            <h4 class="card-title font-weight-bold">
                {{ $stockOpname->opname_number }} - {{ $stockOpname->period_name }}
            </h4>
            <div>
                @php
                    $badges = [
                        'Draft' => 'badge-secondary',
                        'Sedang Dihitung' => 'badge-info',
                        'Selesai Hitung' => 'badge-primary',
                        'Menunggu Approval' => 'badge-warning',
                        'Disetujui' => 'badge-success',
                        'Ditolak' => 'badge-danger',
                    ];
                @endphp
                <span class="badge {{ $badges[$stockOpname->status] ?? 'badge-secondary' }} px-2 py-1 font-medium-1">
                    Status: {{ $stockOpname->status }}
                </span>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 border-right">
                    <small class="text-muted d-block">Tanggal Pelaksanaan</small>
                    <strong class="font-medium-1">{{ \Carbon\Carbon::parse($stockOpname->start_date)->translatedFormat('d F Y') }}</strong>
                    
                    <small class="text-muted d-block mt-2">Dibuat Oleh</small>
                    <strong>{{ $stockOpname->creator->name ?? '-' }}</strong>
                </div>
                <div class="col-md-3 border-right">
                    <small class="text-muted d-block">Cakupan Lokasi</small>
                    <strong>{{ $stockOpname->location->name ?? 'Semua Lokasi Gudang' }}</strong>

                    <small class="text-muted d-block mt-2">Cakupan Kategori</small>
                    <strong>{{ $stockOpname->category->name ?? 'Semua Kategori' }}</strong>
                </div>
                <div class="col-md-3 border-right">
                    <small class="text-muted d-block">Disetujui Oleh</small>
                    <strong>{{ $stockOpname->approver->name ?? '-' }}</strong>
                    @if($stockOpname->approved_at)
                    <small class="text-muted d-block">{{ $stockOpname->approved_at->translatedFormat('d M Y H:i') }}</small>
                    @endif

                    <small class="text-muted d-block mt-2">Catatan Persetujuan</small>
                    <span>{{ $stockOpname->approval_notes ?: '-' }}</span>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block">Catatan Pelaksanaan</small>
                    <p class="mb-0 text-muted">{{ $stockOpname->notes ?: 'Tidak ada catatan khusus.' }}</p>
                </div>
            </div>
        </div>

        <!-- Action Toolbar -->
        @if(in_array($stockOpname->status, ['Draft', 'Sedang Dihitung', 'Selesai Hitung']) && auth()->user()->isAdmin())
        <div class="card-footer bg-light d-flex justify-content-between align-items-center">
            <div>
                <a href="{{ route('audit.stock-opnames.count', $stockOpname->id) }}" class="btn btn-warning">
                    <i class="feather icon-edit-2 mr-1"></i> Input / Ubah Hasil Hitung Fisik
                </a>
            </div>
            @if($stockOpname->status === 'Selesai Hitung')
            <form action="{{ route('audit.stock-opnames.submit-approval', $stockOpname->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengajukan hasil Stock Opname ini kepada Owner?');">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="feather icon-send mr-1"></i> Ajukan ke Owner untuk Approval
                </button>
            </form>
            @endif
        </div>
        @endif
    </div>

    <!-- Summary KPI cards -->
    @php
        $totalItems = $stockOpname->lines->count();
        $matchItems = $stockOpname->lines->where('difference', 0)->count();
        $diffItems = $totalItems - $matchItems;
        $totalDiffValue = $stockOpname->lines->sum('total_difference_value');
    @endphp
    <div class="row">
        <div class="col-xl-3 col-md-6 col-12">
            <div class="card bg-white border">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="font-weight-bolder mb-0">{{ $totalItems }}</h3>
                        <p class="card-text text-muted">Total Item Terdaftar</p>
                    </div>
                    <div class="avatar bg-rgba-primary p-50">
                        <div class="avatar-content"><i class="feather icon-package text-primary font-medium-5"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 col-12">
            <div class="card bg-white border">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="font-weight-bolder mb-0 text-success">{{ $matchItems }}</h3>
                        <p class="card-text text-muted">Stok Cocok (Akurat)</p>
                    </div>
                    <div class="avatar bg-rgba-success p-50">
                        <div class="avatar-content"><i class="feather icon-check-circle text-success font-medium-5"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 col-12">
            <div class="card bg-white border">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="font-weight-bolder mb-0 {{ $diffItems > 0 ? 'text-danger' : 'text-success' }}">{{ $diffItems }}</h3>
                        <p class="card-text text-muted">Item Ada Selisih</p>
                    </div>
                    <div class="avatar bg-rgba-danger p-50">
                        <div class="avatar-content"><i class="feather icon-alert-triangle text-danger font-medium-5"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 col-12">
            <div class="card bg-white border">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="font-weight-bolder mb-0 {{ $totalDiffValue < 0 ? 'text-danger' : ($totalDiffValue > 0 ? 'text-info' : 'text-success') }}">
                            Rp {{ number_format($totalDiffValue, 0, ',', '.') }}
                        </h4>
                        <p class="card-text text-muted">Total Nilai Selisih</p>
                    </div>
                    <div class="avatar bg-rgba-warning p-50">
                        <div class="avatar-content"><i class="feather icon-dollar-sign text-warning font-medium-5"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Variance Table -->
    <div class="card">
        <div class="card-header border-bottom">
            <h4 class="card-title">Rincian Perbandingan Sistem vs Fisik</h4>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Kode & Nama Barang</th>
                        <th>Lokasi Rak</th>
                        <th class="text-right">Harga Satuan</th>
                        <th class="text-center">Stok Sistem</th>
                        <th class="text-center">Stok Fisik</th>
                        <th class="text-center">Selisih</th>
                        <th class="text-right">Nilai Selisih</th>
                        <th>Catatan Selisih</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stockOpname->lines as $index => $line)
                    <tr class="{{ $line->difference != 0 ? 'table-warning' : '' }}">
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong class="text-primary">{{ $line->item->code }}</strong>
                            <span class="d-block">{{ $line->item->name }}</span>
                            <small class="text-muted">Satuan: {{ $line->item->unit->name ?? '-' }}</small>
                        </td>
                        <td>{{ $line->item->location->name ?? '-' }}</td>
                        <td class="text-right">Rp {{ number_format($line->unit_price, 0, ',', '.') }}</td>
                        <td class="text-center font-weight-bold">{{ number_format($line->system_stock, 0, ',', '.') }}</td>
                        <td class="text-center font-weight-bold">{{ number_format($line->physical_stock, 0, ',', '.') }}</td>
                        <td class="text-center font-weight-bold">
                            @if($line->difference == 0)
                                <span class="badge badge-success">0</span>
                            @elseif($line->difference > 0)
                                <span class="badge badge-info">+{{ number_format($line->difference, 0, ',', '.') }}</span>
                            @else
                                <span class="badge badge-danger">{{ number_format($line->difference, 0, ',', '.') }}</span>
                            @endif
                        </td>
                        <td class="text-right font-weight-bold {{ $line->total_difference_value < 0 ? 'text-danger' : ($line->total_difference_value > 0 ? 'text-info' : '') }}">
                            Rp {{ number_format($line->total_difference_value, 0, ',', '.') }}
                        </td>
                        <td>
                            <small>{{ $line->notes ?: '-' }}</small>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            Tidak ada data rincian barang.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($stockOpname->lines->isNotEmpty())
                <tfoot class="thead-light">
                    <tr>
                        <th colspan="7" class="text-right font-weight-bold">TOTAL NILAI SELISIH:</th>
                        <th class="text-right font-weight-bold {{ $totalDiffValue < 0 ? 'text-danger' : 'text-primary' }}">
                            Rp {{ number_format($totalDiffValue, 0, ',', '.') }}
                        </th>
                        <th></th>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

    <!-- Approvals Log -->
    @if($stockOpname->approvals->isNotEmpty())
    <div class="card mt-2">
        <div class="card-header border-bottom">
            <h5 class="card-title">Riwayat Keputusan Owner</h5>
        </div>
        <div class="card-body p-2">
            @foreach($stockOpname->approvals as $approval)
            <div class="d-flex align-items-start border-bottom py-2">
                <div class="avatar bg-rgba-{{ $approval->action === 'approve' ? 'success' : 'danger' }} mr-2">
                    <div class="avatar-content">
                        <i class="feather icon-{{ $approval->action === 'approve' ? 'check' : 'x' }} text-{{ $approval->action === 'approve' ? 'success' : 'danger' }}"></i>
                    </div>
                </div>
                <div>
                    <strong>{{ $approval->user->name ?? 'Owner' }}</strong> 
                    memutuskan <span class="badge badge-{{ $approval->action === 'approve' ? 'success' : 'danger' }}">{{ strtoupper($approval->action) }}</span>
                    <small class="text-muted ml-1">{{ $approval->created_at->translatedFormat('d M Y H:i') }}</small>
                    @if($approval->notes)
                    <p class="mb-0 mt-1 text-muted"><em>"{{ $approval->notes }}"</em></p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
