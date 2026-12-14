<aside class="sidebar">

    <!-- BRAND -->
    <div style="display: flex; align-items: center; gap: 12px; padding: 4px 6px 20px; margin-bottom: 12px; border-bottom: 1px solid rgba(255,255,255,0.12);">
        <div style="width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, #8b68e8, #633fc4); box-shadow: 0 6px 16px rgba(139, 104, 232, 0.35); display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 20px; font-weight: 800; flex-shrink: 0;">
            S
        </div>
        <div>
            <h2 style="margin: 0; color: #ffffff; font-size: 21px; font-weight: 800; letter-spacing: 0.8px; line-height: 1.1;">
                SIBIM<span style="color: #f6b26b;">.</span>
            </h2>
            <small style="display: block; margin-top: 4px; color: #b9abcf; font-size: 10px; line-height: 1.3;">
                Sistem Informasi Bimbingan Skripsi
            </small>
        </div>
    </div>

    <!-- MENU -->
    <nav class="sidebar-menu">

        <p class="menu-label">MENU UTAMA</p>

        <a href="{{ route('admin.dashboard') }}"
           class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="menu-icon">🏠</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.mahasiswa.index') }}"
           class="menu-item {{ request()->routeIs('admin.mahasiswa.*') ? 'active' : '' }}">
            <span class="menu-icon">🎓</span>
            <span>Data Mahasiswa</span>
        </a>

        <a href="{{ route('admin.dosen.index') }}"
           class="menu-item {{ request()->routeIs('admin.dosen.*') ? 'active' : '' }}">
            <span class="menu-icon">👨‍🏫</span>
            <span>Data Dosen</span>
        </a>

        <a href="{{ route('admin.skripsi.index') }}"
           class="menu-item {{ request()->routeIs('admin.skripsi.*') ? 'active' : '' }}">
            <span class="menu-icon">📚</span>
            <span>Data Skripsi</span>
        </a>

        <a href="{{ route('admin.penugasan-pembimbing.index') }}"
           class="menu-item {{ request()->routeIs('admin.penugasan-pembimbing.*') ? 'active' : '' }}">
            <span class="menu-icon">🤝</span>
            <span>Penugasan Pembimbing</span>
        </a>

        <a href="{{ route('admin.monitoring-bimbingan.index') }}"
           class="menu-item {{ request()->routeIs('admin.monitoring-bimbingan.*') ? 'active' : '' }}">
            <span class="menu-icon">📊</span>
            <span>Monitoring Bimbingan</span>
        </a>

        <a href="{{ route('admin.rekapitulasi.index') }}"
           class="menu-item {{ request()->routeIs('admin.rekapitulasi.*') ? 'active' : '' }}">
            <span class="menu-icon">📑</span>
            <span>Rekapitulasi</span>
        </a>

    </nav>

    <!-- LOGOUT -->
    <div class="sidebar-footer">

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="logout-btn">
                <span class="menu-icon">🚪</span>
                <span>Keluar</span>
            </button>
        </form>

        <div class="sidebar-version">
            SIBIM Administrator
        </div>

    </div>

</aside>