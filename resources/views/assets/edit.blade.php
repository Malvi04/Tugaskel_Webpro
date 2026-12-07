@extends('layouts.app')

@section('title', 'Edit Aset')
@section('page_title', 'Edit Data Aset')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('assets.index') }}">Aset</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="feather icon-edit mr-1 text-primary"></i> Edit Aset: {{ $asset->name }} ({{ $asset->asset_code }})</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('assets.update', $asset->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="asset_code">Kode Aset</label>
                                <input type="text" name="asset_code" id="asset_code" class="form-control font-weight-bold" value="{{ old('asset_code', $asset->asset_code) }}" required>
                            </div>
                        </div>

                        <div class="col-md-8 col-12">
                            <div class="form-group">
                                <label for="name">Nama Aset <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $asset->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="category_id">Kategori Aset <span class="text-danger">*</span></label>
                                <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id', $asset->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="brand_model">Merek / Model</label>
                                <input type="text" name="brand_model" id="brand_model" class="form-control" value="{{ old('brand_model', $asset->brand_model) }}">
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="serial_number">Nomor Seri (S/N)</label>
                                <input type="text" name="serial_number" id="serial_number" class="form-control" value="{{ old('serial_number', $asset->serial_number) }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="location_id">Lokasi Penempatan</label>
                                <select name="location_id" id="location_id" class="form-control">
                                    <option value="">-- Tanpa Lokasi Tertentu --</option>
                                    @foreach($locations as $loc)
                                        <option value="{{ $loc->id }}" {{ old('location_id', $asset->location_id) == $loc->id ? 'selected' : '' }}>{{ $loc->full_location }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="department_id">Departemen / Divisi Pemilik</label>
                                <select name="department_id" id="department_id" class="form-control">
                                    <option value="">-- Umum / Logistik --</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('department_id', $asset->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="user_id">Penanggung Jawab (PIC)</label>
                                <select name="user_id" id="user_id" class="form-control">
                                    <option value="">-- Tidak Ada PIC Khusus --</option>
                                    @foreach($users as $u)
                                        <option value="{{ $u->id }}" {{ old('user_id', $asset->user_id) == $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ $u->role_label }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="acquisition_date">Tanggal Perolehan</label>
                                <input type="date" name="acquisition_date" id="acquisition_date" class="form-control" value="{{ old('acquisition_date', $asset->acquisition_date?->format('Y-m-d')) }}">
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="acquisition_value">Nilai Perolehan (Rp)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text font-weight-bold">Rp</span>
                                    </div>
                                    <input type="text" inputmode="decimal" id="acquisition_value" class="form-control currency-input @error('acquisition_value') is-invalid @enderror" data-currency-target="acquisition_value_raw" value="{{ old('acquisition_value', $asset->acquisition_value) }}" placeholder="0">
                                    <input type="hidden" name="acquisition_value" id="acquisition_value_raw" value="{{ old('acquisition_value', $asset->acquisition_value) }}">
                                    @error('acquisition_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="condition">Kondisi</label>
                                <select name="condition" id="condition" class="form-control" required>
                                    <option value="Baik" {{ old('condition', $asset->condition) == 'Baik' ? 'selected' : '' }}>Baik (Normal)</option>
                                    <option value="Rusak Ringan" {{ old('condition', $asset->condition) == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                    <option value="Rusak Berat" {{ old('condition', $asset->condition) == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="photo">Ganti Foto Aset (Opsional)</label>
                                <input type="file" name="photo" id="photo" class="form-control-file" accept="image/*">
                                @if($asset->photo_path)
                                    <div class="mt-1">
                                        <img src="{{ asset('storage/' . $asset->photo_path) }}" class="rounded border" style="height: 70px;">
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="description">Deskripsi / Catatan Tambahan</label>
                                <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $asset->description) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="border-top pt-2 d-flex justify-content-between">
                        <a href="{{ route('assets.show', $asset->id) }}" class="btn btn-outline-secondary">
                            <i class="feather icon-arrow-left mr-50"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="feather icon-save mr-50"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
