@extends('layouts.app')

@section('title', 'Ajukan Permintaan Barang')
@section('page_title', 'Form Permintaan Barang')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('stock.requests.index') }}">Permintaan Barang</a></li>
<li class="breadcrumb-item active">Ajukan Baru</li>
@endsection

@section('content')
<form action="{{ route('stock.requests.store') }}" method="POST" id="requestForm">
    @csrf

    <div class="row">
        <!-- Purpose Card -->
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="feather icon-file-text mr-1 text-primary"></i> Informasi Pengajuan Permintaan</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 col-12">
                            <div class="form-group">
                                <label>No. Pengajuan</label>
                                <input type="text" class="form-control font-weight-bold" value="{{ $requestNumber }}" readonly disabled>
                            </div>
                        </div>

                        <div class="col-md-3 col-12">
                            <div class="form-group">
                                <label>Pemohon</label>
                                <input type="text" class="form-control" value="{{ auth()->user()->name }} ({{ auth()->user()->role_label }})" readonly disabled>
                            </div>
                        </div>

                        <div class="col-md-3 col-12">
                            <div class="form-group">
                                <label>Departemen</label>
                                <select name="department_id" class="form-control">
                                    <option value="">-- Sesuai Akun --</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('department_id', auth()->user()->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3 col-12">
                            <div class="form-group">
                                <label>Tanggal Dibutuhkan <span class="text-danger">*</span></label>
                                <input type="date" name="requested_date" class="form-control" value="{{ old('requested_date', date('Y-m-d')) }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label>Tujuan / Keperluan Permintaan <span class="text-danger">*</span></label>
                                <input type="text" name="purpose" class="form-control @error('purpose') is-invalid @enderror" value="{{ old('purpose') }}" placeholder="Contoh: Kebutuhan operasional kantor bulan November / Suku cadang genset" required>
                                @error('purpose')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label>Alasan / Keterangan Tambahan</label>
                                <input type="text" name="reason" class="form-control" value="{{ old('reason') }}" placeholder="Penjelasan rinci urgensi kebutuhan...">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Card -->
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title"><i class="feather icon-box mr-1 text-primary"></i> Daftar Barang yang Diminta</h4>
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="addRequestRow()">
                        <i class="feather icon-plus mr-25"></i> Tambah Baris Barang
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0" id="requestTable">
                            <thead>
                                <tr>
                                    <th style="width: 45%;">Pilih Barang <span class="text-danger">*</span></th>
                                    <th style="width: 25%;">Jumlah Diminta <span class="text-danger">*</span></th>
                                    <th style="width: 25%;">Catatan Spesifik Item</th>
                                    <th style="width: 5%;"></th>
                                </tr>
                            </thead>
                            <tbody id="requestBody">
                                <!-- Dynamic rows -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('stock.requests.index') }}" class="btn btn-outline-secondary">
                        <i class="feather icon-arrow-left mr-50"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg shadow">
                        <i class="feather icon-send mr-50"></i> Kirim Pengajuan Permintaan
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
    let reqIndex = 0;

    function addRequestRow() {
        const tr = document.createElement('tr');
        tr.id = `req-row-${reqIndex}`;

        let itemOptions = '<option value="">-- Pilih Barang dari Gudang --</option>';
        availableItems.forEach(item => {
            itemOptions += `<option value="${item.id}" data-stock="${item.current_stock}" data-unit="${item.unit ? item.unit.name : ''}">${item.name} (${item.code}) - Stok Tersedia: ${item.current_stock} ${item.unit ? item.unit.name : ''}</option>`;
        });

        tr.innerHTML = `
            <td>
                <select name="items[${reqIndex}][item_id]" class="form-control select-item" onchange="onReqItemChange(this, ${reqIndex})" required>
                    ${itemOptions}
                </select>
            </td>
            <td>
                <div class="input-group">
                    <input type="number" step="0.01" min="0.01" name="items[${reqIndex}][quantity_requested]" class="form-control text-right" value="1" required>
                    <div class="input-group-append">
                        <span class="input-group-text font-small-2" id="req-unit-${reqIndex}">Unit</span>
                    </div>
                </div>
            </td>
            <td>
                <input type="text" name="items[${reqIndex}][notes]" class="form-control" placeholder="Catatan kegunaan...">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeReqRow(${reqIndex})">
                    <i class="feather icon-trash-2"></i>
                </button>
            </td>
        `;

        document.getElementById('requestBody').appendChild(tr);
        reqIndex++;
    }

    function onReqItemChange(selectElem, idx) {
        const selectedOpt = selectElem.options[selectElem.selectedIndex];
        const unitName = selectedOpt.getAttribute('data-unit') || 'Unit';
        document.getElementById(`req-unit-${idx}`).textContent = unitName;
    }

    function removeReqRow(idx) {
        const row = document.getElementById(`req-row-${idx}`);
        if (row) row.remove();
    }

    document.addEventListener('DOMContentLoaded', () => {
        addRequestRow();
    });
</script>
@endpush
