@extends('layouts.app')

@section('title', 'Pemindai Kamera QR')
@section('page_title', 'Scan Serah Terima & Mutasi Aset')

@section('breadcrumb')
<li class="breadcrumb-item">Siklus Hidup Aset</li>
<li class="breadcrumb-item active">Scan QR Kamera</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8 col-12">
        <!-- Scanner Card -->
        <div class="card">
            <div class="card-header text-center pb-1">
                <h4 class="card-title font-weight-bold text-primary">
                    <i class="feather icon-camera mr-50"></i> Pindai QR Code via Kamera
                </h4>
                <p class="text-muted font-small-3 mb-0">Arahkan kamera ke label QR code pada fisik aset</p>
            </div>
            <div class="card-body">
                <!-- Camera Viewport Box -->
                <div id="qr-reader" style="width: 100%; border-radius: 8px; overflow: hidden; background: #000; min-height: 250px;"></div>

                <div class="d-flex justify-content-center mt-1" style="gap: 10px;">
                    <button type="button" class="btn btn-sm btn-outline-primary" id="startScanBtn" onclick="startCamera()">
                        <i class="feather icon-play mr-25"></i> Nyalakan Kamera
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" id="stopScanBtn" onclick="stopCamera()" style="display: none;">
                        <i class="feather icon-square mr-25"></i> Matikan Kamera
                    </button>
                </div>

                <!-- Manual Code Input Fallback -->
                <div class="mt-2 pt-2 border-top">
                    <label class="font-small-3 font-weight-bold">Atau Masukkan Kode / Nama Aset Manual:</label>
                    <div class="input-group">
                        <input type="text" id="manualCodeInput" class="form-control" placeholder="Contoh: AST-2026-00001 atau Laptop" onkeydown="if(event.key==='Enter'){event.preventDefault();performLookup(this.value);}">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="button" onclick="performLookup(document.getElementById('manualCodeInput').value)">
                                <i class="feather icon-search mr-25"></i> Cari Aset
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scan Result Card -->
        <div class="card d-none" id="resultCard">
            <div class="card-header bg-primary white">
                <h5 class="modal-title white" id="resName">Nama Aset</h5>
                <span class="badge badge-light-primary float-right" id="resCode">AST-CODE</span>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-1">
                    <div>
                        <small class="text-muted d-block">Status Aset:</small>
                        <span class="badge badge-success font-small-3" id="resStatus">Tersedia</span>
                    </div>
                    <div>
                        <small class="text-muted d-block">Kondisi:</small>
                        <span class="badge badge-secondary font-small-3" id="resCondition">Baik</span>
                    </div>
                </div>

                <table class="table table-sm table-borderless font-small-3 mb-2">
                    <tr>
                        <td class="text-muted" style="width: 35%;">Kategori:</td>
                        <td class="font-weight-bold" id="resCategory">-</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Merek / Model:</td>
                        <td class="font-weight-bold" id="resBrand">-</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Lokasi Saat Ini:</td>
                        <td class="font-weight-bold" id="resLocation">-</td>
                    </tr>
                    <tr>
                        <td class="text-muted">PIC:</td>
                        <td class="font-weight-bold" id="resPic">-</td>
                    </tr>
                </table>

                <div id="activeLoanAlert" class="alert alert-warning d-none">
                    <i class="feather icon-info mr-25"></i> Sedang dipinjam oleh: <strong id="resBorrower">-</strong>
                </div>

                <!-- Instant Action Buttons -->
                <h6 class="font-weight-bold mb-1">Pilih Tindakan Cepat:</h6>
                <div class="d-flex flex-column" style="gap: 8px;">
                    <a href="#" id="btnShow" class="btn btn-outline-primary btn-block text-left">
                        <i class="feather icon-eye mr-50"></i> Buka Halaman Detail & Timeline Aset
                    </a>
                    <a href="#" id="btnLoan" class="btn btn-outline-success btn-block text-left d-none">
                        <i class="feather icon-clipboard mr-50"></i> Ajukan Peminjaman Aset Ini
                    </a>
                    @if(auth()->user()->isAdmin())
                    <a href="#" id="btnTransfer" class="btn btn-outline-info btn-block text-left">
                        <i class="feather icon-repeat mr-50"></i> Proses Mutasi Lokasi / Penanggung Jawab
                    </a>
                    @endif
                    <a href="#" id="btnDamage" class="btn btn-outline-danger btn-block text-left">
                        <i class="feather icon-alert-triangle mr-50"></i> Laporkan Kerusakan Aset Ini
                    </a>
                </div>
            </div>
        </div>

        <div id="errorAlert" class="alert alert-danger d-none mt-1">
            <i class="feather icon-alert-circle mr-50"></i> <span id="errorMessage"></span>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('custom-assets/js/html5-qrcode.min.js') }}"></script>
