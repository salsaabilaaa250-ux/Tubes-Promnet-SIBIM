<aside class="sidebar">

    <!-- BRAND -->
    <div class="sidebar-brand">
        <div class="brand-logo">S</div>
        <div class="brand-text">
            <h2>SIBIM<span>.</span></h2>
            <p>Sistem Informasi Bimbingan Skripsi</p>
        </div>
    </div>

    <!-- MENU -->
    <nav class="sidebar-menu">

        <p class="menu-label">MENU UTAMA</p>

        <a href="{{ route('admin.dashboard') }}"
           class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i data-lucide="layout-dashboard"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.mahasiswa.index') }}"
           class="menu-item {{ request()->routeIs('admin.mahasiswa.*') ? 'active' : '' }}">
            <i data-lucide="users"></i>
            <span>Data Mahasiswa</span>
        </a>

        <a href="{{ route('admin.dosen.index') }}"
           class="menu-item {{ request()->routeIs('admin.dosen.*') ? 'active' : '' }}">
            <i data-lucide="graduation-cap"></i>
            <span>Data Dosen</span>
        </a>

        <a href="{{ route('admin.skripsi.index') }}"
           class="menu-item {{ request()->routeIs('admin.skripsi.*') ? 'active' : '' }}">
            <i data-lucide="book-open"></i>
            <span>Data Skripsi</span>
        </a>

        <a href="{{ route('admin.penugasan-pembimbing.index') }}"
           class="menu-item {{ request()->routeIs('admin.penugasan-pembimbing.*') ? 'active' : '' }}">
            <i data-lucide="user-check"></i>
            <span>Penugasan Pembimbing</span>
        </a>

        <p class="menu-label">MANAJEMEN</p>

        <a href="{{ route('admin.manajemen-akun.index') }}"
           class="menu-item {{ request()->routeIs('admin.manajemen-akun.*') ? 'active' : '' }}">
            <i data-lucide="user-cog"></i>
            <span>Manajemen Akun</span>
        </a>

        <a href="{{ route('admin.monitoring-bimbingan.index') }}"
           class="menu-item {{ request()->routeIs('admin.monitoring-bimbingan.*') ? 'active' : '' }}">
            <i data-lucide="chart-no-axes-combined"></i>
            <span>Monitoring Bimbingan</span>
        </a>

        <a href="{{ route('admin.rekapitulasi.index') }}"
           class="menu-item {{ request()->routeIs('admin.rekapitulasi.*') ? 'active' : '' }}">
            <i data-lucide="chart-pie"></i>
            <span>Rekapitulasi</span>
        </a>

        <a href="{{ route('admin.informasi.index') }}"
           class="menu-item {{ request()->routeIs('admin.informasi.*') ? 'active' : '' }}">
            <i data-lucide="megaphone"></i>
            <span>Informasi</span>
        </a>

    </nav>

    <!-- LOGOUT -->
    <div class="sidebar-footer">

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="menu-item logout-btn">
                <i data-lucide="log-out"></i>
                <span>Keluar</span>
            </button>
        </form>

        <div class="sidebar-version">
            SIBIM Administrator
        </div>

    </div>

</aside>
