@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Overview')

@section('page_subtitle')
Selamat datang kembali, <strong>{{ $user->name }}</strong> ({{ ucfirst($user->role) }} - {{ $user->department->name ?? 'Semua Departemen' }}).
@endsection

@section('page_actions')
<span class="badge badge-light-primary p-75 font-small-3 shadow-none">
    <i class="feather icon-calendar mr-50"></i> {{ now()->translatedFormat('l, d F Y') }}
</span>
@endsection

@section('content')
<div class="content-body">
    <!-- Role-based KPI Cards -->
    @if($user->isAdmin() || $user->isOwner())
    <div class="row">
        <div class="col-xl-3 col-lg-3 col-sm-6 col-12">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted font-small-3 font-weight-bold text-uppercase d-block mb-50">Valuasi Total Aset</span>
                        <h3 class="font-weight-bolder mb-25 text-primary" style="font-size: 1.55rem; letter-spacing: -0.02em;">Rp {{ number_format($totalAssetValue, 0, ',', '.') }}</h3>
                        <small class="text-muted"><i class="feather icon-check-circle text-success mr-25"></i>{{ $totalAssetsCount }} unit aset terdaftar</small>
                    </div>
                    <div class="avatar bg-rgba-primary p-75">
                        <div class="avatar-content"><i class="feather icon-server text-primary font-medium-5"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-3 col-sm-6 col-12">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted font-small-3 font-weight-bold text-uppercase d-block mb-50">Valuasi Stok Barang</span>
                        <h3 class="font-weight-bolder mb-25 text-success" style="font-size: 1.55rem; letter-spacing: -0.02em;">Rp {{ number_format($totalStockValue, 0, ',', '.') }}</h3>
                        <small class="text-muted"><i class="feather icon-box text-success mr-25"></i>{{ $totalItemsCount }} jenis barang BHP</small>
                    </div>
                    <div class="avatar bg-rgba-success p-75">
                        <div class="avatar-content"><i class="feather icon-box text-success font-medium-5"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-3 col-sm-6 col-12">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted font-small-3 font-weight-bold text-uppercase d-block mb-50">Stok Menipis (Warning)</span>
                        <h3 class="font-weight-bolder mb-25 {{ $lowStockCount > 0 ? 'text-danger' : 'text-success' }}" style="font-size: 1.55rem; letter-spacing: -0.02em;">{{ $lowStockCount }}</h3>
                        <small class="text-muted"><i class="feather icon-alert-triangle {{ $lowStockCount > 0 ? 'text-danger' : 'text-success' }} mr-25"></i>Di bawah batas minimum</small>
                    </div>
                    <div class="avatar bg-rgba-danger p-75">
                        <div class="avatar-content"><i class="feather icon-alert-triangle text-danger font-medium-5"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-3 col-sm-6 col-12">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted font-small-3 font-weight-bold text-uppercase d-block mb-50">Antrean Persetujuan</span>
                        <h3 class="font-weight-bolder mb-25 text-warning" style="font-size: 1.55rem; letter-spacing: -0.02em;">{{ $totalPendingApprovals }}</h3>
                        <small class="text-muted"><i class="feather icon-clock text-warning mr-25"></i>{{ $pendingSOApprovals }} SO &bull; {{ $pendingDisposalApprovals }} Hapus</small>
                    </div>
                    <div class="avatar bg-rgba-warning p-75">
                        <div class="avatar-content"><i class="feather icon-check-square text-warning font-medium-5"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <div class="col-xl-8 col-lg-8 col-12">
            <div class="card">
                <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Tren Mutasi Masuk (Inbound) vs Keluar (Outbound)</h4>
                    <span class="badge badge-light-secondary">6 Bulan Terakhir</span>
                </div>
                <div class="card-body">
                    <div style="height: 280px; position: relative;">
                        <canvas id="mutationChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-4 col-12">
            <div class="card">
                <div class="card-header border-bottom">
                    <h4 class="card-title">Distribusi Status Aset</h4>
                </div>
                <div class="card-body">
                    <div style="height: 280px; position: relative;">
                        <canvas id="assetStatusChart"></canvas>
                    </div>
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
                        <h4 class="text-white mb-50 font-weight-bold">Aksi Cepat Staf Operasional</h4>
                        <p class="mb-0 text-white-50">Ajukan permintaan barang BHP atau pinjam aset operasional kantor dengan mudah.</p>
                    </div>
                    <div class="mt-1">
                        <a href="{{ route('stock.requests.create') }}" class="btn btn-warning mr-1">
                            <i class="feather icon-shopping-cart mr-50"></i> Ajukan Permintaan Barang
                        </a>
                        <a href="{{ route('assets.loans.create') }}" class="btn btn-light mr-1">
                            <i class="feather icon-user-check mr-50"></i> Ajukan Peminjaman Aset
                        </a>
                        <a href="{{ route('maintenance.damage-reports.create') }}" class="btn btn-outline-light">
                            <i class="feather icon-alert-octagon mr-50"></i> Lapor Kerusakan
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
                <div class="card-header border-bottom d-flex justify-content-between align-items-center">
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
                                <td class="font-weight-bold"><a href="{{ route('stock.requests.show', $req->id) }}" class="text-primary">{{ $req->request_number }}</a></td>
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
                <div class="card-header border-bottom d-flex justify-content-between align-items-center">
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
                                <td class="font-weight-bold"><a href="{{ route('assets.loans.show', $loan->id) }}" class="text-primary">{{ $loan->loan_number }}</a></td>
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
                        <h2 class="text-white font-weight-bolder mb-25">{{ $openDamageReportsCount }}</h2>
                        <h5 class="text-white font-weight-bold">Laporan Kerusakan Baru</h5>
                        <p class="mb-0 text-white-50">Memerlukan diagnosa dan tindak lanjut teknisi</p>
                    </div>
                    <div>
                        <a href="{{ route('maintenance.damage-reports.index') }}" class="btn btn-white text-danger font-weight-bold">
                            Tinjau Laporan <i class="feather icon-arrow-right ml-25"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-12">
            <div class="card bg-warning text-white">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="text-white font-weight-bolder mb-25">{{ $activeTicketsCount }}</h2>
                        <h5 class="text-white font-weight-bold">Tiket Servis Berjalan</h5>
                        <p class="mb-0 text-white-50">Dalam pengerjaan / menunggu sparepart</p>
                    </div>
                    <div>
                        <a href="{{ route('maintenance.tickets.index') }}" class="btn btn-white text-warning font-weight-bold">
                            Daftar Tiket <i class="feather icon-arrow-right ml-25"></i>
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
                    <h4 class="card-title text-danger"><i class="feather icon-alert-circle mr-50"></i> Peringatan Stok Minimum</h4>
                    @can('admin')
                    <a href="{{ route('stock.inbounds.create') }}" class="btn btn-sm btn-primary">
                        <i class="feather icon-plus mr-25"></i> Buat Inbound (Restock)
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
                                    <span class="d-block text-body">{{ $lItem->name }}</span>
                                </td>
                                <td class="text-center font-weight-bold text-danger">{{ $lItem->current_stock }} {{ $lItem->unit->name ?? '' }}</td>
                                <td class="text-center text-muted">{{ $lItem->min_stock }}</td>
                                <td class="text-center">
                                    <a href="{{ route('stock.card', ['item_id' => $lItem->id]) }}" class="btn btn-sm btn-outline-primary">Kartu Stok</a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-3 text-success"><i class="feather icon-check-circle mr-50"></i> Semua stok barang dalam posisi aman di atas batas minimum.</td></tr>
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
                                <td class="font-weight-bold"><a href="{{ route('stock.inbounds.show', $inb->id) }}" class="text-primary">{{ $inb->document_number }}</a></td>
                                <td>{{ $inb->supplier->name ?? '-' }}</td>
                                <td>{{ $inb->date?->format('d/m/Y') ?? '-' }}</td>
                                <td class="text-right font-weight-bold text-dark">Rp {{ number_format($inb->total_amount, 0, ',', '.') }}</td>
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
<script src="{{ asset('custom-assets/js/chart.umd.min.js') }}"></script>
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
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.12)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#10b981',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                },
                {
                    label: 'Barang Keluar (Outbound)',
                    data: {!! json_encode($outboundData) !!},
                    borderColor: '#10528b',
                    backgroundColor: 'rgba(16, 82, 139, 0.12)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#10528b',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 16,
                        font: { family: 'Plus Jakarta Sans', weight: '600', size: 12 }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.85)',
                    titleFont: { family: 'Plus Jakarta Sans', weight: '700' },
                    bodyFont: { family: 'Plus Jakarta Sans' },
                    padding: 10,
                    cornerRadius: 8
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Plus Jakarta Sans', size: 11 } }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(226, 232, 240, 0.6)' },
                    ticks: { precision: 0, font: { family: 'Plus Jakarta Sans', size: 11 } }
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
                    '#10b981', // Tersedia (green)
                    '#10528b', // Dipinjam (blue #10528b)
                    '#f59e0b', // Dalam Perbaikan (amber)
                    '#ef4444', // Rusak Berat (red)
                    '#94a3b8'  // Dihapuskan (slate gray)
                ],
                borderWidth: 2,
                borderColor: '#ffffff',
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        boxWidth: 8,
                        padding: 14,
                        font: { family: 'Plus Jakarta Sans', weight: '600', size: 11 }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.85)',
                    titleFont: { family: 'Plus Jakarta Sans', weight: '700' },
                    bodyFont: { family: 'Plus Jakarta Sans' },
                    padding: 10,
                    cornerRadius: 8
                }
            }
        }
    });
});
</script>
@endif
@endpush
