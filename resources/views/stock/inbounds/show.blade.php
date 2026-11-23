@extends('layouts.app')

@section('title', 'Detail Inbound ' . $inbound->document_number)
@section('page_title', 'Detail Barang Masuk')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('stock.inbounds.index') }}">Barang Masuk</a></li>
<li class="breadcrumb-item active">{{ $inbound->document_number }}</li>
@endsection

@section('page_actions')
<a href="{{ route('stock.inbounds.pdf', $inbound->id) }}" class="btn btn-outline-danger shadow-sm mr-50" target="_blank">
    <i class="feather icon-printer mr-50"></i> Cetak Dokumen PDF
</a>
<a href="{{ route('stock.inbounds.index') }}" class="btn btn-outline-secondary">
    <i class="feather icon-arrow-left mr-50"></i> Kembali
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <!-- Header Document Info -->
                <div class="row mb-2">
                    <div class="col-md-6 col-12">
                        <h4 class="text-primary font-weight-bold mb-1">
                            <i class="feather icon-package mr-50"></i> BUKTI PENERIMAAN BARANG
                        </h4>
                        <div class="font-small-3">
                            <p class="mb-25"><strong>No. Dokumen:</strong> <span class="badge badge-light-primary font-medium-1">{{ $inbound->document_number }}</span></p>
                            <p class="mb-25"><strong>Tanggal Diterima:</strong> {{ $inbound->date->translatedFormat('d F Y') }}</p>
                            <p class="mb-25"><strong>Petugas Penerima:</strong> {{ $inbound->user->name }}</p>
                            @if($inbound->notes)
                                <p class="mb-0 text-muted"><strong>Catatan:</strong> {{ $inbound->notes }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6 col-12 text-md-right mt-2 mt-md-0">
                        <h5 class="font-weight-bold text-dark mb-1">Data Supplier / Vendor:</h5>
                        <h4 class="font-weight-bold text-primary mb-25">{{ $inbound->supplier->name }}</h4>
                        <p class="mb-25 text-muted">{{ $inbound->supplier->contact_person }} ({{ $inbound->supplier->phone ?? '-' }})</p>
                        <p class="mb-0 text-muted">{{ $inbound->supplier->address ?? '-' }}</p>
                    </div>
                </div>

                <!-- Items Table -->
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th class="text-right">Jumlah Masuk</th>
                                <th>Lokasi Simpan / Rak</th>
                                <th class="text-right">Harga Satuan</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($inbound->items as $idx => $line)
                                <tr>
                                    <td class="text-center">{{ $idx + 1 }}</td>
                                    <td><span class="badge badge-light font-weight-bold">{{ $line->item->code }}</span></td>
                                    <td class="font-weight-bold">{{ $line->item->name }}</td>
                                    <td class="text-right font-weight-bold font-medium-1 text-success">
                                        + {{ number_format($line->quantity, 0, ',', '.') }} {{ $line->item->unit->name }}
                                    </td>
                                    <td>
                                        <small><i class="feather icon-map-pin mr-25"></i> {{ $line->location?->full_location ?? $line->item->location?->full_location ?? '-' }}</small>
                                    </td>
                                    <td class="text-right">Rp {{ number_format($line->unit_price, 0, ',', '.') }}</td>
                                    <td class="text-right font-weight-bold">Rp {{ number_format($line->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-light font-weight-bold">
                                <td colspan="6" class="text-right font-medium-1">TOTAL NILAI PEMBELIAN:</td>
                                <td class="text-right font-medium-2 text-primary">Rp {{ number_format($inbound->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Footer Signatures preview -->
                <div class="row mt-4 pt-2 text-center">
                    <div class="col-6">
                        <p class="text-muted mb-4">Pengirim / Vendor,</p>
                        <p class="font-weight-bold mb-0"><u>{{ $inbound->supplier->contact_person ?? 'Perwakilan Supplier' }}</u></p>
                        <small class="text-muted">{{ $inbound->supplier->name }}</small>
                    </div>
                    <div class="col-6">
                        <p class="text-muted mb-4">Petugas Gudang Penerima,</p>
                        <p class="font-weight-bold mb-0"><u>{{ $inbound->user->name }}</u></p>
                        <small class="text-muted">{{ $inbound->user->role_label }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
