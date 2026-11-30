@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="content-header row mb-1">
    <div class="content-header-left col-md-8 col-12 mb-2">
        <h3 class="content-header-title">Dashboard Overview</h3>
        <p class="text-muted mb-0">Selamat datang kembali, <strong>{{ $user->name }}</strong> ({{ ucfirst($user->role) }} - {{ $user->department->name ?? 'Semua Departemen' }}).</p>
    </div>
    <div class="content-header-right col-md-4 col-12 text-md-right">
        <span class="badge badge-light-primary p-1">
            <i class="feather icon-calendar mr-1"></i> {{ now()->translatedFormat('l, d F Y') }}
        </span>
    </div>
</div>

<div class="content-body">
    <!-- Role-based KPI Cards -->
    @if($user->isAdmin() || $user->isOwner())
    <div class="row">
        <div class="col-xl-3 col-sm-6 col-12">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="font-weight-bolder mb-0 text-primary">Rp {{ number_format($totalAssetValue, 0, ',', '.') }}</h4>
                        <p class="card-text text-muted mb-0">Valuasi Total Aset</p>
                        <small class="text-muted">{{ $totalAssetsCount }} unit aset terdaftar</small>
                    </div>
                    <div class="avatar bg-rgba-primary p-50">
                        <div class="avatar-content"><i class="feather icon-server text-primary font-medium-5"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="font-weight-bolder mb-0 text-success">Rp {{ number_format($totalStockValue, 0, ',', '.') }}</h4>
                        <p class="card-text text-muted mb-0">Valuasi Stok Barang</p>
                        <small class="text-muted">{{ $totalItemsCount }} jenis barang BHP</small>
                    </div>
                    <div class="avatar bg-rgba-success p-50">
                        <div class="avatar-content"><i class="feather icon-box text-success font-medium-5"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="font-weight-bolder mb-0 {{ $lowStockCount > 0 ? 'text-danger' : 'text-success' }}">{{ $lowStockCount }}</h4>
                        <p class="card-text text-muted mb-0">Stok Menipis (Warning)</p>
                        <small class="text-muted">Di bawah batas minimum</small>
                    </div>
                    <div class="avatar bg-rgba-danger p-50">
                        <div class="avatar-content"><i class="feather icon-alert-triangle text-danger font-medium-5"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="font-weight-bolder mb-0 text-warning">{{ $totalPendingApprovals }}</h4>
                        <p class="card-text text-muted mb-0">Antrean Persetujuan</p>
                        <small class="text-muted">{{ $pendingSOApprovals }} SO, {{ $pendingDisposalApprovals }} Penghapusan</small>
                    </div>
                    <div class="avatar bg-rgba-warning p-50">
                        <div class="avatar-content"><i class="feather icon-check-square text-warning font-medium-5"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <div class="col-md-8 col-12">
            <div class="card">
                <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Tren Mutasi Masuk (Inbound) vs Keluar (Outbound)</h4>
                    <span class="badge badge-light-secondary">6 Bulan Terakhir</span>
                </div>
                <div class="card-body">
                    <canvas id="mutationChart" height="110"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-12">
            <div class="card">
                <div class="card-header border-bottom">
                    <h4 class="card-title">Distribusi Status Aset</h4>
                </div>
                <div class="card-body">
                    <canvas id="assetStatusChart" height="220"></canvas>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Staf Operasional Section -->
    @if($user->isStaff())
    <div class="row mb-2">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h4 class="text-white mb-1">Aksi Cepat Staf Operasional</h4>
                        <p class="mb-0">Ajukan permintaan barang BHP atau pinjam aset operasional kantor dengan mudah.</p>
                    </div>
                    <div class="mt-1">
                        <a href="{{ route('stock.requests.create') }}" class="btn btn-warning mr-1">
                            <i class="feather icon-shopping-cart mr-1"></i> Ajukan Permintaan Barang
                        </a>
                        <a href="{{ route('assets.loans.create') }}" class="btn btn-light mr-1">
                            <i class="feather icon-user-check mr-1"></i> Ajukan Peminjaman Aset
                        </a>
                        <a href="{{ route('maintenance.damage-reports.create') }}" class="btn btn-outline-light">
                            <i class="feather icon-alert-octagon mr-1"></i> Lapor Kerusakan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- My Requests -->
        <div class="col-md-6 col-12">
            <div class="card">
                <div class="card-header border-bottom d-flex justify-content-between">
                    <h4 class="card-title">Permintaan Barang Saya (Terkini)</h4>
                    <a href="{{ route('stock.requests.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>No. Permintaan</th>
                                <th>Tanggal</th>
                                <th>Item</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($myRequests as $req)
                            <tr>
                                <td class="font-weight-bold"><a href="{{ route('stock.requests.show', $req->id) }}">{{ $req->request_number }}</a></td>
                                <td>{{ ($req->requested_date ?? $req->date ?? $req->created_at)?->format('d/m/Y') ?? '-' }}</td>
                                <td>{{ $req->lines->count() }} jenis barang</td>
                                <td>
                                    <span class="badge badge-{{ $req->status === 'Disetujui' ? 'success' : ($req->status === 'Diajukan' ? 'warning' : 'info') }}">
                                        {{ $req->status }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-3 text-muted">Belum ada riwayat permintaan barang.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- My Loans -->
        <div class="col-md-6 col-12">
            <div class="card">
                <div class="card-header border-bottom d-flex justify-content-between">
                    <h4 class="card-title">Peminjaman Aset Saya</h4>
                    <a href="{{ route('assets.loans.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>No. Pinjam</th>
                                <th>Aset</th>
                                <th>Tgl Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($myLoans as $loan)
                            <tr>
                                <td class="font-weight-bold"><a href="{{ route('assets.loans.show', $loan->id) }}">{{ $loan->loan_number }}</a></td>
                                <td><strong>{{ $loan->asset->asset_code ?? '-' }}</strong> - {{ $loan->asset->name ?? '-' }}</td>
                                <td>{{ $loan->expected_return_date ? $loan->expected_return_date->format('d/m/Y') : '-' }}</td>
                                <td><span class="badge badge-info">{{ $loan->status }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-3 text-muted">Tidak ada aset yang sedang Anda pinjam.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Teknisi Section -->
    @if($user->isTechnician())
    <div class="row mb-2">
        <div class="col-md-6 col-12">
            <div class="card bg-danger text-white">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="text-white font-weight-bolder mb-0">{{ $openDamageReportsCount }}</h2>
                        <h5 class="text-white">Laporan Kerusakan Baru</h5>
                        <p class="mb-0 text-white-50">Memerlukan diagnosa dan tindak lanjut teknisi</p>
                    </div>
                    <div>
                        <a href="{{ route('maintenance.damage-reports.index') }}" class="btn btn-white text-danger font-weight-bold">
                            Tinjau Laporan <i class="feather icon-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-12">
            <div class="card bg-warning text-white">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="text-white font-weight-bolder mb-0">{{ $activeTicketsCount }}</h2>
                        <h5 class="text-white">Tiket Servis Berjalan</h5>
                        <p class="mb-0 text-white-50">Dalam pengerjaan / menunggu sparepart</p>
                    </div>
                    <div>
                        <a href="{{ route('maintenance.tickets.index') }}" class="btn btn-white text-warning font-weight-bold">
                            Daftar Tiket <i class="feather icon-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Admin Gudang & Owner: Low Stock Alert & Recent Tables -->
    @if($user->isAdmin() || $user->isOwner())
    <div class="row">
        <!-- Low Stock Items Warning -->
        <div class="col-md-6 col-12">
            <div class="card">
                <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                    <h4 class="card-title text-danger"><i class="feather icon-alert-circle mr-1"></i> Peringatan Stok Minimum</h4>
                    @can('admin')
                    <a href="{{ route('stock.inbounds.create') }}" class="btn btn-sm btn-primary">
                        <i class="feather icon-plus mr-1"></i> Buat Inbound (Restock)
                    </a>
                    @endcan
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Barang</th>
                                <th class="text-center">Sisa Stok</th>
                                <th class="text-center">Min. Stok</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lowStockItems as $lItem)
                            <tr>
                                <td>
                                    <strong class="text-primary">{{ $lItem->code }}</strong>
                                    <span class="d-block">{{ $lItem->name }}</span>
                                </td>
                                <td class="text-center font-weight-bold text-danger">{{ $lItem->current_stock }} {{ $lItem->unit->name ?? '' }}</td>
                                <td class="text-center text-muted">{{ $lItem->min_stock }}</td>
                                <td class="text-center">
                                    <a href="{{ route('stock.items.show', $lItem->id) }}" class="btn btn-sm btn-outline-info">Detail</a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-3 text-success"><i class="feather icon-check-circle mr-1"></i> Semua stok barang dalam posisi aman di atas batas minimum.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Inbounds -->
        <div class="col-md-6 col-12">
            <div class="card">
                <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Penerimaan Barang Terkini (Inbound)</h4>
                    <a href="{{ route('stock.inbounds.index') }}" class="btn btn-sm btn-outline-primary">Semua Inbound</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>No. Inbound</th>
                                <th>Pemasok</th>
                                <th>Tanggal</th>
                                <th class="text-right">Total Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentInbounds as $inb)
                            <tr>
                                <td class="font-weight-bold"><a href="{{ route('stock.inbounds.show', $inb->id) }}">{{ $inb->document_number }}</a></td>
                                <td>{{ $inb->supplier->name ?? '-' }}</td>
                                <td>{{ $inb->date?->format('d/m/Y') ?? '-' }}</td>
                                <td class="text-right font-weight-bold">Rp {{ number_format($inb->total_amount, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-3 text-muted">Belum ada transaksi penerimaan barang.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
@if($user->isAdmin() || $user->isOwner())
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Mutation Inbound vs Outbound Line Chart
    const ctxMutation = document.getElementById('mutationChart').getContext('2d');
    new Chart(ctxMutation, {
        type: 'line',
        data: {
            labels: {!! json_encode($months) !!},
            datasets: [
                {
                    label: 'Barang Masuk (Inbound)',
                    data: {!! json_encode($inboundData) !!},
                    borderColor: '#28c76f',
                    backgroundColor: 'rgba(40, 199, 111, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3
                },
                {
                    label: 'Barang Keluar (Outbound)',
                    data: {!! json_encode($outboundData) !!},
                    borderColor: '#ea5455',
                    backgroundColor: 'rgba(234, 84, 85, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });

    // 2. Asset Status Doughnut Chart
    const ctxAsset = document.getElementById('assetStatusChart').getContext('2d');
    new Chart(ctxAsset, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($assetChartLabels) !!},
            datasets: [{
                data: {!! json_encode($assetChartData) !!},
                backgroundColor: [
                    '#28c76f', // Tersedia (green)
                    '#7367f0', // Dipinjam (purple)
                    '#ff9f43', // Dalam Perbaikan (orange)
                    '#ea5455', // Rusak Berat (red)
                    '#82868b'  // Dihapuskan (gray)
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { boxWidth: 12 }
                }
            }
        }
    });
});
</script>
@endif
@endpush
