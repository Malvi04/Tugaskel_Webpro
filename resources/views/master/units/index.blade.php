@extends('layouts.app')

@section('title', 'Data Satuan Barang')
@section('page_title', 'Master Satuan (Units)')

@section('breadcrumb')
<li class="breadcrumb-item">Master Data</li>
<li class="breadcrumb-item active">Satuan</li>
@endsection

@section('page_actions')
<button type="button" class="btn btn-primary shadow" data-toggle="modal" data-target="#modalAddUnit">
    <i class="feather icon-plus mr-50"></i> Tambah Satuan
</button>
@endsection

@section('content')
<div class="row">
    <div class="col-12 col-md-8">
        <div class="card">
            <div class="card-header pb-0">
                <form action="{{ route('master.units.index') }}" method="GET" class="row">
                    <div class="col-md-7 col-12 mb-1">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari kode atau nama satuan..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit"><i class="feather icon-search"></i></button>
                            </div>
                        </div>
                    </div>
                    @if(request('search'))
                        <div class="col-md-3 col-12 mb-1">
                            <a href="{{ route('master.units.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
                        </div>
                    @endif
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Kode Satuan</th>
                                <th>Nama Satuan</th>
                                <th>Item Terkait</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($units as $unit)
                                <tr>
                                    <td><span class="badge badge-light-primary font-weight-bold">{{ $unit->code }}</span></td>
                                    <td class="font-weight-bold">{{ $unit->name }}</td>
                                    <td><span class="badge badge-secondary">{{ $unit->items_count }} Barang</span></td>
                                    <td class="text-right">
                                        <button type="button" class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#modalEditUnit{{ $unit->id }}">
                                            <i class="feather icon-edit"></i>
                                        </button>
                                        <form action="{{ route('master.units.destroy', $unit->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus satuan {{ $unit->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="feather icon-trash-2"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Modal Edit Unit -->
                                <div class="modal fade" id="modalEditUnit{{ $unit->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary white">
                                                <h5 class="modal-title white">Edit Satuan: {{ $unit->name }}</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form action="{{ route('master.units.update', $unit->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label>Kode Satuan <span class="text-danger">*</span></label>
                                                        <input type="text" name="code" class="form-control" value="{{ old('code', $unit->code) }}" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Nama Satuan <span class="text-danger">*</span></label>
                                                        <input type="text" name="name" class="form-control" value="{{ old('name', $unit->name) }}" required>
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
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        Belum ada satuan barang terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($units->hasPages())
                <div class="card-footer">
                    {{ $units->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Add Unit -->
<div class="modal fade" id="modalAddUnit" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary white">
                <h5 class="modal-title white">Tambah Satuan Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('master.units.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Satuan <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" placeholder="Contoh: PCS, BOX, RIM" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Satuan <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Pieces, Dus / Box, Rim" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Satuan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
