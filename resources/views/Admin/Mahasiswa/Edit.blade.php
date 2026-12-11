
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa | SIBIM</title>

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
                    <h1>Edit Mahasiswa</h1>
                    <p>Perbarui informasi mahasiswa.</p>
                </div>

                <a href="{{ route('admin.mahasiswa.index') }}" class="btn-secondary">
                    Kembali
                </a>
            </div>

            @if($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.mahasiswa.update', $mahasiswa->id_mahasiswa) }}"
                  method="POST"
                  class="content-card form-card">

                @csrf
                @method('PUT')

                <h2>Informasi Akun</h2>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name"
                               value="{{ old('name', $mahasiswa->name) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email"
                               value="{{ old('email', $mahasiswa->email) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="password"
                               placeholder="Kosongkan jika tidak diubah">
                    </div>

                </div>

                <h2>Informasi Akademik</h2>

                <div class="form-grid">

                    <div class="form-group">
                        <label>NIM</label>
                        <input type="text" name="nim"
                               value="{{ old('nim', $mahasiswa->nim) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Program Studi</label>
                        <input type="text" name="program_studi"
                               value="{{ old('program_studi', $mahasiswa->program_studi) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Angkatan</label>
                        <input type="number" name="angkatan"
                               value="{{ old('angkatan', $mahasiswa->angkatan) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Nomor HP</label>
                        <input type="text" name="no_hp"
                               value="{{ old('no_hp', $mahasiswa->no_hp) }}">
                    </div>

                    <div class="form-group">
                        <label>Status Mahasiswa</label>
                        <select name="status_mahasiswa" required>
                            @foreach(['Aktif', 'Cuti', 'Nonaktif', 'Lulus'] as $status)
                                <option value="{{ $status }}"
                                    {{ old('status_mahasiswa', $mahasiswa->status_mahasiswa) == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label>Alamat</label>
                        <textarea name="alamat" rows="4">{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                    </div>

                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.mahasiswa.index') }}" class="btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn-primary">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </main>
    </div>
</div>

</body>
</html>
