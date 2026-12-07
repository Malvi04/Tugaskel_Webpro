@extends('layouts.app')

@section('title', 'Input Hasil Fisik SO #' . $stockOpname->opname_number)

@section('content')
<div class="content-header row mb-1">
    <div class="content-header-left col-md-8 col-12 mb-2">
        <h3 class="content-header-title">Input Perhitungan Fisik Stock Opname</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('audit.stock-opnames.index') }}">Stock Opname</a></li>
                    <li class="breadcrumb-item active">Input Fisik #{{ $stockOpname->opname_number }}</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="content-header-right col-md-4 col-12 text-md-right">
        <a href="{{ route('audit.stock-opnames.show', $stockOpname->id) }}" class="btn btn-outline-secondary">
            <i class="feather icon-arrow-left mr-1"></i> Kembali ke Detail
        </a>
    </div>
</div>

<div class="content-body">
    <!-- Header Info Card -->
    <div class="card mb-2 bg-light">
        <div class="card-body p-2">
            <div class="row">
                <div class="col-md-3">
                    <small class="text-muted d-block">No. Dokumen</small>
                    <strong class="font-medium-1 text-primary">{{ $stockOpname->opname_number }}</strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block">Periode</small>
                    <strong>{{ $stockOpname->period_name }}</strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block">Tanggal Pelaksanaan</small>
                    <strong>{{ \Carbon\Carbon::parse($stockOpname->start_date)->translatedFormat('d F Y') }}</strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block">Cakupan</small>
                    <span>Lokasi: {{ $stockOpname->location->name ?? 'Semua' }} | Kategori: {{ $stockOpname->category->name ?? 'Semua' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Count Form -->
    <form action="{{ route('audit.stock-opnames.save-count', $stockOpname->id) }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                <h4 class="card-title">Daftar Barang & Perhitungan Fisik ({{ $stockOpname->lines->count() }} Item)</h4>
                <div class="card-tools">
                    <span class="badge badge-warning"><i class="feather icon-alert-triangle mr-1"></i> Periksa fisik dengan teliti</span>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="table-count">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Kode & Nama Barang</th>
                            <th>Lokasi Rak</th>
                            <th class="text-center" style="width: 130px;">Stok Sistem</th>
                            <th class="text-center" style="width: 160px;">Fisik Aktual <span class="text-danger">*</span></th>
                            <th class="text-center" style="width: 120px;">Selisih</th>
                            <th>Keterangan Selisih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stockOpname->lines as $index => $line)
                        <tr class="line-row" data-line-id="{{ $line->id }}">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong class="text-primary">{{ $line->item->code }}</strong>
                                <span class="d-block">{{ $line->item->name }}</span>
                                <small class="text-muted">Satuan: {{ $line->item->unit->name ?? '-' }}</small>
                            </td>
                            <td>{{ $line->item->location->name ?? '-' }}</td>
                            <td class="text-center font-weight-bold">
                                <span class="system-qty" data-qty="{{ (float)$line->system_stock }}">
                                    {{ number_format($line->system_stock, 0, ',', '.') }}
                                </span>
                            </td>
                            <td>
                                <input type="number" 
                                       step="any" 
                                       min="0" 
                                       name="lines[{{ $line->id }}][physical_stock]" 
                                       class="form-control form-control-sm text-center font-weight-bold physical-input" 
                                       value="{{ old("lines.{$line->id}.physical_stock", (float) $line->physical_stock) }}" 
                                       required>
                            </td>
                            <td class="text-center">
                                <span class="diff-badge badge badge-success">0</span>
                            </td>
                            <td>
                                <input type="text" 
                                       name="lines[{{ $line->id }}][notes]" 
                                       class="form-control form-control-sm" 
                                       placeholder="Penyebab selisih / catatan..." 
                                       value="{{ old("lines.{$line->id}.notes", $line->notes) }}">
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Tidak ada data barang yang memenuhi cakupan filter.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-light d-flex justify-content-between align-items-center">
                <div>
                    <span class="mr-3">Total Item dengan Selisih: <strong id="total-diff-items" class="text-danger">0</strong></span>
                </div>
                <div>
                    <a href="{{ route('audit.stock-opnames.show', $stockOpname->id) }}" class="btn btn-outline-secondary mr-2">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="feather icon-save mr-1"></i> Simpan Hasil Perhitungan Fisik
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document-addEventListener('DOMContentLoaded', function() {
    function calculateLine(row) {
        const sysQty = parseFloat(row.querySelector('.system-qty').getAttribute('data-qty')) || 0;
        const physInput = row.querySelector('.physical-input');
        const physQty = parseFloat(physInput.value) || 0;
        const diff = physQty - sysQty;
        const badge = row.querySelector('.diff-badge');

        if (diff === 0) {
            badge.className = 'diff-badge badge badge-success';
            badge.textContent = '0 (Cocok)';
        } else if (diff > 0) {
            badge.className = 'diff-badge badge badge-info';
            badge.textContent = '+' + diff;
        } else {
            badge.className = 'diff-badge badge badge-danger';
            badge.textContent = diff;
        }
    }

    function updateTotalDiff() {
        let diffCount = 0;
        document.querySelectorAll('.line-row').forEach(function(row) {
            const sysQty = parseFloat(row.querySelector('.system-qty').getAttribute('data-qty')) || 0;
            const physInput = row.querySelector('.physical-input');
            const physQty = parseFloat(physInput.value) || 0;
            if (sysQty !== physQty) {
                diffCount++;
            }
        });
        const el = document.getElementById('total-diff-items');
        if (el) el.textContent = diffCount;
    }

    document.querySelectorAll('.physical-input').forEach(function(input) {
        input.addEventListener('input', function() {
            const row = this.closest('.line-row');
            calculateLine(row);
            updateTotalDiff();
        });
    });

    // Run initial on page load
    document.querySelectorAll('.line-row').forEach(function(row) {
        calculateLine(row);
    });
    updateTotalDiff();
});
</script>
@endpush
