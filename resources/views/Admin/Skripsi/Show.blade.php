
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Skripsi | SIBIM</title>
    @vite(['resources/css/Admin.css', 'resources/css/Admin/Skripsi.css'])
</head>
<body>
<div class="app-container">
    @include('Partials.Admin.Sidebar')

    <div class="main-content">
        @include('Partials.Admin.Navbar')

        <main class="admin-main">
            <div class="page-heading">
                <div>
                    <h1>Detail Skripsi</h1>
                    <p>Informasi lengkap pengajuan skripsi mahasiswa.</p>
                </div>
                <a href="{{ route('admin.skripsi.index') }}" class="btn-secondary">Kembali</a>
            </div>

            <div class="detail-card">
                <div class="detail-heading">
                    <div>
                        <span class="detail-subtitle">Judul Skripsi</span>
                        <h2>{{ $skripsi->judul_skripsi }}</h2>
                    </div>
                    <span class="status-label">{{ $skripsi->status_verifikasi }}</span>
                </div>

                <div class="detail-grid">
                    <div class="detail-item">
                        <span>Nama Mahasiswa</span>
                        <strong>{{ $skripsi->name }}</strong>
                    </div>
                    <div class="detail-item">
                        <span>NIM</span>
                        <strong>{{ $skripsi->nim }}</strong>
                    </div>
                    <div class="detail-item">
                        <span>Program Studi</span>
                        <strong>{{ $skripsi->program_studi }}</strong>
                    </div>
                    <div class="detail-item">
                        <span>Angkatan</span>
                        <strong>{{ $skripsi->angkatan }}</strong>
                    </div>
                    <div class="detail-item">
                        <span>Email</span>
                        <strong>{{ $skripsi->email }}</strong>
                    </div>
                    <div class="detail-item">
                        <span>Bidang Penelitian</span>
                        <strong>{{ $skripsi->bidang_penelitian }}</strong>
                    </div>
                    <div class="detail-item">
                        <span>Tanggal Pengajuan</span>
                        <strong>{{ $skripsi->tanggal_pengajuan }}</strong>
                    </div>
                    <div class="detail-item">
                        <span>Status Verifikasi</span>
                        <strong>{{ $skripsi->status_verifikasi }}</strong>
                    </div>
                </div>

                <div class="detail-description">
                    <span>Deskripsi</span>
                    <p>{{ $skripsi->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                </div>

                <div class="detail-description">
                    <span>File Proposal</span>
                    @if($skripsi->file_proposal)
                        <a href="{{ asset('storage/'.$skripsi->file_proposal) }}" target="_blank" class="file-link">Lihat / Unduh Proposal</a>
                    @else
                        <p>Belum ada file proposal.</p>
                    @endif
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.skripsi.edit', $skripsi->id_skripsi) }}" class="btn-primary">Edit Data</a>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>
