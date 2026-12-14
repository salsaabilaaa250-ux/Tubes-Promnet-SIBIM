<aside class="sidebar">

    <!-- Logo SIBIM -->
    <div class="brand">
        <div class="brand-icon">S</div>

        <div>
            <h2>SIBIM<span>.</span></h2>
            <p>Sistem Informasi Bimbingan Skripsi</p>
        </div>
    </div>

    <!-- Menu Utama -->
    <div class="sidebar-label">MENU UTAMA</div>

    <nav class="sidebar-menu">

        <!-- Dashboard -->
        <a href="{{ route('dosen.dashboard') }}"
           class="menu-link {{ request()->routeIs('dosen.dashboard') ? 'active' : '' }}">
            <i data-lucide="layout-dashboard"></i>
            <span>Dashboard</span>
        </a>

        <!-- Data Mahasiswa -->
        <a href="{{ route('dosen.mahasiswa-bimbingan.index') }}"
           class="menu-link {{ request()->routeIs('dosen.mahasiswa-bimbingan.*') ? 'active' : '' }}">
            <i data-lucide="users"></i>
            <span>Data Mahasiswa</span>
        </a>

        <!-- Pengajuan Bimbingan -->
        <a href="{{ route('dosen.pengajuan-bimbingan.index') }}"
           class="menu-link {{ request()->routeIs('dosen.pengajuan-bimbingan.*') ? 'active' : '' }}">
            <i data-lucide="file-text"></i>
            <span>Pengajuan Bimbingan</span>
            <span class="menu-count warning-count">4</span>
        </a>

        <!-- Verifikasi Bimbingan -->
        <a href="{{ route('dosen.verifikasi-bimbingan.index') }}"
           class="menu-link {{ request()->routeIs('dosen.verifikasi-bimbingan.*') ? 'active' : '' }}">
            <i data-lucide="clipboard-check"></i>
            <span>Verifikasi Bimbingan</span>
        </a>

        <!-- Catatan Bimbingan -->
        <a href="{{ route('dosen.catatan-bimbingan.index') }}"
           class="menu-link {{ request()->routeIs('dosen.catatan-bimbingan.*') ? 'active' : '' }}">
            <i data-lucide="notebook-pen"></i>
            <span>Catatan Bimbingan</span>
        </a>

        <!-- Riwayat Bimbingan -->
        <a href="{{ route('dosen.riwayat-bimbingan.index') }}"
           class="menu-link {{ request()->routeIs('dosen.riwayat-bimbingan.*') ? 'active' : '' }}">
            <i data-lucide="history"></i>
            <span>Riwayat Bimbingan</span>
        </a>

        <!-- Rekapitulasi -->
        <a href="{{ route('dosen.rekapitulasi.index') }}"
           class="menu-link {{ request()->routeIs('dosen.rekapitulasi.*') ? 'active' : '' }}">
            <i data-lucide="chart-no-axes-combined"></i>
            <span>Rekapitulasi</span>
        </a>

    </nav>

    <!-- Logout -->
    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-link">
                <i data-lucide="log-out"></i>
                Keluar
            </button>
        </form>
    </div>

    <!-- Dekorasi Sidebar -->
    <div class="sidebar-decoration decoration-one"></div>
    <div class="sidebar-decoration decoration-two"></div>

</aside>
