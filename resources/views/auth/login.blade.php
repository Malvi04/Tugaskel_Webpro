@extends('layouts.auth')

@section('title', 'Masuk ke Sistem')

@push('styles')
<style>
    .login-split-card {
        width: 100%;
        max-width: 920px;
        min-height: 540px;
        border-radius: 24px;
        overflow: hidden;
        display: grid;
        grid-template-columns: 1fr 1.05fr;
        border: 1px solid rgba(255, 255, 255, 0.22);
        box-shadow: 0 28px 70px rgba(3, 15, 30, 0.65), inset 0 1px 0 rgba(255, 255, 255, 0.25);
        background: linear-gradient(90deg,
            rgba(255, 255, 255, 0.16) 0%,
            rgba(16, 82, 139, 0.30) 42%,
            rgba(6, 26, 48, 0.90) 56%,
            rgba(3, 15, 29, 0.97) 100%
        );
        backdrop-filter: blur(28px);
        -webkit-backdrop-filter: blur(28px);
    }

    /* Left Form Panel */
    .login-form-pane {
        padding: 44px 44px 36px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        z-index: 2;
    }

    .login-brand-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 5px 12px 5px 8px;
        border-radius: 9999px;
        background: rgba(16, 82, 139, 0.45);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #e0f0ff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        width: fit-content;
        margin-bottom: 18px;
    }

    .login-brand-pill i {
        font-size: 13px;
        color: #7cc4ff;
    }

    .login-heading {
        font-size: 28px;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 6px;
        letter-spacing: -0.02em;
    }

    .login-subtitle {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.72);
        margin: 0 0 26px;
        line-height: 1.45;
    }

    .login-field-group {
        margin-bottom: 18px;
    }

    .login-label-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .login-label {
        font-size: 12.5px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.9);
        margin: 0;
    }

    .login-remember-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.72);
        cursor: pointer;
        margin: 0;
        user-select: none;
    }

    .login-remember-label input {
        accent-color: #10528b;
        width: 13px;
        height: 13px;
        cursor: pointer;
    }

    .login-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .login-pill-input {
        width: 100%;
        height: 44px;
        border-radius: 9999px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #ffffff;
        font-size: 13.5px;
        padding: 0 44px 0 18px;
        outline: none;
        transition: all 0.2s ease;
    }

    .login-pill-input::placeholder {
        color: rgba(255, 255, 255, 0.48);
    }

    .login-pill-input:focus {
        background: rgba(255, 255, 255, 0.18);
        border-color: rgba(124, 196, 255, 0.85);
        box-shadow: 0 0 0 3px rgba(16, 82, 139, 0.45);
    }

    .login-pill-input.is-invalid {
        border-color: #fca5a5;
    }

    /* Fix browser autofill background on dark glass */
    .login-pill-input:-webkit-autofill,
    .login-pill-input:-webkit-autofill:hover,
    .login-pill-input:-webkit-autofill:focus {
        -webkit-text-fill-color: #ffffff;
        -webkit-box-shadow: 0 0 0 1000px rgba(16, 82, 139, 0.45) inset;
        transition: background-color 5000s ease-in-out 0s;
    }

    .login-eye-btn {
        position: absolute;
        right: 14px;
        background: transparent;
        border: none;
        color: rgba(255, 255, 255, 0.65);
        cursor: pointer;
        padding: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: color 0.15s ease;
    }

    .login-eye-btn:hover {
        color: #ffffff;
    }

    .login-submit-btn {
        width: 100%;
        height: 46px;
        border-radius: 9999px;
        border: 1px solid rgba(124, 196, 255, 0.35);
        background: linear-gradient(135deg, #10528b 0%, #09355c 100%);
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.02em;
        cursor: pointer;
        margin-top: 8px;
        box-shadow: 0 10px 24px rgba(5, 26, 48, 0.5);
        transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .login-submit-btn:hover {
        background: linear-gradient(135deg, #1566ab 0%, #10528b 100%);
        transform: translateY(-1px);
        box-shadow: 0 14px 28px rgba(16, 82, 139, 0.55);
    }

    .login-submit-btn:active {
        transform: translateY(0);
    }

    .login-alert {
        border-radius: 14px;
        padding: 10px 14px;
        font-size: 12.5px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .login-alert-danger {
        background: rgba(239, 68, 68, 0.2);
        border: 1px solid rgba(252, 165, 165, 0.45);
        color: #fee2e2;
    }

    .login-alert-success {
        background: rgba(16, 185, 129, 0.2);
        border: 1px solid rgba(110, 231, 183, 0.45);
        color: #d1fae5;
    }

    /* Demo quick fill */
    .login-demo-section {
        margin-top: 24px;
        text-align: center;
    }

    .login-demo-title {
        font-size: 11.5px;
        color: rgba(255, 255, 255, 0.6);
        margin-bottom: 10px;
    }

    .login-demo-pills {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
    }

    .login-demo-pill {
        background: rgba(255, 255, 255, 0.09);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: rgba(255, 255, 255, 0.88);
        border-radius: 9999px;
        padding: 5px 11px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .login-demo-pill:hover {
        background: rgba(16, 82, 139, 0.65);
        border-color: rgba(124, 196, 255, 0.55);
        color: #ffffff;
        transform: translateY(-1px);
    }

    /* Right Dot-Matrix Artwork Panel */
    .login-art-pane {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: radial-gradient(circle at 55% 50%, rgba(16, 82, 139, 0.22) 0%, rgba(3, 14, 27, 0.95) 75%);
    }

    /* Soft left-edge fade so both halves blend seamlessly */
    .login-art-pane::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(10, 42, 74, 0.42) 0%, transparent 28%);
        pointer-events: none;
        z-index: 2;
    }

    #halftoneGoodsCanvas {
        width: 100%;
        height: 100%;
        display: block;
        position: relative;
        z-index: 1;
    }

    .login-art-caption {
        position: absolute;
        bottom: 18px;
        right: 22px;
        z-index: 3;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.06em;
        color: rgba(186, 224, 255, 0.45);
        text-transform: uppercase;
        pointer-events: none;
    }

    @media (max-width: 767.98px) {
        .login-split-card {
            grid-template-columns: 1fr;
            max-width: 440px;
            min-height: auto;
            background: linear-gradient(180deg,
                rgba(255, 255, 255, 0.14) 0%,
                rgba(16, 82, 139, 0.35) 55%,
                rgba(6, 26, 48, 0.92) 100%
            );
        }
        .login-form-pane {
            padding: 34px 26px 28px;
        }
        .login-art-pane {
            height: 220px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
        }
        .login-art-pane::before {
            background: linear-gradient(180deg, rgba(10, 42, 74, 0.35) 0%, transparent 30%);
        }
    }
</style>
@endpush

@section('content')
<div class="login-split-card">
    <!-- Left Column: Glassmorphic Login Form -->
    <div class="login-form-pane">
        <div class="login-brand-pill">
            <i class="feather icon-package"></i>
            <span>SITOK</span>
        </div>

        <h1 class="login-heading">Masuk</h1>
        <p class="login-subtitle">Lanjutkan untuk mengakses panel pengelolaan stok &amp; aset Anda</p>

        @if(session('success'))
            <div class="login-alert login-alert-success" role="alert">
                <i class="feather icon-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="login-alert login-alert-danger" role="alert">
                <i class="feather icon-alert-triangle"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="login-field-group">
                <div class="login-label-row">
                    <label class="login-label" for="email">Email</label>
                </div>
                <div class="login-input-wrap">
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="login-pill-input @error('email') is-invalid @enderror"
                        value="{{ old('email', 'admin@sitok.com') }}"
                        required
                        autofocus
                        placeholder="Masukkan email Anda"
                    >
                </div>
            </div>

            <div class="login-field-group">
                <div class="login-label-row">
                    <label class="login-label" for="password">Kata Sandi</label>
                    <label class="login-remember-label" for="remember-me">
                        <input type="checkbox" name="remember" id="remember-me" checked>
                        <span>Ingat saya</span>
                    </label>
                </div>
                <div class="login-input-wrap">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="login-pill-input @error('password') is-invalid @enderror"
                        value="password"
                        required
                        placeholder="Masukkan kata sandi"
                    >
                    <button type="button" class="login-eye-btn" id="togglePassword" aria-label="Tampilkan atau sembunyikan kata sandi">
                        <i class="feather icon-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="login-submit-btn">
                Masuk
            </button>
        </form>

        <!-- Demo Role Quick Fill -->
        <div class="login-demo-section">
            <div class="login-demo-title">Akun Demo (Klik untuk isi cepat):</div>
            <div class="login-demo-pills">
                <button type="button" class="login-demo-pill" onclick="fillLogin('admin@sitok.com')">
                    <i class="feather icon-shield"></i> Admin
                </button>
                <button type="button" class="login-demo-pill" onclick="fillLogin('staff@sitok.com')">
                    <i class="feather icon-user"></i> Staf
                </button>
                <button type="button" class="login-demo-pill" onclick="fillLogin('teknisi@sitok.com')">
                    <i class="feather icon-settings"></i> Teknisi
                </button>
                <button type="button" class="login-demo-pill" onclick="fillLogin('owner@sitok.com')">
                    <i class="feather icon-award"></i> Owner
                </button>
            </div>
        </div>
    </div>

    <!-- Right Column: Halftone Dot-Matrix Warehouse Package Illustration -->
    <div class="login-art-pane">
        <canvas id="halftoneGoodsCanvas" aria-label="Ilustrasi dot-matrix paket barang gudang SITOK"></canvas>
        <div class="login-art-caption">Gudang &amp; Logistik Modern</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function fillLogin(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';
    }

    (function () {
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('togglePasswordIcon');

        if (toggleBtn && passwordInput && toggleIcon) {
            toggleBtn.addEventListener('click', function () {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                toggleIcon.className = isHidden ? 'feather icon-eye-off' : 'feather icon-eye';
            });
        }

        // Halftone Dot-Matrix 3D Warehouse Package & QR Tracking Illustration
        const canvas = document.getElementById('halftoneGoodsCanvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');

        function drawSourceScene(offCtx, w, h) {
            offCtx.clearRect(0, 0, w, h);

            const cx = w * 0.52;
            const cy = h * 0.52;
            const scale = Math.min(w, h) / 420;

            offCtx.save();
            offCtx.translate(cx, cy);
            offCtx.scale(scale, scale);

            // Soft ambient glow behind the package
            const glow = offCtx.createRadialGradient(0, -10, 20, 0, -10, 210);
            glow.addColorStop(0, 'rgba(255, 255, 255, 0.32)');
            glow.addColorStop(0.55, 'rgba(255, 255, 255, 0.10)');
            glow.addColorStop(1, 'rgba(255, 255, 255, 0)');
            offCtx.fillStyle = glow;
            offCtx.beginPath();
            offCtx.arc(0, -10, 210, 0, Math.PI * 2);
            offCtx.fill();

            // Helper to draw isometric 3D box
            function drawIsoBox(ox, oy, rx, ry, rz, topLum, leftLum, rightLum, withDetails) {
                // Top face
                offCtx.beginPath();
                offCtx.moveTo(ox, oy - rz);
                offCtx.lineTo(ox + rx, oy - rz + rx * 0.55);
                offCtx.lineTo(ox, oy - rz + (rx + ry) * 0.55);
                offCtx.lineTo(ox - ry, oy - rz + ry * 0.55);
                offCtx.closePath();
                offCtx.fillStyle = `rgb(${topLum},${topLum},${topLum})`;
                offCtx.fill();

                // Left face
                offCtx.beginPath();
                offCtx.moveTo(ox - ry, oy - rz + ry * 0.55);
                offCtx.lineTo(ox, oy - rz + (rx + ry) * 0.55);
                offCtx.lineTo(ox, oy + (rx + ry) * 0.55);
                offCtx.lineTo(ox - ry, oy + ry * 0.55);
                offCtx.closePath();
                offCtx.fillStyle = `rgb(${leftLum},${leftLum},${leftLum})`;
                offCtx.fill();

                // Right face
                offCtx.beginPath();
                offCtx.moveTo(ox, oy - rz + (rx + ry) * 0.55);
                offCtx.lineTo(ox + rx, oy - rz + rx * 0.55);
                offCtx.lineTo(ox + rx, oy + rx * 0.55);
                offCtx.lineTo(ox, oy + (rx + ry) * 0.55);
                offCtx.closePath();
                offCtx.fillStyle = `rgb(${rightLum},${rightLum},${rightLum})`;
                offCtx.fill();

                if (withDetails) {
                    // Packing tape strip across top & down front-right
                    offCtx.fillStyle = 'rgb(255,255,255)';
                    offCtx.beginPath();
                    offCtx.moveTo(ox - ry * 0.18, oy - rz + ry * 0.10);
                    offCtx.lineTo(ox + rx * 0.82, oy - rz + (rx * 0.82 + ry * 0.10) * 0.55);
                    offCtx.lineTo(ox + rx * 0.64, oy - rz + (rx * 0.64 + ry * 0.28) * 0.55);
                    offCtx.lineTo(ox - ry * 0.36, oy - rz + ry * 0.28);
                    offCtx.closePath();
                    offCtx.fill();

                    // Shipping label / barcode on left face
                    const lx = ox - ry * 0.78;
                    const ly = oy - rz * 0.45 + ry * 0.42;
                    offCtx.fillStyle = 'rgb(245,245,245)';
                    offCtx.beginPath();
                    offCtx.moveTo(lx, ly);
                    offCtx.lineTo(lx + ry * 0.48, ly + ry * 0.48 * 0.55);
                    offCtx.lineTo(lx + ry * 0.48, ly + ry * 0.48 * 0.55 + 34);
                    offCtx.lineTo(lx, ly + 34);
                    offCtx.closePath();
                    offCtx.fill();

                    // Barcode stripes inside label (dark cut-outs)
                    offCtx.fillStyle = 'rgb(30,30,30)';
                    for (let b = 0; b < 5; b++) {
                        const bx = lx + 8 + b * 8;
                        const by = ly + 8 + b * 4.4;
                        offCtx.fillRect(bx, by, b % 2 === 0 ? 4 : 2, 16);
                    }

                    // Edge highlights
                    offCtx.strokeStyle = 'rgb(255,255,255)';
                    offCtx.lineWidth = 3;
                    offCtx.beginPath();
                    offCtx.moveTo(ox - ry, oy - rz + ry * 0.55);
                    offCtx.lineTo(ox, oy - rz + (rx + ry) * 0.55);
                    offCtx.lineTo(ox + rx, oy - rz + rx * 0.55);
                    offCtx.moveTo(ox, oy - rz + (rx + ry) * 0.55);
                    offCtx.lineTo(ox, oy + (rx + ry) * 0.55);
                    offCtx.stroke();
                }
            }

            // Secondary smaller parcel behind/beside main box
            drawIsoBox(92, -62, 54, 54, 62, 165, 115, 75, false);

            // Main hero warehouse package box
            drawIsoBox(-12, 22, 112, 112, 128, 225, 165, 105, true);

            // Small stacked parcel on top-left
            drawIsoBox(-78, -58, 46, 46, 52, 200, 145, 90, false);

            // Subtle tracking signal arcs above the package
            offCtx.strokeStyle = 'rgba(255, 255, 255, 0.75)';
            offCtx.lineWidth = 4;
            for (let r = 1; r <= 3; r++) {
                offCtx.beginPath();
                offCtx.arc(48, -118, r * 20, -Math.PI * 0.78, -Math.PI * 0.22);
                offCtx.stroke();
            }

            offCtx.restore();
        }

        function renderHalftone() {
            const rect = canvas.parentElement.getBoundingClientRect();
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            const width = Math.max(rect.width, 260);
            const height = Math.max(rect.height, 220);

            canvas.width = width * dpr;
            canvas.height = height * dpr;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            // Offscreen source image
            const off = document.createElement('canvas');
            off.width = Math.floor(width);
            off.height = Math.floor(height);
            const offCtx = off.getContext('2d');
            drawSourceScene(offCtx, off.width, off.height);

            const imgData = offCtx.getImageData(0, 0, off.width, off.height).data;
            ctx.clearRect(0, 0, width, height);

            const step = 7; // dot grid spacing
            const maxRadius = 2.65;

            for (let y = step / 2; y < height; y += step) {
                for (let x = step / 2; x < width; x += step) {
                    const px = Math.floor(x);
                    const py = Math.floor(y);
                    const idx = (py * off.width + px) * 4;
                    const r = imgData[idx];
                    const a = imgData[idx + 3] / 255;
                    const lum = (r / 255) * a;

                    // Subtle background matrix grid dots
                    const baseAlpha = 0.05;
                    if (lum < 0.04) {
                        ctx.fillStyle = `rgba(56, 152, 236, ${baseAlpha})`;
                        ctx.fillRect(x - 0.8, y - 0.8, 1.6, 1.6);
                        continue;
                    }

                    const radius = Math.max(0.8, lum * maxRadius);
                    // Color ramp: deep #10528b -> vibrant #3898ec -> crisp #d8eeff
                    const red = Math.round(16 + lum * 185);
                    const green = Math.round(82 + lum * 145);
                    const blue = Math.round(139 + lum * 116);
                    const alpha = Math.min(0.96, 0.22 + lum * 0.78);

                    ctx.fillStyle = `rgba(${red}, ${green}, ${blue}, ${alpha})`;
                    ctx.beginPath();
                    ctx.arc(x, y, radius, 0, Math.PI * 2);
                    ctx.fill();
                }
            }
        }

        renderHalftone();
        let resizeTimer;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(renderHalftone, 120);
        });
    })();
</script>
@endpush
