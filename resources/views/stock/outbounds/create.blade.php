@extends('layouts.app')

@section('title', 'Catat Pengeluaran Barang')
@section('page_title', 'Form Barang Keluar Manual')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('stock.outbounds.index') }}">Barang Keluar</a></li>
<li class="breadcrumb-item active">Manual Outbound</li>
@endsection

@section('content')
<form action="{{ route('stock.outbounds.store') }}" method="POST" id="outboundForm">
    @csrf

    <div class="row">
        <!-- Header Info Card -->
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="feather icon-truck mr-1 text-primary"></i> Informasi Surat Jalan Keluar</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 col-12">
                            <div class="form-group">
                                <label>No. Dokumen Outbound</label>
                                <input type="text" class="form-control font-weight-bold" value="{{ $docNumber }}" readonly disabled>
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label>Penerima Barang <span class="text-danger">*</span></label>
                                <select name="recipient_id" class="form-control" required>
                                    <option value="">-- Pilih Staf / Penerima --</option>
                                    @foreach($users as $u)
                                        <option value="{{ $u->id }}" {{ old('recipient_id') == $u->id ? 'selected' : '' }}>
                                            {{ $u->name }} ({{ $u->department?->name ?? $u->role_label }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3 col-12">
                            <div class="form-group">
                                <label>Tanggal Pengeluaran <span class="text-danger">*</span></label>
                                <input type="date" name="date" class="form-control" value="{{ old('date', date('Y-m-d')) }}" required>
                            </div>
                        </div>

                        <div class="col-md-2 col-12">
                            <div class="form-group">
                                <label>Petugas Gudang</label>
                                <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly disabled>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label>Catatan / Alasan Pengeluaran (Opsional)</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Keterangan pengeluaran barang..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Table Card -->
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title"><i class="feather icon-box mr-1 text-primary"></i> Daftar Barang yang Dikeluarkan</h4>
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="addOutboundRow()">
                        <i class="feather icon-plus mr-25"></i> Tambah Baris Barang
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0" id="outboundTable">
                            <thead>
                                <tr>
                                    <th style="width: 50%;">Pilih Barang (Stok Tersedia) <span class="text-danger">*</span></th>
                                    <th style="width: 20%;">Jumlah Keluar <span class="text-danger">*</span></th>
                                    <th style="width: 25%;">Catatan Tambahan</th>
                                    <th style="width: 5%;"></th>
                                </tr>
                            </thead>
                            <tbody id="outboundBody">
                                <!-- Dynamic rows -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('stock.outbounds.index') }}" class="btn btn-outline-secondary">
                        <i class="feather icon-arrow-left mr-50"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg shadow">
                        <i class="feather icon-check-circle mr-50"></i> Simpan Outbound & Kurangi Stok
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const availableItems = @json($items);
    let outIndex = 0;

    function addOutboundRow() {
        const tr = document.createElement('tr');
        tr.id = `out-row-${outIndex}`;

        let itemOptions = '<option value="">-- Pilih Barang dari Gudang --</option>';
        availableItems.forEach(item => {
            itemOptions += `<option value="${item.id}" data-stock="${item.current_stock}" data-unit="${item.unit ? item.unit.name : ''}">${item.name} (${item.code}) - Stok: ${item.current_stock} ${item.unit ? item.unit.name : ''}</option>`;
        });

        tr.innerHTML = `
            <td>
                <select name="items[${outIndex}][item_id]" class="form-control select-item" onchange="onOutItemChange(this, ${outIndex})" required>
                    ${itemOptions}
                </select>
            </td>
            <td>
                <div class="input-group">
                    <input type="number" step="0.01" min="0.01" name="items[${outIndex}][quantity]" id="qty-${outIndex}" class="form-control text-right" value="1" required>
                    <div class="input-group-append">
                        <span class="input-group-text font-small-2" id="out-unit-${outIndex}">Unit</span>
                    </div>
                </div>
            </td>
            <td>
                <input type="text" name="items[${outIndex}][notes]" class="form-control" placeholder="Keterangan...">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeOutRow(${outIndex})">
                    <i class="feather icon-trash-2"></i>
                </button>
            </td>
        `;

        document.getElementById('outboundBody').appendChild(tr);
        outIndex++;
    }

    function onOutItemChange(selectElem, idx) {
        const selectedOpt = selectElem.options[selectElem.selectedIndex];
        const unitName = selectedOpt.getAttribute('data-unit') || 'Unit';
        const maxStock = parseFloat(selectedOpt.getAttribute('data-stock')) || 0;

        document.getElementById(`out-unit-${idx}`).textContent = unitName;
        const qtyInput = document.getElementById(`qty-${idx}`);
        qtyInput.max = maxStock;
    }

    function removeOutRow(idx) {
        const row = document.getElementById(`out-row-${idx}`);
        if (row) row.remove();
    }

    document.addEventListener('DOMContentLoaded', () => {
        addOutboundRow();
    });
</script>
@endpush
