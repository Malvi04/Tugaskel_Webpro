@extends('layouts.app')

@section('title', 'Lapor Kerusakan Aset')
@section('page_title', 'Form Laporan Kerusakan Aset')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('maintenance.damage-reports.index') }}">Laporan Kerusakan</a></li>
<li class="breadcrumb-item active">Buat Laporan</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title text-danger"><i class="feather icon-alert-triangle mr-1"></i> Form Laporan Kerusakan Aset</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('maintenance.damage-reports.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label for="asset_id">Pilih Aset yang Mengalami Kerusakan <span class="text-danger">*</span></label>
                        <select name="asset_id" id="asset_id" class="form-control" required>
                            <option value="">-- Pilih Aset --</option>
                            @foreach($assets as $ast)
                                <option value="{{ $ast->id }}" {{ (old('asset_id', $selectedAsset?->id) == $ast->id) ? 'selected' : '' }}>
                                    {{ $ast->name }} ({{ $ast->asset_code }}) &bull; Lokasi: {{ $ast->location?->name ?? 'Gudang' }} &bull; Status: {{ $ast->status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="report_date">Tanggal Terjadinya Kerusakan <span class="text-danger">*</span></label>
                                <input type="date" name="report_date" id="report_date" class="form-control" value="{{ old('report_date', date('Y-m-d')) }}" required>
                            </div>
                        </div>

                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="urgency">Tingkat Urgensi Penanganan <span class="text-danger">*</span></label>
                                <select name="urgency" id="urgency" class="form-control" required>
                                    <option value="Sedang" {{ old('urgency') == 'Sedang' ? 'selected' : '' }}>Sedang (Operasional masih berjalan)</option>
                                    <option value="Tinggi" {{ old('urgency') == 'Tinggi' ? 'selected' : '' }}>Tinggi (Operasional terhenti total)</option>
                                    <option value="Rendah" {{ old('urgency') == 'Rendah' ? 'selected' : '' }}>Rendah (Kerusakan kosmetik/minor)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Uraian Gejala / Indikasi Kerusakan <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" class="form-control" rows="4" required placeholder="Jelaskan secara detail apa yang terjadi, error message, atau tanda-tanda kerusakan fisik...">{{ old('description') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="photo">Unggah Foto Bukti Kerusakan (Opsional)</label>
                        <input type="file" name="photo" id="photo" class="form-control-file" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG, WEBP (Maksimal 4MB)</small>
                    </div>

                    <div class="border-top pt-2 d-flex justify-content-between">
                        <a href="{{ route('maintenance.damage-reports.index') }}" class="btn btn-outline-secondary">
                            <i class="feather icon-arrow-left mr-50"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-danger btn-lg shadow">
                            <i class="feather icon-send mr-50"></i> Kirim Laporan Kerusakan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
