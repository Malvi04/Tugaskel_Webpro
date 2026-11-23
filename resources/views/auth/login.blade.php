@extends('layouts.auth')

@section('title', 'Masuk ke Sistem')

@section('content')
<section class="row flexbox-container justify-content-center align-items-center" style="min-height: 100vh; padding: 20px 0;">
    <div class="col-12 col-md-8 col-lg-5 col-xl-4">
        <div class="card sitok-card m-0">
            <div class="card-header border-0 pb-0 text-center pt-2">
                <div class="mb-1">
                    <span class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle" style="width: 60px; height: 60px;">
                        <i class="feather icon-package font-large-1"></i>
                    </span>
                </div>
                <h3 class="font-weight-bold text-primary mb-0" style="letter-spacing: 1px;">SITOK</h3>
                <p class="text-muted font-small-3 mt-50">Sistem Informasi Tracking & Operasi Ketersediaan</p>
            </div>

            <div class="card-content">
                <div class="card-body pt-1 pb-2">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible mb-1" role="alert">
                            <i class="feather icon-check-circle mr-50"></i>{{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible mb-1" role="alert">
                            <i class="feather icon-alert-triangle mr-50"></i>{{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST" class="form-horizontal">
                        @csrf
                        <div class="form-group mb-1">
                            <label class="text-bold-600 font-small-3" for="email">Alamat Email</label>
                            <div class="position-relative has-icon-left">
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', 'admin@sitok.com') }}" required autofocus placeholder="nama@email.com">
                                <div class="form-control-position">
                                    <i class="feather icon-mail"></i>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-1">
                            <label class="text-bold-600 font-small-3" for="password">Kata Sandi</label>
                            <div class="position-relative has-icon-left">
                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror"
                                       value="password" required placeholder="Masukkan kata sandi">
                                <div class="form-control-position">
                                    <i class="feather icon-lock"></i>
                                </div>
                            </div>
                        </div>

                        <div class="form-group d-flex justify-content-between align-items-center mb-2">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="remember" class="custom-control-input" id="remember-me" checked>
                                <label class="custom-control-label font-small-3" for="remember-me">Ingat saya</label>
                            </div>
                            <span class="font-small-3 text-muted">Zona: Asia/Jakarta</span>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-lg shadow">
                            <i class="feather icon-log-in mr-50"></i> Masuk Sekarang
                        </button>
                    </form>

                    <!-- Demo Role Fill Buttons for Quick Testing -->
                    <div class="mt-2 pt-2 border-top text-center">
                        <p class="font-small-2 text-muted font-weight-bold mb-1 text-uppercase">Akun Demo (Klik untuk Isi Cepat):</p>
                        <div class="d-flex flex-wrap justify-content-center" style="gap: 6px;">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="fillLogin('admin@sitok.com')">
                                <i class="feather icon-shield mr-25"></i> Admin Gudang
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-info" onclick="fillLogin('staff@sitok.com')">
                                <i class="feather icon-user mr-25"></i> Staf Operasional
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-warning" onclick="fillLogin('teknisi@sitok.com')">
                                <i class="feather icon-tool mr-25"></i> Teknisi
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-dark" onclick="fillLogin('owner@sitok.com')">
                                <i class="feather icon-award mr-25"></i> Owner / Pimpinan
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-light border-0 text-center py-1">
                <small class="text-muted">Gudang & Logistik Modern &bull; Laravel 13</small>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function fillLogin(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';
    }
</script>
@endpush
