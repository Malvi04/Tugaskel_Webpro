<nav class="header-navbar navbar-expand-lg navbar navbar-with-menu fixed-top navbar-semi-light">
    <div class="navbar-wrapper">
        <div class="navbar-header">
            <ul class="nav navbar-nav flex-row align-items-center">
                <li class="nav-item mobile-menu d-lg-none mr-auto">
                    <a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#">
                        <i class="feather icon-menu font-large-1"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}">
                        <i class="feather icon-package mr-50 text-primary font-medium-4 brand-logo-icon"></i>
                        <span class="brand-text font-weight-bold text-primary" style="font-size: 20px; letter-spacing: 0.5px;">SITOK</span>
                    </a>
                </li>
                <li class="nav-item d-lg-none ml-auto">
                    <a class="nav-link open-navbar-container" data-toggle="collapse" data-target="#navbar-mobile">
                        <i class="feather icon-more-vertical font-medium-2"></i>
                    </a>
                </li>
            </ul>
        </div>
        <div class="navbar-container content">
            <div class="collapse navbar-collapse" id="navbar-mobile">
                <ul class="nav navbar-nav mr-auto float-left align-items-center">
                    <li class="nav-item d-none d-lg-block">
                        <a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#">
                            <i class="feather icon-menu"></i>
                        </a>
                    </li>
                    <li class="nav-item d-none d-lg-block ml-1">
                        <span class="navbar-text text-muted font-small-3">
                            <i class="feather icon-clock mr-50"></i>{{ now()->translatedFormat('l, d F Y') }}
                        </span>
                    </li>
                </ul>

                <ul class="nav navbar-nav float-right">
                    <!-- Notifications Dropdown -->
                    @php
                        $unreadNotifications = auth()->user()->unreadNotifications()->take(5)->get();
                        $unreadCount = $unreadNotifications->count() < 5
                            ? $unreadNotifications->count()
                            : auth()->user()->unreadNotifications()->count();
                    @endphp
                    <li class="dropdown dropdown-notification nav-item">
                        <a class="nav-link nav-link-label" href="#" data-toggle="dropdown">
                            <i class="ficon feather icon-bell"></i>
                            @if($unreadCount > 0)
                                <span class="badge badge-pill badge-danger badge-up">{{ $unreadCount }}</span>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-media dropdown-menu-right">
                            <li class="dropdown-menu-header">
                                <h6 class="dropdown-header m-0">
                                    <span class="grey darken-2">Notifikasi</span>
                                    @if($unreadCount > 0)
                                        <span class="notification-tag badge badge-danger float-right m-0">{{ $unreadCount }} Baru</span>
                                    @endif
                                </h6>
                            </li>
                            <li class="scrollable-container media-list">
                                @forelse($unreadNotifications as $notif)
                                    <a href="{{ $notif->data['url'] ?? route('notifications.read', $notif->id) }}">
                                        <div class="media">
                                            <div class="media-left align-self-center">
                                                <i class="feather icon-alert-circle icon-bg-circle bg-warning"></i>
                                            </div>
                                            <div class="media-body">
                                                <h6 class="media-heading">{{ $notif->data['title'] ?? 'Info SITOK' }}</h6>
                                                <p class="notification-text font-small-3 text-muted">
                                                    {{ Str::limit($notif->data['message'] ?? '', 55) }}
                                                </p>
                                                <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <div class="text-center p-2 text-muted font-small-3">
                                        <i class="feather icon-check-circle text-success mb-1" style="font-size: 24px;"></i>
                                        <p class="m-0">Tidak ada notifikasi baru</p>
                                    </div>
                                @endforelse
                            </li>
                            <li class="dropdown-menu-footer">
                                <a class="dropdown-item text-muted text-center" href="{{ route('notifications.index') }}">
                                    Lihat Semua Notifikasi
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- User Account Dropdown -->
                    <li class="dropdown dropdown-user nav-item">
                        <a class="dropdown-toggle nav-link dropdown-user-link" href="#" data-toggle="dropdown">
                            <div class="avatar avatar-online">
                                <span class="avatar-content bg-primary text-white font-weight-bold" style="width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%;">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                            </div>
                            <span class="user-name font-weight-bold ml-1">{{ auth()->user()->name }}</span>
                            <span class="badge badge-sm badge-secondary ml-50">{{ auth()->user()->role_label }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <div class="dropdown-item disabled font-small-2 text-muted">
                                Signed in as <strong>{{ auth()->user()->email }}</strong>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="feather icon-user mr-1"></i> Edit Profil & Sandi
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="POST" id="logout-form">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger border-0 bg-transparent w-100 text-left">
                                    <i class="feather icon-power mr-1"></i> Keluar (Logout)
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
