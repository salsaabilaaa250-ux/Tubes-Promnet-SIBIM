
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Skripsi | SIBIM</title>

    @vite([
        'resources/css/mahasiswa.css',
        'resources/css/SkripsiMahasiswa.css',
        'resources/js/Mahasiswa.js'
    ])

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
</head>
    <body style="background: linear-gradient(rgba(245, 240, 255, 0.45), rgba(245, 240, 255, 0.45)), url('{{ asset('Images/dashboardMahasiswa.jpg') }}') center / cover fixed no-repeat;">
<body>
    @include('Partials.Mahasiswa.Sidebar')

    <main class="skripsi-main">

        <div class="skripsi-heading">
            <div>
                <span class="skripsi-label">ACADEMIC COMPANION</span>
                <h1>Data Skripsi 📚</h1>
                <p>Kelola informasi dan pengajuan skripsimu di sini.</p>
            </div>

            @if (!$skripsi)
                <a href="{{ route('mahasiswa.skripsi.create') }}" class="btn-tambah">
                    + Ajukan Skripsi
                </a>
            @endif
        </div>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($skripsi)

            <section class="skripsi-card">

                <div class="skripsi-card-header">
                    <div>
                        <span class="card-label">INFORMASI SKRIPSI</span>
                        <h2>{{ $skripsi->judul_skripsi }}</h2>
                    </div>

                    <span class="status-badge">
                        {{ $skripsi->status_verifikasi }}
                    </span>
                </div>

                <div class="skripsi-detail">
                    <div>
                        <span>Bidang Penelitian</span>
                        <strong>{{ $skripsi->bidang_penelitian ?? '-' }}</strong>
                    </div>

                    <div>
                        <span>Tanggal Pengajuan</span>
                        <strong>{{ $skripsi->tanggal_pengajuan ?? '-' }}</strong>
                    </div>

                    <div>
                        <span>Deskripsi Penelitian</span>
                        <strong>{{ $skripsi->deskripsi ?? '-' }}</strong>
                    </div>

                    <div>
                        <span>File Proposal</span>
                        @if ($skripsi->file_proposal)
                            <a href="{{ asset('storage/' . $skripsi->file_proposal) }}" target="_blank">
                                Lihat Proposal
                            </a>
                        @else
                            <strong>Belum ada file</strong>
                        @endif
                    </div>
                </div>

                <div class="skripsi-actions">
                    <a href="{{ route('mahasiswa.skripsi.edit', $skripsi->id_skripsi) }}" class="btn-edit">
                        Edit Data
                    </a>

                    <form action="{{ route('mahasiswa.skripsi.destroy', $skripsi->id_skripsi) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus data skripsi?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-hapus">Hapus</button>
                    </form>
                </div>

            </section>

        @else

            <section class="skripsi-empty">
                <div class="empty-icon">📝</div>
                <h2>Belum Ada Data Skripsi</h2>
                <p>
                    Kamu belum mengajukan judul skripsi.
                    Yuk, lengkapi informasi penelitianmu!
                </p>

                <a href="{{ route('mahasiswa.skripsi.create') }}" class="btn-tambah">
                    Ajukan Skripsi Sekarang
                </a>
            </section>

        @endif

    </main>

    @include('Partials.Mahasiswa.Footer')

</body>
</html>
