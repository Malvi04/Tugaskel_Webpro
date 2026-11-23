@extends('layouts.app')

@section('title', 'Tiket Perbaikan Aset')
@section('page_title', 'Tiket Diagnosa & Perbaikan Aset')

@section('breadcrumb')
<li class="breadcrumb-item">Maintenance</li>
<li class="breadcrumb-item active">Tiket Perbaikan</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <form action="{{ route('maintenance.tickets.index') }}" method="GET" class="row">
                    <div class="col-md-5 col-12 mb-1">
                        <input type="text" name="search" class="form-control" placeholder="Cari no. tiket / nama aset..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-4 col-12 mb-1">
                        <select name="status" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Semua Status Tiket --</option>
                            <option value="Dilaporkan" {{ request('status') == 'Dilaporkan' ? 'selected' : '' }}>Dilaporkan (Menunggu Diagnosa)</option>
                            <option value="Diagnosa" {{ request('status') == 'Diagnosa' ? 'selected' : '' }}>Tahap Diagnosa</option>
                            <option value="Dalam Perbaikan" {{ request('status') == 'Dalam Perbaikan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                            <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai Diperbaiki</option>
                            <option value="Tidak Dapat Diperbaiki" {{ request('status') == 'Tidak Dapat Diperbaiki' ? 'selected' : '' }}>Tidak Dapat Diperbaiki</option>
                        </select>
                    </div>
                    @if(request()->hasAny(['search', 'status']))
                        <div class="col-md-3 col-12 mb-1">
                            <a href="{{ route('maintenance.tickets.index') }}" class="btn btn-outline-secondary btn-block">Reset Filter</a>
                        </div>
                    @endif
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No. Tiket</th>
                                <th>Aset Terdampak</th>
                                <th>Teknisi Bertugas</th>
                                <th>Diagnosa & Tindakan</th>
                                <th>Rekomendasi</th>
                                <th>Status</th>
                                <th class="text-right">Biaya Total</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tickets as $tick)
                                <tr>
                                    <td>
                                        <a href="{{ route('maintenance.tickets.show', $tick->id) }}" class="font-weight-bold text-primary">
                                            {{ $tick->ticket_number }}
                                        </a>
                                        <small class="d-block text-muted">{{ $tick->created_at->translatedFormat('d M Y') }}</small>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">
                                            <a href="{{ route('assets.show', $tick->asset->id) }}">{{ $tick->asset->name }}</a>
                                        </div>
                                        <small class="badge badge-light-primary">{{ $tick->asset->asset_code }}</small>
                                    </td>
                                    <td>
                                        @if($tick->technician)
                                            <span class="font-weight-bold">{{ $tick->technician->name }}</span>
                                        @else
                                            <span class="badge badge-warning">Belum Ditugaskan</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($tick->diagnosis)
                                            <small class="d-block text-dark"><strong>Diagnosa:</strong> {{ Str::limit($tick->diagnosis, 35) }}</small>
                                        @else
                                            <small class="text-muted">Menunggu diagnosa teknisi</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($tick->disposal_recommended)
                                            <span class="badge badge-danger"><i class="feather icon-alert-triangle mr-25"></i> Rekomendasi Disposal</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $tick->status_badge_class }}">{{ $tick->status }}</span>
                                    </td>
                                    <td class="text-right font-weight-bold">
                                        Rp {{ number_format($tick->total_cost, 0, ',', '.') }}
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('maintenance.tickets.show', $tick->id) }}" class="btn btn-sm btn-outline-info" title="Lihat">
                                            <i class="feather icon-eye"></i>
                                        </a>
                                        @can('can-manage-maintenance')
                                        <a href="{{ route('maintenance.tickets.edit', $tick->id) }}" class="btn btn-sm btn-outline-primary" title="Proses Perbaikan">
                                            <i class="feather icon-edit"></i>
                                        </a>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        Tidak ada tiket perbaikan yang sesuai filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($tickets->hasPages())
                <div class="card-footer">
                    {{ $tickets->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
