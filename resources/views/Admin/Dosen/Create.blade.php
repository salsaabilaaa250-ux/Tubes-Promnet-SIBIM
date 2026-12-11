<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dosen | SIBIM</title>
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
                    <h1>Tambah Dosen</h1>
                    <p>Masukkan informasi dosen baru ke dalam sistem.</p>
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

            <form action="{{ route('admin.dosen.store') }}" method="POST" class="form-card">
                @csrf

                <h3>Informasi Akun</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Password *</label>
                        <input type="password" name="password" required>
                    </div>
                </div>

                <h3>Identitas Dosen</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Jenis Identitas</label>
                        <select name="jenis_identitas">
                            <option value="">Pilih jenis identitas</option>
                            @foreach(['NIDN','NIDK','NIP','NUP','NIK'] as $jenis)
                                <option value="{{ $jenis }}" @selected(old('jenis_identitas') == $jenis)>{{ $jenis }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nomor Identitas / NIP *</label>
                        <input type="text" name="nip" value="{{ old('nip') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Gelar Depan</label>
                        <input type="text" name="gelar_depan" value="{{ old('gelar_depan') }}" placeholder="Contoh: Dr.">
                    </div>
                    <div class="form-group">
                        <label>Gelar Belakang</label>
                        <input type="text" name="gelar_belakang" value="{{ old('gelar_belakang') }}" placeholder="Contoh: S.Kom., M.T.">
                    </div>
                    <div class="form-group">
                        <label>Program Studi *</label>
                        <input type="text" name="program_studi" value="{{ old('program_studi') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Bidang Keahlian</label>
                        <input type="text" name="bidang_keahlian" value="{{ old('bidang_keahlian') }}">
                    </div>
                </div>

                <h3>Informasi Kepegawaian</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Jabatan Fungsional</label>
                        <input type="text" name="jabatan_fungsional" value="{{ old('jabatan_fungsional') }}">
                    </div>
                    <div class="form-group">
                        <label>Jabatan Struktural</label>
                        <input type="text" name="jabatan_struktural" value="{{ old('jabatan_struktural') }}">
                    </div>
                    <div class="form-group">
                        <label>Pangkat / Golongan</label>
                        <input type="text" name="pangkat_golongan" value="{{ old('pangkat_golongan') }}">
                    </div>
                    <div class="form-group">
                        <label>No. HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}">
                    </div>
                    <div class="form-group">
                        <label>Ruangan</label>
                        <input type="text" name="ruangan" value="{{ old('ruangan') }}">
                    </div>
                    <div class="form-group full-width">
                        <label>Jadwal Konsultasi</label>
                        <textarea name="jadwal_konsultasi" rows="3">{{ old('jadwal_konsultasi') }}</textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.dosen.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Data Dosen</button>
                </div>
            </form>
        </main>
    </div>
</div>
</body>
</html>
