@extends('layouts.app')

@section('title', 'Pusat Laporan & Ekspor Data')

@section('content')
<div class="content-header row mb-1">
    <div class="content-header-left col-md-8 col-12 mb-2">
        <h3 class="content-header-title">Pusat Laporan & Ekspor Data</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Laporan</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content-body">
    <!-- Nav Tabs -->
    <ul class="nav nav-pills mb-2" id="reportTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active font-weight-bold" id="tab-stock-nav" data-toggle="pill" href="#pill-stock" role="tab">
                <i class="feather icon-box mr-1"></i> Saldo & Nilai Stok
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link font-weight-bold" id="tab-movements-nav" data-toggle="pill" href="#pill-movements" role="tab">
                <i class="feather icon-repeat mr-1"></i> Mutasi In/Out Stok
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link font-weight-bold" id="tab-assets-nav" data-toggle="pill" href="#pill-assets" role="tab">
                <i class="feather icon-server mr-1"></i> Register Inventaris Aset
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link font-weight-bold" id="tab-maintenance-nav" data-toggle="pill" href="#pill-maintenance" role="tab">
                <i class="feather icon-tool mr-1"></i> Biaya Perawatan & Servis
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link font-weight-bold" id="tab-loans-nav" data-toggle="pill" href="#pill-loans" role="tab">
                <i class="feather icon-user-check mr-1"></i> Peminjaman Aset
            </a>
        </li>
    </ul>

    <div class="tab-content">
        <!-- 1. Saldo Stok -->
        <div class="tab-pane active" id="pill-stock" role="tabpanel">
            <div class="card">
                <div class="card-header border-bottom">
                    <h4 class="card-title">Laporan Saldo & Nilai Persediaan Barang</h4>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('reports.stock.pdf') }}" target="_blank" class="form-row align-items-end mb-3">
                        <div class="col-md-3">
                            <label>Kategori</label>
                            <select name="category_id" class="form-control" id="stock-category">
                                <option value="">Semua Kategori</option>
                                @foreach($categories->where('type', 'item') as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Lokasi Rak</label>
                            <select name="location_id" class="form-control" id="stock-location">
                                <option value="">Semua Lokasi</option>
                                @foreach($locations as $loc)
                                <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <div class="custom-control custom-checkbox mt-2">
                                <input type="checkbox" name="low_stock_only" value="1" class="custom-control-input" id="lowStockCheck">
                                <label class="custom-control-label" for="lowStockCheck">Hanya Stok Menipis</label>
                            </div>
                        </div>
                        <div class="col-md-4 text-right">
                            <button type="submit" class="btn btn-danger mr-1">
                                <i class="feather icon-file-text mr-1"></i> Ekspor PDF
                            </button>
                            <button type="button" class="btn btn-success" onclick="exportStockExcel()">
                                <i class="feather icon-file mr-1"></i> Ekspor Excel
                            </button>
                        </div>
                    </form>

                    <h5 class="font-weight-bold mb-1">Pratinjau Data (10 Item Teratas)</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th class="text-center">Stok</th>
                                    <th class="text-right">Harga Satuan</th>
                                    <th class="text-right">Total Nilai</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stockItems as $item)
                                <tr>
                                    <td class="font-weight-bold text-primary">{{ $item->code }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->category->name ?? '-' }}</td>
                                    <td>{{ $item->location->name ?? '-' }}</td>
                                    <td class="text-center font-weight-bold">{{ number_format($item->current_stock, 0, ',', '.') }} {{ $item->unit->name ?? '' }}</td>
                                    <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-right font-weight-bold">Rp {{ number_format($item->current_stock * $item->price, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        @if($item->current_stock <= $item->min_stock)
                                            <span class="badge badge-danger">Menipis</span>
                                        @else
                                            <span class="badge badge-success">Aman</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Mutasi Stok -->
        <div class="tab-pane" id="pill-movements" role="tabpanel">
            <div class="card">
                <div class="card-header border-bottom">
                    <h4 class="card-title">Laporan Mutasi In & Out Stok</h4>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('reports.movements.pdf') }}" target="_blank" class="form-row align-items-end mb-3">
                        <div class="col-md-3">
                            <label>Pilih Barang (Opsional)</label>
                            <select name="item_id" class="form-control" id="movement-item">
                                <option value="">Semua Barang</option>
                                @foreach($items as $it)
                                <option value="{{ $it->id }}">{{ $it->code }} - {{ $it->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Dari Tanggal</label>
                            <input type="date" name="date_from" class="form-control" id="move-date-from" value="{{ date('Y-m-01') }}">
                        </div>
                        <div class="col-md-2">
                            <label>Sampai Tanggal</label>
                            <input type="date" name="date_to" class="form-control" id="move-date-to" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-5 text-right">
                            <button type="submit" class="btn btn-danger mr-1">
                                <i class="feather icon-file-text mr-1"></i> Ekspor PDF
                            </button>
                            <button type="button" class="btn btn-success" onclick="exportMovementsExcel()">
                                <i class="feather icon-file mr-1"></i> Ekspor Excel
                            </button>
                        </div>
                    </form>

                    <h5 class="font-weight-bold mb-1">Pratinjau Mutasi Terkini</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Waktu</th>
                                    <th>Barang</th>
                                    <th>Jenis Mutasi</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-center">Saldo Sebelum</th>
                                    <th class="text-center">Saldo Sesudah</th>
                                    <th>Petugas</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentMovements as $m)
                                <tr>
                                    <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                                    <td><strong>{{ $m->item->code ?? '-' }}</strong> - {{ $m->item->name ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $m->type === 'in' ? 'success' : ($m->type === 'out' ? 'danger' : 'info') }}">
                                            {{ strtoupper($m->type) }}
                                        </span>
                                    </td>
                                    <td class="text-center font-weight-bold">{{ $m->quantity }}</td>
                                    <td class="text-center">{{ $m->balance_before }}</td>
                                    <td class="text-center font-weight-bold">{{ $m->balance_after }}</td>
                                    <td>{{ $m->user->name ?? '-' }}</td>
                                    <td><small>{{ $m->notes }}</small></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Register Aset -->
        <div class="tab-pane" id="pill-assets" role="tabpanel">
            <div class="card">
                <div class="card-header border-bottom">
                    <h4 class="card-title">Laporan Buku Register & Status Inventaris Aset</h4>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('reports.assets.pdf') }}" target="_blank" class="form-row align-items-end mb-3">
                        <div class="col-md-3">
                            <label>Status Aset</label>
                            <select name="status" class="form-control" id="asset-status">
                                <option value="">Semua Status</option>
                                <option value="Tersedia">Tersedia</option>
                                <option value="Dipinjam">Dipinjam</option>
                                <option value="Dalam Perbaikan">Dalam Perbaikan</option>
                                <option value="Rusak Berat">Rusak Berat</option>
                                <option value="Dihapuskan">Dihapuskan</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Kategori</label>
                            <select name="category_id" class="form-control" id="asset-category">
                                <option value="">Semua Kategori</option>
                                @foreach($categories->where('type', 'asset') as $ac)
                                <option value="{{ $ac->id }}">{{ $ac->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Departemen</label>
                            <select name="department_id" class="form-control">
                                <option value="">Semua Departemen</option>
                                @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 text-right">
                            <button type="submit" class="btn btn-danger mr-1">
                                <i class="feather icon-file-text mr-1"></i> Ekspor PDF
                            </button>
                            <button type="button" class="btn btn-success" onclick="exportAssetsExcel()">
                                <i class="feather icon-file mr-1"></i> Ekspor Excel
                            </button>
                        </div>
                    </form>

                    <h5 class="font-weight-bold mb-1">Pratinjau Inventaris Aset</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kode Aset</th>
                                    <th>Nama Aset</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Departemen</th>
                                    <th class="text-right">Harga Beli</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentAssets as $ast)
                                <tr>
                                    <td class="font-weight-bold text-primary">{{ $ast->asset_code }}</td>
                                    <td>{{ $ast->name }}</td>
                                    <td>{{ $ast->category->name ?? '-' }}</td>
                                    <td>{{ $ast->location->name ?? '-' }}</td>
                                    <td>{{ $ast->department->name ?? '-' }}</td>
                                    <td class="text-right">Rp {{ number_format($ast->acquisition_value, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        <span class="badge badge-info">{{ $ast->status }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Biaya Maintenance -->
        <div class="tab-pane" id="pill-maintenance" role="tabpanel">
            <div class="card">
                <div class="card-header border-bottom">
                    <h4 class="card-title">Laporan Biaya Perawatan & Penggantian Sparepart</h4>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('reports.maintenance.pdf') }}" target="_blank" class="form-row align-items-end mb-3">
                        <div class="col-md-3">
                            <label>Dari Tanggal</label>
                            <input type="date" name="date_from" class="form-control" id="maint-date-from" value="{{ date('Y-01-01') }}">
                        </div>
                        <div class="col-md-3">
                            <label>Sampai Tanggal</label>
                            <input type="date" name="date_to" class="form-control" id="maint-date-to" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6 text-right">
                            <button type="submit" class="btn btn-danger mr-1">
                                <i class="feather icon-file-text mr-1"></i> Ekspor PDF
                            </button>
                            <button type="button" class="btn btn-success" onclick="exportMaintenanceExcel()">
                                <i class="feather icon-file mr-1"></i> Ekspor Excel
                            </button>
                        </div>
                    </form>

                    <h5 class="font-weight-bold mb-1">Pratinjau Tiket Perawatan Terkini</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>No. Tiket</th>
                                    <th>Aset Terkait</th>
                                    <th>Teknisi</th>
                                    <th class="text-right">Biaya Jasa</th>
                                    <th class="text-right">Biaya Sparepart</th>
                                    <th class="text-right">Total Biaya</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentMaintenance as $tk)
                                @php
                                    $partsSum = $tk->parts->sum('total_price');
                                    $tot = (float)$tk->cost + (float)$partsSum;
                                @endphp
                                <tr>
                                    <td class="font-weight-bold">{{ $tk->ticket_number }}</td>
                                    <td>{{ $tk->asset->asset_code ?? '-' }} - {{ $tk->asset->name ?? '-' }}</td>
                                    <td>{{ $tk->technician->name ?? '-' }}</td>
                                    <td class="text-right">Rp {{ number_format($tk->cost, 0, ',', '.') }}</td>
                                    <td class="text-right">Rp {{ number_format($partsSum, 0, ',', '.') }}</td>
                                    <td class="text-right font-weight-bold text-primary">Rp {{ number_format($tot, 0, ',', '.') }}</td>
                                    <td class="text-center"><span class="badge badge-secondary">{{ $tk->status }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. Peminjaman Aset -->
        <div class="tab-pane" id="pill-loans" role="tabpanel">
            <div class="card">
                <div class="card-header border-bottom">
                    <h4 class="card-title">Laporan Riwayat Peminjaman & Pengembalian Aset</h4>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('reports.loans.pdf') }}" target="_blank" class="form-row align-items-end mb-3">
                        <div class="col-md-4">
                            <label>Status Peminjaman</label>
                            <select name="status" class="form-control">
                                <option value="">Semua Status</option>
                                <option value="Diajukan">Diajukan</option>
                                <option value="Disetujui">Disetujui</option>
                                <option value="Dipinjam">Sedang Dipinjam</option>
                                <option value="Dikembalikan">Sudah Dikembalikan</option>
                                <option value="Ditolak">Ditolak</option>
                            </select>
                        </div>
                        <div class="col-md-8 text-right">
                            <button type="submit" class="btn btn-danger">
                                <i class="feather icon-file-text mr-1"></i> Ekspor PDF Laporan Peminjaman
                            </button>
                        </div>
                    </form>

                    <h5 class="font-weight-bold mb-1">Pratinjau Peminjaman Terkini</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>No. Pinjam</th>
                                    <th>Aset</th>
                                    <th>Peminjam</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Batas Kembali</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentLoans as $ln)
                                <tr>
                                    <td class="font-weight-bold">{{ $ln->loan_number }}</td>
                                    <td>{{ $ln->asset->asset_code ?? '-' }} - {{ $ln->asset->name ?? '-' }}</td>
                                    <td>{{ $ln->borrower->name ?? '-' }} ({{ $ln->department->name ?? '-' }})</td>
                                    <td>{{ $ln->loan_date ? $ln->loan_date->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $ln->expected_return_date ? $ln->expected_return_date->format('d/m/Y') : '-' }}</td>
                                    <td class="text-center"><span class="badge badge-info">{{ $ln->status }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function exportStockExcel() {
    const cat = document.getElementById('stock-category').value;
    const loc = document.getElementById('stock-location').value;
    window.location.href = "{{ route('reports.stock.excel') }}?category_id=" + cat + "&location_id=" + loc;
}

function exportMovementsExcel() {
    const itm = document.getElementById('movement-item').value;
    const dFrom = document.getElementById('move-date-from').value;
    const dTo = document.getElementById('move-date-to').value;
    window.location.href = "{{ route('reports.movements.excel') }}?item_id=" + itm + "&date_from=" + dFrom + "&date_to=" + dTo;
}

function exportAssetsExcel() {
    const st = document.getElementById('asset-status').value;
    const cat = document.getElementById('asset-category').value;
    window.location.href = "{{ route('reports.assets.excel') }}?status=" + st + "&category_id=" + cat;
}

function exportMaintenanceExcel() {
    const dFrom = document.getElementById('maint-date-from').value;
    const dTo = document.getElementById('maint-date-to').value;
    window.location.href = "{{ route('reports.maintenance.excel') }}?date_from=" + dFrom + "&date_to=" + dTo;
}
</script>
@endpush
