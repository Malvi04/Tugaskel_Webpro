@extends('layouts.app')

@section('title', 'Detail Usulan Disposal ' . $disposal->proposal_number)
@section('page_title', 'Detail Usulan Disposal Aset')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('maintenance.disposals.index') }}">Disposal</a></li>
<li class="breadcrumb-item active">{{ $disposal->proposal_number }}</li>
@endsection

@section('page_actions')
<a href="{{ route('maintenance.disposals.index') }}" class="btn btn-outline-secondary">
    <i class="feather icon-arrow-left mr-50"></i> Kembali
</a>
@endsection

@section('content')
<div class="row">
    <!-- Main Info -->
    <div class="col-lg-8 col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title font-weight-bold text-danger">
                    <i class="feather icon-trash-2 mr-50"></i> {{ $disposal->proposal_number }}
                </h4>
                <span class="badge {{ $disposal->status_badge_class }} font-small-3 p-50">{{ $disposal->status }}</span>
            </div>

            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-6 col-12">
                        <small class="text-muted d-block font-weight-bold">Pengusul:</small>
                        <h5 class="font-weight-bold mb-25">{{ $disposal->proposedBy->name }}</h5>
                        <p class="mb-0 text-muted">{{ $disposal->proposedBy->role_label }} &bull; {{ $disposal->created_at->translatedFormat('d F Y') }}</p>
                    </div>
                    <div class="col-md-6 col-12 mt-2 mt-md-0">
                        <small class="text-muted d-block font-weight-bold">Metode & Nilai:</small>
                        <p class="mb-25"><strong>Metode:</strong> <span class="badge badge-dark">{{ $disposal->disposal_method }}</span></p>
                        <p class="mb-0 font-weight-bold text-primary"><strong>Estimasi Nilai Sisa:</strong> Rp {{ number_format($disposal->estimated_residual_value, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="bg-light p-2 rounded mb-3">
                    <h6 class="font-weight-bold text-dark mb-1">Alasan Pengusulan Penghapusan:</h6>
                    <p class="mb-2 text-dark">{{ $disposal->reason }}</p>

                    @if($disposal->technician_recommendation)
                        <h6 class="font-weight-bold text-dark mb-1">Rekomendasi Teknis dari Teknisi:</h6>
                        <p class="mb-0 text-dark">{{ $disposal->technician_recommendation }}</p>
                    @endif
                </div>

                <!-- Financial Comparison -->
                <div class="row mb-3">
                    <div class="col-md-4 col-12 text-center p-1 border rounded bg-light-primary mr-1">
                        <small class="text-muted d-block font-weight-bold">Nilai Perolehan Awal</small>
                        <h4 class="font-weight-bold text-primary mb-0">Rp {{ number_format($disposal->asset_value, 0, ',', '.') }}</h4>
                    </div>
                    <div class="col-md-4 col-12 text-center p-1 border rounded bg-light-danger mr-1">
                        <small class="text-muted d-block font-weight-bold">Est. Biaya Perbaikan</small>
                        <h4 class="font-weight-bold text-danger mb-0">Rp {{ number_format($disposal->repair_cost_estimate, 0, ',', '.') }}</h4>
                    </div>
                    <div class="col-md-3 col-12 text-center p-1 border rounded bg-light-success">
                        <small class="text-muted d-block font-weight-bold">Est. Nilai Sisa (Residual)</small>
                        <h4 class="font-weight-bold text-success mb-0">Rp {{ number_format($disposal->estimated_residual_value, 0, ',', '.') }}</h4>
                    </div>
                </div>

                @if($disposal->status === 'Disetujui')
                    <div class="alert alert-success">
                        <i class="feather icon-check-circle mr-50"></i> Usulan telah disetujui oleh <strong>{{ $disposal->approvedBy?->name ?? 'Owner' }}</strong> pada {{ $disposal->approved_at?->translatedFormat('d M Y, H:i') }}. Aset telah resmi berstatus <strong>Disposed</strong>.
                    </div>
                @elseif($disposal->status === 'Ditolak')
                    <div class="alert alert-danger">
                        <i class="feather icon-x-circle mr-50"></i> Usulan ditolak oleh <strong>{{ $disposal->approvedBy?->name ?? 'Owner' }}</strong>.<br>
                        <strong>Catatan Penolakan:</strong> {{ $disposal->rejection_notes }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Asset Info Side Card -->
    <div class="col-lg-4 col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title font-weight-bold"><i class="feather icon-cpu mr-25 text-primary"></i> Aset Terkait</h5>
            </div>
            <div class="card-body text-center">
                @if($disposal->asset->photo_path)
                    <img src="{{ asset('storage/' . $disposal->asset->photo_path) }}" class="rounded mb-1" style="height: 120px; object-fit: cover;">
                @endif
                <h5 class="font-weight-bold text-primary mb-25">
                    <a href="{{ route('assets.show', $disposal->asset->id) }}">{{ $disposal->asset->name }}</a>
                </h5>
                <span class="badge badge-light-primary mb-1">{{ $disposal->asset->asset_code }}</span>

                <table class="table table-sm table-borderless text-left font-small-3 mt-1">
                    <tr>
                        <td class="text-muted">Kategori:</td>
                        <td class="font-weight-bold">{{ $disposal->asset->category->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status Aset:</td>
                        <td><span class="badge {{ $disposal->asset->status_badge_class }}">{{ $disposal->asset->status }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kondisi:</td>
                        <td>{{ $disposal->asset->condition }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Lokasi:</td>
                        <td>{{ $disposal->asset->location?->full_location ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
