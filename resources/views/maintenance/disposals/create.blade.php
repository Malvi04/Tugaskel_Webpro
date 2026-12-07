@extends('layouts.app')

@section('title', 'Buat Usulan Disposal')
@section('page_title', 'Form Usulan Penghapusan (Disposal) Aset')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('maintenance.disposals.index') }}">Disposal</a></li>
<li class="breadcrumb-item active">Usulan Baru</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title text-danger"><i class="feather icon-trash-2 mr-1"></i> Form Pengajuan Usulan Disposal</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-warning mb-2 font-small-3">
                    <i class="feather icon-alert-triangle mr-25"></i>
                    <strong>Penting:</strong> Usulan disposal memerlukan <strong>Approval resmi dari Owner / Pimpinan</strong>. Aset yang telah disetujui untuk di-disposal akan berstatus <em>Disposed</em> secara permanen dan tidak dapat dipinjam kembali.
                </div>

                <form action="{{ route('maintenance.disposals.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label>No. Usulan Dokumen</label>
                                <input type="text" class="form-control font-weight-bold" value="{{ $proposalNumber }}" readonly disabled>
                            </div>
                        </div>

                        <div class="col-md-8 col-12">
                            <div class="form-group">
                                <label for="asset_id">Pilih Aset yang Diusulkan <span class="text-danger">*</span></label>
                                <select name="asset_id" id="asset_id" class="form-control" required onchange="onAssetChange(this)">
                                    <option value="">-- Pilih Aset --</option>
                                    @foreach($assets as $ast)
                                        <option value="{{ $ast->id }}"
                                                data-value="{{ $ast->acquisition_value }}"
                                                data-cond="{{ $ast->condition }}"
                                                data-status="{{ $ast->status }}"
                                                {{ (old('asset_id', $selectedAsset?->id) == $ast->id) ? 'selected' : '' }}>
                                            {{ $ast->name }} ({{ $ast->asset_code }}) &bull; Kondisi: {{ $ast->condition }} &bull; Nilai: Rp {{ number_format($ast->acquisition_value, 0) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="disposal_method">Metode Penghapusan <span class="text-danger">*</span></label>
                                <select name="disposal_method" id="disposal_method" class="form-control font-weight-bold" required>
                                    <option value="Musnahkan" {{ old('disposal_method') == 'Musnahkan' ? 'selected' : '' }}>Musnahkan / Dihancurkan</option>
                                    <option value="Jual" {{ old('disposal_method') == 'Jual' ? 'selected' : '' }}>Jual / Lelang Sisa</option>
                                    <option value="Hibah" {{ old('disposal_method') == 'Hibah' ? 'selected' : '' }}>Hibah / Disumbangkan</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="estimated_residual_value">Estimasi Nilai Sisa (Rp) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text font-weight-bold">Rp</span>
                                    </div>
                                    <input type="text" inputmode="decimal" id="estimated_residual_value" class="form-control font-weight-bold currency-input @error('estimated_residual_value') is-invalid @enderror" data-currency-target="estimated_residual_value_raw" value="{{ old('estimated_residual_value', 0) }}" placeholder="0" required>
                                    <input type="hidden" name="estimated_residual_value" id="estimated_residual_value_raw" value="{{ old('estimated_residual_value', 0) }}">
                                    @error('estimated_residual_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="repair_cost_estimate">Estimasi Biaya Perbaikan jika Dipaksakan (Rp)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text font-weight-bold">Rp</span>
                                    </div>
                                    <input type="text" inputmode="decimal" id="repair_cost_estimate" class="form-control currency-input @error('repair_cost_estimate') is-invalid @enderror" data-currency-target="repair_cost_estimate_raw" value="{{ old('repair_cost_estimate', 0) }}" placeholder="0">
                                    <input type="hidden" name="repair_cost_estimate" id="repair_cost_estimate_raw" value="{{ old('repair_cost_estimate', 0) }}">
                                    @error('repair_cost_estimate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="technician_recommendation">Rekomendasi Teknis dari Teknisi</label>
                        <textarea name="technician_recommendation" id="technician_recommendation" class="form-control" rows="2" placeholder="Catatan evaluasi teknis, perbandingan biaya perbaikan vs nilai aset...">{{ old('technician_recommendation') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="reason">Alasan Penghapusan / Disposal <span class="text-danger">*</span></label>
                        <textarea name="reason" id="reason" class="form-control" rows="3" required placeholder="Jelaskan secara komprehensif pertimbangan usulan penghapusan aset...">{{ old('reason') }}</textarea>
                    </div>

                    <div class="border-top pt-2 d-flex justify-content-between">
                        <a href="{{ route('maintenance.disposals.index') }}" class="btn btn-outline-secondary">
                            <i class="feather icon-arrow-left mr-50"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-danger btn-lg shadow">
                            <i class="feather icon-send mr-50"></i> Kirim Usulan ke Owner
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
    function onAssetChange(sel) {
        // Can auto-fill recommendation if needed
    }
</script>
@endpush
