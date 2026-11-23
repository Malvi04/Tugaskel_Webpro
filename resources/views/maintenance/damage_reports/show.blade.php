@extends('layouts.app')

@section('title', 'Detail Laporan ' . $damageReport->report_number)
@section('page_title', 'Detail Laporan Kerusakan')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('maintenance.damage-reports.index') }}">Laporan Kerusakan</a></li>
<li class="breadcrumb-item active">{{ $damageReport->report_number }}</li>
@endsection

@section('page_actions')
@can('can-manage-maintenance')
    @if($damageReport->maintenanceTicket)
        <a href="{{ route('maintenance.tickets.show', $damageReport->maintenanceTicket->id) }}" class="btn btn-primary shadow mr-50">
            <i class="feather icon-tool mr-50"></i> Buka Tiket Perbaikan #{{ $damageReport->maintenanceTicket->ticket_number }}
        </a>
    @endif
@endcan
<a href="{{ route('maintenance.damage-reports.index') }}" class="btn btn-outline-secondary">
    <i class="feather icon-arrow-left mr-50"></i> Kembali
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8 col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title font-weight-bold text-danger">
                    <i class="feather icon-alert-triangle mr-50"></i> {{ $damageReport->report_number }}
                </h4>
                <div>
                    <span class="badge {{ $damageReport->urgency_badge_class }} mr-50">Urgensi: {{ $damageReport->urgency }}</span>
                    <span class="badge {{ $damageReport->status_badge_class }}">{{ $damageReport->status }}</span>
                </div>
            </div>

            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-6 col-12">
                        <small class="text-muted d-block font-weight-bold">Pelapor:</small>
                        <h5 class="font-weight-bold mb-25">{{ $damageReport->reporter->name }}</h5>
                        <p class="mb-0 text-muted">{{ $damageReport->reporter->department?->name ?? $damageReport->reporter->role_label }}</p>
                    </div>
                    <div class="col-md-6 col-12 mt-2 mt-md-0">
                        <small class="text-muted d-block font-weight-bold">Waktu Kejadian:</small>
                        <p class="mb-25"><strong>Tgl Lapor:</strong> {{ $damageReport->report_date->translatedFormat('d F Y') }}</p>
                        <p class="mb-0 text-muted font-small-3">Dicatat: {{ $damageReport->created_at->translatedFormat('d M Y, H:i') }}</p>
                    </div>
                </div>

                <div class="bg-light p-2 rounded mb-3">
                    <h6 class="font-weight-bold text-dark mb-1">Uraian / Gejala Kerusakan:</h6>
                    <p class="mb-0 text-dark" style="white-space: pre-line;">{{ $damageReport->description }}</p>
                </div>

                @if($damageReport->photo_path)
                    <h6 class="font-weight-bold mb-1">Foto Bukti Kerusakan:</h6>
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $damageReport->photo_path) }}" alt="Bukti Kerusakan" class="img-fluid rounded border shadow-sm" style="max-height: 320px;">
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Asset Info Box -->
    <div class="col-lg-4 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title font-weight-bold"><i class="feather icon-cpu mr-50 text-primary"></i> Aset Terdampak</h4>
            </div>
            <div class="card-body text-center">
                @if($damageReport->asset->photo_path)
                    <img src="{{ asset('storage/' . $damageReport->asset->photo_path) }}" class="rounded mb-1" style="height: 120px; object-fit: cover;">
                @endif
                <h5 class="font-weight-bold text-primary mb-25">
                    <a href="{{ route('assets.show', $damageReport->asset->id) }}">{{ $damageReport->asset->name }}</a>
                </h5>
                <span class="badge badge-light-primary mb-1">{{ $damageReport->asset->asset_code }}</span>

                <table class="table table-sm table-borderless text-left font-small-3 mt-1">
                    <tr>
                        <td class="text-muted">Kategori:</td>
                        <td class="font-weight-bold">{{ $damageReport->asset->category->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Merek / S/N:</td>
                        <td>{{ $damageReport->asset->brand_model ?? '-' }} ({{ $damageReport->asset->serial_number ?? '-' }})</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Lokasi:</td>
                        <td>{{ $damageReport->asset->location?->full_location ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status Aset:</td>
                        <td><span class="badge {{ $damageReport->asset->status_badge_class }}">{{ $damageReport->asset->status }}</span></td>
                    </tr>
                </table>

                <a href="{{ route('assets.show', $damageReport->asset->id) }}" class="btn btn-outline-primary btn-block btn-sm">
                    Buka Halaman Aset
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
