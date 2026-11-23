@extends('layouts.app')

@section('title', 'Ajukan Peminjaman Aset')
@section('page_title', 'Form Peminjaman Aset')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('assets.loans.index') }}">Peminjaman</a></li>
<li class="breadcrumb-item active">Ajukan Baru</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="feather icon-calendar mr-1 text-primary"></i> Formulir Pengajuan Peminjaman</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('assets.loans.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="asset_id">Pilih Aset (Hanya yang Berstatus Tersedia) <span class="text-danger">*</span></label>
                        <select name="asset_id" id="asset_id" class="form-control @error('asset_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Aset yang Tersedia --</option>
                            @foreach($availableAssets as $ast)
                                <option value="{{ $ast->id }}" {{ (old('asset_id', $selectedAsset?->id) == $ast->id) ? 'selected' : '' }}>
                                    {{ $ast->name }} ({{ $ast->asset_code }}) &bull; {{ $ast->category->name }} &bull; Kondisi: {{ $ast->condition }}
                                </option>
                            @endforeach
                        </select>
                        @error('asset_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="loan_date">Tanggal Mulai Pinjam <span class="text-danger">*</span></label>
                                <input type="date" name="loan_date" id="loan_date" class="form-control @error('loan_date') is-invalid @enderror" value="{{ old('loan_date', date('Y-m-d')) }}" required>
                                @error('loan_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="expected_return_date">Rencana Tanggal Pengembalian <span class="text-danger">*</span></label>
                                <input type="date" name="expected_return_date" id="expected_return_date" class="form-control @error('expected_return_date') is-invalid @enderror" value="{{ old('expected_return_date', date('Y-m-d', strtotime('+3 days'))) }}" required>
                                @error('expected_return_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="purpose">Tujuan & Keperluan Penggunaan <span class="text-danger">*</span></label>
                        <input type="text" name="purpose" id="purpose" class="form-control @error('purpose') is-invalid @enderror" value="{{ old('purpose') }}" placeholder="Contoh: Kegiatan rapat koordinasi cabang di Aula / Presentasi klien" required>
                        @error('purpose')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="notes">Catatan Tambahan (Opsional)</label>
                        <textarea name="notes" id="notes" class="form-control" rows="2" placeholder="Informasi pendukung lainnya...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="border-top pt-2 d-flex justify-content-between">
                        <a href="{{ route('assets.loans.index') }}" class="btn btn-outline-secondary">
                            <i class="feather icon-arrow-left mr-50"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary btn-lg shadow">
                            <i class="feather icon-send mr-50"></i> Kirim Permohonan Peminjaman
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
