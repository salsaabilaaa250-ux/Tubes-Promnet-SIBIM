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

        <a href="{{ route('admin.dashboard') }}"
           class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i data-lucide="layout-dashboard"></i>
            <span>Dashboard</span>
        </a>


        <a href="{{ route('admin.mahasiswa.index') }}"
           class="menu-link {{ request()->routeIs('admin.mahasiswa.*') ? 'active' : '' }}">
            <i data-lucide="users"></i>
            <span>Data Mahasiswa</span>
        </a>
        
        <a href="{{ route('dosen.pengajuan-bimbingan.index') }}" class="menu-link">
            <i data-lucide="file-text"></i>
            <span>Pengajuan Bimbingan</span>
            <span class="menu-count warning-count">4</span>
        </a>

        <a href="{{ route('dosen.verifikasi-bimbingan.index') }}" class="menu-link">
            <i data-lucide="clipboard-check"></i>
            <span>Verifikasi Bimbingan</span>
        </a>

        <a href="{{ route('dosen.catatan-bimbingan.index') }}" class="menu-link">
            <i data-lucide="notebook-pen"></i>
            <span>Catatan Bimbingan</span>
        </a>
        
        <a href="{{ route('dosen.riwayat-bimbingan.index') }}" class="menu-link">
            <i data-lucide="history"></i>
            <span>Riwayat Bimbingan</span>
        </a>

        <a href="{{ route('dosen.rekapitulasi.index') }}" class="menu-link">
            <i data-lucide="chart-no-axes-combined"></i>
            <span>Rekapitulasi</span>
        </a>

    </nav>

    <!-- Menu Lainnya -->
    <div class="sidebar-label secondary-label">LAINNYA</div>

    <nav class="sidebar-menu">
        <a href="#" class="menu-link">
            <i data-lucide="megaphone"></i>
            <span>Informasi</span>
        </a>
    </nav>

    <!-- Bantuan dan Logout -->
    <div class="sidebar-bottom">

        <div class="help-card">
            <div class="help-icon">✦</div>
            <h4>Butuh Bantuan?</h4>
            <p>Temukan panduan penggunaan SIBIM di sini.</p>
            <a href="#">Lihat Panduan →</a>
        </div>

        <a href="/login" class="logout-link">
            <i data-lucide="log-out"></i>
            Keluar
        </a>

    </div>

    <!-- Dekorasi Sidebar -->
    <div class="sidebar-decoration decoration-one"></div>
    <div class="sidebar-decoration decoration-two"></div>

</aside>
