@extends('layouts.app')

@section('title', 'Katalog Barang Habis Pakai')
@section('page_title', 'Katalog Barang')

@section('breadcrumb')
<li class="breadcrumb-item">Modul Stok</li>
<li class="breadcrumb-item active">Katalog Barang</li>
@endsection

@section('page_actions')
@can('admin')
<a href="{{ route('stock.items.create') }}" class="btn btn-primary shadow">
    <i class="feather icon-plus mr-50"></i> Tambah Barang Baru
</a>
@endcan
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <form action="{{ route('stock.items.index') }}" method="GET" class="row">
                    <div class="col-md-3 col-12 mb-1">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari nama atau kode barang..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit"><i class="feather icon-search"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-12 mb-1">
                        <select name="category_id" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Semua Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 col-12 mb-1">
                        <select name="location_id" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Semua Lokasi / Rak --</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->full_location }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 col-12 mb-1 d-flex align-items-center">
                        <div class="custom-control custom-checkbox mr-2">
                            <input type="checkbox" name="low_stock" class="custom-control-input" id="low_stock" value="1" {{ request('low_stock') ? 'checked' : '' }} onchange="this.form.submit()">
                            <label class="custom-control-label font-small-3 text-danger font-weight-bold" for="low_stock">Stok Menipis (<= Min)</label>
                        </div>
                        @if(request()->hasAny(['search', 'category_id', 'location_id', 'low_stock']))
                            <a href="{{ route('stock.items.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Lokasi / Rak</th>
                                <th class="text-right">Stok Min</th>
                                <th class="text-right">Stok Saat Ini</th>
                                <th class="text-right">Harga Est.</th>
                                <th class="text-center">Status</th>
                                @can('admin')
                                <th class="text-right">Aksi</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                                <tr>
                                    <td><span class="badge badge-light-primary font-weight-bold">{{ $item->code }}</span></td>
                                    <td>
                                        <div class="font-weight-bold">{{ $item->name }}</div>
                                        @if($item->description)<small class="text-muted">{{ Str::limit($item->description, 40) }}</small>@endif
                                    </td>
                                    <td><span class="badge badge-light-info">{{ $item->category->name }}</span></td>
                                    <td><small><i class="feather icon-map-pin mr-25"></i> {{ $item->location?->full_location ?? 'Gudang Utama' }}</small></td>
                                    <td class="text-right">{{ number_format($item->min_stock, 0, ',', '.') }} {{ $item->unit->name }}</td>
                                    <td class="text-right">
                                        <span class="font-weight-bold font-medium-1 {{ $item->isLowStock() ? 'text-danger' : 'text-success' }}">
                                            {{ number_format($item->current_stock, 0, ',', '.') }}
                                        </span>
                                        <small class="text-muted">{{ $item->unit->name }}</small>
                                    </td>
                                    <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        @if($item->current_stock <= 0)
                                            <span class="badge badge-danger">Habis</span>
                                        @elseif($item->isLowStock())
                                            <span class="badge badge-warning">Menipis</span>
                                        @else
                                            <span class="badge badge-success">Aman</span>
                                        @endif
                                    </td>
                                    @can('admin')
                                    <td class="text-right">
                                        <a href="{{ route('stock.card', ['item_id' => $item->id]) }}" class="btn btn-sm btn-outline-primary" title="Lihat Kartu Stok">
                                            <i class="feather icon-file-text"></i>
                                        </a>
                                        <a href="{{ route('stock.items.edit', $item->id) }}" class="btn btn-sm btn-outline-info" title="Edit Barang">
                                            <i class="feather icon-edit"></i>
                                        </a>
                                        <form action="{{ route('stock.items.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus barang {{ $item->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="feather icon-trash-2"></i>
                                            </button>
                                        </form>
                                    </td>
                                    @endcan
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        Tidak ada barang yang sesuai filter pencarian.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($items->hasPages())
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <small class="text-muted">Total: {{ $items->total() }} barang terdaftar</small>
                    {{ $items->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
