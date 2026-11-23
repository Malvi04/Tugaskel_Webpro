@extends('layouts.app')

@section('title', 'Verifikasi Permintaan Barang')
@section('page_title', 'Antrean Verifikasi Permintaan Barang')

@section('breadcrumb')
<li class="breadcrumb-item">Modul Stok</li>
<li class="breadcrumb-item active">Verifikasi Permintaan</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h4 class="card-title"><i class="feather icon-check-circle mr-1 text-primary"></i> Daftar Permintaan Menunggu Verifikasi</h4>
                <div class="btn-group">
                    <a href="{{ route('stock.requests.verification') }}" class="btn btn-sm btn-outline-primary {{ !request('status') ? 'active' : '' }}">Semua Pending</a>
                    <a href="{{ route('stock.requests.verification', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-warning {{ request('status') == 'pending' ? 'active' : '' }}">Baru</a>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No. Permintaan</th>
                                <th>Pemohon</th>
                                <th>Departemen</th>
                                <th>Keperluan</th>
                                <th>Item Diminta & Cek Stok Gudang</th>
                                <th>Tgl Butuh</th>
                                <th class="text-right">Aksi Verifikasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($requests as $req)
                                <tr>
                                    <td>
                                        <div class="font-weight-bold text-primary">{{ $req->request_number }}</div>
                                        <small class="text-muted">{{ $req->created_at->translatedFormat('d M Y, H:i') }}</small>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">{{ $req->user->name }}</div>
                                        <span class="badge badge-sm badge-light-primary">{{ $req->user->role_label }}</span>
                                    </td>
                                    <td>{{ $req->department?->name ?? '-' }}</td>
                                    <td>
                                        <div class="font-weight-bold">{{ $req->purpose }}</div>
                                        @if($req->reason)<small class="text-muted">{{ $req->reason }}</small>@endif
                                    </td>
                                    <td>
                                        <ul class="list-unstyled mb-0 font-small-3">
                                            @foreach($req->lines as $line)
                                                @php
                                                    $isAvailable = $line->item->current_stock >= $line->quantity_requested;
                                                @endphp
                                                <li class="mb-25">
                                                    <strong>{{ $line->item->name }}</strong>:
                                                    Diminta <span class="badge badge-light-primary">{{ (int)$line->quantity_requested }} {{ $line->item->unit->name }}</span>
                                                    &bull; Stok Gudang:
                                                    <span class="badge {{ $isAvailable ? 'badge-success' : 'badge-danger' }}">
                                                        {{ (int)$line->item->current_stock }} {{ $line->item->unit->name }}
                                                    </span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td>{{ $req->requested_date->translatedFormat('d M Y') }}</td>
                                    <td class="text-right">
                                        <button type="button" class="btn btn-sm btn-primary shadow" data-toggle="modal" data-target="#modalVerify{{ $req->id }}">
                                            <i class="feather icon-check-square mr-25"></i> Proses Verifikasi
                                        </button>
                                    </td>
                                </tr>

                                <!-- Modal Verify Request -->
                                <div class="modal fade text-left" id="modalVerify{{ $req->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary white">
                                                <h5 class="modal-title white">Verifikasi Permintaan #{{ $req->request_number }}</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form action="{{ route('stock.requests.process-verification', $req->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-body">
                                                    <div class="alert alert-info py-50 mb-1">
                                                        <i class="feather icon-info mr-25"></i>
                                                        Pemohon: <strong>{{ $req->user->name }}</strong> ({{ $req->department?->name ?? 'Umum' }}) &bull; Keperluan: <strong>{{ $req->purpose }}</strong>
                                                    </div>

                                                    <h6 class="font-weight-bold mb-1">Tentukan Jumlah yang Disetujui (Outbound):</h6>
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered mb-1">
                                                            <thead class="thead-light font-small-3">
                                                                <tr>
                                                                    <th>Nama Barang</th>
                                                                    <th class="text-center">Stok Tersedia</th>
                                                                    <th class="text-center">Qty Diminta</th>
                                                                    <th style="width: 30%;">Qty Disetujui</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($req->lines as $line)
                                                                    <tr>
                                                                        <td>
                                                                            <strong>{{ $line->item->name }}</strong>
                                                                            <small class="d-block text-muted">{{ $line->item->code }}</small>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <span class="badge {{ $line->item->current_stock >= $line->quantity_requested ? 'badge-success' : 'badge-danger' }}">
                                                                                {{ number_format($line->item->current_stock, 0) }} {{ $line->item->unit->name }}
                                                                            </span>
                                                                        </td>
                                                                        <td class="text-center font-weight-bold">
                                                                            {{ number_format($line->quantity_requested, 0) }} {{ $line->item->unit->name }}
                                                                        </td>
                                                                        <td>
                                                                            <input type="number" step="0.01" min="0" max="{{ $line->item->current_stock }}"
                                                                                   name="lines[{{ $line->id }}][approved_quantity]"
                                                                                   class="form-control text-right font-weight-bold"
                                                                                   value="{{ min($line->quantity_requested, $line->item->current_stock) }}">
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <div class="form-group mb-1">
                                                        <label class="font-weight-bold">Pilihan Keputusan:</label>
                                                        <div class="d-flex" style="gap: 20px;">
                                                            <div class="custom-control custom-radio">
                                                                <input type="radio" id="actApprove{{ $req->id }}" name="action" value="approve" class="custom-control-input" checked onchange="toggleRejectReason({{ $req->id }}, false)">
                                                                <label class="custom-control-label text-success font-weight-bold" for="actApprove{{ $req->id }}">
                                                                    <i class="feather icon-check mr-25"></i> Setujui & Buat Outbound
                                                                </label>
                                                            </div>
                                                            <div class="custom-control custom-radio">
                                                                <input type="radio" id="actReject{{ $req->id }}" name="action" value="reject" class="custom-control-input" onchange="toggleRejectReason({{ $req->id }}, true)">
                                                                <label class="custom-control-label text-danger font-weight-bold" for="actReject{{ $req->id }}">
                                                                    <i class="feather icon-x mr-25"></i> Tolak Permintaan
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group mb-0 d-none" id="rejectBox{{ $req->id }}">
                                                        <label class="text-danger font-weight-bold">Alasan Penolakan <span class="text-danger">*</span></label>
                                                        <textarea name="rejection_reason" class="form-control" rows="2" placeholder="Tuliskan alasan penolakan..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Tutup</button>
                                                    <button type="submit" class="btn btn-primary shadow">Simpan & Proses Keputusan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="feather icon-check-circle font-large-1 text-success d-block mb-1"></i>
                                        Tidak ada permintaan barang yang menunggu verifikasi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($requests->hasPages())
                <div class="card-footer">
                    {{ $requests->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleRejectReason(id, isReject) {
        const box = document.getElementById(`rejectBox${id}`);
        if (isReject) {
            box.classList.remove('d-none');
        } else {
            box.classList.add('d-none');
        }
    }
</script>
@endpush
