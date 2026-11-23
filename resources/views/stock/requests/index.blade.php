@extends('layouts.app')

@section('title', 'Permintaan Barang')
@section('page_title', 'Permintaan Barang')

@section('breadcrumb')
<li class="breadcrumb-item">Modul Stok</li>
<li class="breadcrumb-item active">Permintaan Barang</li>
@endsection

@section('page_actions')
<a href="{{ route('stock.requests.create') }}" class="btn btn-primary shadow">
    <i class="feather icon-plus mr-50"></i> Ajukan Permintaan Barang
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <form action="{{ route('stock.requests.index') }}" method="GET" class="row">
                    <div class="col-md-5 col-12 mb-1">
                        <input type="text" name="search" class="form-control" placeholder="Cari no. permintaan / keperluan..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3 col-12 mb-1">
                        <select name="status" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Semua Status --</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Diajukan (Menunggu)</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai (Outbound)</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    @if(request()->hasAny(['search', 'status']))
                        <div class="col-md-2 col-12 mb-1">
                            <a href="{{ route('stock.requests.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
                        </div>
                    @endif
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No. Permintaan</th>
                                <th>Tanggal</th>
                                <th>Pemohon</th>
                                <th>Departemen</th>
                                <th>Keperluan / Alasan</th>
                                <th>Barang Diminta</th>
                                <th>Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($requests as $req)
                                <tr>
                                    <td>
                                        <a href="{{ route('stock.requests.show', $req->id) }}" class="font-weight-bold text-primary">
                                            {{ $req->request_number }}
                                        </a>
                                    </td>
                                    <td>{{ $req->requested_date->translatedFormat('d M Y') }}</td>
                                    <td class="font-weight-bold">{{ $req->user->name }}</td>
                                    <td>{{ $req->department?->name ?? '-' }}</td>
                                    <td>{{ Str::limit($req->purpose, 40) }}</td>
                                    <td>
                                        <span class="badge badge-light-primary">{{ $req->lines->count() }} Item</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $req->status_badge_class }}">{{ $req->status_label }}</span>
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('stock.requests.show', $req->id) }}" class="btn btn-sm btn-outline-info">
                                            <i class="feather icon-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        Belum ada riwayat permintaan barang.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($requests->hasPages())
                <div class="card-footer">
                    {{ $requests->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
