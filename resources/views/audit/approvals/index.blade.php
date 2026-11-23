@extends('layouts.app')

@section('title', 'Pusat Persetujuan Owner')

@section('content')
<div class="content-header row mb-1">
    <div class="content-header-left col-md-8 col-12 mb-2">
        <h3 class="content-header-title">Pusat Persetujuan (Owner Approval Center)</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Persetujuan Owner</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content-body">
    <!-- Nav Tabs -->
    <ul class="nav nav-tabs nav-justified" id="approvalTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active font-weight-bold" id="so-tab" data-toggle="tab" href="#tab-so" role="tab">
                <i class="feather icon-check-square mr-1"></i>
                Persetujuan Stock Opname
                @if($pendingOpnames->count() > 0)
                <span class="badge badge-danger badge-pill ml-1">{{ $pendingOpnames->count() }}</span>
                @endif
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link font-weight-bold" id="disposal-tab" data-toggle="tab" href="#tab-disposal" role="tab">
                <i class="feather icon-trash-2 mr-1"></i>
                Persetujuan Penghapusan Aset
                @if($pendingDisposals->count() > 0)
                <span class="badge badge-warning badge-pill ml-1">{{ $pendingDisposals->count() }}</span>
                @endif
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link font-weight-bold" id="history-tab" data-toggle="tab" href="#tab-history" role="tab">
                <i class="feather icon-clock mr-1"></i>
                Riwayat Keputusan
            </a>
        </li>
    </ul>

    <div class="tab-content pt-2">
        <!-- Tab 1: Stock Opname Discrepancies -->
        <div class="tab-pane active" id="tab-so" role="tabpanel">
            <div class="card">
                <div class="card-header border-bottom">
                    <h4 class="card-title">Antrean Penyesuaian Selisih Stock Opname</h4>
                    <p class="card-text text-muted mb-0">
                        Persetujuan penyesuaian stok fisik yang berbeda dari data sistem. Saat disetujui, kartu stok akan otomatis dimutasi secara permanen.
                    </p>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>No. Opname</th>
                                <th>Periode & Tanggal</th>
                                <th>Lokasi / Kategori</th>
                                <th class="text-center">Item Selisih</th>
                                <th class="text-right">Total Nilai Selisih</th>
                                <th>Diajukan Oleh</th>
                                <th class="text-center">Aksi Keputusan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingOpnames as $so)
                            @php
                                $diffCount = $so->lines->where('difference', '!=', 0)->count();
                                $diffSum = $so->lines->sum('total_difference_value');
                            @endphp
                            <tr>
                                <td class="font-weight-bold">
                                    <a href="{{ route('audit.stock-opnames.show', $so->id) }}">
                                        {{ $so->opname_number }}
                                    </a>
                                </td>
                                <td>
                                    <strong>{{ $so->period_name }}</strong>
                                    <small class="d-block text-muted">{{ \Carbon\Carbon::parse($so->start_date)->translatedFormat('d M Y') }}</small>
                                </td>
                                <td>
                                    <small class="d-block">Lokasi: {{ $so->location->name ?? 'Semua' }}</small>
                                    <small class="d-block text-muted">Kategori: {{ $so->category->name ?? 'Semua' }}</small>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-danger">{{ $diffCount }} item berselisih</span>
                                </td>
                                <td class="text-right font-weight-bold {{ $diffSum < 0 ? 'text-danger' : 'text-primary' }}">
                                    Rp {{ number_format($diffSum, 0, ',', '.') }}
                                </td>
                                <td>{{ $so->creator->name ?? '-' }}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-success mr-1" data-toggle="modal" data-target="#modalApproveSO-{{ $so->id }}">
                                        <i class="feather icon-check"></i> Setujui
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#modalRejectSO-{{ $so->id }}">
                                        <i class="feather icon-x"></i> Tolak
                                    </button>

                                    <!-- Modal Approve SO -->
                                    <div class="modal fade" id="modalApproveSO-{{ $so->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content text-left">
                                                <form action="{{ route('audit.approvals.stock-opname', $so->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="action" value="approve">
                                                    <div class="modal-header bg-success text-white">
                                                        <h5 class="modal-title text-white">Konfirmasi Persetujuan Stock Opname</h5>
                                                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Apakah Anda menyetujui penyesuaian stok untuk <strong>{{ $so->opname_number }}</strong>?</p>
                                                        <div class="alert alert-warning py-1">
                                                            <small><i class="feather icon-alert-circle mr-1"></i> Stok seluruh item berselisih ({{ $diffCount }} item) akan disesuaikan otomatis dengan hasil fisik.</small>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Catatan Persetujuan (Opsional)</label>
                                                            <textarea name="notes" class="form-control" rows="3" placeholder="Disetujui untuk penyesuaian buku kas..."></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-success">Setujui & Mutasi Stok</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Reject SO -->
                                    <div class="modal fade" id="modalRejectSO-{{ $so->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content text-left">
                                                <form action="{{ route('audit.approvals.stock-opname', $so->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="action" value="reject">
                                                    <div class="modal-header bg-danger text-white">
                                                        <h5 class="modal-title text-white">Tolak Penyesuaian Stock Opname</h5>
                                                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Apakah Anda menolak penyesuaian stok untuk <strong>{{ $so->opname_number }}</strong>?</p>
                                                        <div class="form-group">
                                                            <label>Alasan Penolakan <span class="text-danger">*</span></label>
                                                            <textarea name="notes" class="form-control" rows="3" placeholder="Contoh: Perlu dilakukan penghitungan ulang fisik bersama auditor..." required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-danger">Tolak Stock Opname</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="feather icon-check-circle text-success font-large-1 d-block mb-1"></i>
                                    Tidak ada antrean persetujuan Stock Opname saat ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tab 2: Disposal Proposals -->
        <div class="tab-pane" id="tab-disposal" role="tabpanel">
            <div class="card">
                <div class="card-header border-bottom">
                    <h4 class="card-title">Antrean Usulan Penghapusan Aset (Disposal)</h4>
                    <p class="card-text text-muted mb-0">
                        Usulan penghapusan aset karena rusak berat (biaya perbaikan > nilai aset), hilang, atau usang. Persetujuan Owner akan mengubah status aset menjadi <strong>Dihapuskan</strong> secara permanen.
                    </p>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>No. Proposal</th>
                                <th>Aset</th>
                                <th>Metode & Alasan</th>
                                <th class="text-right">Estimasi Biaya vs Nilai Aset</th>
                                <th class="text-right">Estimasi Residu</th>
                                <th>Diusulkan Oleh</th>
                                <th class="text-center">Aksi Keputusan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingDisposals as $prop)
                            <tr>
                                <td class="font-weight-bold">
                                    <a href="{{ route('maintenance.disposals.show', $prop->id) }}">
                                        {{ $prop->proposal_number }}
                                    </a>
                                </td>
                                <td>
                                    <strong class="text-primary">{{ $prop->asset->asset_code }}</strong>
                                    <span class="d-block">{{ $prop->asset->name }}</span>
                                    <small class="text-muted">Kategori: {{ $prop->asset->category->name ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $prop->disposal_method }}</span>
                                    <small class="d-block text-muted mt-1">{{ Str::limit($prop->reason, 60) }}</small>
                                </td>
                                <td class="text-right">
                                    <small class="d-block text-muted">Biaya Servis: <strong>Rp {{ number_format($prop->repair_cost_estimate, 0, ',', '.') }}</strong></small>
                                    <small class="d-block text-muted">Nilai Buku: Rp {{ number_format($prop->asset_value, 0, ',', '.') }}</small>
                                </td>
                                <td class="text-right font-weight-bold text-success">
                                    Rp {{ number_format($prop->estimated_residual_value, 0, ',', '.') }}
                                </td>
                                <td>
                                    {{ $prop->proposedBy->name ?? '-' }}
                                    <small class="d-block text-muted">{{ $prop->created_at->translatedFormat('d M Y') }}</small>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-success mr-1" data-toggle="modal" data-target="#modalApproveDisp-{{ $prop->id }}">
                                        <i class="feather icon-check"></i> Setujui
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#modalRejectDisp-{{ $prop->id }}">
                                        <i class="feather icon-x"></i> Tolak
                                    </button>

                                    <!-- Modal Approve Disposal -->
                                    <div class="modal fade" id="modalApproveDisp-{{ $prop->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content text-left">
                                                <form action="{{ route('audit.approvals.disposal', $prop->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="action" value="approve">
                                                    <div class="modal-header bg-success text-white">
                                                        <h5 class="modal-title text-white">Setujui Penghapusan Aset</h5>
                                                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Apakah Anda menyetujui penghapusan aset <strong>{{ $prop->asset->asset_code }} - {{ $prop->asset->name }}</strong>?</p>
                                                        <div class="alert alert-danger py-1">
                                                            <small><i class="feather icon-alert-triangle mr-1"></i> PERHATIAN: Status aset akan berubah menjadi 'Dihapuskan' dan tidak dapat digunakan lagi dalam operasional.</small>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Catatan Persetujuan (Opsional)</label>
                                                            <textarea name="notes" class="form-control" rows="3" placeholder="Disetujui untuk dihapuskan sesuai rekomendasi teknisi..."></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-success">Setujui Penghapusan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Reject Disposal -->
                                    <div class="modal fade" id="modalRejectDisp-{{ $prop->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content text-left">
                                                <form action="{{ route('audit.approvals.disposal', $prop->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="action" value="reject">
                                                    <div class="modal-header bg-danger text-white">
                                                        <h5 class="modal-title text-white">Tolak Penghapusan Aset</h5>
                                                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Apakah Anda menolak proposal penghapusan <strong>{{ $prop->proposal_number }}</strong>?</p>
                                                        <div class="form-group">
                                                            <label>Alasan Penolakan <span class="text-danger">*</span></label>
                                                            <textarea name="notes" class="form-control" rows="3" placeholder="Contoh: Coba periksa opsi perbaikan pihak ketiga terlebih dahulu..." required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-danger">Tolak Proposal</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="feather icon-check-circle text-success font-large-1 d-block mb-1"></i>
                                    Tidak ada antrean usulan penghapusan aset saat ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tab 3: History -->
        <div class="tab-pane" id="tab-history" role="tabpanel">
            <div class="card">
                <div class="card-header border-bottom">
                    <h4 class="card-title">Riwayat Keputusan Persetujuan Terkini</h4>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Waktu</th>
                                <th>Jenis Dokumen</th>
                                <th>Keputusan</th>
                                <th>Owner / Pimpinan</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentApprovals as $appr)
                            <tr>
                                <td>{{ $appr->created_at->translatedFormat('d M Y H:i') }}</td>
                                <td>
                                    @if(str_contains($appr->approvable_type, 'StockOpname'))
                                        <span class="badge badge-light-primary">Stock Opname</span>
                                        <strong>#{{ $appr->approvable->opname_number ?? '-' }}</strong>
                                    @elseif(str_contains($appr->approvable_type, 'DisposalProposal'))
                                        <span class="badge badge-light-warning">Penghapusan Aset</span>
                                        <strong>#{{ $appr->approvable->proposal_number ?? '-' }}</strong>
                                    @else
                                        {{ class_basename($appr->approvable_type) }}
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $isApproved = in_array($appr->action, ['approve', 'approved']);
                                    @endphp
                                    <span class="badge badge-{{ $isApproved ? 'success' : 'danger' }}">
                                        {{ $isApproved ? 'DISETUJUI' : 'DITOLAK' }}
                                    </span>
                                </td>
                                <td>{{ $appr->user->name ?? '-' }}</td>
                                <td>{{ $appr->notes ?: '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Belum ada catatan riwayat persetujuan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
