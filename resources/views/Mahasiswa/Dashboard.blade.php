@extends('layouts.mahasiswa')

@section('title', 'Dashboard Mahasiswa')

@section('content')

    <!-- SLIDESHOW SAPAAN -->
    <section class="welcome-section">

        <div class="welcome-slides">
            <div class="welcome-slide active"
                style="background-image: url('{{ asset('Images/Mahasiswa3.jpeg') }}')"></div>

            <div class="welcome-slide"
                style="background-image: url('{{ asset('Images/Mahasiswa2.jpeg') }}')"></div>

            <div class="welcome-slide"
                style="background-image: url('{{ asset('Images/Mahasiswa1.jpeg') }}')"></div>
        </div>

        <div class="welcome-overlay"></div>

        <div class="welcome-text">
            <span class="welcome-label">✦ YOUR ACADEMIC SPACE</span>

            <h1>Hai, {{ $namaMahasiswa }}! 👋</h1>

            <p>
                Semangat terus menyelesaikan skripsimu.
                Sedikit demi sedikit, pasti sampai tujuan!
            </p>

            <a href="{{ route('mahasiswa.catatan-bimbingan.index') }}"
                class="welcome-button">
                Lihat Bimbingan →
            </a>
        </div>

        <div class="welcome-dots">
            <button class="active" data-slide="0"></button>
            <button data-slide="1"></button>
            <button data-slide="2"></button>
        </div>

    </section>


    <!-- STATISTIK -->
    <section class="stats-section">

        <div class="stat-card purple-card">
            <div class="stat-icon">📚</div>
            <p>Total Bimbingan</p>
            <h2 class="counter" data-target="{{ $totalBimbingan }}">0</h2>
            <span>Seluruh sesi konsultasi</span>
        </div>

        <div class="stat-card orange-card">
            <div class="stat-icon">⏳</div>
            <p>Menunggu Verifikasi</p>
            <h2 class="counter" data-target="{{ $menungguVerifikasi }}">0</h2>
            <span>Menunggu pemeriksaan dosen</span>
        </div>

        <div class="stat-card green-card">
            <div class="stat-icon">✨</div>
            <p>Bimbingan Disetujui</p>
            <h2 class="counter" data-target="{{ $bimbinganDisetujui }}">0</h2>
            <span>Hasil revisi diterima dosen</span>
        </div>

    </section>


    <!-- PROGRESS -->
    <section class="dashboard-card progress-section" id="progress-bimbingan">

        <div class="section-heading">
            <div>
                <span class="section-label">YOUR JOURNEY</span>
                <h3>Progres Bimbingan 🌷</h3>
            </div>

            <span class="progress-percentage">
                {{ number_format($progress, 2, ',', '.') }}%
            </span>
        </div>

        <p>
            {{ $bimbinganDisetujui }} dari {{ $totalBimbingan }}
            catatan bimbingan telah disetujui dosen.
        </p>

        <div class="progress-track">
            <div class="progress-fill"
                style="width: {{ $progress }}%;">
            </div>
        </div>

        <div class="progress-footer">
            <span>
                @if ($progress >= 100 && $totalBimbingan > 0)
                    Semua catatan bimbingan telah disetujui! 🎉
                @elseif ($progress > 0)
                    Terus semangat! 🌷
                @elseif ($totalBimbingan > 0)
                    Catatan bimbinganmu sedang diproses.
                @else
                    Yuk, mulai perjalanan bimbinganmu!
                @endif
            </span>

            <span>{{ $totalBimbingan }} catatan bimbingan</span>
        </div>

    </section>


    <!-- RIWAYAT -->
    <section class="dashboard-card history-section" id="riwayat-bimbingan">

        <div class="section-heading">
            <div>
                <span class="section-label">LATEST ACTIVITY</span>
                <h3>Riwayat Bimbingan 📝</h3>
            </div>

            <a href="{{ route('mahasiswa.riwayat-bimbingan.index') }}"
                class="see-all">
                Lihat Semua →
            </a>
        </div>

        <div class="history-list">

            @forelse ($bimbinganTerbaru as $bimbingan)

                <div class="history-item">

                    <div class="history-icon">📖</div>

                    <div class="history-detail">
                        <h4>{{ $bimbingan->bab_dibahas ?? 'Bimbingan Skripsi' }}</h4>

                        <p>
                            {{ \Carbon\Carbon::parse($bimbingan->tanggal_bimbingan)->translatedFormat('d F Y') }}
                        </p>
                    </div>

                    @if ($bimbingan->status_verifikasi == 'Disetujui')
                        <span class="history-status approved">
                            Disetujui
                        </span>
                    @elseif ($bimbingan->status_verifikasi == 'Perlu Revisi')
                        <span class="history-status pending">
                            Perlu Revisi
                        </span>
                    @else
                        <span class="history-status pending">
                            Menunggu Verifikasi
                        </span>
                    @endif

                </div>

            @empty

                <div class="history-item">
                    <div class="history-icon">🌱</div>

                    <div class="history-detail">
                        <h4>Belum Ada Riwayat Bimbingan</h4>
                        <p>
                            Riwayat konsultasimu akan muncul di sini
                            setelah dosen membuat catatan bimbingan.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>

    </section>

@endsection
