@extends('layouts.app')

@section('title', 'Detail Permintaan ' . $itemRequest->request_number)
@section('page_title', 'Detail Permintaan Barang')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('stock.requests.index') }}">Permintaan Barang</a></li>
<li class="breadcrumb-item active">{{ $itemRequest->request_number }}</li>
@endsection

@section('page_actions')
<a href="{{ route('stock.requests.index') }}" class="btn btn-outline-secondary">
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
                    <div class="col-md-7 col-12">
                        <div class="d-flex align-items-center mb-1">
                            <h4 class="font-weight-bold text-primary mb-0 mr-1">{{ $itemRequest->request_number }}</h4>
                            <span class="badge {{ $itemRequest->status_badge_class }}">{{ $itemRequest->status_label }}</span>
                        </div>
                        <p class="mb-25"><strong>Pemohon:</strong> {{ $itemRequest->user->name }} ({{ $itemRequest->user->role_label }})</p>
                        <p class="mb-25"><strong>Departemen:</strong> {{ $itemRequest->department?->name ?? '-' }}</p>
                        <p class="mb-25"><strong>Tgl Pengajuan:</strong> {{ $itemRequest->created_at->translatedFormat('d F Y, H:i') }}</p>
                        <p class="mb-0"><strong>Tgl Dibutuhkan:</strong> {{ $itemRequest->requested_date->translatedFormat('d F Y') }}</p>
                    </div>

                    <div class="col-md-5 col-12 mt-2 mt-md-0">
                        <div class="bg-light p-1 rounded">
                            <h6 class="font-weight-bold mb-1">Keperluan & Alasan:</h6>
                            <p class="mb-25 font-weight-bold text-dark">{{ $itemRequest->purpose }}</p>
                            @if($itemRequest->reason)
                                <p class="mb-0 text-muted font-small-3">{{ $itemRequest->reason }}</p>
                            @endif

                            @if($itemRequest->status === 'rejected')
                                <div class="alert alert-danger mt-1 mb-0 py-50">
                                    <strong>Alasan Penolakan:</strong> {{ $itemRequest->rejection_reason }}
                                </div>
                            @elseif($itemRequest->status === 'completed' && $itemRequest->outbound)
                                <div class="alert alert-success mt-1 mb-0 py-50">
                                    <i class="feather icon-check mr-25"></i> Barang telah diserahkan melalui
                                    <a href="{{ route('stock.outbounds.show', $itemRequest->outbound->id) }}" class="font-weight-bold alert-link">
                                        Surat Jalan Outbound #{{ $itemRequest->outbound->document_number }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Items Breakdown -->
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th class="text-right">Qty Diminta</th>
                                <th class="text-right">Qty Disetujui</th>
                                <th>Catatan Item</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($itemRequest->lines as $idx => $line)
                                <tr>
                                    <td class="text-center">{{ $idx + 1 }}</td>
                                    <td><span class="badge badge-light font-weight-bold">{{ $line->item->code }}</span></td>
                                    <td class="font-weight-bold">{{ $line->item->name }}</td>
                                    <td class="text-right font-weight-bold font-medium-1">
                                        {{ number_format($line->quantity_requested, 0, ',', '.') }} {{ $line->item->unit->name }}
                                    </td>
                                    <td class="text-right font-weight-bold font-medium-1 text-primary">
                                        @if($itemRequest->status === 'completed')
                                            {{ number_format($line->quantity_approved, 0, ',', '.') }} {{ $line->item->unit->name }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $line->notes ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($itemRequest->verified_by)
                    <div class="mt-2 text-muted font-small-3">
                        <i class="feather icon-shield mr-25"></i> Diverifikasi oleh: <strong>{{ $itemRequest->verifier?->name }}</strong> pada {{ $itemRequest->verified_at?->translatedFormat('d M Y, H:i') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
