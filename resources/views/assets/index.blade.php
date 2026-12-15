@extends('layouts.app')

@section('title', 'Daftar Aset')
@section('page_title', 'Manajemen Aset Fisik')

@section('breadcrumb')
<li class="breadcrumb-item">Siklus Hidup Aset</li>
<li class="breadcrumb-item active">Daftar Aset</li>
@endsection

@section('page_actions')
<a href="{{ route('assets.scanner') }}" class="btn btn-outline-primary mr-50">
    <i class="feather icon-camera mr-50"></i> Scan QR Kamera
</a>
@can('admin')
<a href="{{ route('assets.qr-print') }}" class="btn btn-outline-secondary mr-50">
    <i class="feather icon-printer mr-50"></i> Cetak Label QR
</a>
<a href="{{ route('assets.create') }}" class="btn btn-primary shadow">
    <i class="feather icon-plus mr-50"></i> Registrasi Aset Baru
</a>
@endcan
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <form action="{{ route('assets.index') }}" method="GET" class="row">
                    <div class="col-md-3 col-12 mb-1">
                        <input type="text" name="search" class="form-control" placeholder="Cari nama, kode, serial..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2 col-12 mb-1">
                        <select name="category_id" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 col-12 mb-1">
                        <select name="location_id" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Lokasi --</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 col-12 mb-1">
                        <select name="status" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Status Aset --</option>
                            @foreach(['Tersedia', 'Dipinjam', 'Rusak', 'Rusak Berat', 'Dalam Perbaikan', 'Menunggu Disposal', 'Dihapuskan'] as $st)
                                <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 col-12 mb-1">
                        <select name="condition" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Kondisi --</option>
                            <option value="Baik" {{ request('condition') == 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Rusak Ringan" {{ request('condition') == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                            <option value="Rusak Berat" {{ request('condition') == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                        </select>
                    </div>
                    <div class="col-md-1 col-12 mb-1">
                        <button type="submit" class="btn btn-primary btn-block"><i class="feather icon-filter"></i></button>
                    </div>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 50px;">Foto</th>
                                <th>Kode & Nama Aset</th>
                                <th>Kategori & Merek</th>
                                <th>Lokasi & Departemen</th>
                                <th>Kondisi</th>
                                <th>Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assets as $asset)
                                <tr>
                                    <td>
                                        @if($asset->photo_path)
                                            <img src="{{ asset('storage/' . $asset->photo_path) }}" alt="{{ $asset->name }}" class="rounded" style="width: 45px; height: 45px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="width: 45px; height: 45px;">
                                                <i class="feather icon-image"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">
                                            <a href="{{ route('assets.show', $asset->id) }}" class="text-primary">{{ $asset->name }}</a>
                                        </div>
                                        <small class="badge badge-light-primary">{{ $asset->asset_code }}</small>
                                        @if($asset->serial_number)
                                            <small class="text-muted ml-50">SN: {{ $asset->serial_number }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div>{{ $asset->category->name }}</div>
                                        <small class="text-muted">{{ $asset->brand_model ?? '-' }}</small>
                                    </td>
                                    <td>
                                        <div><i class="feather icon-map-pin mr-25"></i> {{ $asset->location?->name ?? 'Gudang' }}</div>
                                        <small class="text-muted">{{ $asset->department?->name ?? 'Umum' }} &bull; PIC: {{ $asset->pic?->name ?? '-' }}</small>
                                    </td>
                                    <td>
                                        @php
                                            $condClass = match($asset->condition) {
                                                'Baik' => 'badge-success',
                                                'Rusak Ringan' => 'badge-warning',
                                                'Rusak Berat' => 'badge-danger',
                                                default => 'badge-secondary',
                                            };
                                        @endphp
                                        <span class="badge {{ $condClass }}">{{ $asset->condition }}</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $asset->status_badge_class }}">{{ $asset->status }}</span>
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('assets.show', $asset->id) }}" class="btn btn-sm btn-outline-info" title="Lihat Detail & Timeline">
                                            <i class="feather icon-eye"></i>
                                        </a>
                                        @can('admin')
                                        <a href="{{ route('assets.qr-print', ['asset_ids' => $asset->id]) }}" class="btn btn-sm btn-outline-secondary" title="Cetak Label QR" target="_blank">
                                            <i class="feather icon-printer"></i>
                                        </a>
                                        <a href="{{ route('assets.edit', $asset->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Aset">
                                            <i class="feather icon-edit"></i>
                                        </a>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        Tidak ada aset yang sesuai kriteria pencarian.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($assets->hasPages())
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <small class="text-muted">Total {{ $assets->total() }} aset terdaftar</small>
                    {{ $assets->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
