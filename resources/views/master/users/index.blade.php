@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')

@section('breadcrumb')
<li class="breadcrumb-item">Master Data</li>
<li class="breadcrumb-item active">Pengguna</li>
@endsection

@section('page_actions')
<a href="{{ route('master.users.create') }}" class="btn btn-primary shadow">
    <i class="feather icon-plus mr-50"></i> Tambah Pengguna
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <form action="{{ route('master.users.index') }}" method="GET" class="row">
                    <div class="col-md-4 col-12 mb-1">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari nama / email / no. HP..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit"><i class="feather icon-search"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-12 mb-1">
                        <select name="role" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Semua Role --</option>
                            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin Gudang</option>
                            <option value="staff" {{ request('role') == 'staff' ? 'selected' : '' }}>Staf Operasional</option>
                            <option value="technician" {{ request('role') == 'technician' ? 'selected' : '' }}>Teknisi</option>
                            <option value="owner" {{ request('role') == 'owner' ? 'selected' : '' }}>Owner / Pimpinan</option>
                        </select>
                    </div>
                    <div class="col-md-3 col-12 mb-1">
                        <select name="department_id" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Semua Departemen --</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @if(request()->hasAny(['search', 'role', 'department_id']))
                        <div class="col-md-2 col-12 mb-1">
                            <a href="{{ route('master.users.index') }}" class="btn btn-outline-secondary btn-block">Reset Filter</a>
                        </div>
                    @endif
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Pengguna</th>
                                <th>Role</th>
                                <th>Departemen</th>
                                <th>Kontak</th>
                                <th>Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>
                                        <div class="font-weight-bold">{{ $user->name }}</div>
                                        <small class="text-muted">{{ $user->email }}</small>
                                    </td>
                                    <td>
                                        @php
                                            $roleClass = match($user->role) {
                                                'admin' => 'badge-primary',
                                                'staff' => 'badge-info',
                                                'technician' => 'badge-warning',
                                                'owner' => 'badge-dark',
                                                default => 'badge-secondary',
                                            };
                                        @endphp
                                        <span class="badge {{ $roleClass }}">{{ $user->role_label }}</span>
                                    </td>
                                    <td>{{ $user->department?->name ?? '-' }}</td>
                                    <td>{{ $user->phone ?? '-' }}</td>
                                    <td>
                                        @if($user->is_active)
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-danger">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('master.users.edit', $user->id) }}" class="btn btn-sm btn-outline-info">
                                            <i class="feather icon-edit"></i>
                                        </a>
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('master.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="feather icon-trash-2"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="feather icon-info font-medium-3 d-block mb-1"></i>
                                        Tidak ada data pengguna ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($users->hasPages())
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <small class="text-muted">Menampilkan {{ $users->firstItem() }} - {{ $users->lastItem() }} dari {{ $users->total() }} pengguna</small>
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
