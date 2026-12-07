@extends('layouts.app')

@section('title', 'Proses Tiket ' . $ticket->ticket_number)
@section('page_title', 'Update Diagnosa & Hasil Perbaikan')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('maintenance.tickets.index') }}">Tiket Perbaikan</a></li>
<li class="breadcrumb-item"><a href="{{ route('maintenance.tickets.show', $ticket->id) }}">{{ $ticket->ticket_number }}</a></li>
<li class="breadcrumb-item active">Proses</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="feather icon-tool mr-1 text-primary"></i> Penanganan Tiket #{{ $ticket->ticket_number }} - Aset: {{ $ticket->asset->name }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('maintenance.tickets.update', $ticket->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="technician_id">Teknisi Penanggung Jawab <span class="text-danger">*</span></label>
                                <select name="technician_id" id="technician_id" class="form-control" required>
                                    @foreach($technicians as $tech)
                                        <option value="{{ $tech->id }}" {{ (old('technician_id', $ticket->technician_id) == $tech->id) ? 'selected' : '' }}>
                                            {{ $tech->name }} ({{ $tech->role_label }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="status">Status Pengerjaan Tiket <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control font-weight-bold" required onchange="onStatusChange(this.value)">
                                    <option value="Diagnosa" {{ old('status', $ticket->status) == 'Diagnosa' ? 'selected' : '' }}>Diagnosa (Pemeriksaan awal)</option>
                                    <option value="Dalam Perbaikan" {{ old('status', $ticket->status) == 'Dalam Perbaikan' ? 'selected' : '' }}>Dalam Perbaikan (Sedang dikerjakan)</option>
                                    <option value="Selesai" {{ old('status', $ticket->status) == 'Selesai' ? 'selected' : '' }}>Selesai (Aset kembali Tersedia)</option>
                                    <option value="Tidak Dapat Diperbaiki" {{ old('status', $ticket->status) == 'Tidak Dapat Diperbaiki' ? 'selected' : '' }}>Tidak Dapat Diperbaiki (Rekomendasi Disposal)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="start_date">Tanggal Mulai Pengerjaan</label>
                                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ old('start_date', $ticket->start_date?->format('Y-m-d') ?? date('Y-m-d')) }}">
                            </div>
                        </div>

                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="end_date">Tanggal Selesai Pengerjaan</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date', $ticket->end_date?->format('Y-m-d') ?? date('Y-m-d')) }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="diagnosis">Hasil Diagnosa Kerusakan</label>
                        <textarea name="diagnosis" id="diagnosis" class="form-control" rows="3" placeholder="Penyebab kerusakan, komponen yang aus/rusak...">{{ old('diagnosis', $ticket->diagnosis) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="action_taken">Tindakan / Solusi yang Dilakukan</label>
                        <textarea name="action_taken" id="action_taken" class="form-control" rows="3" placeholder="Pembersihan, penyetelan, penggantian suku cadang, kalibrasi...">{{ old('action_taken', $ticket->action_taken) }}</textarea>
                    </div>

                    <!-- Dynamic Spare Parts Usage Section -->
                    <div class="card border my-2">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center py-1">
                            <h6 class="font-weight-bold mb-0 text-primary">
                                <i class="feather icon-box mr-25"></i> Tambah Pemakaian Suku Cadang dari Gudang (Mengurangi Stok)
                            </h6>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addPartRow()">
                                <i class="feather icon-plus mr-25"></i> Tambah Baris Suku Cadang
                            </button>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 60%;">Nama Suku Cadang (Stok Tersedia)</th>
                                            <th style="width: 30%;">Jumlah Pemakaian</th>
                                            <th style="width: 10%;"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="partsBody">
                                        <!-- Dynamic parts rows -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="total_cost">Biaya Jasa / Eksternal Tambahan (Rp)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text font-weight-bold">Rp</span>
                                    </div>
                                    <input type="text" inputmode="decimal" id="total_cost" class="form-control currency-input @error('total_cost') is-invalid @enderror" data-currency-target="total_cost_raw" value="{{ old('total_cost', $ticket->total_cost) }}" placeholder="0">
                                    <input type="hidden" name="total_cost" id="total_cost_raw" value="{{ old('total_cost', $ticket->total_cost) }}">
                                    @error('total_cost')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <small class="text-muted">Biaya suku cadang di atas akan otomatis dihitung dan ditambahkan ke total.</small>
                            </div>
                        </div>
                    </div>

                    <!-- Disposal Recommendation Section -->
                    <div class="card bg-light-danger border-danger p-2 mt-2">
                        <div class="custom-control custom-checkbox mb-1">
                            <input type="checkbox" name="disposal_recommended" class="custom-control-input" id="disposal_recommended" value="1" {{ old('disposal_recommended', $ticket->disposal_recommended) ? 'checked' : '' }} onchange="toggleDisposalBox(this.checked)">
                            <label class="custom-control-label text-danger font-weight-bold" for="disposal_recommended">
                                Beri Rekomendasi Disposal (Aset sudah tidak ekonomis/layak diperbaiki)
                            </label>
                        </div>

                        <div id="disposalReasonBox" class="{{ old('disposal_recommended', $ticket->disposal_recommended) ? '' : 'd-none' }}">
                            <label class="font-weight-bold text-danger font-small-3">Alasan & Rekomendasi Disposal Teknisi:</label>
                            <textarea name="disposal_reason" class="form-control" rows="2" placeholder="Jelaskan alasan teknis mengapa perbaikan tidak disarankan...">{{ old('disposal_reason', $ticket->disposal_reason) }}</textarea>
                        </div>
                    </div>

                    <div class="border-top pt-2 d-flex justify-content-between">
                        <a href="{{ route('maintenance.tickets.show', $ticket->id) }}" class="btn btn-outline-secondary">
                            <i class="feather icon-arrow-left mr-50"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary btn-lg shadow">
                            <i class="feather icon-save mr-50"></i> Simpan Hasil Diagnosa & Perbaikan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const availableItems = @json($items);
    let partIndex = 0;

    function addPartRow() {
        const tr = document.createElement('tr');
        tr.id = `part-row-${partIndex}`;

        let itemOptions = '<option value="">-- Pilih Suku Cadang --</option>';
        availableItems.forEach(item => {
            itemOptions += `<option value="${item.id}" data-stock="${item.current_stock}" data-unit="${item.unit ? item.unit.name : ''}">${item.name} (${item.code}) - Stok: ${item.current_stock} ${item.unit ? item.unit.name : ''}</option>`;
        });

        tr.innerHTML = `
            <td>
                <select name="parts[${partIndex}][item_id]" class="form-control" onchange="onPartChange(this, ${partIndex})" required>
                    ${itemOptions}
                </select>
            </td>
            <td>
                <div class="input-group">
                    <input type="number" step="0.01" min="0.01" name="parts[${partIndex}][quantity]" id="pqty-${partIndex}" class="form-control text-right" value="1" required>
                    <div class="input-group-append">
                        <span class="input-group-text font-small-2" id="punit-${partIndex}">Unit</span>
                    </div>
                </div>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removePartRow(${partIndex})">
                    <i class="feather icon-trash-2"></i>
                </button>
            </td>
        `;

        document.getElementById('partsBody').appendChild(tr);
        partIndex++;
    }

    function onPartChange(sel, idx) {
        const opt = sel.options[sel.selectedIndex];
        const unit = opt.getAttribute('data-unit') || 'Unit';
        const stock = parseFloat(opt.getAttribute('data-stock')) || 0;

        document.getElementById(`punit-${idx}`).textContent = unit;
        document.getElementById(`pqty-${idx}`).max = stock;
    }

    function removePartRow(idx) {
        const row = document.getElementById(`part-row-${idx}`);
        if (row) row.remove();
    }

    function onStatusChange(val) {
        if (val === 'Tidak Dapat Diperbaiki') {
            document.getElementById('disposal_recommended').checked = true;
            toggleDisposalBox(true);
        }
    }

    function toggleDisposalBox(checked) {
        const box = document.getElementById('disposalReasonBox');
        if (checked) {
            box.classList.remove('d-none');
        } else {
            box.classList.add('d-none');
        }
    }
</script>
@endpush
