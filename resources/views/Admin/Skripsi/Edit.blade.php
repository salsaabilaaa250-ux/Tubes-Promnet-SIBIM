
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Skripsi | SIBIM</title>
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
                    <h1>Edit Data Skripsi</h1>
                    <p>Perbarui informasi skripsi mahasiswa.</p>
                </div>
                <a href="{{ route('admin.skripsi.index') }}" class="btn-secondary">Kembali</a>
            </div>

            @if($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="form-card">
                <form action="{{ route('admin.skripsi.update', $skripsi->id_skripsi) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Mahasiswa</label>
                        <select name="id_mahasiswa" required>
                            @foreach($mahasiswa as $mhs)
                                <option value="{{ $mhs->id_mahasiswa }}"
                                    {{ old('id_mahasiswa', $skripsi->id_mahasiswa) == $mhs->id_mahasiswa ? 'selected' : '' }}>
                                    {{ $mhs->name }} - {{ $mhs->nim }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Judul Skripsi</label>
                        <input type="text" name="judul_skripsi" value="{{ old('judul_skripsi', $skripsi->judul_skripsi) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Bidang Penelitian</label>
                        <input type="text" name="bidang_penelitian" value="{{ old('bidang_penelitian', $skripsi->bidang_penelitian) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" rows="4">{{ old('deskripsi', $skripsi->deskripsi) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>File Proposal Baru (Opsional)</label>
                        @if($skripsi->file_proposal)
                            <p class="current-file">
                                File saat ini:
                                <a href="{{ asset('storage/'.$skripsi->file_proposal) }}" target="_blank">Lihat Proposal</a>
                            </p>
                        @endif
                        <input type="file" name="file_proposal" accept=".pdf,.doc,.docx">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Status Verifikasi</label>
                            <input type="text" name="status_verifikasi" value="{{ old('status_verifikasi', $skripsi->status_verifikasi) }}" required>
                        </div>

                        <div class="form-group">
                            <label>Tanggal Pengajuan</label>
                            <input type="date" name="tanggal_pengajuan" value="{{ old('tanggal_pengajuan', $skripsi->tanggal_pengajuan) }}" required>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('admin.skripsi.index') }}" class="btn-secondary">Batal</a>
                        <button type="submit" class="btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>
</body>
</html>
