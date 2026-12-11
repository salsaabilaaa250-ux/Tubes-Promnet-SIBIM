
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Penugasan | SIBIM</title>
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
                    <h1>Edit Penugasan</h1>
                    <p>Perbarui informasi dosen pembimbing.</p>
                </div>
                <a href="{{ route('admin.penugasan-pembimbing.index') }}" class="btn-secondary">Kembali</a>
            </div>

            @if($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="form-card">
                <form action="{{ route('admin.penugasan-pembimbing.update', $penugasan->id_penugasan) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Mahasiswa</label>
                        <select name="id_mahasiswa" required>
                            @foreach($mahasiswa as $mhs)
                                <option value="{{ $mhs->id_mahasiswa }}" {{ old('id_mahasiswa', $penugasan->id_mahasiswa) == $mhs->id_mahasiswa ? 'selected' : '' }}>
                                    {{ $mhs->name }} - {{ $mhs->nim }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Dosen Pembimbing</label>
                        <select name="id_dosen" required>
                            @foreach($dosen as $dsn)
                                <option value="{{ $dsn->id_dosen }}" {{ old('id_dosen', $penugasan->id_dosen) == $dsn->id_dosen ? 'selected' : '' }}>
                                    {{ $dsn->name }} - {{ $dsn->nip }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Jenis Pembimbing</label>
                            <select name="jenis_pembimbing" required>
                                <option value="Pembimbing 1" {{ old('jenis_pembimbing', $penugasan->jenis_pembimbing) == 'Pembimbing 1' ? 'selected' : '' }}>Pembimbing 1</option>
                                <option value="Pembimbing 2" {{ old('jenis_pembimbing', $penugasan->jenis_pembimbing) == 'Pembimbing 2' ? 'selected' : '' }}>Pembimbing 2</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Tanggal Penugasan</label>
                            <input type="date" name="tanggal_penugasan" value="{{ old('tanggal_penugasan', $penugasan->tanggal_penugasan) }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Status Penugasan</label>
                        <select name="status_penugasan" required>
                            <option value="Aktif" {{ old('status_penugasan', $penugasan->status_penugasan) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Selesai" {{ old('status_penugasan', $penugasan->status_penugasan) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="Dibatalkan" {{ old('status_penugasan', $penugasan->status_penugasan) == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" rows="4">{{ old('keterangan', $penugasan->keterangan) }}</textarea>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('admin.penugasan-pembimbing.index') }}" class="btn-secondary">Batal</a>
                        <button type="submit" class="btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>
</body>
</html>