<script>
    let html5QrCode = null;

    function startCamera() {
        if (!html5QrCode) {
            html5QrCode = new Html5Qrcode("qr-reader");
        }

        const config = { fps: 10, qrbox: { width: 220, height: 220 } };

        html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess)
            .then(() => {
                document.getElementById('startScanBtn').style.display = 'none';
                document.getElementById('stopScanBtn').style.display = 'inline-block';
            })
            .catch(err => {
                showError("Tidak dapat mengakses kamera: " + err);
            });
    }

    function stopCamera() {
        if (html5QrCode) {
            html5QrCode.stop().then(() => {
                document.getElementById('startScanBtn').style.display = 'inline-block';
                document.getElementById('stopScanBtn').style.display = 'none';
            });
        }
    }

    function onScanSuccess(decodedText) {
        stopCamera();
        performLookup(decodedText);
    }

    function performLookup(code) {
        code = (code || '').trim();
        if (!code) return;

        hideError();
        document.getElementById('resultCard').classList.add('d-none');

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        fetch(`{{ route('assets.scanner.lookup') }}`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ code: code })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success && data.asset) {
                renderAsset(data.asset);
            } else {
                showError(data.message || 'Aset tidak ditemukan.');
            }
        })
        .catch(err => {
            showError('Gagal menghubungkan ke server.');
        });
    }

    function renderAsset(a) {
        document.getElementById('resName').textContent = a.name;
        document.getElementById('resCode').textContent = a.code;
        document.getElementById('resCategory').textContent = a.category;
        document.getElementById('resBrand').textContent = a.brand_model;
        document.getElementById('resLocation').textContent = a.location;
        document.getElementById('resPic').textContent = a.pic;

        const statusBadge = document.getElementById('resStatus');
        statusBadge.textContent = a.status;

        const condBadge = document.getElementById('resCondition');
        condBadge.textContent = a.condition;

        if (a.active_loan) {
            document.getElementById('activeLoanAlert').classList.remove('d-none');
            document.getElementById('resBorrower').textContent = `${a.active_loan.borrower} (s/d ${a.active_loan.expected_return})`;
        } else {
            document.getElementById('activeLoanAlert').classList.add('d-none');
        }

        document.getElementById('btnShow').href = a.routes.show;
        const btnLoan = document.getElementById('btnLoan');
        if (btnLoan) {
            if (a.status === 'Tersedia') {
                btnLoan.href = a.routes.loan;
                btnLoan.classList.remove('d-none');
            } else {
                btnLoan.classList.add('d-none');
            }
        }
        const btnTransfer = document.getElementById('btnTransfer');
        if (btnTransfer) {
            btnTransfer.href = a.routes.transfer;
        }
        document.getElementById('btnDamage').href = a.routes.damage;

        document.getElementById('resultCard').classList.remove('d-none');
    }

    function showError(msg) {
        const al = document.getElementById('errorAlert');
        document.getElementById('errorMessage').textContent = msg;
        al.classList.remove('d-none');
    }

    function hideError() {
        document.getElementById('errorAlert').classList.add('d-none');
    }
</script>
@endpush
