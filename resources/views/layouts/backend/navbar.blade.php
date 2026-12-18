<header class="admin-topbar">
    <div class="topbar-left">
        <button type="button" class="topbar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
        </button>
        <div class="breadcrumb-wrap">
            <span>Administrasi</span>
            <i class="fas fa-chevron-right"></i>
            <strong>@yield('title', 'Dashboard')</strong>
        </div>
    </div>
    @auth
        <div class="topbar-actions">
            <a class="topbar-icon" href="{{ route('index') }}" target="_blank" title="Buka website">
                <i class="fas fa-globe"></i>
            </a>
            <div class="dropdown">
                <button class="topbar-profile dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    @if (Auth::user()->profile_photo)
                        <img class="account-avatar small" src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="{{ Auth::user()->name }}">
                    @else
                        <span class="account-avatar small">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                    @endif
                    <span class="profile-copy">
                        <strong>{{ Auth::user()->name }}</strong>
                        <small>{{ Auth::user()->email }}</small>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end admin-dropdown">
                    <li><span class="dropdown-header">Akun Administrator</span></li>
                    <li>
                        <a href="{{ route('admin.profile') }}" class="dropdown-item">
                            <i class="fas fa-user-circle me-2"></i>Profil Saya
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i>Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    @endauth
</header>