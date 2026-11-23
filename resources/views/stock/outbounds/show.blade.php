@extends('layouts.app')

@section('title', 'Detail Outbound ' . $outbound->document_number)
@section('page_title', 'Detail Surat Jalan Keluar')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('stock.outbounds.index') }}">Barang Keluar</a></li>
<li class="breadcrumb-item active">{{ $outbound->document_number }}</li>
@endsection

@section('page_actions')
<a href="{{ route('stock.outbounds.pdf', $outbound->id) }}" class="btn btn-outline-danger shadow-sm mr-50" target="_blank">
    <i class="feather icon-printer mr-50"></i> Cetak Surat Jalan PDF
</a>
<a href="{{ route('stock.outbounds.index') }}" class="btn btn-outline-secondary">
    <i class="feather icon-arrow-left mr-50"></i> Kembali
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <!-- Header Info -->
                <div class="row mb-2">
                    <div class="col-md-6 col-12">
                        <h4 class="text-primary font-weight-bold mb-1">
                            <i class="feather icon-truck mr-50"></i> SURAT JALAN PENGELUARAN BARANG
                        </h4>
                        <div class="font-small-3">
                            <p class="mb-25"><strong>No. Dokumen:</strong> <span class="badge badge-light-primary font-medium-1">{{ $outbound->document_number }}</span></p>
                            <p class="mb-25"><strong>Tanggal Keluar:</strong> {{ $outbound->date->translatedFormat('d F Y') }}</p>
                            <p class="mb-25"><strong>Petugas Gudang:</strong> {{ $outbound->user->name }}</p>
                            @if($outbound->itemRequest)
                                <p class="mb-25"><strong>Ref. Permintaan:</strong> <a href="{{ route('stock.requests.show', $outbound->itemRequest->id) }}">{{ $outbound->itemRequest->request_number }}</a></p>
                            @endif
                            @if($outbound->notes)
                                <p class="mb-0 text-muted"><strong>Catatan:</strong> {{ $outbound->notes }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6 col-12 text-md-right mt-2 mt-md-0">
                        <h5 class="font-weight-bold text-dark mb-1">Penerima Barang:</h5>
                        <h4 class="font-weight-bold text-primary mb-25">{{ $outbound->recipient?->name ?? 'Internal / Staf' }}</h4>
                        <p class="mb-25 text-muted">{{ $outbound->recipient?->department?->name ?? 'Divisi Umum' }}</p>
                        <p class="mb-0 text-muted">{{ $outbound->recipient?->email ?? '-' }}</p>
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
                                <th>Lokasi / Rak Asal</th>
                                <th class="text-right">Jumlah Keluar</th>
                                <th>Catatan Item</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($outbound->items as $idx => $line)
                                <tr>
                                    <td class="text-center">{{ $idx + 1 }}</td>
                                    <td><span class="badge badge-light font-weight-bold">{{ $line->item->code }}</span></td>
                                    <td class="font-weight-bold">{{ $line->item->name }}</td>
                                    <td><small><i class="feather icon-map-pin mr-25"></i> {{ $line->item->location?->full_location ?? 'Gudang Utama' }}</small></td>
                                    <td class="text-right font-weight-bold font-medium-1 text-danger">
                                        - {{ number_format($line->quantity, 0, ',', '.') }} {{ $line->item->unit->name }}
                                    </td>
                                    <td>{{ $line->notes ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Footer Signatures -->
                <div class="row mt-4 pt-2 text-center">
                    <div class="col-6">
                        <p class="text-muted mb-4">Petugas Gudang Pengirim,</p>
                        <p class="font-weight-bold mb-0"><u>{{ $outbound->user->name }}</u></p>
                        <small class="text-muted">{{ $outbound->user->role_label }}</small>
                    </div>
                    <div class="col-6">
                        <p class="text-muted mb-4">Penerima Barang,</p>
                        <p class="font-weight-bold mb-0"><u>{{ $outbound->recipient?->name ?? '..................................' }}</u></p>
                        <small class="text-muted">{{ $outbound->recipient?->department?->name ?? 'Pemohon' }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
