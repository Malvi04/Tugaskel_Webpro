@extends('layouts.app')

@section('title', 'Detail Aset ' . $asset->asset_code)
@section('page_title', 'Detail & Siklus Hidup Aset')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('assets.index') }}">Aset</a></li>
<li class="breadcrumb-item active">{{ $asset->asset_code }}</li>
@endsection

@section('page_actions')
<div class="btn-group">
    @can('admin')
    <a href="{{ route('assets.qr-print', ['asset_ids' => $asset->id]) }}" class="btn btn-outline-secondary" target="_blank">
        <i class="feather icon-printer mr-50"></i> Cetak Label QR
    </a>
    <a href="{{ route('assets.transfers.create', ['asset_id' => $asset->id]) }}" class="btn btn-outline-primary">
        <i class="feather icon-repeat mr-50"></i> Mutasi Aset
    </a>
    <a href="{{ route('assets.edit', $asset->id) }}" class="btn btn-outline-info">
        <i class="feather icon-edit mr-50"></i> Edit
    </a>
    @endcan

    @if($asset->status === 'Tersedia')
    <a href="{{ route('assets.loans.create', ['asset_id' => $asset->id]) }}" class="btn btn-success shadow">
        <i class="feather icon-calendar mr-50"></i> Pinjam Aset
    </a>
    @endif

    @can('can-report-damage')
    <a href="{{ route('maintenance.damage-reports.create', ['asset_id' => $asset->id]) }}" class="btn btn-outline-danger">
        <i class="feather icon-alert-triangle mr-50"></i> Lapor Kerusakan
    </a>
    @endcan
</div>
@endsection

