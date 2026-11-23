@extends('layouts.app')

@section('title', 'Data Supplier')
@section('page_title', 'Master Data Supplier')

@section('breadcrumb')
<li class="breadcrumb-item">Master Data</li>
<li class="breadcrumb-item active">Supplier</li>
@endsection

@section('page_actions')
<button type="button" class="btn btn-primary shadow" data-toggle="modal" data-target="#modalAddSupplier">
    <i class="feather icon-plus mr-50"></i> Tambah Supplier
</button>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <form action="{{ route('master.suppliers.index') }}" method="GET" class="row">
                    <div class="col-md-5 col-12 mb-1">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari nama, kode, kontak, telepon..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit"><i class="feather icon-search"></i></button>
                            </div>
                        </div>
                    </div>
                    @if(request('search'))
                        <div class="col-md-2 col-12 mb-1">
                            <a href="{{ route('master.suppliers.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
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
                                <th>Nama Perusahaan</th>
                                <th>Kontak Person</th>
                                <th>Telepon / Email</th>
                                <th>Alamat</th>
                                <th>Riwayat Masuk</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($suppliers as $sup)
                                <tr>
                                    <td><span class="badge badge-light-primary font-weight-bold">{{ $sup->code }}</span></td>
                                    <td class="font-weight-bold">{{ $sup->name }}</td>
                                    <td>{{ $sup->contact_person ?? '-' }}</td>
                                    <td>
                                        <div><i class="feather icon-phone mr-25 text-muted"></i> {{ $sup->phone ?? '-' }}</div>
                                        @if($sup->email)<small class="text-muted"><i class="feather icon-mail mr-25"></i> {{ $sup->email }}</small>@endif
                                    </td>
                                    <td>{{ $sup->address ?? '-' }}</td>
                                    <td><span class="badge badge-secondary">{{ $sup->inbounds_count }} Inbound</span></td>
                                    <td class="text-right">
                                        <button type="button" class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#modalEditSup{{ $sup->id }}">
                                            <i class="feather icon-edit"></i>
                                        </button>
                                        <form action="{{ route('master.suppliers.destroy', $sup->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus supplier {{ $sup->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="feather icon-trash-2"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Modal Edit Supplier -->
                                <div class="modal fade" id="modalEditSup{{ $sup->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary white">
                                                <h5 class="modal-title white">Edit Supplier: {{ $sup->name }}</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form action="{{ route('master.suppliers.update', $sup->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Kode Supplier <span class="text-danger">*</span></label>
                                                                <input type="text" name="code" class="form-control" value="{{ old('code', $sup->code) }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Nama Perusahaan <span class="text-danger">*</span></label>
                                                                <input type="text" name="name" class="form-control" value="{{ old('name', $sup->name) }}" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Kontak Person</label>
                                                                <input type="text" name="contact_person" class="form-control" value="{{ old('contact_person', $sup->contact_person) }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Nomor Telepon</label>
                                                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $sup->phone) }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Alamat Email</label>
                                                        <input type="email" name="email" class="form-control" value="{{ old('email', $sup->email) }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Alamat Kantor / Gudang</label>
                                                        <textarea name="address" class="form-control" rows="2">{{ old('address', $sup->address) }}</textarea>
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
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        Belum ada data supplier terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($suppliers->hasPages())
                <div class="card-footer">
                    {{ $suppliers->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Add Supplier -->
<div class="modal fade" id="modalAddSupplier" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary white">
                <h5 class="modal-title white">Tambah Supplier Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('master.suppliers.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kode Supplier <span class="text-danger">*</span></label>
                                <input type="text" name="code" class="form-control" placeholder="Contoh: SUP-001" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Perusahaan <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="Contoh: PT. Sumber Makmur" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kontak Person</label>
                                <input type="text" name="contact_person" class="form-control" placeholder="Nama PIC Vendor">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nomor Telepon</label>
                                <input type="text" name="phone" class="form-control" placeholder="021-xxxxxxxx / 08xxxx">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Alamat Email</label>
                        <input type="email" name="email" class="form-control" placeholder="sales@supplier.com">
                    </div>
                    <div class="form-group">
                        <label>Alamat Kantor / Gudang</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Jl. Raya Industri No..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Supplier</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
