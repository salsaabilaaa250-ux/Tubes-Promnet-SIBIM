<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Bimbingan | SIBIM</title>

    @vite([
        'resources/css/mahasiswa.css',
        'resources/css/Rekapitulasi.css',
        'resources/js/Mahasiswa.js'
    ])
</head>
    <body style="background: linear-gradient(rgba(245, 240, 255, 0.45), rgba(245, 240, 255, 0.45)), url('{{ asset('Images/dashboardMahasiswa.jpg') }}') center / cover fixed no-repeat;">
<body>
    @include('Partials.Mahasiswa.Sidebar')

    <main class="main-content rekap-main">

        <section class="rekap-heading">
            <div>
                <span class="rekap-label">ACADEMIC REPORT</span>
                <h1>Rekapitulasi Bimbingan 📊</h1>
                <p>Yuk, lihat rangkuman perjalanan bimbingan skripsimu!</p>
            </div>

            <button class="rekap-print" onclick="window.print()">
                🖨️ Cetak Rekap
            </button>
        </section>

        {{-- RINGKASAN PENGAJUAN --}}
        <section class="rekap-section">
            <h2>Ringkasan Pengajuan</h2>

            <div class="rekap-cards">

                <div class="rekap-card">
                    <span class="rekap-icon">📚</span>
                    <p>Total Pengajuan</p>
                    <h3>{{ $totalPengajuan }}</h3>
                </div>

                <div class="rekap-card">
                    <span class="rekap-icon">✅</span>
                    <p>Disetujui</p>
                    <h3>{{ $disetujui }}</h3>
                </div>

                <div class="rekap-card">
                    <span class="rekap-icon">⏳</span>
                    <p>Menunggu</p>
                    <h3>{{ $menunggu }}</h3>
                </div>

                <div class="rekap-card">
                    <span class="rekap-icon">❌</span>
                    <p>Ditolak</p>
                    <h3>{{ $ditolak }}</h3>
                </div>

                <div class="rekap-card">
                    <span class="rekap-icon">🎉</span>
                    <p>Selesai</p>
                    <h3>{{ $selesai }}</h3>
                </div>

            </div>
        </section>

        {{-- RINGKASAN CATATAN --}}
        <section class="rekap-section">
            <h2>Ringkasan Catatan Bimbingan</h2>

            <div class="rekap-cards">

                <div class="rekap-card rekap-card-wide">
                    <span class="rekap-icon">📝</span>
                    <p>Total Catatan Bimbingan</p>
                    <h3>{{ $totalCatatan }}</h3>
                </div>

                <div class="rekap-card">
                    <span class="rekap-icon">🟢</span>
                    <p>Revisi Selesai</p>
                    <h3>{{ $revisiSelesai }}</h3>
                </div>

                <div class="rekap-card">
                    <span class="rekap-icon">🟡</span>
                    <p>Sedang Dikerjakan</p>
                    <h3>{{ $revisiProses }}</h3>
                </div>

                <div class="rekap-card">
                    <span class="rekap-icon">🔴</span>
                    <p>Belum Dikerjakan</p>
                    <h3>{{ $revisiBelum }}</h3>
                </div>

            </div>
        </section>

        {{-- GRAFIK AKTIVITAS --}}
        <section class="rekap-section">
            <div class="rekap-chart-heading">
                <div>
                    <h2>Aktivitas Pengajuan Bulanan</h2>
                    <p>Jumlah pengajuan bimbingan selama tahun {{ date('Y') }}</p>
                </div>
                <span class="rekap-chart-icon">📈</span>
            </div>

            @php
                $maksAktivitas = max(array_column($aktivitasBulanan, 'total')) ?: 1;
            @endphp

            <div class="rekap-chart">
                @foreach ($aktivitasBulanan as $bulan)
                    <div class="rekap-chart-row">
                        <span class="rekap-month">{{ $bulan['bulan'] }}</span>

                        <div class="rekap-bar-track">
                            <div class="rekap-bar-fill"
                                style="width: {{ ($bulan['total'] / $maksAktivitas) * 100 }}%">
                            </div>
                        </div>

                        <strong>{{ $bulan['total'] }}</strong>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="rekap-note">
            💜 <strong>Semangat terus!</strong>
            Setiap bimbingan adalah satu langkah lebih dekat menuju kelulusan.
        </div>

    </main>

    @include('Partials.Mahasiswa.Footer')

</body>
</html>
