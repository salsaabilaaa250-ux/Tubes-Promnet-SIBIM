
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

        <a href="{{ route('dosen.dashboard') }}"
           class="menu-link {{ request()->routeIs('dosen.dashboard') ? 'active' : '' }}">
            <span class="sidebar-emoji">📊</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('dosen.mahasiswa-bimbingan.index') }}"
           class="menu-link {{ request()->routeIs('dosen.mahasiswa-bimbingan.*') ? 'active' : '' }}">
            <span class="sidebar-emoji">👥</span>
            <span>Data Mahasiswa</span>
        </a>

        <a href="{{ route('dosen.pengajuan-bimbingan.index') }}"
           class="menu-link {{ request()->routeIs('dosen.pengajuan-bimbingan.*') ? 'active' : '' }}">
            <span class="sidebar-emoji">📄</span>
            <span>Pengajuan Bimbingan</span>
        </a>

        <a href="{{ route('dosen.verifikasi-skripsi.index') }}"
           class="menu-link {{ request()->routeIs('dosen.verifikasi-skripsi*') ? 'active' : '' }}">
            <span class="sidebar-emoji">📑</span>
            <span>Verifikasi Judul Skripsi</span>
        </a>

        <a href="{{ route('dosen.verifikasi-bimbingan.index') }}"
           class="menu-link {{ request()->routeIs('dosen.verifikasi-bimbingan.*') ? 'active' : '' }}">
            <span class="sidebar-emoji">✅</span>
            <span>Verifikasi Bimbingan</span>
        </a>

        <a href="{{ route('dosen.catatan-bimbingan.index') }}"
           class="menu-link {{ request()->routeIs('dosen.catatan-bimbingan.*') ? 'active' : '' }}">
            <span class="sidebar-emoji">📝</span>
            <span>Catatan Bimbingan</span>
        </a>

        <a href="{{ route('dosen.riwayat-bimbingan.index') }}"
           class="menu-link {{ request()->routeIs('dosen.riwayat-bimbingan.*') ? 'active' : '' }}">
            <span class="sidebar-emoji">🕒</span>
            <span>Riwayat Bimbingan</span>
        </a>

        <a href="{{ route('dosen.rekapitulasi.index') }}"
           class="menu-link {{ request()->routeIs('dosen.rekapitulasi.*') ? 'active' : '' }}">
            <span class="sidebar-emoji">📈</span>
            <span>Rekapitulasi</span>
        </a>

    </nav>

    <!-- Logout -->
    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-link">
                <span class="sidebar-emoji">🚪</span>
                <span>Keluar</span>
            </button>
        </form>
    </div>

    <!-- Dekorasi Sidebar -->
    <div class="sidebar-decoration decoration-one"></div>
    <div class="sidebar-decoration decoration-two"></div>

</aside>
