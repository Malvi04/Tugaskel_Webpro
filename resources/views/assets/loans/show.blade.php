@extends('layouts.app')

@section('title', 'Detail Peminjaman ' . $loan->loan_number)
@section('page_title', 'Detail Peminjaman Aset')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('assets.loans.index') }}">Peminjaman</a></li>
<li class="breadcrumb-item active">{{ $loan->loan_number }}</li>
@endsection

@section('page_actions')
<a href="{{ route('assets.loans.index') }}" class="btn btn-outline-secondary">
    <i class="feather icon-arrow-left mr-50"></i> Kembali
</a>
@endsection

@section('content')
<div class="row">
    <!-- Main Info -->
    <div class="col-lg-8 col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title font-weight-bold text-primary">
                    <i class="feather icon-file-text mr-50"></i> {{ $loan->loan_number }}
                </h4>
                <span class="badge {{ $loan->status_badge_class }} font-small-3 p-50">{{ $loan->status }}</span>
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-6 col-12">
                        <h6 class="text-muted font-small-3 mb-25">Informasi Peminjam:</h6>
                        <h5 class="font-weight-bold mb-25">{{ $loan->user->name }}</h5>
                        <p class="mb-25 text-muted">{{ $loan->department?->name ?? 'Divisi Umum' }}</p>
                        <p class="mb-0 text-muted"><i class="feather icon-phone mr-25"></i> {{ $loan->user->phone ?? '-' }}</p>
                    </div>
                    <div class="col-md-6 col-12 mt-2 mt-md-0">
                        <h6 class="text-muted font-small-3 mb-25">Periode Peminjaman:</h6>
                        <p class="mb-25"><strong>Tgl Pinjam:</strong> {{ $loan->loan_date->translatedFormat('d F Y') }}</p>
                        <p class="mb-25"><strong>Rencana Kembali:</strong> {{ $loan->expected_return_date->translatedFormat('d F Y') }}</p>
                        @if($loan->actual_return_date)
                            <p class="mb-0 text-success"><strong>Tgl Dikembalikan:</strong> {{ $loan->actual_return_date->translatedFormat('d F Y') }}</p>
                        @elseif($loan->isOverdue())
                            <p class="mb-0 text-danger font-weight-bold"><i class="feather icon-alert-triangle mr-25"></i> Terlambat Kembali</p>
                        @endif
                    </div>
                </div>

                <div class="bg-light p-1 rounded mb-2">
                    <h6 class="font-weight-bold text-dark mb-50">Tujuan & Keperluan:</h6>
                    <p class="mb-25">{{ $loan->purpose }}</p>
                    @if($loan->notes)
                        <p class="mb-0 text-muted font-small-3"><strong>Catatan:</strong> {{ $loan->notes }}</p>
                    @endif
                </div>

                <!-- Asset Detail Card Inside -->
                <h6 class="font-weight-bold mb-1">Aset yang Dipinjam:</h6>
                <div class="d-flex align-items-center p-1 border rounded mb-2">
                    @if($loan->asset->photo_path)
                        <img src="{{ asset('storage/' . $loan->asset->photo_path) }}" class="rounded mr-2" style="width: 80px; height: 80px; object-fit: cover;">
                    @else
                        <div class="bg-light rounded mr-2 d-flex align-items-center justify-content-center text-muted" style="width: 80px; height: 80px;">
                            <i class="feather icon-image font-large-1"></i>
                        </div>
                    @endif
                    <div>
                        <h5 class="font-weight-bold mb-25">
                            <a href="{{ route('assets.show', $loan->asset->id) }}" class="text-primary">{{ $loan->asset->name }}</a>
                        </h5>
                        <div class="mb-25">
                            <span class="badge badge-light-primary">{{ $loan->asset->asset_code }}</span>
                            <span class="badge badge-light-info">{{ $loan->asset->category->name }}</span>
                        </div>
                        <small class="text-muted">Merek: {{ $loan->asset->brand_model ?? '-' }} &bull; S/N: {{ $loan->asset->serial_number ?? '-' }} &bull; Kondisi: {{ $loan->asset->condition }}</small>
                    </div>
                </div>

                <!-- Handover Document Link if exists -->
                @php
                    $handoverDocs = \App\Models\HandoverDocument::where('reference_id', $loan->id)->get();
                @endphp
                @if($handoverDocs->isNotEmpty())
                    <h6 class="font-weight-bold mb-1">Berita Acara Terbit:</h6>
                    <ul class="list-group mb-2">
                        @foreach($handoverDocs as $doc)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge badge-light-primary font-weight-bold mr-50">{{ $doc->document_number }}</span>
                                    <strong>Berita Acara {{ $doc->type_label }}</strong>
                                    <small class="d-block text-muted">{{ $doc->date->translatedFormat('d M Y') }} &bull; Diserahkan oleh: {{ $doc->handedBy->name }} &bull; Diterima: {{ $doc->receivedBy->name }}</small>
                                </div>
                                <a href="{{ route('assets.handovers.pdf', $doc->id) }}" class="btn btn-sm btn-outline-danger" target="_blank">
                                    <i class="feather icon-printer mr-25"></i> Cetak BA (PDF)
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column: Process & Actions -->
    <div class="col-lg-4 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="feather icon-check-circle mr-50 text-primary"></i> Aksi Transaksi</h4>
            </div>
            <div class="card-body">
                @can('admin')
                    @if($loan->status === 'Diajukan')
                        <div class="alert alert-warning py-50 mb-2">
                            Peminjaman menunggu persetujuan Admin Gudang.
                        </div>

                        <form action="{{ route('assets.loans.approve', $loan->id) }}" method="POST" class="mb-1">
                            @csrf
                            <button type="submit" class="btn btn-success btn-block" onclick="return confirm('Setujui pengajuan peminjaman ini?')">
                                <i class="feather icon-check mr-50"></i> Setujui Peminjaman
                            </button>
                        </form>

                        <button type="button" class="btn btn-outline-danger btn-block" data-toggle="modal" data-target="#modalRejectLoan">
                            <i class="feather icon-x mr-50"></i> Tolak Peminjaman
                        </button>

                    @elseif($loan->status === 'Disetujui')
                        <div class="alert alert-info py-50 mb-2">
                            Aset telah disetujui. Lakukan serah terima fisik barang kepada peminjam.
                        </div>

                        <form action="{{ route('assets.loans.handover', $loan->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-block shadow" onclick="return confirm('Proses serah terima fisik aset? Sistem akan menerbitkan Berita Acara resmi.')">
                                <i class="feather icon-share mr-50"></i> Serah Terima & Buat Berita Acara
                            </button>
                        </form>

                    @elseif($loan->status === 'Dipinjam')
                        <div class="alert alert-primary py-50 mb-2">
                            Aset saat ini sedang dalam masa peminjaman.
                        </div>

                        <button type="button" class="btn btn-success btn-block shadow" data-toggle="modal" data-target="#modalReturnLoan">
                            <i class="feather icon-check-circle mr-50"></i> Verifikasi Pengembalian Aset
                        </button>
                    @else
                        <div class="alert alert-light text-center py-1">
                            Transaksi peminjaman ini berstatus <strong>{{ $loan->status }}</strong>.
                        </div>
                    @endif
                @else
                    <div class="alert alert-light text-center py-2">
                        Status saat ini:<br>
                        <h4 class="font-weight-bold mt-50">{{ $loan->status }}</h4>
                    </div>
                @endcan

                <!-- Audit info -->
                <div class="border-top pt-2 mt-2 font-small-2 text-muted">
                    <p class="mb-25">Diajukan: {{ $loan->created_at->translatedFormat('d M Y, H:i') }}</p>
                    @if($loan->approved_by)
                        <p class="mb-25">Disetujui: {{ $loan->approver?->name }} ({{ $loan->approved_at?->translatedFormat('d M Y') }})</p>
                    @endif
                    @if($loan->handover_by)
                        <p class="mb-25">Diserahterimakan: {{ $loan->handoverBy?->name }}</p>
                    @endif
                    @if($loan->return_verified_by)
                        <p class="mb-0">Diverifikasi Kembali: {{ $loan->returnVerifiedBy?->name }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Reject Loan -->
<div class="modal fade" id="modalRejectLoan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger white">
                <h5 class="modal-title white">Tolak Pengajuan Peminjaman</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('assets.loans.reject', $loan->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="notes" class="form-control" rows="3" required placeholder="Jelaskan alasan penolakan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Return Loan -->
<div class="modal fade" id="modalReturnLoan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success white">
                <h5 class="modal-title white">Verifikasi Pengembalian Aset</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('assets.loans.return', $loan->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kondisi Aset Saat Dikembalikan <span class="text-danger">*</span></label>
                        <select name="condition" class="form-control" required>
                            <option value="Baik" {{ $loan->asset->condition == 'Baik' ? 'selected' : '' }}>Baik (Normal & Lengkap)</option>
                            <option value="Rusak Ringan" {{ $loan->asset->condition == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan (Ada cacat/keluhan)</option>
                            <option value="Rusak Berat" {{ $loan->asset->condition == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat (Tidak berfungsi)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Catatan Pengembalian (Opsional)</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Kondisi aksesoris, kelengkapan, dll..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Proses Pengembalian & Cetak BA</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
