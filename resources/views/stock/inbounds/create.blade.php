@extends('layouts.app')

@section('title', 'Catat Barang Masuk')
@section('page_title', 'Form Barang Masuk / Inbound')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('stock.inbounds.index') }}">Barang Masuk</a></li>
<li class="breadcrumb-item active">Penerimaan Baru</li>
@endsection

@section('content')
<form action="{{ route('stock.inbounds.store') }}" method="POST" id="inboundForm">
    @csrf

    <div class="row">
        <!-- Header Info Card -->
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="feather icon-file-text mr-1 text-primary"></i> Informasi Dokumen Penerimaan</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 col-12">
                            <div class="form-group">
                                <label>No. Dokumen Inbound <span class="text-danger">*</span></label>
                                <input type="text" name="document_number" class="form-control font-weight-bold" value="{{ old('document_number', $docNumber) }}" required>
                                <small class="text-muted">Format otomatis: INB/YYYY/MM/XXXX</small>
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label>Pilih Supplier / Vendor <span class="text-danger">*</span></label>
                                <select name="supplier_id" class="form-control" required>
                                    <option value="">-- Pilih Supplier --</option>
                                    @foreach($suppliers as $sup)
                                        <option value="{{ $sup->id }}" {{ old('supplier_id') == $sup->id ? 'selected' : '' }}>
                                            {{ $sup->name }} ({{ $sup->code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3 col-12">
                            <div class="form-group">
                                <label>Tanggal Penerimaan <span class="text-danger">*</span></label>
                                <input type="date" name="date" class="form-control" value="{{ old('date', date('Y-m-d')) }}" required>
                            </div>
                        </div>

                        <div class="col-md-2 col-12">
                            <div class="form-group">
                                <label>Petugas Penerima</label>
                                <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly disabled>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label>Catatan / Keterangan (Opsional)</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Nomor surat jalan vendor / kondisi kemasan...">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Table Card -->
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title"><i class="feather icon-box mr-1 text-primary"></i> Daftar Barang Masuk</h4>
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="addItemRow()">
                        <i class="feather icon-plus mr-25"></i> Tambah Baris Barang
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0" id="itemsTable">
                            <thead>
                                <tr>
                                    <th style="width: 35%;">Barang <span class="text-danger">*</span></th>
                                    <th style="width: 15%;">Jumlah Masuk <span class="text-danger">*</span></th>
                                    <th style="width: 20%;">Harga Beli / Satuan (Rp)</th>
                                    <th style="width: 15%;">Simpan di Rak/Lokasi</th>
                                    <th class="text-right" style="width: 15%;">Subtotal (Rp)</th>
                                    <th style="width: 50px;"></th>
                                </tr>
                            </thead>
                            <tbody id="itemsBody">
                                <!-- Dynamic rows added here -->
                            </tbody>
                            <tfoot>
                                <tr class="bg-light font-weight-bold">
                                    <td colspan="4" class="text-right font-medium-1">TOTAL NILAI PEMBELIAN:</td>
                                    <td class="text-right font-medium-2 text-primary" id="grandTotal">Rp 0</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <a href="{{ route('stock.inbounds.index') }}" class="btn btn-outline-secondary">
                        <i class="feather icon-arrow-left mr-50"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg shadow">
                        <i class="feather icon-check-circle mr-50"></i> Simpan Inbound & Update Stok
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
    const availableLocations = @json($locations);
    let rowIndex = 0;

    function addItemRow() {
        const tr = document.createElement('tr');
        tr.id = `row-${rowIndex}`;

        let itemOptions = '<option value="">-- Pilih Barang --</option>';
        availableItems.forEach(item => {
            itemOptions += `<option value="${item.id}" data-price="${item.price}" data-unit="${item.unit ? item.unit.name : ''}" data-location="${item.location_id || ''}">${item.name} (${item.code}) - Stok: ${item.current_stock}</option>`;
        });

        let locOptions = '<option value="">-- Sesuai Default --</option>';
        availableLocations.forEach(loc => {
            const label = [loc.name, loc.rack ? 'Rak: ' + loc.rack : ''].filter(Boolean).join(' - ');
            locOptions += `<option value="${loc.id}">${label}</option>`;
        });

        tr.innerHTML = `
            <td>
                <select name="items[${rowIndex}][item_id]" class="form-control select-item" onchange="onItemChange(this, ${rowIndex})" required>
                    ${itemOptions}
                </select>
            </td>
            <td>
                <div class="input-group">
                    <input type="number" step="0.01" min="0.01" name="items[${rowIndex}][quantity]" class="form-control input-qty text-right" value="1" oninput="calculateSubtotal(${rowIndex})" required>
                    <div class="input-group-append">
                        <span class="input-group-text font-small-2 unit-label" id="unit-${rowIndex}">Unit</span>
                    </div>
                </div>
            </td>
            <td>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text font-small-2">Rp</span>
                    </div>
                    <input type="text" inputmode="decimal" class="form-control currency-input input-price-display text-right" value="0" placeholder="0" oninput="calculateSubtotal(${rowIndex})">
                    <input type="hidden" name="items[${rowIndex}][unit_price]" class="input-price" value="0">
                </div>
            </td>
            <td>
                <select name="items[${rowIndex}][location_id]" class="form-control select-location" id="loc-${rowIndex}">
                    ${locOptions}
                </select>
            </td>
            <td class="text-right font-weight-bold subtotal-display" id="subtotal-${rowIndex}">
                Rp 0
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeRow(${rowIndex})">
                    <i class="feather icon-trash-2"></i>
                </button>
            </td>
        `;

        document.getElementById('itemsBody').appendChild(tr);
        window.initCurrencyInputs(tr);
        rowIndex++;
        calculateGrandTotal();
    }

    function onItemChange(selectElem, idx) {
        const selectedOpt = selectElem.options[selectElem.selectedIndex];
        const defaultPrice = selectedOpt.getAttribute('data-price') || 0;
        const unitName = selectedOpt.getAttribute('data-unit') || 'Unit';
        const defaultLoc = selectedOpt.getAttribute('data-location') || '';

        const row = document.getElementById(`row-${idx}`);
        window.setCurrencyInputValue(row.querySelector('.input-price-display'), defaultPrice);
        document.getElementById(`unit-${idx}`).textContent = unitName;

        if (defaultLoc) {
            document.getElementById(`loc-${idx}`).value = defaultLoc;
        }

        calculateSubtotal(idx);
    }

    function calculateSubtotal(idx) {
        const row = document.getElementById(`row-${idx}`);
        if (!row) return;

        const qty = parseFloat(row.querySelector('.input-qty').value) || 0;
        const price = parseFloat(row.querySelector('.input-price').value) || 0;
        const subtotal = qty * price;

        document.getElementById(`subtotal-${idx}`).textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        calculateGrandTotal();
    }

    function calculateGrandTotal() {
        let total = 0;
        const rows = document.querySelectorAll('#itemsBody tr');
        rows.forEach(tr => {
            const qty = parseFloat(tr.querySelector('.input-qty')?.value) || 0;
            const price = parseFloat(tr.querySelector('.input-price')?.value) || 0;
            total += (qty * price);
        });

        document.getElementById('grandTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    function removeRow(idx) {
        const row = document.getElementById(`row-${idx}`);
        if (row) {
            row.remove();
            calculateGrandTotal();
        }
    }

    // Add initial row on load
    document.addEventListener('DOMContentLoaded', () => {
        addItemRow();
    });
</script>
@endpush
