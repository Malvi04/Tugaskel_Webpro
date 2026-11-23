@extends('layouts.app')

@section('title', 'Buat Sesi Stock Opname')

@section('content')
<div class="content-header row mb-1">
    <div class="content-header-left col-md-8 col-12 mb-2">
        <h3 class="content-header-title">Buat Sesi Stock Opname Baru</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('audit.stock-opnames.index') }}">Stock Opname</a></li>
                    <li class="breadcrumb-item active">Buat Sesi</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content-body">
    <div class="row justify-content-center">
        <div class="col-md-8 col-12">
            <div class="card">
                <div class="card-header border-bottom">
                    <h4 class="card-title">Inisialisasi Sesi Stock Opname</h4>
                </div>
                <div class="card-body mt-2">
                    <div class="alert alert-info py-1 mb-2">
                        <i class="feather icon-info mr-1"></i>
                        Saat sesi dibuat, sistem akan otomatis melakukan <em>snapshot</em> stok sistem terkini sesuai cakupan lokasi atau kategori yang Anda tentukan.
                    </div>

                    <form action="{{ route('audit.stock-opnames.store') }}" method="POST">
                        @csrf
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">No. Dokumen SO</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control bg-light font-weight-bold" value="{{ $opnameNumber }}" readonly>
                                <small class="text-muted">Nomor dokumen otomatis dihasilkan.</small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Nama Periode / Sesi <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <input type="text" name="period_name" class="form-control @error('period_name') is-invalid @enderror" placeholder="Contoh: SO Akhir Bulan November 2026" value="{{ old('period_name') }}" required>
                                @error('period_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', date('Y-m-d')) }}" required>
                                @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Cakupan Lokasi</label>
                            <div class="col-md-9">
                                <select name="location_id" class="form-control @error('location_id') is-invalid @enderror">
                                    <option value="">Semua Lokasi Gudang / Rak</option>
                                    @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ old('location_id') == $loc->id ? 'selected' : '' }}>
                                        {{ $loc->name }} ({{ $loc->code }})
                                    </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Pilih lokasi spesifik jika ingin opname parsial per rak/ruangan.</small>
                                @error('location_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Cakupan Kategori</label>
                            <div class="col-md-9">
                                <select name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                                    <option value="">Semua Kategori Barang</option>
                                    @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Catatan Tambahan</label>
                            <div class="col-md-9">
                                <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Instruksi khusus untuk tim pencatat...">{{ old('notes') }}</textarea>
                                @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-end">
                            <a href="{{ route('audit.stock-opnames.index') }}" class="btn btn-outline-secondary mr-2">Batal</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="feather icon-check mr-1"></i> Buat Sesi & Mulai Snapshot
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
