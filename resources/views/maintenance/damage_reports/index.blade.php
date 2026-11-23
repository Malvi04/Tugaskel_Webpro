@extends('layouts.app')

@section('title', 'Laporan Kerusakan Aset')
@section('page_title', 'Laporan Kerusakan Aset')

@section('breadcrumb')
<li class="breadcrumb-item">Maintenance</li>
<li class="breadcrumb-item active">Laporan Kerusakan</li>
@endsection

@section('page_actions')
<a href="{{ route('maintenance.damage-reports.create') }}" class="btn btn-danger shadow">
    <i class="feather icon-plus mr-50"></i> Buat Laporan Kerusakan
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <form action="{{ route('maintenance.damage-reports.index') }}" method="GET" class="row">
                    <div class="col-md-5 col-12 mb-1">
                        <input type="text" name="search" class="form-control" placeholder="Cari no. laporan / nama aset..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3 col-12 mb-1">
                        <select name="urgency" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Semua Urgensi --</option>
                            <option value="Tinggi" {{ request('urgency') == 'Tinggi' ? 'selected' : '' }}>Tinggi (Mendesak)</option>
                            <option value="Sedang" {{ request('urgency') == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                            <option value="Rendah" {{ request('urgency') == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-12 mb-1">
                        <select name="status" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Status --</option>
                            <option value="Dilaporkan" {{ request('status') == 'Dilaporkan' ? 'selected' : '' }}>Dilaporkan</option>
                            <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    @if(request()->hasAny(['search', 'urgency', 'status']))
                        <div class="col-md-2 col-12 mb-1">
                            <a href="{{ route('maintenance.damage-reports.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
                        </div>
                    @endif
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No. Laporan</th>
                                <th>Tanggal</th>
                                <th>Aset yang Rusak</th>
                                <th>Pelapor</th>
                                <th>Tingkat Urgensi</th>
                                <th>Uraian Kerusakan</th>
                                <th>Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reports as $rep)
                                <tr>
                                    <td>
                                        <a href="{{ route('maintenance.damage-reports.show', $rep->id) }}" class="font-weight-bold text-danger">
                                            {{ $rep->report_number }}
                                        </a>
                                    </td>
                                    <td>{{ $rep->report_date->translatedFormat('d M Y') }}</td>
                                    <td>
                                        <div class="font-weight-bold">
                                            <a href="{{ route('assets.show', $rep->asset->id) }}">{{ $rep->asset->name }}</a>
                                        </div>
                                        <small class="badge badge-light-primary">{{ $rep->asset->asset_code }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $rep->reporter->name }}</strong>
                                        <small class="d-block text-muted">{{ $rep->reporter->department?->name ?? $rep->reporter->role_label }}</small>
                                    </td>
                                    <td>
                                        <span class="badge {{ $rep->urgency_badge_class }}">{{ $rep->urgency }}</span>
                                    </td>
                                    <td>{{ Str::limit($rep->description, 45) }}</td>
                                    <td>
                                        <span class="badge {{ $rep->status_badge_class }}">{{ $rep->status }}</span>
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('maintenance.damage-reports.show', $rep->id) }}" class="btn btn-sm btn-outline-info">
                                            <i class="feather icon-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        Belum ada laporan kerusakan aset.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($reports->hasPages())
                <div class="card-footer">
                    {{ $reports->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
