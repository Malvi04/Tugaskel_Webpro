@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('page_title', 'Tambah Barang Baru')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('stock.items.index') }}">Katalog Barang</a></li>
<li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="feather icon-plus-circle mr-1 text-primary"></i> Form Registrasi Barang Habis Pakai</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('stock.items.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="code">Kode Barang (SKU) <span class="text-danger">*</span></label>
                                <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', 'ITM-' . strtoupper(Str::random(5))) }}" required>
                                @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-md-8 col-12">
                            <div class="form-group">
                                <label for="name">Nama Barang <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: Kertas HVS A4 80gr / Baut M8x20" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="category_id">Kategori <span class="text-danger">*</span></label>
                                <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="unit_id">Satuan Pengukuran <span class="text-danger">*</span></label>
                                <select name="unit_id" id="unit_id" class="form-control @error('unit_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Satuan --</option>
                                    @foreach($units as $unit)
                                        <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>{{ $unit->name }} ({{ $unit->code }})</option>
                                    @endforeach
                                </select>
                                @error('unit_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="location_id">Lokasi Penyimpanan / Rak</label>
                                <select name="location_id" id="location_id" class="form-control @error('location_id') is-invalid @enderror">
                                    <option value="">-- Pilih Lokasi / Rak --</option>
                                    @foreach($locations as $loc)
                                        <option value="{{ $loc->id }}" {{ old('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->full_location }}</option>
                                    @endforeach
                                </select>
                                @error('location_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="min_stock">Batas Stok Minimum (Reorder Point) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="min_stock" id="min_stock" class="form-control @error('min_stock') is-invalid @enderror" value="{{ old('min_stock', 5) }}" required min="0">
                                <small class="text-muted">Sistem akan memberi notifikasi jika saldo stok mencapai atau di bawah angka ini.</small>
                                @error('min_stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="price">Estimasi Harga Beli / Satuan (Rp)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text font-weight-bold">Rp</span>
                                    </div>
                                    <input type="text" inputmode="decimal" id="price" class="form-control currency-input @error('price') is-invalid @enderror" data-currency-target="price_value" value="{{ old('price', 0) }}" placeholder="0">
                                    <input type="hidden" name="price" id="price_value" value="{{ old('price', 0) }}">
                                    @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <small class="text-muted">Akan otomatis diperbarui saat ada transaksi barang masuk (Inbound).</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi / Spesifikasi Barang</label>
                        <textarea name="description" id="description" class="form-control" rows="3" placeholder="Informasi spesifikasi teknis atau catatan tambahan...">{{ old('description') }}</textarea>
                    </div>

                    <div class="border-top pt-2 d-flex justify-content-between">
                        <a href="{{ route('stock.items.index') }}" class="btn btn-outline-secondary">
                            <i class="feather icon-arrow-left mr-50"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="feather icon-check mr-50"></i> Simpan Barang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
