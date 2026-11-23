@extends('layouts.app')

@section('title', 'Mutasi Aset')
@section('page_title', 'Mutasi Lokasi & Penanggung Jawab Aset')

@section('breadcrumb')
<li class="breadcrumb-item">Siklus Hidup Aset</li>
<li class="breadcrumb-item active">Mutasi Aset</li>
@endsection

@section('page_actions')
<a href="{{ route('assets.transfers.create') }}" class="btn btn-primary shadow">
    <i class="feather icon-plus mr-50"></i> Catat Mutasi Baru
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <form action="{{ route('assets.transfers.index') }}" method="GET" class="row">
                    <div class="col-md-5 col-12 mb-1">
                        <input type="text" name="search" class="form-control" placeholder="Cari no. mutasi / kode / nama aset..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2 col-12 mb-1">
                        <button type="submit" class="btn btn-primary btn-block"><i class="feather icon-filter"></i> Filter</button>
                    </div>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No. Mutasi</th>
                                <th>Tanggal</th>
                                <th>Aset</th>
                                <th>Perpindahan Lokasi</th>
                                <th>Perpindahan PIC</th>
                                <th>Alasan Mutasi</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transfers as $trf)
                                <tr>
                                    <td>
                                        <span class="font-weight-bold text-primary">{{ $trf->transfer_number }}</span>
                                    </td>
                                    <td>{{ $trf->transfer_date->translatedFormat('d M Y') }}</td>
                                    <td>
                                        <div class="font-weight-bold">
                                            <a href="{{ route('assets.show', $trf->asset->id) }}">{{ $trf->asset->name }}</a>
                                        </div>
                                        <small class="badge badge-light-primary">{{ $trf->asset->asset_code }}</small>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $trf->fromLocation?->name ?? 'Awal' }}</small> &rarr;
                                        <strong>{{ $trf->toLocation?->name ?? 'Baru' }}</strong>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $trf->fromUser?->name ?? '-' }}</small> &rarr;
                                        <strong>{{ $trf->toUser?->name ?? '-' }}</strong>
                                    </td>
                                    <td><small>{{ $trf->reason }}</small></td>
                                    <td><small>{{ $trf->creator->name }}</small></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        Belum ada riwayat mutasi aset tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($transfers->hasPages())
                <div class="card-footer">
                    {{ $transfers->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
