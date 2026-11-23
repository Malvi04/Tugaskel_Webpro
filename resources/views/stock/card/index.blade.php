@extends('layouts.app')

@section('title', 'Kartu Stok Barang')
@section('page_title', 'Kartu Riwayat Stok (Stock Card)')

@section('breadcrumb')
<li class="breadcrumb-item">Modul Stok</li>
<li class="breadcrumb-item active">Kartu Stok</li>
@endsection

@section('content')
<div class="row">
    <!-- Filter Card -->
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <h4 class="card-title"><i class="feather icon-filter mr-1 text-primary"></i> Pilih Barang & Periode Kartu Stok</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('stock.card') }}" method="GET" class="row">
                    <div class="col-md-5 col-12 mb-1">
                        <label class="font-weight-bold">Pilih Barang Habis Pakai <span class="text-danger">*</span></label>
                        <select name="item_id" class="form-control" required onchange="this.form.submit()">
                            <option value="">-- Pilih Barang --</option>
                            @foreach($items as $i)
                                <option value="{{ $i->id }}" {{ request('item_id') == $i->id ? 'selected' : '' }}>
                                    {{ $i->name }} ({{ $i->code }}) - Stok: {{ (int)$i->current_stock }} {{ $i->unit->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 col-12 mb-1">
                        <label class="font-weight-bold">Dari Tanggal</label>
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>

                    <div class="col-md-3 col-12 mb-1">
                        <label class="font-weight-bold">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>

                    <div class="col-md-1 col-12 mb-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-block"><i class="feather icon-search"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if($selectedItem)
        <!-- Item Overview Card -->
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title font-weight-bold text-primary">
                            {{ $selectedItem->name }}
                            <span class="badge badge-light-primary ml-50">{{ $selectedItem->code }}</span>
                        </h4>
                        <small class="text-muted">
                            Kategori: {{ $selectedItem->category->name }} &bull; Satuan: {{ $selectedItem->unit->name }} &bull; Lokasi: {{ $selectedItem->location?->full_location ?? 'Gudang Utama' }}
                        </small>
                    </div>
                    <div>
                        <a href="{{ route('stock.card.pdf', ['item_id' => $selectedItem->id, 'start_date' => request('start_date'), 'end_date' => request('end_date')]) }}"
                           class="btn btn-outline-danger shadow-sm" target="_blank">
                            <i class="feather icon-printer mr-50"></i> Cetak Kartu Stok PDF
                        </a>
                    </div>
                </div>

                <!-- KPI Summary Row -->
                <div class="card-body pb-0">
                    <div class="row">
                        <div class="col-md-3 col-6 text-center border-right mb-1">
                            <h6 class="text-muted font-small-3 mb-25">Stok Saat Ini</h6>
                            <h3 class="font-weight-bold {{ $selectedItem->isLowStock() ? 'text-danger' : 'text-success' }}">
                                {{ number_format($selectedItem->current_stock, 0, ',', '.') }} {{ $selectedItem->unit->name }}
                            </h3>
                        </div>
                        <div class="col-md-3 col-6 text-center border-right mb-1">
                            <h6 class="text-muted font-small-3 mb-25">Batas Minimum (ROP)</h6>
                            <h3 class="font-weight-bold text-dark">
                                {{ number_format($selectedItem->min_stock, 0, ',', '.') }} {{ $selectedItem->unit->name }}
                            </h3>
                        </div>
                        <div class="col-md-3 col-6 text-center border-right mb-1">
                            <h6 class="text-muted font-small-3 mb-25">Total Mutasi Masuk</h6>
                            <h3 class="font-weight-bold text-info">
                                + {{ number_format($movements->whereIn('type', ['in', 'adjustment_in'])->sum('quantity'), 0, ',', '.') }}
                            </h3>
                        </div>
                        <div class="col-md-3 col-6 text-center mb-1">
                            <h6 class="text-muted font-small-3 mb-25">Total Mutasi Keluar</h6>
                            <h3 class="font-weight-bold text-danger">
                                - {{ number_format($movements->whereIn('type', ['out', 'adjustment_out'])->sum('quantity'), 0, ',', '.') }}
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- Ledger Table -->
                <div class="card-body p-0 mt-1">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 15%;">Waktu & Tanggal</th>
                                    <th>Jenis Transaksi</th>
                                    <th class="text-right" style="width: 12%;">Saldo Awal</th>
                                    <th class="text-right" style="width: 12%;">Mutasi Masuk</th>
                                    <th class="text-right" style="width: 12%;">Mutasi Keluar</th>
                                    <th class="text-right" style="width: 12%;">Saldo Akhir</th>
                                    <th>Petugas</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($movements as $m)
                                    <tr>
                                        <td>
                                            <div class="font-weight-bold">{{ $m->created_at->translatedFormat('d M Y') }}</div>
                                            <small class="text-muted">{{ $m->created_at->format('H:i:s') }}</small>
                                        </td>
                                        <td>
                                            @php
                                                $badgeClass = match($m->type) {
                                                    'in' => 'badge-success',
                                                    'out' => 'badge-danger',
                                                    'adjustment_in' => 'badge-info',
                                                    'adjustment_out' => 'badge-warning',
                                                    default => 'badge-secondary',
                                                };
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">{{ $m->type_label }}</span>
                                        </td>
                                        <td class="text-right">{{ number_format($m->balance_before, 0, ',', '.') }}</td>
                                        <td class="text-right font-weight-bold text-success">
                                            @if(in_array($m->type, ['in', 'adjustment_in']))
                                                + {{ number_format($m->quantity, 0, ',', '.') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-right font-weight-bold text-danger">
                                            @if(in_array($m->type, ['out', 'adjustment_out']))
                                                - {{ number_format($m->quantity, 0, ',', '.') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-right font-weight-bold font-medium-1 text-primary">
                                            {{ number_format($m->balance_after, 0, ',', '.') }}
                                        </td>
                                        <td><small>{{ $m->user?->name ?? 'Sistem' }}</small></td>
                                        <td><small class="text-muted">{{ $m->notes ?? '-' }}</small></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            Belum ada riwayat mutasi stok untuk barang ini pada rentang waktu terpilih.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="col-12 text-center py-5">
            <i class="feather icon-package font-large-3 text-muted mb-1 d-block"></i>
            <h5 class="text-muted">Silakan pilih barang pada formulir di atas untuk menampilkan kartu stok lengkap.</h5>
        </div>
    @endif
</div>
@endsection
