
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penugasan | SIBIM</title>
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
                    <h1>Tambah Penugasan</h1>
                    <p>Tentukan dosen pembimbing untuk mahasiswa.</p>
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
                <form action="{{ route('admin.penugasan-pembimbing.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Mahasiswa</label>
                        <select name="id_mahasiswa" required>
                            <option value="">Pilih Mahasiswa</option>
                            @foreach($mahasiswa as $mhs)
                                <option value="{{ $mhs->id_mahasiswa }}" {{ old('id_mahasiswa') == $mhs->id_mahasiswa ? 'selected' : '' }}>
                                    {{ $mhs->name }} - {{ $mhs->nim }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Dosen Pembimbing</label>
                        <select name="id_dosen" required>
                            <option value="">Pilih Dosen</option>
                            @foreach($dosen as $dsn)
                                <option value="{{ $dsn->id_dosen }}" {{ old('id_dosen') == $dsn->id_dosen ? 'selected' : '' }}>
                                    {{ $dsn->name }} - {{ $dsn->nip }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Jenis Pembimbing</label>
                            <select name="jenis_pembimbing" required>
                                <option value="">Pilih Jenis</option>
                                <option value="Pembimbing 1" {{ old('jenis_pembimbing') == 'Pembimbing 1' ? 'selected' : '' }}>Pembimbing 1</option>
                                <option value="Pembimbing 2" {{ old('jenis_pembimbing') == 'Pembimbing 2' ? 'selected' : '' }}>Pembimbing 2</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Tanggal Penugasan</label>
                            <input type="date" name="tanggal_penugasan" value="{{ old('tanggal_penugasan', date('Y-m-d')) }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Status Penugasan</label>
                        <select name="status_penugasan" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Selesai">Selesai</option>
                            <option value="Dibatalkan">Dibatalkan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" rows="4">{{ old('keterangan') }}</textarea>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('admin.penugasan-pembimbing.index') }}" class="btn-secondary">Batal</a>
                        <button type="submit" class="btn-primary">Simpan Penugasan</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>
</body>
</html>
