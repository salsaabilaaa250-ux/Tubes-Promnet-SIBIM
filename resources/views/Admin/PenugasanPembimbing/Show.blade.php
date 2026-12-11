
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penugasan | SIBIM</title>
    @vite(['resources/css/Admin.css', 'resources/css/Admin/PenugasanPembimbing.css'])
</head>
<body>
<div class="app-container">
    @include('Partials.Admin.Sidebar')

    <div class="main-content">
        @include('Partials.Admin.Navbar')

        <main class="admin-main">
            <div class="page-heading">
                <div>
                    <h1>Detail Penugasan</h1>
                    <p>Informasi lengkap penugasan dosen pembimbing.</p>
                </div>
                <a href="{{ route('admin.penugasan-pembimbing.index') }}" class="btn-secondary">Kembali</a>
            </div>

            <div class="detail-card">
                <div class="detail-heading">
                    <div>
                        <span class="detail-subtitle">Mahasiswa</span>
                        <h2>{{ $penugasan->nama_mahasiswa }}</h2>
                    </div>
                    <span class="status-label">{{ $penugasan->status_penugasan }}</span>
                </div>

                <div class="detail-grid">
                    <div class="detail-item">
                        <span>NIM</span>
                        <strong>{{ $penugasan->nim }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Program Studi</span>
                        <strong>{{ $penugasan->program_studi }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Dosen Pembimbing</span>
                        <strong>{{ $penugasan->nama_dosen }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>NIP Dosen</span>
                        <strong>{{ $penugasan->nip }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Jenis Pembimbing</span>
                        <strong>{{ $penugasan->jenis_pembimbing }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Tanggal Penugasan</span>
                        <strong>{{ $penugasan->tanggal_penugasan }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Status</span>
                        <strong>{{ $penugasan->status_penugasan }}</strong>
                    </div>
                </div>

                <div class="detail-description">
                    <span>Keterangan</span>
                    <p>{{ $penugasan->keterangan ?: 'Tidak ada keterangan.' }}</p>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.penugasan-pembimbing.edit', $penugasan->id_penugasan) }}" class="btn-primary">
                        Edit Penugasan
                    </a>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>
