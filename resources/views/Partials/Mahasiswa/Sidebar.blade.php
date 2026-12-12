<div class="sidebar">

    <div class="logo">
        <div class="logo-icon">S</div>
        <div>
            <span class="logo-name">SIBIM.</span>
            <small>Academic Companion</small>
        </div>
    </div>

    <p>MENU UTAMA</p>

    <a href="{{ url('/mahasiswa/dashboard') }}"
       class="{{ request()->is('mahasiswa/dashboard') ? 'active' : '' }}">
        <span>▦</span> Dashboard
    </a>

    <a href="{{ route('mahasiswa.profil') }}"
       class="{{ request()->routeIs('mahasiswa.profil*') ? 'active' : '' }}">
        <span>👩🏻‍🎓</span> Profil Saya
    </a>
    
    <a href="{{ route('mahasiswa.pengajuan-bimbingan.index') }}"
        class="{{ request()->routeIs('mahasiswa.pengajuan-bimbingan.*') ? 'active' : '' }}">
        <span>📝</span> Pengajuan Bimbingan
    </a>
    
    <a href="{{ route('mahasiswa.skripsi.index') }}"
        class="{{ request()->routeIs('mahasiswa.skripsi.*') ? 'active' : '' }}">
        <span>📚</span> Data Skripsi
    </a>
    
    <a href="{{ route('mahasiswa.catatan-bimbingan.index') }}">
        <span>💬</span> Catatan Bimbingan
    </a>
    
    <a href="{{ route('mahasiswa.riwayat-bimbingan.index') }}">
    <span>📚</span> Riwayat Bimbingan
    </a>
    
    <a href="{{ route('mahasiswa.rekapitulasi.index') }}">
        <span>📊</span> Rekapitulasi
    </a>

    <p>LAINNYA</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-button">
            <span>↪</span> Logout
        </button>
    </form>

</div>