@section('content')
<div class="row">
    <!-- Left Column: Asset Card & QR -->
    <div class="col-lg-4 col-12">
        <div class="card">
            <div class="card-body text-center pb-1">
                @if($asset->photo_path)
                    <img src="{{ asset('storage/' . $asset->photo_path) }}" alt="{{ $asset->name }}" class="img-fluid rounded mb-1 shadow-sm" style="max-height: 220px; object-fit: cover; width: 100%;">
                @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted mb-1" style="height: 180px;">
                        <i class="feather icon-image font-large-2"></i>
                    </div>
                @endif

                <h4 class="font-weight-bold text-primary mb-25">{{ $asset->name }}</h4>
                <div class="mb-1">
                    <span class="badge badge-light-primary font-medium-1">{{ $asset->asset_code }}</span>
                </div>

                <div class="d-flex justify-content-center mb-1" style="gap: 10px;">
                    <span class="badge {{ $asset->status_badge_class }} p-50 font-small-3">
                        Status: {{ $asset->status }}
                    </span>
                    @php
                        $condClass = match($asset->condition) {
                            'Baik' => 'badge-success',
                            'Rusak Ringan' => 'badge-warning',
                            'Rusak Berat' => 'badge-danger',
                            default => 'badge-secondary',
                        };
                    @endphp
                    <span class="badge {{ $condClass }} p-50 font-small-3">
                        Kondisi: {{ $asset->condition }}
                    </span>
                </div>
            </div>

            <!-- QR Code Section -->
            <div class="card-body bg-light border-top border-bottom text-center py-2">
                <h6 class="font-weight-bold text-dark mb-1"><i class="feather icon-maximize mr-25"></i> QR Code Identitas Aset</h6>
                @if($asset->qr_path)
                    <div class="p-1 bg-white d-inline-block rounded shadow-sm border mb-1">
                        <img src="{{ asset('storage/' . $asset->qr_path) }}" alt="QR Code {{ $asset->asset_code }}" style="width: 140px; height: 140px;">
                    </div>
                    <div class="font-small-2 text-muted mb-1">Pindai kamera untuk membuka riwayat aset</div>
                    <div>
                        <a href="{{ asset('storage/' . $asset->qr_path) }}" download="QR-{{ $asset->asset_code }}.svg" class="btn btn-sm btn-outline-primary">
                            <i class="feather icon-download mr-25"></i> Unduh QR (SVG)
                        </a>
                    </div>
                @endif
            </div>

            <!-- Details Spec List -->
            <div class="card-body p-0">
                <ul class="list-group list-group-flush font-small-3">
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Kategori:</span>
                        <strong>{{ $asset->category->name }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Merek / Model:</span>
                        <strong>{{ $asset->brand_model ?? '-' }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Nomor Seri (S/N):</span>
                        <strong>{{ $asset->serial_number ?? '-' }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Lokasi Penempatan:</span>
                        <strong>{{ $asset->location?->full_location ?? '-' }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Departemen:</span>
                        <strong>{{ $asset->department?->name ?? 'Umum' }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Penanggung Jawab (PIC):</span>
                        <strong>{{ $asset->pic?->name ?? 'Tidak Ada' }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Tgl Perolehan:</span>
                        <strong>{{ $asset->acquisition_date?->translatedFormat('d F Y') ?? '-' }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Nilai Perolehan:</span>
                        <strong>Rp {{ number_format($asset->acquisition_value, 0, ',', '.') }}</strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Right Column: Timeline & Lifecycle History -->
    <div class="col-lg-8 col-12">
        <div class="card">
            <div class="card-header p-1">
                <ul class="nav nav-tabs card-header-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="tab-loans-tab" data-toggle="tab" href="#tab-loans" role="tab">
                            <i class="feather icon-calendar mr-25"></i> Peminjaman ({{ $asset->loans->count() }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-transfers-tab" data-toggle="tab" href="#tab-transfers" role="tab">
                            <i class="feather icon-repeat mr-25"></i> Mutasi ({{ $asset->transfers->count() }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-damage-tab" data-toggle="tab" href="#tab-damage" role="tab">
                            <i class="feather icon-alert-triangle mr-25"></i> Kerusakan ({{ $asset->damageReports->count() }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-maintenance-tab" data-toggle="tab" href="#tab-maintenance" role="tab">
                            <i class="feather icon-tool mr-25"></i> Perbaikan ({{ $asset->maintenanceTickets->count() }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-disposal-tab" data-toggle="tab" href="#tab-disposal" role="tab">
                            <i class="feather icon-trash-2 mr-25"></i> Disposal ({{ $asset->disposalProposals->count() }})
                        </a>
                    </li>
                </ul>
            </div>

            <div class="card-body p-0">
                <div class="tab-content p-2">

                    <!-- Tab 1: Peminjaman -->
                    <div class="tab-pane fade show active" id="tab-loans" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <h5 class="font-weight-bold mb-0">Riwayat Peminjaman Aset</h5>
                            @if($asset->status === 'Tersedia')
                                <a href="{{ route('assets.loans.create', ['asset_id' => $asset->id]) }}" class="btn btn-sm btn-primary">
                                    <i class="feather icon-plus mr-25"></i> Ajukan Pinjam
                                </a>
                            @endif
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>No. Peminjaman</th>
                                        <th>Peminjam</th>
                                        <th>Tgl Pinjam & Rencana Kembali</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($asset->loans as $loan)
                                        <tr>
                                            <td>
                                                <a href="{{ route('assets.loans.show', $loan->id) }}" class="font-weight-bold">
                                                    {{ $loan->loan_number }}
                                                </a>
                                            </td>
                                            <td>
                                                <strong>{{ $loan->user->name }}</strong>
                                                <small class="d-block text-muted">{{ $loan->department?->name ?? 'Umum' }}</small>
                                            </td>
                                            <td>
                                                <div>{{ $loan->loan_date->translatedFormat('d M Y') }} s/d {{ $loan->expected_return_date->translatedFormat('d M Y') }}</div>
                                                @if($loan->actual_return_date)
                                                    <small class="text-success"><i class="feather icon-check"></i> Kembali: {{ $loan->actual_return_date->translatedFormat('d M Y') }}</small>
                                                @elseif($loan->isOverdue())
                                                    <small class="text-danger font-weight-bold"><i class="feather icon-alert-circle"></i> Terlambat Kembali</small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge {{ $loan->status_badge_class }}">{{ $loan->status }}</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('assets.loans.show', $loan->id) }}" class="btn btn-sm btn-outline-info">
                                                    Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-3 text-muted">Belum ada riwayat peminjaman untuk aset ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab 2: Mutasi -->
                    <div class="tab-pane fade" id="tab-transfers" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <h5 class="font-weight-bold mb-0">Riwayat Mutasi Lokasi & PIC</h5>
                            @can('admin')
                            <a href="{{ route('assets.transfers.create', ['asset_id' => $asset->id]) }}" class="btn btn-sm btn-primary">
                                <i class="feather icon-plus mr-25"></i> Mutasi Baru
                            </a>
                            @endcan
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>No. Dokumen</th>
                                        <th>Tanggal</th>
                                        <th>Dari Lokasi &rarr; Ke Lokasi</th>
                                        <th>Dari PIC &rarr; Ke PIC</th>
                                        <th>Alasan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($asset->transfers as $trf)
                                        <tr>
                                            <td><span class="font-weight-bold">{{ $trf->transfer_number }}</span></td>
                                            <td>{{ $trf->transfer_date->translatedFormat('d M Y') }}</td>
                                            <td>
                                                <small class="text-muted">{{ $trf->fromLocation?->name ?? 'Awal' }}</small> &rarr;
                                                <strong>{{ $trf->toLocation?->name ?? 'Baru' }}</strong>
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $trf->fromUser?->name ?? '-' }}</small> &rarr;
                                                <strong>{{ $trf->toUser?->name ?? '-' }}</strong>
                                            </td>
                                            <td><small>{{ $trf->reason }}</small></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-3 text-muted">Belum ada riwayat mutasi penempatan untuk aset ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab 3: Kerusakan -->
                    <div class="tab-pane fade" id="tab-damage" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <h5 class="font-weight-bold mb-0">Laporan Kerusakan Aset</h5>
                            @can('can-report-damage')
                            <a href="{{ route('maintenance.damage-reports.create', ['asset_id' => $asset->id]) }}" class="btn btn-sm btn-danger">
                                <i class="feather icon-alert-triangle mr-25"></i> Buat Laporan Kerusakan
                            </a>
                            @endcan
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>No. Laporan</th>
                                        <th>Tanggal</th>
                                        <th>Pelapor</th>
                                        <th>Urgensi</th>
                                        <th>Deskripsi Kerusakan</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($asset->damageReports as $rep)
                                        <tr>
                                            <td><a href="{{ route('maintenance.damage-reports.show', $rep->id) }}" class="font-weight-bold">{{ $rep->report_number }}</a></td>
                                            <td>{{ $rep->report_date->translatedFormat('d M Y') }}</td>
                                            <td>{{ $rep->reporter->name }}</td>
                                            <td><span class="badge {{ $rep->urgency_badge_class }}">{{ $rep->urgency }}</span></td>
                                            <td>{{ Str::limit($rep->description, 50) }}</td>
                                            <td><span class="badge {{ $rep->status_badge_class }}">{{ $rep->status }}</span></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-3 text-muted">Tidak ada riwayat kerusakan dilaporkan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab 4: Perbaikan -->
                    <div class="tab-pane fade" id="tab-maintenance" role="tabpanel">
                        <h5 class="font-weight-bold mb-1">Tiket Diagnosa & Perbaikan</h5>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>No. Tiket</th>
                                        <th>Teknisi</th>
                                        <th>Diagnosa & Tindakan</th>
                                        <th>Status Tiket</th>
                                        <th class="text-right">Biaya Total</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($asset->maintenanceTickets as $tick)
                                        <tr>
                                            <td><a href="{{ route('maintenance.tickets.show', $tick->id) }}" class="font-weight-bold">{{ $tick->ticket_number }}</a></td>
                                            <td>{{ $tick->technician?->name ?? 'Belum Ditugaskan' }}</td>
                                            <td>
                                                <div><strong>Diagnosa:</strong> {{ Str::limit($tick->diagnosis ?? '-', 35) }}</div>
                                                <small class="text-muted"><strong>Tindakan:</strong> {{ Str::limit($tick->action_taken ?? '-', 35) }}</small>
                                            </td>
                                            <td><span class="badge {{ $tick->status_badge_class }}">{{ $tick->status }}</span></td>
                                            <td class="text-right font-weight-bold">Rp {{ number_format($tick->total_cost, 0, ',', '.') }}</td>
                                            <td>
                                                <a href="{{ route('maintenance.tickets.show', $tick->id) }}" class="btn btn-sm btn-outline-info">Detail</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-3 text-muted">Belum ada tiket perbaikan untuk aset ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab 5: Disposal -->
                    <div class="tab-pane fade" id="tab-disposal" role="tabpanel">
                        <h5 class="font-weight-bold mb-1">Usulan Penghapusan (Disposal)</h5>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>No. Usulan</th>
                                        <th>Metode</th>
                                        <th>Pengusul</th>
                                        <th>Nilai Sisa</th>
                                        <th>Status Approval</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($asset->disposalProposals as $disp)
                                        <tr>
                                            <td><a href="{{ route('maintenance.disposals.show', $disp->id) }}" class="font-weight-bold">{{ $disp->proposal_number }}</a></td>
                                            <td><span class="badge badge-dark">{{ $disp->disposal_method }}</span></td>
                                            <td>{{ $disp->proposedBy->name }}</td>
                                            <td>Rp {{ number_format($disp->estimated_residual_value, 0, ',', '.') }}</td>
                                            <td><span class="badge {{ $disp->status_badge_class }}">{{ $disp->status }}</span></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-3 text-muted">Aset ini belum pernah diusulkan untuk disposal.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
