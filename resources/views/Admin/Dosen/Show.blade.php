<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Dosen | SIBIM</title>
    @vite(['resources/css/Admin.css', 'resources/css/Admin/Dosen.css'])
</head>
<body>
<div class="app-container">
    @include('Partials.Admin.Sidebar')

    <div class="main-content">
        @include('Partials.Admin.Navbar')

        <main class="admin-main">
            <div class="page-heading">
                <div>
                    <h1>Detail Dosen</h1>
                    <p>Informasi lengkap dosen yang terdaftar di SIBIM.</p>
                </div>
                <a href="{{ route('admin.dosen.index') }}" class="btn-secondary">← Kembali</a>
            </div>

            <div class="detail-card">
                <div class="detail-profile">
                    <div class="profile-avatar">
                        {{ strtoupper(substr($dosen->name, 0, 1)) }}
                    </div>
                    <div>
                        <h2>{{ trim(($dosen->gelar_depan ?? '') . ' ' . $dosen->name . ' ' . ($dosen->gelar_belakang ?? '')) }}</h2>
                        <p>{{ $dosen->program_studi }}</p>
                    </div>
                </div>

                <h3>Informasi Akun</h3>
                <div class="detail-grid">
                    <div><span>Nama Lengkap</span><strong>{{ $dosen->name }}</strong></div>
                    <div><span>Email</span><strong>{{ $dosen->email }}</strong></div>
                </div>

                <h3>Identitas Dosen</h3>
                <div class="detail-grid">
                    <div><span>Jenis Identitas</span><strong>{{ $dosen->jenis_identitas ?? '-' }}</strong></div>
                    <div><span>Nomor Identitas / NIP</span><strong>{{ $dosen->nip }}</strong></div>
                    <div><span>Gelar Depan</span><strong>{{ $dosen->gelar_depan ?? '-' }}</strong></div>
                    <div><span>Gelar Belakang</span><strong>{{ $dosen->gelar_belakang ?? '-' }}</strong></div>
                    <div><span>Program Studi</span><strong>{{ $dosen->program_studi }}</strong></div>
                    <div><span>Bidang Keahlian</span><strong>{{ $dosen->bidang_keahlian ?? '-' }}</strong></div>
                </div>

                <h3>Informasi Kepegawaian</h3>
                <div class="detail-grid">
                    <div><span>Jabatan Fungsional</span><strong>{{ $dosen->jabatan_fungsional ?? '-' }}</strong></div>
                    <div><span>Jabatan Struktural</span><strong>{{ $dosen->jabatan_struktural ?? '-' }}</strong></div>
                    <div><span>Pangkat / Golongan</span><strong>{{ $dosen->pangkat_golongan ?? '-' }}</strong></div>
                    <div><span>No. HP</span><strong>{{ $dosen->no_hp ?? '-' }}</strong></div>
                    <div><span>Ruangan</span><strong>{{ $dosen->ruangan ?? '-' }}</strong></div>
                    <div class="full-width"><span>Jadwal Konsultasi</span><strong>{{ $dosen->jadwal_konsultasi ?? '-' }}</strong></div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.dosen.edit', $dosen->id_dosen) }}" class="btn-primary">Edit Data</a>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>
