
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengajuan | SIBIM</title>

    @vite([
        'resources/css/mahasiswa.css',
        'resources/css/PengajuanBimbingan.css',
        'resources/js/Mahasiswa.js'
    ])
</head>

<body style="background: linear-gradient(rgba(245, 240, 255, 0.45), rgba(245, 240, 255, 0.45)), url('{{ asset('Images/dashboardMahasiswa.jpg') }}') center / cover fixed no-repeat;">

    @include('Partials.Mahasiswa.Sidebar')

    <main class="skripsi-main">

        <h1>Edit Pengajuan Bimbingan</h1>

        <div class="skripsi-card">

            {{-- PESAN BERHASIL --}}
            @if (session('success'))
                <p>{{ session('success') }}</p>
            @endif

            {{-- PESAN ERROR --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('mahasiswa.pengajuan-bimbingan.update', $pengajuan->id_pengajuan) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <label>Dosen Pembimbing</label>

                <select name="id_dosen" required>
                    @foreach ($dosens as $dosen)
                        <option value="{{ $dosen->id }}"
                            {{ old('id_dosen', $pengajuan->id_dosen) == $dosen->id ? 'selected' : '' }}>
                            {{ $dosen->name }}
                        </option>
                    @endforeach
                </select>

                <label>Tanggal Bimbingan</label>

                <input type="date"
                       name="tanggal_bimbingan"
                       value="{{ old('tanggal_bimbingan', \Carbon\Carbon::parse($pengajuan->tanggal_bimbingan)->format('Y-m-d')) }}"
                       required>

                <label>Topik Bimbingan</label>

                <textarea name="topik_bimbingan" required>{{ old('topik_bimbingan', $pengajuan->topik_bimbingan) }}</textarea>

                <label>Catatan Mahasiswa</label>

                <textarea name="catatan_mahasiswa">{{ old('catatan_mahasiswa', $pengajuan->catatan_mahasiswa) }}</textarea>

                <button type="submit">Simpan Perubahan</button>

                <a href="{{ route('mahasiswa.pengajuan-bimbingan.index') }}">
                    Batal
                </a>

            </form>

        </div>

    </main>

    @include('Partials.Mahasiswa.Footer')

</body>
</html>
