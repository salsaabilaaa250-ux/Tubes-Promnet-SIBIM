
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
                    <h1>Tambah Mahasiswa</h1>
                    <p>Masukkan informasi mahasiswa baru.</p>
                </div>
                <a href="{{ route('admin.mahasiswa.index') }}" class="btn-secondary">Kembali</a>
            </div>

            @if($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.mahasiswa.store') }}" method="POST" class="content-card form-card">
                @csrf

                <h2>Informasi Akun</h2>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                </div>

                <h2>Informasi Akademik</h2>

                <div class="form-grid">
                    <div class="form-group">
                        <label>NIM</label>
                        <input type="text" name="nim" value="{{ old('nim') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Program Studi</label>
                        <input type="text" name="program_studi" value="{{ old('program_studi') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Angkatan</label>
                        <input type="number" name="angkatan" value="{{ old('angkatan') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Nomor HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}">
                    </div>

                    <div class="form-group">
                        <label>Status Mahasiswa</label>
                        <select name="status_mahasiswa" required>
                            <option value="Aktif" {{ old('status_mahasiswa', 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Cuti" {{ old('status_mahasiswa') == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                            <option value="Nonaktif" {{ old('status_mahasiswa') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            <option value="Lulus" {{ old('status_mahasiswa') == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label>Alamat</label>
                        <textarea name="alamat" rows="4">{{ old('alamat') }}</textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.mahasiswa.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Mahasiswa</button>
                </div>
            </form>
        </main>
    </div>
</div>
</body>
</html>
