
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Catatan Bimbingan | SIBIM</title>

    @vite([
        'resources/css/mahasiswa.css',
        'resources/css/CatatanBimbingan.css',
        'resources/js/Mahasiswa.js'
    ])
</head>
    <body style="background: linear-gradient(rgba(245, 240, 255, 0.45), rgba(245, 240, 255, 0.45)), url('{{ asset('Images/dashboardMahasiswa.jpg') }}') center / cover fixed no-repeat;">

<body>
    @include('Partials.Mahasiswa.Sidebar')

    <main class="skripsi-main">

        <div class="catatan-header">
            <div>
                <span class="catatan-label">ACADEMIC COMPANION</span>
                <h1>Tambah Catatan Bimbingan</h1>
                <p>Dokumentasikan hasil konsultasi skripsimu bersama dosen pembimbing.</p>
            </div>
        </div>

        <div class="skripsi-card">

            <form action="{{ route('mahasiswa.catatan-bimbingan.store') }}" method="POST">
                @csrf

                <label>Pengajuan Bimbingan</label>

                <select name="id_pengajuan" required>
                    <option value="">Pilih Pengajuan</option>

                    @foreach($pengajuan as $item)
                        <option value="{{ $item->id_pengajuan }}"
                            {{ old('id_pengajuan') == $item->id_pengajuan ? 'selected' : '' }}>
                            {{ $item->topik_bimbingan }}
                            - {{ $item->tanggal_bimbingan }}
                        </option>
                    @endforeach
                </select>

                @error('id_pengajuan')
                    <p class="form-error">{{ $message }}</p>
                @enderror

                <label>Tanggal Bimbingan</label>

                <input
                    type="date"
                    name="tanggal_bimbingan"
                    value="{{ old('tanggal_bimbingan') }}"
                    required
                >

                @error('tanggal_bimbingan')
                    <p class="form-error">{{ $message }}</p>
                @enderror

                <label>Bab yang Dibahas</label>

                <input
                    type="text"
                    name="bab_dibahas"
                    placeholder="Contoh: BAB I - Pendahuluan"
                    value="{{ old('bab_dibahas') }}"
                >

                @error('bab_dibahas')
                    <p class="form-error">{{ $message }}</p>
                @enderror

                <label>Hasil Bimbingan</label>

                <textarea
                    name="hasil_bimbingan"
                    placeholder="Tuliskan hasil konsultasi dengan dosen..."
                    required
                >{{ old('hasil_bimbingan') }}</textarea>

                @error('hasil_bimbingan')
                    <p class="form-error">{{ $message }}</p>
                @enderror

                <label>Catatan Revisi</label>

                <textarea
                    name="revisi"
                    placeholder="Tuliskan arahan atau revisi dari dosen..."
                >{{ old('revisi') }}</textarea>

                @error('revisi')
                    <p class="form-error">{{ $message }}</p>
                @enderror

                <div class="form-actions">
                    <button type="submit">Simpan Catatan</button>

                    <a href="{{ route('mahasiswa.catatan-bimbingan.index') }}">
                        Batal
                    </a>
                </div>

            </form>

        </div>

    </main>

    @include('Partials.Mahasiswa.Footer')

</body>
</html>
