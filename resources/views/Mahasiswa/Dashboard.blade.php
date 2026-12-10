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

            <h1>Hai, Mahasiswa! 👋</h1>

            <p>
                Semangat terus menyelesaikan skripsimu.
                Sedikit demi sedikit, pasti sampai tujuan!
            </p>

            <a href="#progress-bimbingan" class="welcome-button">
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
            <h2 class="counter" data-target="12">0</h2>
            <span>Seluruh sesi bimbingan</span>
        </div>

        <div class="stat-card orange-card">
            <div class="stat-icon">⏳</div>
            <p>Menunggu Verifikasi</p>
            <h2 class="counter" data-target="4">0</h2>
            <span>Perlu diperiksa dosen</span>
        </div>

        <div class="stat-card green-card">
            <div class="stat-icon">✨</div>
            <p>Bimbingan Disetujui</p>
            <h2 class="counter" data-target="8">0</h2>
            <span>Berhasil disetujui</span>
        </div>

    </section>

    <!-- PROGRESS -->
    <section class="dashboard-card progress-section" id="progress-bimbingan">

        <div class="section-heading">
            <div>
                <span class="section-label">YOUR JOURNEY</span>
                <h3>Progres Bimbingan 🌷</h3>
            </div>

            <span class="progress-percentage">66,67%</span>
        </div>

        <p>8 dari 12 sesi bimbingan telah disetujui.</p>

        <div class="progress-track">
            <div class="progress-fill"></div>
        </div>

        <div class="progress-footer">
            <span>Terus semangat!</span>
            <span>12 sesi</span>
        </div>

    </section>

    <!-- RIWAYAT -->
    <section class="dashboard-card history-section" id="riwayat-bimbingan">

        <div class="section-heading">
            <div>
                <span class="section-label">LATEST ACTIVITY</span>
                <h3>Riwayat Bimbingan 📝</h3>
            </div>

            <a href="#riwayat-bimbingan" class="see-all">Lihat Semua →</a>
        </div>

        <div class="history-list">

            <div class="history-item">
                <div class="history-icon">📖</div>

                <div class="history-detail">
                    <h4>Revisi Bab I</h4>
                    <p>02 Desember 2026</p>
                </div>

                <span class="history-status approved">
                    Disetujui
                </span>
            </div>

            <div class="history-item">
                <div class="history-icon">💬</div>

                <div class="history-detail">
                    <h4>Konsultasi Bab II</h4>
                    <p>04 Desember 2026</p>
                </div>

                <span class="history-status pending">
                    Menunggu
                </span>
            </div>

        </div>

    </section>

@endsection
