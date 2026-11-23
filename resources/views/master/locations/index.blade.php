@extends('layouts.app')

@section('title', 'Data Lokasi & Rak')
@section('page_title', 'Master Lokasi / Rak Gudang')

@section('breadcrumb')
<li class="breadcrumb-item">Master Data</li>
<li class="breadcrumb-item active">Lokasi / Rak</li>
@endsection

@section('page_actions')
<button type="button" class="btn btn-primary shadow" data-toggle="modal" data-target="#modalAddLocation">
    <i class="feather icon-plus mr-50"></i> Tambah Lokasi / Rak
</button>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <form action="{{ route('master.locations.index') }}" method="GET" class="row">
                    <div class="col-md-5 col-12 mb-1">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari kode, nama, gedung, atau rak..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit"><i class="feather icon-search"></i></button>
                            </div>
                        </div>
                    </div>
                    @if(request('search'))
                        <div class="col-md-2 col-12 mb-1">
                            <a href="{{ route('master.locations.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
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
                                <th>Nama Lokasi</th>
                                <th>Gedung / Ruangan</th>
                                <th>Rak / Baris</th>
                                <th>Deskripsi</th>
                                <th>Kapasitas Isi</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($locations as $loc)
                                <tr>
                                    <td><span class="badge badge-light-primary font-weight-bold">{{ $loc->code }}</span></td>
                                    <td class="font-weight-bold">{{ $loc->name }}</td>
                                    <td>
                                        <div><i class="feather icon-map-pin mr-25 text-muted"></i> {{ $loc->building ?? '-' }}</div>
                                        @if($loc->room) <small class="text-muted">Ruang: {{ $loc->room }}</small> @endif
                                    </td>
                                    <td>
                                        @if($loc->rack)
                                            <span class="badge badge-warning"><i class="feather icon-layers mr-25"></i> {{ $loc->rack }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $loc->description ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-light-info">{{ $loc->items_count }} Barang</span>
                                        <span class="badge badge-light-secondary">{{ $loc->assets_count }} Aset</span>
                                    </td>
                                    <td class="text-right">
                                        <button type="button" class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#modalEditLoc{{ $loc->id }}">
                                            <i class="feather icon-edit"></i>
                                        </button>
                                        <form action="{{ route('master.locations.destroy', $loc->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus lokasi {{ $loc->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="feather icon-trash-2"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Modal Edit Location -->
                                <div class="modal fade" id="modalEditLoc{{ $loc->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary white">
                                                <h5 class="modal-title white">Edit Lokasi: {{ $loc->name }}</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form action="{{ route('master.locations.update', $loc->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label>Kode Lokasi <span class="text-danger">*</span></label>
                                                        <input type="text" name="code" class="form-control" value="{{ old('code', $loc->code) }}" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Nama Lokasi <span class="text-danger">*</span></label>
                                                        <input type="text" name="name" class="form-control" value="{{ old('name', $loc->name) }}" required>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Gedung</label>
                                                                <input type="text" name="building" class="form-control" value="{{ old('building', $loc->building) }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Ruangan</label>
                                                                <input type="text" name="room" class="form-control" value="{{ old('room', $loc->room) }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Nomor / Posisi Rak</label>
                                                        <input type="text" name="rack" class="form-control" value="{{ old('rack', $loc->rack) }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Deskripsi</label>
                                                        <textarea name="description" class="form-control" rows="2">{{ old('description', $loc->description) }}</textarea>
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
                                        Belum ada lokasi atau rak gudang terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($locations->hasPages())
                <div class="card-footer">
                    {{ $locations->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Add Location -->
<div class="modal fade" id="modalAddLocation" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary white">
                <h5 class="modal-title white">Tambah Lokasi / Rak Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('master.locations.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" placeholder="Contoh: GUD-A-01" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Gudang Utama Blok A" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Gedung</label>
                                <input type="text" name="building" class="form-control" placeholder="Gedung Logistik">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ruangan</label>
                                <input type="text" name="room" class="form-control" placeholder="Lantai 1">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Nomor / Posisi Rak</label>
                        <input type="text" name="rack" class="form-control" placeholder="Contoh: Rak Besi A-01">
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Catatan kapasitas atau peruntukan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Lokasi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
