@extends('layouts.app')

@section('title', 'Sesi Stock Opname')

@section('content')
<div class="content-header row mb-1">
    <div class="content-header-left col-md-8 col-12 mb-2">
        <h3 class="content-header-title">Audit Stock Opname</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Stock Opname</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="content-header-right col-md-4 col-12 text-md-right">
        @can('admin')
        <a href="{{ route('audit.stock-opnames.create') }}" class="btn btn-primary">
            <i class="feather icon-plus mr-1"></i> Buat Sesi Opname
        </a>
        @endcan
    </div>
</div>

<div class="content-body">
    <!-- Filter -->
    <div class="card mb-2">
        <div class="card-body p-2">
            <form method="GET" action="{{ route('audit.stock-opnames.index') }}" class="form-row align-items-center">
                <div class="col-md-5 my-1">
                    <input type="text" name="search" class="form-control" placeholder="Cari No. Opname atau Periode..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4 my-1">
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="Draft" {{ request('status') == 'Draft' ? 'selected' : '' }}>Draft</option>
                        <option value="Sedang Dihitung" {{ request('status') == 'Sedang Dihitung' ? 'selected' : '' }}>Sedang Dihitung</option>
                        <option value="Selesai Hitung" {{ request('status') == 'Selesai Hitung' ? 'selected' : '' }}>Selesai Hitung</option>
                        <option value="Menunggu Approval" {{ request('status') == 'Menunggu Approval' ? 'selected' : '' }}>Menunggu Approval</option>
                        <option value="Disetujui" {{ request('status') == 'Disetujui' ? 'selected' : '' }}>Disetujui (Selesai)</option>
                        <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-3 my-1">
                    <button type="submit" class="btn btn-outline-primary btn-block"><i class="feather icon-filter mr-1"></i> Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-header border-bottom">
            <h4 class="card-title">Daftar Sesi Stock Opname</h4>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>No. Opname</th>
                        <th>Periode</th>
                        <th>Tanggal Mulai</th>
                        <th>Cakupan Lokasi / Kategori</th>
                        <th>Pembuat</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($opnames as $opname)
                    <tr>
                        <td class="font-weight-bold">
                            <a href="{{ route('audit.stock-opnames.show', $opname->id) }}">
                                {{ $opname->opname_number }}
                            </a>
                        </td>
                        <td>{{ $opname->period_name }}</td>
                        <td>{{ \Carbon\Carbon::parse($opname->start_date)->translatedFormat('d M Y') }}</td>
                        <td>
                            <small class="d-block">Lokasi: <strong>{{ $opname->location->name ?? 'Semua Lokasi' }}</strong></small>
                            <small class="d-block text-muted">Kategori: {{ $opname->category->name ?? 'Semua Kategori' }}</small>
                        </td>
                        <td>{{ $opname->creator->name ?? '-' }}</td>
                        <td>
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
                            <span class="badge {{ $badges[$opname->status] ?? 'badge-secondary' }}">
                                {{ $opname->status }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('audit.stock-opnames.show', $opname->id) }}" class="btn btn-info" title="Detail">
                                    <i class="feather icon-eye"></i>
                                </a>
                                @if(in_array($opname->status, ['Draft', 'Sedang Dihitung']) && auth()->user()->isAdmin())
                                <a href="{{ route('audit.stock-opnames.count', $opname->id) }}" class="btn btn-warning" title="Input Hasil Hitung">
                                    <i class="feather icon-edit-2"></i> Hitung
                                </a>
                                @endif
                                <a href="{{ route('audit.stock-opnames.pdf', $opname->id) }}" class="btn btn-outline-danger" title="Cetak PDF">
                                    <i class="feather icon-file-text"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="feather icon-inbox display-4 d-block mb-1"></i>
                            Belum ada sesi stock opname.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($opnames->hasPages())
        <div class="card-footer py-2">
            {{ $opnames->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
