
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Bimbingan | SIBIM</title>

    @vite([
        'resources/css/mahasiswa.css',
        'resources/css/RiwayatBimbingan.css',
        'resources/js/Mahasiswa.js'
    ])
</head>
    <body style="background: linear-gradient(rgba(245, 240, 255, 0.45), rgba(245, 240, 255, 0.45)), url('{{ asset('Images/dashboardMahasiswa.jpg') }}') center / cover fixed no-repeat;">
<body>
    @include('Partials.Mahasiswa.Sidebar')

    <main class="main-content riwayat-main">

        <div class="riwayat-header">
            <span class="riwayat-label">ACADEMIC COMPANION</span>
            <h1>Riwayat Bimbingan</h1>
            <p>Pantau seluruh pengajuan dan perkembangan bimbingan skripsimu.</p>
        </div>

        @if(session('success'))
            <div class="catatan-alert success">
                {{ session('success') }}
            </div>
        @endif

        <div class="riwayat-summary">
            <div class="riwayat-summary-icon">📚</div>
            <div>
                <span>Total Pengajuan Bimbingan</span>
                <h2>{{ $riwayat->count() }}</h2>
            </div>
        </div>

        @forelse($riwayat as $item)

            <div class="riwayat-card">

                <div class="riwayat-card-header">
                    <div>
                        <span class="riwayat-date">
                            📅 {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d F Y') }}
                        </span>
                        <h3>{{ $item->topik_bimbingan }}</h3>
                    </div>

                    <span class="riwayat-status {{ strtolower(str_replace(' ', '-', $item->status_pengajuan)) }}">
                        {{ $item->status_pengajuan }}
                    </span>
                </div>

                <div class="riwayat-detail">
                    <p>
                        <strong>Tanggal Bimbingan:</strong>
                        {{ $item->tanggal_bimbingan
                            ? \Carbon\Carbon::parse($item->tanggal_bimbingan)->format('d F Y')
                            : 'Belum dijadwalkan' }}
                    </p>

                    <p>
                        <strong>Catatan Mahasiswa:</strong>
                        {{ $item->catatan_mahasiswa ?: '-' }}
                    </p>
                </div>

                <div class="riwayat-catatan">
                    <h4>💬 Catatan Hasil Bimbingan</h4>

                    @forelse($item->catatanBimbingan as $catatan)

                        <div class="riwayat-catatan-item">
                            <p class="riwayat-catatan-date">
                                {{ \Carbon\Carbon::parse($catatan->tanggal_bimbingan)->format('d F Y') }}
                            </p>

                            <p><strong>Bab Dibahas:</strong> {{ $catatan->bab_dibahas ?: '-' }}</p>
                            <p><strong>Hasil Bimbingan:</strong> {{ $catatan->hasil_bimbingan }}</p>
                            <p><strong>Revisi:</strong> {{ $catatan->revisi ?: '-' }}</p>
                            <p><strong>Status Tindak Lanjut:</strong> {{ $catatan->status_tindak_lanjut }}</p>
                        </div>

                    @empty
                        <p class="riwayat-empty-catatan">
                            Belum ada catatan hasil bimbingan untuk pengajuan ini.
                        </p>
                    @endforelse
                </div>

            </div>

        @empty

            <div class="riwayat-empty">
                <div>📖</div>
                <h3>Belum Ada Riwayat Bimbingan</h3>
                <p>Riwayat pengajuan dan catatan bimbinganmu akan muncul di sini.</p>
            </div>

        @endforelse

    </main>

    @include('Partials.Mahasiswa.Footer')

</body>
</html>
