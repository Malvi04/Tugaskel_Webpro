@extends('layouts.app')

@section('title', 'Berita Acara ' . $handover->document_number)
@section('page_title', 'Dokumen Berita Acara')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('assets.handovers.index') }}">Berita Acara</a></li>
<li class="breadcrumb-item active">{{ $handover->document_number }}</li>
@endsection

@section('page_actions')
<a href="{{ route('assets.handovers.pdf', $handover->id) }}" class="btn btn-outline-danger shadow-sm mr-50" target="_blank">
    <i class="feather icon-printer mr-50"></i> Cetak Berita Acara (PDF)
</a>
<a href="{{ route('assets.handovers.index') }}" class="btn btn-outline-secondary">
    <i class="feather icon-arrow-left mr-50"></i> Kembali
</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9 col-12">
        <div class="card p-3">
            <div class="border-bottom pb-2 mb-2 text-center">
                <h6 class="text-uppercase text-muted font-weight-bold mb-50" style="letter-spacing: 1.5px;">SITOK LOGISTIK & OPERASIONAL</h6>
                <h3 class="font-weight-bold text-primary mb-0">BERITA ACARA {{ strtoupper($handover->type_label) }}</h3>
                <div class="badge badge-light-primary font-medium-1 mt-50">Nomor: {{ $handover->document_number }}</div>
            </div>

            <div class="mb-3 font-medium-1">
                <p>Pada hari ini <strong>{{ $handover->date->translatedFormat('l, d F Y') }}</strong>, telah dilakukan serah terima / mutasi fisik aset operasional dengan rincian pihak sebagai berikut:</p>
            </div>

            <!-- Two Parties Box -->
            <div class="row mb-3">
                <div class="col-md-6 col-12 mb-1">
                    <div class="p-2 border rounded bg-light">
                        <h6 class="font-weight-bold text-dark mb-1">PIHAK PERTAMA (Yang Menyerahkan):</h6>
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td class="text-muted" style="width: 35%;">Nama:</td>
                                <td class="font-weight-bold">{{ $handover->handedBy->name }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Jabatan / Role:</td>
                                <td>{{ $handover->handedBy->role_label }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Departemen:</td>
                                <td>{{ $handover->handedBy->department?->name ?? 'Gudang' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="col-md-6 col-12 mb-1">
                    <div class="p-2 border rounded bg-light">
                        <h6 class="font-weight-bold text-dark mb-1">PIHAK KEDUA (Yang Menerima):</h6>
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td class="text-muted" style="width: 35%;">Nama:</td>
                                <td class="font-weight-bold">{{ $handover->receivedBy->name }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Jabatan / Role:</td>
                                <td>{{ $handover->receivedBy->role_label }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Departemen:</td>
                                <td>{{ $handover->receivedBy->department?->name ?? 'Internal' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Asset Details Box -->
            @if($reference && $reference->asset)
                <h5 class="font-weight-bold text-primary mb-1">Objek Aset yang Diserahterimakan:</h5>
                <div class="table-responsive mb-3">
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>Kode Aset</th>
                                <th>Nama Aset</th>
                                <th>Kategori</th>
                                <th>Merek / Model</th>
                                <th>Nomor Seri</th>
                                <th>Kondisi Fisik</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="font-weight-bold"><a href="{{ route('assets.show', $reference->asset->id) }}">{{ $reference->asset->asset_code }}</a></td>
                                <td class="font-weight-bold">{{ $reference->asset->name }}</td>
                                <td>{{ $reference->asset->category->name }}</td>
                                <td>{{ $reference->asset->brand_model ?? '-' }}</td>
                                <td>{{ $reference->asset->serial_number ?? '-' }}</td>
                                <td><span class="badge badge-success">{{ $reference->asset->condition }}</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="mb-4">
                <p><strong>Catatan Tambahan:</strong> {{ $handover->notes ?? 'Aset diserahkan dalam keadaan baik dan telah diverifikasi bersama.' }}</p>
                <p class="font-small-3 text-muted">Demikian Berita Acara ini dibuat dengan sebenarnya dan ditandatangani oleh kedua belah pihak untuk dipergunakan sebagaimana mestinya.</p>
            </div>

            <!-- Signatures -->
            <div class="row text-center mt-3 pt-2 border-top">
                <div class="col-6">
                    <p class="text-muted mb-5">Yang Menyerahkan,</p>
                    <p class="font-weight-bold mb-0"><u>{{ $handover->handedBy->name }}</u></p>
                    <small class="text-muted">{{ $handover->handedBy->role_label }}</small>
                </div>
                <div class="col-6">
                    <p class="text-muted mb-5">Yang Menerima,</p>
                    <p class="font-weight-bold mb-0"><u>{{ $handover->receivedBy->name }}</u></p>
                    <small class="text-muted">{{ $handover->receivedBy->role_label }}</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
