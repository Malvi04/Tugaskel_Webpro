@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page_title', 'Profil Pengguna')

@section('breadcrumb')
<li class="breadcrumb-item active">Profil Saya</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-6 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="feather icon-user mr-1 text-primary"></i> Informasi Akun</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="phone">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label>Peran (Role)</label>
                        <input type="text" class="form-control" value="{{ $user->role_label }}" readonly disabled>
                    </div>

                    <div class="form-group">
                        <label>Departemen</label>
                        <input type="text" class="form-control" value="{{ $user->department?->name ?? 'Semua Departemen' }}" readonly disabled>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="feather icon-save mr-50"></i> Simpan Perubahan Profil
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="feather icon-lock mr-1 text-warning"></i> Perbarui Kata Sandi</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="current_password">Kata Sandi Saat Ini</label>
                        <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Kata Sandi Baru</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required minlength="8">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required minlength="8">
                    </div>

                    <button type="submit" class="btn btn-warning">
                        <i class="feather icon-check mr-50"></i> Ganti Kata Sandi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
