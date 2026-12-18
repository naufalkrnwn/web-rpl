<aside class="admin-sidebar" id="adminSidebar">
    <a href="{{ route('home') }}" class="admin-brand">
        <span class="brand-mark"><i class="fas fa-code"></i></span>
        <span class="brand-copy">
            <strong>RPL / PPLG</strong>
            <small>SMKN 1 Lubuk Sikaping</small>
        </span>
    </a>

    @auth
        <div class="admin-account">
            @if (Auth::user()->profile_photo)
                <img class="account-avatar" src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="{{ Auth::user()->name }}">
            @else
                <span class="account-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
            @endif
            <div class="account-copy">
                <strong>{{ Auth::user()->name }}</strong>
                <span>Administrator</span>
            </div>
        </div>
    @endauth

    <nav class="admin-menu">
        <p class="menu-label">UTAMA</p>
        <a href="{{ route('home') }}" class="admin-menu-link {{ request()->routeIs('home') ? 'active' : '' }}"
           data-tooltip="Dashboard">
            <i class="fas fa-th-large"></i><span>Dashboard</span>
        </a>

        <p class="menu-label">KONTEN SEKOLAH</p>
        <a href="{{ route('admin.project.index') }}" class="admin-menu-link {{ request()->routeIs('admin.project.*') ? 'active' : '' }}" data-tooltip="Project">
            <i class="fas fa-laptop-code"></i><span>Project</span>
        </a>
        <a href="{{ route('admin.galeri.index') }}" class="admin-menu-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}" data-tooltip="Galeri">
            <i class="fas fa-images"></i><span>Galeri</span>
        </a>
        <a href="{{ route('berita.index') }}" class="admin-menu-link {{ request()->routeIs('berita.*') ? 'active' : '' }}" data-tooltip="Berita">
            <i class="fas fa-newspaper"></i><span>Berita</span>
        </a>
        <a href="{{ route('admin.ppdb.index') }}" class="admin-menu-link {{ request()->routeIs('admin.ppdb.*') ? 'active' : '' }}" data-tooltip="Info PPDB">
            <i class="fas fa-user-plus"></i><span>Info PPDB</span>
        </a>

        <p class="menu-label">DATA AKADEMIK</p>
        <a href="{{ route('guru.index') }}" class="admin-menu-link {{ request()->routeIs('guru.*') ? 'active' : '' }}" data-tooltip="Guru">
            <i class="fas fa-chalkboard-teacher"></i><span>Guru</span>
        </a>
        <a href="{{ route('siswa.index') }}" class="admin-menu-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}" data-tooltip="Siswa">
            <i class="fas fa-user-graduate"></i><span>Siswa</span>
        </a>
        <a href="{{ route('buku.index') }}" class="admin-menu-link {{ request()->routeIs('buku.*') ? 'active' : '' }}" data-tooltip="Buku">
            <i class="fas fa-book"></i><span>Buku</span>
        </a>
    </nav>
</aside>