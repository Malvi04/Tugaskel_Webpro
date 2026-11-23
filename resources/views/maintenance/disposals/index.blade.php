@extends('layouts.app')

@section('title', 'Usulan Disposal Aset')
@section('page_title', 'Penghapusan & Disposal Aset')

@section('breadcrumb')
<li class="breadcrumb-item">Maintenance</li>
<li class="breadcrumb-item active">Disposal Aset</li>
@endsection

@section('page_actions')
<a href="{{ route('maintenance.disposals.create') }}" class="btn btn-danger shadow">
    <i class="feather icon-plus mr-50"></i> Buat Usulan Disposal Baru
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <form action="{{ route('maintenance.disposals.index') }}" method="GET" class="row">
                    <div class="col-md-5 col-12 mb-1">
                        <input type="text" name="search" class="form-control" placeholder="Cari no. usulan / nama aset..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3 col-12 mb-1">
                        <select name="status" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Semua Status --</option>
                            <option value="Diajukan" {{ request('status') == 'Diajukan' ? 'selected' : '' }}>Diajukan (Menunggu Owner)</option>
                            <option value="Disetujui" {{ request('status') == 'Disetujui' ? 'selected' : '' }}>Disetujui (Disposed)</option>
                            <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    @if(request()->hasAny(['search', 'status']))
                        <div class="col-md-2 col-12 mb-1">
                            <a href="{{ route('maintenance.disposals.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
                        </div>
                    @endif
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No. Usulan</th>
                                <th>Tanggal</th>
                                <th>Aset yang Diusulkan</th>
                                <th>Metode Disposal</th>
                                <th>Pengusul</th>
                                <th class="text-right">Estimasi Nilai Sisa</th>
                                <th>Status Approval</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($proposals as $disp)
                                <tr>
                                    <td>
                                        <a href="{{ route('maintenance.disposals.show', $disp->id) }}" class="font-weight-bold text-danger">
                                            {{ $disp->proposal_number }}
                                        </a>
                                    </td>
                                    <td>{{ $disp->created_at->translatedFormat('d M Y') }}</td>
                                    <td>
                                        <div class="font-weight-bold">
                                            <a href="{{ route('assets.show', $disp->asset->id) }}">{{ $disp->asset->name }}</a>
                                        </div>
                                        <small class="badge badge-light-primary">{{ $disp->asset->asset_code }}</small>
                                    </td>
                                    <td>
                                        <span class="badge badge-dark">{{ $disp->disposal_method }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ $disp->proposedBy->name }}</strong>
                                        <small class="d-block text-muted">{{ $disp->proposedBy->role_label }}</small>
                                    </td>
                                    <td class="text-right font-weight-bold">
                                        Rp {{ number_format($disp->estimated_residual_value, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <span class="badge {{ $disp->status_badge_class }}">{{ $disp->status }}</span>
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('maintenance.disposals.show', $disp->id) }}" class="btn btn-sm btn-outline-info">
                                            <i class="feather icon-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        Belum ada usulan disposal aset.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($proposals->hasPages())
                <div class="card-footer">
                    {{ $proposals->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
