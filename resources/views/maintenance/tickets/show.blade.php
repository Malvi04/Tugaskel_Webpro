@extends('layouts.app')

@section('title', 'Detail Tiket ' . $ticket->ticket_number)
@section('page_title', 'Detail Tiket Perbaikan')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('maintenance.tickets.index') }}">Tiket Perbaikan</a></li>
<li class="breadcrumb-item active">{{ $ticket->ticket_number }}</li>
@endsection

@section('page_actions')
@can('can-manage-maintenance')
    @if(!in_array($ticket->status, ['Selesai', 'Tidak Dapat Diperbaiki']))
        <a href="{{ route('maintenance.tickets.edit', $ticket->id) }}" class="btn btn-primary shadow mr-50">
            <i class="feather icon-edit mr-50"></i> Update Hasil Diagnosa & Perbaikan
        </a>
    @endif
    @if($ticket->disposal_recommended || $ticket->status === 'Tidak Dapat Diperbaiki')
        <a href="{{ route('maintenance.disposals.create', ['asset_id' => $ticket->asset_id]) }}" class="btn btn-danger shadow mr-50">
            <i class="feather icon-trash-2 mr-50"></i> Buat Usulan Disposal
        </a>
    @endif
@endcan
<a href="{{ route('maintenance.tickets.index') }}" class="btn btn-outline-secondary">
    <i class="feather icon-arrow-left mr-50"></i> Kembali
</a>
@endsection

@section('content')
<div class="row">
    <!-- Main Ticket Info -->
    <div class="col-lg-8 col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title font-weight-bold text-primary">
                    <i class="feather icon-tool mr-50"></i> {{ $ticket->ticket_number }}
                </h4>
                <span class="badge {{ $ticket->status_badge_class }} font-small-3 p-50">{{ $ticket->status }}</span>
            </div>

            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-6 col-12">
                        <small class="text-muted d-block font-weight-bold">Teknisi yang Menangani:</small>
                        <h5 class="font-weight-bold mb-25">{{ $ticket->technician?->name ?? 'Belum Ditugaskan' }}</h5>
                        <p class="mb-0 text-muted">{{ $ticket->technician?->role_label ?? '-' }} &bull; {{ $ticket->technician?->phone ?? '-' }}</p>
                    </div>
                    <div class="col-md-6 col-12 mt-2 mt-md-0">
                        <small class="text-muted d-block font-weight-bold">Waktu Pengerjaan:</small>
                        <p class="mb-25"><strong>Tgl Mulai:</strong> {{ $ticket->start_date?->translatedFormat('d F Y') ?? '-' }}</p>
                        <p class="mb-0"><strong>Tgl Selesai:</strong> {{ $ticket->end_date?->translatedFormat('d F Y') ?? '-' }}</p>
                    </div>
                </div>

                <!-- Diagnosis & Action Taken Box -->
                <div class="bg-light p-2 rounded mb-3">
                    <h6 class="font-weight-bold text-dark mb-1">Hasil Diagnosa Kerusakan:</h6>
                    <p class="mb-2 text-dark">{{ $ticket->diagnosis ?? 'Belum ada catatan diagnosa teknisi.' }}</p>

                    <h6 class="font-weight-bold text-dark mb-1">Tindakan / Solusi Perbaikan yang Dilakukan:</h6>
                    <p class="mb-0 text-dark">{{ $ticket->action_taken ?? 'Belum ada catatan tindakan teknisi.' }}</p>
                </div>

                <!-- Parts Used Table -->
                <h6 class="font-weight-bold mb-1">Suku Cadang yang Dipakai (Mengurangi Stok Gudang):</h6>
                <div class="table-responsive mb-3">
                    <table class="table table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th>
                                <th>Nama Suku Cadang</th>
                                <th class="text-right">Qty</th>
                                <th class="text-right">Harga Satuan</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ticket->parts as $idx => $part)
                                <tr>
                                    <td class="text-center">{{ $idx + 1 }}</td>
                                    <td><span class="badge badge-light font-weight-bold">{{ $part->item->code }}</span></td>
                                    <td class="font-weight-bold">{{ $part->item->name }}</td>
                                    <td class="text-right font-weight-bold">{{ number_format($part->quantity, 0, ',', '.') }} {{ $part->item->unit->name }}</td>
                                    <td class="text-right">Rp {{ number_format($part->unit_price, 0, ',', '.') }}</td>
                                    <td class="text-right font-weight-bold">Rp {{ number_format($part->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-2 text-muted">Tidak ada pemakaian suku cadang gudang pada tiket ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="bg-light font-weight-bold">
                                <td colspan="5" class="text-right">TOTAL BIAYA PERBAIKAN:</td>
                                <td class="text-right text-primary font-medium-1">Rp {{ number_format($ticket->total_cost, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if($ticket->disposal_recommended)
                    <div class="alert alert-danger mb-0">
                        <h6 class="font-weight-bold mb-50"><i class="feather icon-alert-triangle mr-25"></i> Rekomendasi Teknisi: Aset Diusulkan untuk Disposal</h6>
                        <p class="mb-0 font-small-3">{{ $ticket->disposal_reason ?? 'Aset mengalami kerusakan berat dan dinilai tidak ekonomis untuk diperbaiki.' }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Asset & Source Report Side Card -->
    <div class="col-lg-4 col-12">
        <div class="card mb-2">
            <div class="card-header">
                <h5 class="card-title font-weight-bold"><i class="feather icon-cpu mr-25 text-primary"></i> Aset yang Diperbaiki</h5>
            </div>
            <div class="card-body text-center">
                @if($ticket->asset->photo_path)
                    <img src="{{ asset('storage/' . $ticket->asset->photo_path) }}" class="rounded mb-1" style="height: 100px; object-fit: cover;">
                @endif
                <h5 class="font-weight-bold mb-25"><a href="{{ route('assets.show', $ticket->asset->id) }}">{{ $ticket->asset->name }}</a></h5>
                <span class="badge badge-light-primary mb-1">{{ $ticket->asset->asset_code }}</span>

                <table class="table table-sm table-borderless text-left font-small-3 mt-1">
                    <tr>
                        <td class="text-muted">Kategori:</td>
                        <td class="font-weight-bold">{{ $ticket->asset->category->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status Aset:</td>
                        <td><span class="badge {{ $ticket->asset->status_badge_class }}">{{ $ticket->asset->status }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Nilai Perolehan:</td>
                        <td>Rp {{ number_format($ticket->asset->acquisition_value, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        @if($ticket->damageReport)
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title font-weight-bold text-danger"><i class="feather icon-alert-circle mr-25"></i> Laporan Kerusakan Terkait</h5>
                </div>
                <div class="card-body font-small-3">
                    <p class="mb-25"><strong>No:</strong> <a href="{{ route('maintenance.damage-reports.show', $ticket->damageReport->id) }}">{{ $ticket->damageReport->report_number }}</a></p>
                    <p class="mb-25"><strong>Pelapor:</strong> {{ $ticket->damageReport->reporter->name }}</p>
                    <p class="mb-25"><strong>Urgensi:</strong> <span class="badge {{ $ticket->damageReport->urgency_badge_class }}">{{ $ticket->damageReport->urgency }}</span></p>
                    <p class="mb-0 text-muted"><strong>Uraian:</strong> {{ Str::limit($ticket->damageReport->description, 60) }}</p>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
