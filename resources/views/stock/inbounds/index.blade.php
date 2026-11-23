@extends('layouts.app')

@section('title', 'Barang Masuk (Inbound)')
@section('page_title', 'Barang Masuk / Inbound')

@section('breadcrumb')
<li class="breadcrumb-item">Modul Stok</li>
<li class="breadcrumb-item active">Barang Masuk</li>
@endsection

@section('page_actions')
<a href="{{ route('stock.inbounds.create') }}" class="btn btn-primary shadow">
    <i class="feather icon-plus mr-50"></i> Catat Barang Masuk Baru
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <form action="{{ route('stock.inbounds.index') }}" method="GET" class="row">
                    <div class="col-md-3 col-12 mb-1">
                        <input type="text" name="search" class="form-control" placeholder="Cari no. dokumen / supplier..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3 col-12 mb-1">
                        <select name="supplier_id" class="form-control">
                            <option value="">-- Semua Supplier --</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}" {{ request('supplier_id') == $sup->id ? 'selected' : '' }}>{{ $sup->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 col-12 mb-1">
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" placeholder="Dari Tgl">
                    </div>
                    <div class="col-md-2 col-12 mb-1">
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" placeholder="Sampai Tgl">
                    </div>
                    <div class="col-md-2 col-12 mb-1 d-flex">
                        <button type="submit" class="btn btn-primary btn-block mr-50"><i class="feather icon-filter"></i> Filter</button>
                        @if(request()->hasAny(['search', 'supplier_id', 'start_date', 'end_date']))
                            <a href="{{ route('stock.inbounds.index') }}" class="btn btn-outline-secondary"><i class="feather icon-rotate-ccw"></i></a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No. Dokumen</th>
                                <th>Tanggal</th>
                                <th>Supplier</th>
                                <th>Penerima (User)</th>
                                <th>Rincian Item</th>
                                <th class="text-right">Total Nilai</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inbounds as $inb)
                                <tr>
                                    <td>
                                        <a href="{{ route('stock.inbounds.show', $inb->id) }}" class="font-weight-bold text-primary">
                                            {{ $inb->document_number }}
                                        </a>
                                    </td>
                                    <td>{{ $inb->date->translatedFormat('d M Y') }}</td>
                                    <td>
                                        <div class="font-weight-bold">{{ $inb->supplier->name }}</div>
                                        <small class="text-muted">{{ $inb->supplier->contact_person }}</small>
                                    </td>
                                    <td>{{ $inb->user->name }}</td>
                                    <td>
                                        <span class="badge badge-light-primary">{{ $inb->items->count() }} Macam Item</span>
                                        <small class="d-block text-muted">
                                            {{ $inb->items->take(2)->map(fn($i) => $i->item->name . ' (' . (int)$i->quantity . ')')->implode(', ') }}
                                            @if($inb->items->count() > 2) ... @endif
                                        </small>
                                    </td>
                                    <td class="text-right font-weight-bold">
                                        Rp {{ number_format($inb->total_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('stock.inbounds.show', $inb->id) }}" class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                            <i class="feather icon-eye"></i>
                                        </a>
                                        <a href="{{ route('stock.inbounds.pdf', $inb->id) }}" class="btn btn-sm btn-outline-danger" title="Download PDF" target="_blank">
                                            <i class="feather icon-printer"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        Belum ada dokumen barang masuk tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($inbounds->hasPages())
                <div class="card-footer">
                    {{ $inbounds->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
