@extends('layouts.app')

@section('title', 'Peminjaman Aset')
@section('page_title', 'Peminjaman Aset')

@section('breadcrumb')
<li class="breadcrumb-item">Siklus Hidup Aset</li>
<li class="breadcrumb-item active">Peminjaman</li>
@endsection

@section('page_actions')
<a href="{{ route('assets.loans.create') }}" class="btn btn-primary shadow">
    <i class="feather icon-plus mr-50"></i> Ajukan Peminjaman Aset
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <form action="{{ route('assets.loans.index') }}" method="GET" class="row">
                    <div class="col-md-5 col-12 mb-1">
                        <input type="text" name="search" class="form-control" placeholder="Cari no. pinjam / nama aset / peminjam..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3 col-12 mb-1">
                        <select name="status" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Semua Status --</option>
                            <option value="Diajukan" {{ request('status') == 'Diajukan' ? 'selected' : '' }}>Diajukan (Menunggu Approval)</option>
                            <option value="Disetujui" {{ request('status') == 'Disetujui' ? 'selected' : '' }}>Disetujui (Menunggu Serah Terima)</option>
                            <option value="Dipinjam" {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>Sedang Dipinjam</option>
                            <option value="Dikembalikan" {{ request('status') == 'Dikembalikan' ? 'selected' : '' }}>Selesai / Dikembalikan</option>
                            <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    @if(request()->hasAny(['search', 'status']))
                        <div class="col-md-2 col-12 mb-1">
                            <a href="{{ route('assets.loans.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
                        </div>
                    @endif
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No. Peminjaman</th>
                                <th>Aset yang Dipinjam</th>
                                <th>Peminjam & Departemen</th>
                                <th>Periode Pinjam</th>
                                <th>Tujuan Peminjaman</th>
                                <th>Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($loans as $loan)
                                <tr>
                                    <td>
                                        <a href="{{ route('assets.loans.show', $loan->id) }}" class="font-weight-bold text-primary">
                                            {{ $loan->loan_number }}
                                        </a>
                                        <small class="d-block text-muted">{{ $loan->created_at->translatedFormat('d M Y') }}</small>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">{{ $loan->asset->name }}</div>
                                        <small class="badge badge-light-primary">{{ $loan->asset->asset_code }}</small>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">{{ $loan->user->name }}</div>
                                        <small class="text-muted">{{ $loan->department?->name ?? 'Umum' }}</small>
                                    </td>
                                    <td>
                                        <div>{{ $loan->loan_date->translatedFormat('d M Y') }} s/d {{ $loan->expected_return_date->translatedFormat('d M Y') }}</div>
                                        @if($loan->status === 'Dipinjam' && $loan->isOverdue())
                                            <span class="badge badge-danger font-small-1"><i class="feather icon-alert-triangle mr-25"></i> Terlambat Kembali</span>
                                        @elseif($loan->actual_return_date)
                                            <small class="text-success"><i class="feather icon-check mr-25"></i> Dikembalikan: {{ $loan->actual_return_date->translatedFormat('d M Y') }}</small>
                                        @endif
                                    </td>
                                    <td>{{ Str::limit($loan->purpose, 45) }}</td>
                                    <td>
                                        <span class="badge {{ $loan->status_badge_class }}">{{ $loan->status }}</span>
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('assets.loans.show', $loan->id) }}" class="btn btn-sm btn-outline-info">
                                            <i class="feather icon-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        Belum ada riwayat peminjaman aset.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($loans->hasPages())
                <div class="card-footer">
                    {{ $loans->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
