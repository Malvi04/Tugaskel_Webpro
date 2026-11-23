@extends('layouts.app')

@section('title', 'Mutasi Aset')
@section('page_title', 'Form Mutasi Lokasi & PIC Aset')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('assets.transfers.index') }}">Mutasi Aset</a></li>
<li class="breadcrumb-item active">Catat Baru</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="feather icon-repeat mr-1 text-primary"></i> Formulir Mutasi Aset</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('assets.transfers.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="asset_id">Pilih Aset yang Dimutasi <span class="text-danger">*</span></label>
                        <select name="asset_id" id="asset_id" class="form-control" required onchange="onAssetSelect(this)">
                            <option value="">-- Pilih Aset --</option>
                            @foreach($assets as $ast)
                                <option value="{{ $ast->id }}"
                                        data-loc="{{ $ast->location?->full_location ?? 'Gudang' }}"
                                        data-pic="{{ $ast->pic?->name ?? 'Tidak Ada' }}"
                                        data-dept="{{ $ast->department?->name ?? 'Umum' }}"
                                        {{ (old('asset_id', $selectedAsset?->id) == $ast->id) ? 'selected' : '' }}>
                                    {{ $ast->name }} ({{ $ast->asset_code }}) &bull; Lokasi: {{ $ast->location?->name ?? 'Gudang' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 col-12">
                            <div class="alert alert-light border">
                                <h6 class="font-weight-bold text-muted mb-50">Posisi & Penanggung Jawab Saat Ini:</h6>
                                <p class="mb-25"><strong>Lokasi:</strong> <span id="curLoc">-</span></p>
                                <p class="mb-25"><strong>PIC Saat Ini:</strong> <span id="curPic">-</span></p>
                                <p class="mb-0"><strong>Departemen:</strong> <span id="curDept">-</span></p>
                            </div>
                        </div>

                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="transfer_date">Tanggal Mutasi / Efektif <span class="text-danger">*</span></label>
                                <input type="date" name="transfer_date" id="transfer_date" class="form-control" value="{{ old('transfer_date', date('Y-m-d')) }}" required>
                            </div>
                        </div>
                    </div>

                    <h5 class="font-weight-bold text-primary mt-1 mb-1">Tujuan Perpindahan (Mutasi Baru):</h5>

                    <div class="row">
                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="to_location_id">Pindah ke Lokasi / Rak Baru</label>
                                <select name="to_location_id" id="to_location_id" class="form-control">
                                    <option value="">-- Tetap di Lokasi Saat Ini --</option>
                                    @foreach($locations as $loc)
                                        <option value="{{ $loc->id }}">{{ $loc->full_location }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="to_user_id">Pindah ke PIC Baru</label>
                                <select name="to_user_id" id="to_user_id" class="form-control">
                                    <option value="">-- Tetap pada PIC Saat Ini --</option>
                                    @foreach($users as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->role_label }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label for="to_department_id">Pindah Departemen Pemilik</label>
                                <select name="to_department_id" id="to_department_id" class="form-control">
                                    <option value="">-- Tetap Departemen Saat Ini --</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="reason">Alasan Mutasi Penempatan <span class="text-danger">*</span></label>
                        <textarea name="reason" id="reason" class="form-control" rows="3" required placeholder="Contoh: Pemindahan staf ke ruangan baru lantai 2 / Penugasan inventaris baru...">{{ old('reason') }}</textarea>
                    </div>

                    <div class="border-top pt-2 d-flex justify-content-between">
                        <a href="{{ route('assets.transfers.index') }}" class="btn btn-outline-secondary">
                            <i class="feather icon-arrow-left mr-50"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary btn-lg shadow">
                            <i class="feather icon-check mr-50"></i> Simpan Mutasi & Buat Berita Acara
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function onAssetSelect(sel) {
        const opt = sel.options[sel.selectedIndex];
        document.getElementById('curLoc').textContent = opt.getAttribute('data-loc') || '-';
        document.getElementById('curPic').textContent = opt.getAttribute('data-pic') || '-';
        document.getElementById('curDept').textContent = opt.getAttribute('data-dept') || '-';
    }

    document.addEventListener('DOMContentLoaded', () => {
        const sel = document.getElementById('asset_id');
        if (sel.value) onAssetSelect(sel);
    });
</script>
@endpush
