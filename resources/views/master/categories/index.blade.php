@extends('layouts.app')

@section('title', 'Kategori Barang & Aset')
@section('page_title', 'Master Kategori')

@section('breadcrumb')
<li class="breadcrumb-item">Master Data</li>
<li class="breadcrumb-item active">Kategori</li>
@endsection

@section('page_actions')
<button type="button" class="btn btn-primary shadow" data-toggle="modal" data-target="#modalAddCategory">
    <i class="feather icon-plus mr-50"></i> Tambah Kategori
</button>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <form action="{{ route('master.categories.index') }}" method="GET" class="row">
                    <div class="col-md-5 col-12 mb-1">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari kode atau nama kategori..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit"><i class="feather icon-search"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-12 mb-1">
                        <select name="type" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Semua Jenis Kategori --</option>
                            <option value="item" {{ request('type') == 'item' ? 'selected' : '' }}>Barang Habis Pakai (Stok)</option>
                            <option value="asset" {{ request('type') == 'asset' ? 'selected' : '' }}>Aset (Inventaris)</option>
                        </select>
                    </div>
                    @if(request()->hasAny(['search', 'type']))
                        <div class="col-md-2 col-12 mb-1">
                            <a href="{{ route('master.categories.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
                        </div>
                    @endif
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Kategori</th>
                                <th>Jenis Kategori</th>
                                <th>Deskripsi</th>
                                <th>Statistik</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $cat)
                                <tr>
                                    <td><span class="badge badge-light-primary font-weight-bold">{{ $cat->code }}</span></td>
                                    <td class="font-weight-bold">{{ $cat->name }}</td>
                                    <td>
                                        @if($cat->type === 'item')
                                            <span class="badge badge-success"><i class="feather icon-box mr-25"></i> Barang Habis Pakai</span>
                                        @else
                                            <span class="badge badge-info"><i class="feather icon-cpu mr-25"></i> Aset Fisik</span>
                                        @endif
                                    </td>
                                    <td>{{ $cat->description ?? '-' }}</td>
                                    <td>
                                        @if($cat->type === 'item')
                                            <span class="badge badge-light">{{ $cat->items_count }} Item</span>
                                        @else
                                            <span class="badge badge-light">{{ $cat->assets_count }} Aset</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <button type="button" class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#modalEditCat{{ $cat->id }}">
                                            <i class="feather icon-edit"></i>
                                        </button>
                                        <form action="{{ route('master.categories.destroy', $cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori {{ $cat->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="feather icon-trash-2"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Modal Edit Category -->
                                <div class="modal fade" id="modalEditCat{{ $cat->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary white">
                                                <h5 class="modal-title white">Edit Kategori: {{ $cat->name }}</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form action="{{ route('master.categories.update', $cat->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label>Kode Kategori <span class="text-danger">*</span></label>
                                                        <input type="text" name="code" class="form-control" value="{{ old('code', $cat->code) }}" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Nama Kategori <span class="text-danger">*</span></label>
                                                        <input type="text" name="name" class="form-control" value="{{ old('name', $cat->name) }}" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Jenis Kategori <span class="text-danger">*</span></label>
                                                        <select name="type" class="form-control" required>
                                                            <option value="item" {{ old('type', $cat->type) == 'item' ? 'selected' : '' }}>Barang Habis Pakai</option>
                                                            <option value="asset" {{ old('type', $cat->type) == 'asset' ? 'selected' : '' }}>Aset Fisik</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Deskripsi</label>
                                                        <textarea name="description" class="form-control" rows="3">{{ old('description', $cat->description) }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        Belum ada kategori terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($categories->hasPages())
                <div class="card-footer">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Add Category -->
<div class="modal fade" id="modalAddCategory" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary white">
                <h5 class="modal-title white">Tambah Kategori Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('master.categories.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" placeholder="Contoh: KAT-ATK" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Alat Tulis Kantor" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis Kategori <span class="text-danger">*</span></label>
                        <select name="type" class="form-control" required>
                            <option value="item">Barang Habis Pakai</option>
                            <option value="asset">Aset Fisik</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Keterangan kategori..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
