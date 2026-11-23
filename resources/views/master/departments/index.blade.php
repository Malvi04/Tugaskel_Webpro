@extends('layouts.app')

@section('title', 'Data Departemen')
@section('page_title', 'Master Departemen / Unit')

@section('breadcrumb')
<li class="breadcrumb-item">Master Data</li>
<li class="breadcrumb-item active">Departemen</li>
@endsection

@section('page_actions')
<button type="button" class="btn btn-primary shadow" data-toggle="modal" data-target="#modalAddDepartment">
    <i class="feather icon-plus mr-50"></i> Tambah Departemen
</button>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <form action="{{ route('master.departments.index') }}" method="GET" class="row">
                    <div class="col-md-5 col-12 mb-1">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari kode atau nama departemen..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit"><i class="feather icon-search"></i></button>
                            </div>
                        </div>
                    </div>
                    @if(request('search'))
                        <div class="col-md-2 col-12 mb-1">
                            <a href="{{ route('master.departments.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
                        </div>
                    @endif
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 15%;">Kode</th>
                                <th style="width: 30%;">Nama Departemen</th>
                                <th style="width: 30%;">Deskripsi</th>
                                <th>Statistik</th>
                                <th class="text-right" style="width: 15%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($departments as $dept)
                                <tr>
                                    <td><span class="badge badge-light-primary font-weight-bold">{{ $dept->code }}</span></td>
                                    <td class="font-weight-bold">{{ $dept->name }}</td>
                                    <td>{{ $dept->description ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-info">{{ $dept->users_count }} Staf</span>
                                        <span class="badge badge-secondary">{{ $dept->assets_count }} Aset</span>
                                    </td>
                                    <td class="text-right">
                                        <button type="button" class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#modalEditDept{{ $dept->id }}">
                                            <i class="feather icon-edit"></i>
                                        </button>
                                        <form action="{{ route('master.departments.destroy', $dept->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus departemen {{ $dept->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="feather icon-trash-2"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Modal Edit Dept -->
                                <div class="modal fade" id="modalEditDept{{ $dept->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary white">
                                                <h5 class="modal-title white">Edit Departemen: {{ $dept->name }}</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form action="{{ route('master.departments.update', $dept->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label>Kode Departemen <span class="text-danger">*</span></label>
                                                        <input type="text" name="code" class="form-control" value="{{ old('code', $dept->code) }}" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Nama Departemen <span class="text-danger">*</span></label>
                                                        <input type="text" name="name" class="form-control" value="{{ old('name', $dept->name) }}" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Deskripsi</label>
                                                        <textarea name="description" class="form-control" rows="3">{{ old('description', $dept->description) }}</textarea>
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
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        Belum ada departemen yang terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($departments->hasPages())
                <div class="card-footer">
                    {{ $departments->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Add Department -->
<div class="modal fade" id="modalAddDepartment" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary white">
                <h5 class="modal-title white">Tambah Departemen Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('master.departments.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Departemen <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" placeholder="Contoh: DPT-IT" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Departemen <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Divisi Teknologi Informasi" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi peran/tanggung jawab..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Departemen</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
