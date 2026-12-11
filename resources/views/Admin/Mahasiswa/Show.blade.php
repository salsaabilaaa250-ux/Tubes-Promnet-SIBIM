
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Mahasiswa | SIBIM</title>

    @vite([
        'resources/css/Admin.css',
        'resources/css/Admin/Mahasiswa.css'
    ])
</head>
<body>
<div class="app-container">
    @include('Partials.Admin.Sidebar')

    <div class="main-content">
        @include('Partials.Admin.Navbar')

        <main class="admin-main">
            <div class="page-heading">
                <div>
                    <span class="eyebrow">MANAJEMEN DATA</span>
                    <h1>Detail Mahasiswa</h1>
                    <p>Informasi lengkap mahasiswa.</p>
                </div>
                <a href="{{ route('admin.mahasiswa.index') }}" class="btn-secondary">Kembali</a>
            </div>

            <div class="content-card detail-card">
                <h2>{{ $mahasiswa->name }}</h2>
                <p class="detail-email">{{ $mahasiswa->email }}</p>

                <div class="detail-grid">
                    <div><span>NIM</span><strong>{{ $mahasiswa->nim }}</strong></div>
                    <div><span>Program Studi</span><strong>{{ $mahasiswa->program_studi }}</strong></div>
                    <div><span>Angkatan</span><strong>{{ $mahasiswa->angkatan }}</strong></div>
                    <div><span>Nomor HP</span><strong>{{ $mahasiswa->no_hp ?: '-' }}</strong></div>
                    <div><span>Status</span><strong>{{ $mahasiswa->status_mahasiswa }}</strong></div>
                    <div><span>Alamat</span><strong>{{ $mahasiswa->alamat ?: '-' }}</strong></div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.mahasiswa.edit', $mahasiswa->id_mahasiswa) }}" class="btn-primary">Edit Data</a>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>
