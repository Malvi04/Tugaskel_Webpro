<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">

            <!-- DASHBOARD -->
            <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}">
                    <i class="feather icon-home"></i>
                    <span class="menu-title">Dashboard</span>
                </a>
            </li>

            {{-- ADMIN ROLE: MASTER DATA --}}
            @can('admin')
            <li class="navigation-header">
                <span>Master Data & Pengguna</span>
            </li>
            <li class="nav-item has-sub {{ request()->is('master*') ? 'open' : '' }}">
                <a href="#">
                    <i class="feather icon-database"></i>
                    <span class="menu-title">Data Master</span>
                </a>
                <ul class="menu-content">
                    <li class="{{ request()->routeIs('master.users.*') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('master.users.index') }}">Manajemen User</a>
                    </li>
                    <li class="{{ request()->routeIs('master.departments.*') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('master.departments.index') }}">Departemen / Unit</a>
                    </li>
                    <li class="{{ request()->routeIs('master.categories.*') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('master.categories.index') }}">Kategori Barang & Aset</a>
                    </li>
                    <li class="{{ request()->routeIs('master.units.*') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('master.units.index') }}">Satuan (Units)</a>
                    </li>
                    <li class="{{ request()->routeIs('master.locations.*') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('master.locations.index') }}">Lokasi / Rak Gudang</a>
                    </li>
                    <li class="{{ request()->routeIs('master.suppliers.*') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('master.suppliers.index') }}">Data Supplier</a>
                    </li>
                </ul>
            </li>
            @endcan

            {{-- MODUL STOK (BARANG HABIS PAKAI) --}}
            <li class="navigation-header">
                <span>Modul Stok</span>
            </li>
            <li class="nav-item has-sub {{ request()->is('stock*') ? 'open' : '' }}">
                <a href="#">
                    <i class="feather icon-box"></i>
                    <span class="menu-title">Stok Barang</span>
                </a>
                <ul class="menu-content">
                    <li class="{{ request()->routeIs('stock.items.*') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('stock.items.index') }}">Katalog Barang</a>
                    </li>
                    @can('admin')
                    <li class="{{ request()->routeIs('stock.inbounds.*') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('stock.inbounds.index') }}">Barang Masuk (Inbound)</a>
                    </li>
                    @endcan
                    @can('can-request-items')
                    <li class="{{ request()->routeIs('stock.requests.*') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('stock.requests.index') }}">Permintaan Barang</a>
                    </li>
                    @endcan
                    @can('admin')
                    <li class="{{ request()->routeIs('stock.requests.verification') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('stock.requests.verification') }}">Verifikasi Permintaan</a>
                    </li>
                    <li class="{{ request()->routeIs('stock.outbounds.*') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('stock.outbounds.index') }}">Barang Keluar (Outbound)</a>
                    </li>
                    @endcan
                    <li class="{{ request()->routeIs('stock.card') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('stock.card') }}">Kartu Stok</a>
                    </li>
                </ul>
            </li>

            {{-- MODUL ASET --}}
            <li class="navigation-header">
                <span>Siklus Hidup Aset</span>
            </li>
            <li class="nav-item has-sub {{ request()->is('assets*') ? 'open' : '' }}">
                <a href="#">
                    <i class="feather icon-cpu"></i>
                    <span class="menu-title">Manajemen Aset</span>
                </a>
                <ul class="menu-content">
                    <li class="{{ request()->routeIs('assets.index') || request()->routeIs('assets.show') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('assets.index') }}">Daftar Aset</a>
                    </li>
                    @can('admin')
                    <li class="{{ request()->routeIs('assets.create') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('assets.create') }}">Registrasi Aset Baru</a>
                    </li>
                    <li class="{{ request()->routeIs('assets.qr-print') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('assets.qr-print') }}">Cetak Label QR</a>
                    </li>
                    @endcan
                    <li class="{{ request()->routeIs('assets.scanner') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('assets.scanner') }}">
                            <span class="badge badge-primary float-right">Kamera</span>
                            Scan QR Code
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('assets.loans.*') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('assets.loans.index') }}">Peminjaman Aset</a>
                    </li>
                    @can('admin')
                    <li class="{{ request()->routeIs('assets.transfers.*') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('assets.transfers.index') }}">Mutasi & Lokasi</a>
                    </li>
                    <li class="{{ request()->routeIs('assets.handovers.*') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('assets.handovers.index') }}">Berita Acara (BA)</a>
                    </li>
                    @endcan
                </ul>
            </li>

            {{-- MODUL MAINTENANCE --}}
            <li class="navigation-header">
                <span>Perawatan & Disposal</span>
            </li>
            <li class="nav-item has-sub {{ request()->is('maintenance*') ? 'open' : '' }}">
                <a href="#">
                    <i class="feather icon-settings"></i>
                    <span class="menu-title">Maintenance</span>
                </a>
                <ul class="menu-content">
                    @can('can-report-damage')
                    <li class="{{ request()->routeIs('maintenance.damage-reports.*') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('maintenance.damage-reports.index') }}">Laporan Kerusakan</a>
                    </li>
                    @endcan
                    @can('can-manage-maintenance')
                    <li class="{{ request()->routeIs('maintenance.tickets.*') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('maintenance.tickets.index') }}">Tiket Perbaikan</a>
                    </li>
                    @endcan
                    <li class="{{ request()->routeIs('maintenance.disposals.*') ? 'active' : '' }}">
                        <a class="menu-item" href="{{ route('maintenance.disposals.index') }}">Usulan Disposal</a>
                    </li>
                </ul>
            </li>

            {{-- MODUL AUDIT & APPROVAL --}}
            <li class="navigation-header">
                <span>Audit & Monitoring</span>
            </li>
            @can('admin')
            <li class="nav-item {{ request()->routeIs('audit.stock-opnames.*') ? 'active' : '' }}">
                <a href="{{ route('audit.stock-opnames.index') }}">
                    <i class="feather icon-check-square"></i>
                    <span class="menu-title">Stock Opname</span>
                </a>
            </li>
            @endcan
            @can('owner')
            <li class="nav-item {{ request()->routeIs('audit.approvals.*') ? 'active' : '' }}">
                <a href="{{ route('audit.approvals.index') }}">
                    <i class="feather icon-shield"></i>
                    <span class="menu-title">Antrean Approval</span>
                </a>
            </li>
            @endcan
            @can('admin-or-owner')
            <li class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <a href="{{ route('reports.index') }}">
                    <i class="feather icon-file-text"></i>
                    <span class="menu-title">Laporan & Export</span>
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('audit.logs.*') ? 'active' : '' }}">
                <a href="{{ route('audit.logs.index') }}">
                    <i class="feather icon-activity"></i>
                    <span class="menu-title">Audit Log</span>
                </a>
            </li>
            @endcan

            <!-- SETTINGS -->
            <li class="navigation-header">
                <span>Pengaturan</span>
            </li>
            <li class="nav-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                <a href="{{ route('profile.edit') }}">
                    <i class="feather icon-user"></i>
                    <span class="menu-title">Profil Saya</span>
                </a>
            </li>
        </ul>
    </div>
</div>
