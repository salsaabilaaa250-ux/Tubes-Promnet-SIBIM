<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dosen | SIBIM</title>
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
                    <h1>Edit Data Dosen</h1>
                    <p>Perbarui informasi dosen yang terdaftar.</p>
                </div>
                <a href="{{ route('admin.dosen.index') }}" class="btn-secondary">← Kembali</a>
            </div>

            @if($errors->any())
                <div class="alert error">
                    <strong>Periksa kembali data berikut:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.dosen.update', $dosen->id_dosen) }}" method="POST" class="form-card">
                @csrf
                @method('PUT')

                <h3>Informasi Akun</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name', $dosen->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" value="{{ old('email', $dosen->email) }}" required>
                    </div>
                    <div class="form-group full-width">
                        <label>Password Baru</label>
                        <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
                    </div>
                </div>

                <h3>Identitas Dosen</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Jenis Identitas</label>
                        <select name="jenis_identitas">
                            <option value="">Pilih jenis identitas</option>
                            @foreach(['NIDN','NIDK','NIP','NUP','NIK'] as $jenis)
                                <option value="{{ $jenis }}" @selected(old('jenis_identitas', $dosen->jenis_identitas) == $jenis)>{{ $jenis }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nomor Identitas / NIP *</label>
                        <input type="text" name="nip" value="{{ old('nip', $dosen->nip) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Gelar Depan</label>
                        <input type="text" name="gelar_depan" value="{{ old('gelar_depan', $dosen->gelar_depan) }}">
                    </div>
                    <div class="form-group">
                        <label>Gelar Belakang</label>
                        <input type="text" name="gelar_belakang" value="{{ old('gelar_belakang', $dosen->gelar_belakang) }}">
                    </div>
                    <div class="form-group">
                        <label>Program Studi *</label>
                        <input type="text" name="program_studi" value="{{ old('program_studi', $dosen->program_studi) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Bidang Keahlian</label>
                        <input type="text" name="bidang_keahlian" value="{{ old('bidang_keahlian', $dosen->bidang_keahlian) }}">
                    </div>
                </div>

                <h3>Informasi Kepegawaian</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Jabatan Fungsional</label>
                        <input type="text" name="jabatan_fungsional" value="{{ old('jabatan_fungsional', $dosen->jabatan_fungsional) }}">
                    </div>
                    <div class="form-group">
                        <label>Jabatan Struktural</label>
                        <input type="text" name="jabatan_struktural" value="{{ old('jabatan_struktural', $dosen->jabatan_struktural) }}">
                    </div>
                    <div class="form-group">
                        <label>Pangkat / Golongan</label>
                        <input type="text" name="pangkat_golongan" value="{{ old('pangkat_golongan', $dosen->pangkat_golongan) }}">
                    </div>
                    <div class="form-group">
                        <label>No. HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $dosen->no_hp) }}">
                    </div>
                    <div class="form-group">
                        <label>Ruangan</label>
                        <input type="text" name="ruangan" value="{{ old('ruangan', $dosen->ruangan) }}">
                    </div>
                    <div class="form-group full-width">
                        <label>Jadwal Konsultasi</label>
                        <textarea name="jadwal_konsultasi" rows="3">{{ old('jadwal_konsultasi', $dosen->jadwal_konsultasi) }}</textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.dosen.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </main>
    </div>
</div>
</body>
</html>
