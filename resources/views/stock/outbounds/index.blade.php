@extends('layouts.app')

@section('title', 'Barang Keluar (Outbound)')
@section('page_title', 'Barang Keluar / Outbound')

@section('breadcrumb')
<li class="breadcrumb-item">Modul Stok</li>
<li class="breadcrumb-item active">Barang Keluar</li>
@endsection

@section('page_actions')
<a href="{{ route('stock.outbounds.create') }}" class="btn btn-primary shadow">
    <i class="feather icon-plus mr-50"></i> Catat Pengeluaran Manual
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <form action="{{ route('stock.outbounds.index') }}" method="GET" class="row">
                    <div class="col-md-4 col-12 mb-1">
                        <input type="text" name="search" class="form-control" placeholder="Cari no. outbound / penerima..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3 col-12 mb-1">
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" placeholder="Dari Tgl">
                    </div>
                    <div class="col-md-3 col-12 mb-1">
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" placeholder="Sampai Tgl">
                    </div>
                    <div class="col-md-2 col-12 mb-1 d-flex">
                        <button type="submit" class="btn btn-primary btn-block mr-50"><i class="feather icon-filter"></i> Filter</button>
                        @if(request()->hasAny(['search', 'start_date', 'end_date']))
                            <a href="{{ route('stock.outbounds.index') }}" class="btn btn-outline-secondary"><i class="feather icon-rotate-ccw"></i></a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No. Surat Jalan</th>
                                <th>Tanggal</th>
                                <th>Penerima Barang</th>
                                <th>Referensi Transaksi</th>
                                <th>Rincian Barang Keluar</th>
                                <th>Petugas Gudang</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($outbounds as $out)
                                <tr>
                                    <td>
                                        <a href="{{ route('stock.outbounds.show', $out->id) }}" class="font-weight-bold text-primary">
                                            {{ $out->document_number }}
                                        </a>
                                    </td>
                                    <td>{{ $out->date->translatedFormat('d M Y') }}</td>
                                    <td>
                                        <div class="font-weight-bold">{{ $out->recipient?->name ?? '-' }}</div>
                                        <small class="text-muted">{{ $out->recipient?->department?->name ?? 'Internal' }}</small>
                                    </td>
                                    <td>
                                        @if($out->itemRequest)
                                            <a href="{{ route('stock.requests.show', $out->itemRequest->id) }}" class="badge badge-light-primary">
                                                Permintaan #{{ $out->itemRequest->request_number }}
                                            </a>
                                        @elseif($out->maintenanceTicket)
                                            <a href="{{ route('maintenance.tickets.show', $out->maintenanceTicket->id) }}" class="badge badge-light-warning">
                                                Tiket #{{ $out->maintenanceTicket->ticket_number }}
                                            </a>
                                        @else
                                            <span class="badge badge-light-secondary">Pengeluaran Langsung</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-light-danger">{{ $out->items->count() }} Macam Item</span>
                                        <small class="d-block text-muted">
                                            {{ $out->items->take(2)->map(fn($i) => $i->item->name . ' (' . (int)$i->quantity . ')')->implode(', ') }}
                                            @if($out->items->count() > 2) ... @endif
                                        </small>
                                    </td>
                                    <td>{{ $out->user->name }}</td>
                                    <td class="text-right">
                                        <a href="{{ route('stock.outbounds.show', $out->id) }}" class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                            <i class="feather icon-eye"></i>
                                        </a>
                                        <a href="{{ route('stock.outbounds.pdf', $out->id) }}" class="btn btn-sm btn-outline-danger" title="Download Surat Jalan PDF" target="_blank">
                                            <i class="feather icon-printer"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        Belum ada dokumen pengeluaran barang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($outbounds->hasPages())
                <div class="card-footer">
                    {{ $outbounds->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
