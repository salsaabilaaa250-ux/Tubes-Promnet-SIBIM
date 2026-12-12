
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Catatan Bimbingan | SIBIM</title>

    @vite([
        'resources/css/mahasiswa.css',
        'resources/css/CatatanBimbingan.css',
        'resources/js/Mahasiswa.js'
    ])
</head>
    <body style="background: linear-gradient(rgba(245, 240, 255, 0.45), rgba(245, 240, 255, 0.45)), url('{{ asset('Images/dashboardMahasiswa.jpg') }}') center / cover fixed no-repeat;">
<body>

    @include('Partials.Mahasiswa.Navbar')
    @include('Partials.Mahasiswa.Sidebar')

    <main class="skripsi-main">

        <div class="catatan-header">
            <div>
                <span class="catatan-label">ACADEMIC COMPANION</span>
                <h1>Edit Catatan Bimbingan</h1>
                <p>Perbarui dokumentasi hasil konsultasi skripsimu.</p>
            </div>
        </div>

        <div class="skripsi-card">

            <form action="{{ route('mahasiswa.catatan-bimbingan.update', $catatan->id_catatan) }}" method="POST">
                @csrf
                @method('PUT')

                <label>Tanggal Bimbingan</label>
                <input type="date" name="tanggal_bimbingan"
                    value="{{ old('tanggal_bimbingan', $catatan->tanggal_bimbingan) }}" required>

                @error('tanggal_bimbingan')
                    <p class="form-error">{{ $message }}</p>
                @enderror

                <label>Bab yang Dibahas</label>
                <input type="text" name="bab_dibahas"
                    value="{{ old('bab_dibahas', $catatan->bab_dibahas) }}"
                    placeholder="Contoh: BAB I - Pendahuluan">

                @error('bab_dibahas')
                    <p class="form-error">{{ $message }}</p>
                @enderror

                <label>Hasil Bimbingan</label>
                <textarea name="hasil_bimbingan" required>{{ old('hasil_bimbingan', $catatan->hasil_bimbingan) }}</textarea>

                @error('hasil_bimbingan')
                    <p class="form-error">{{ $message }}</p>
                @enderror

                <label>Catatan Revisi</label>
                <textarea name="revisi">{{ old('revisi', $catatan->revisi) }}</textarea>

                @error('revisi')
                    <p class="form-error">{{ $message }}</p>
                @enderror

                <label>Status Tindak Lanjut</label>
                <select name="status_tindak_lanjut" required>
                    @foreach(['Belum Dikerjakan', 'Sedang Dikerjakan', 'Selesai'] as $status)
                        <option value="{{ $status }}"
                            {{ old('status_tindak_lanjut', $catatan->status_tindak_lanjut) == $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>

                @error('status_tindak_lanjut')
                    <p class="form-error">{{ $message }}</p>
                @enderror

                <div class="form-actions">
                    <button type="submit">Simpan Perubahan</button>

                    <a href="{{ route('mahasiswa.catatan-bimbingan.index') }}">Batal</a>
                </div>

            </form>

        </div>

    </main>

    @include('Partials.Mahasiswa.Footer')

</body>
</html>
