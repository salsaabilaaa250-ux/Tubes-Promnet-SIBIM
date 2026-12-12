<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Bimbingan | SIBIM</title>

    @vite([
        'resources/css/mahasiswa.css',
        'resources/css/PengajuanBimbingan.css',
        'resources/js/Mahasiswa.js'
    ])
</head>
    <body style="background: linear-gradient(rgba(245, 240, 255, 0.45), rgba(245, 240, 255, 0.45)), url('{{ asset('Images/dashboardMahasiswa.jpg') }}') center / cover fixed no-repeat;">

<body>
    @include('Partials.Mahasiswa.Sidebar')

    <main class="skripsi-main">

        <h1>Ajukan Bimbingan</h1>
        <p>Lengkapi formulir pengajuan bimbingan berikut.</p>

        <div class="skripsi-card">

            <form action="{{ route('mahasiswa.pengajuan-bimbingan.store') }}" method="POST">
                @csrf

                {{-- DOSEN PEMBIMBING --}}
                <label>Dosen Pembimbing</label>

                <select name="id_dosen" required>
                    <option value="">Pilih Dosen</option>

                    @foreach($dosens as $dosen)
                        <option value="{{ $dosen->id }}"
                            {{ old('id_dosen') == $dosen->id ? 'selected' : '' }}>
                            {{ $dosen->name }}
                        </option>
                    @endforeach
                </select>

                @error('id_dosen')
                    <p>{{ $message }}</p>
                @enderror

                {{-- TANGGAL BIMBINGAN --}}
                <label>Tanggal Bimbingan</label>

                <input
                    type="date"
                    name="tanggal_bimbingan"
                    value="{{ old('tanggal_bimbingan') }}"
                    min="{{ date('Y-m-d') }}"
                    required
                >

                @error('tanggal_bimbingan')
                    <p>{{ $message }}</p>
                @enderror

                {{-- TOPIK BIMBINGAN --}}
                <label>Topik Bimbingan</label>

                <textarea name="topik_bimbingan" required>{{ old('topik_bimbingan') }}</textarea>

                @error('topik_bimbingan')
                    <p>{{ $message }}</p>
                @enderror

                {{-- CATATAN MAHASISWA --}}
                <label>Catatan Mahasiswa</label>

                <textarea name="catatan_mahasiswa">{{ old('catatan_mahasiswa') }}</textarea>

                @error('catatan_mahasiswa')
                    <p>{{ $message }}</p>
                @enderror

                {{-- TOMBOL --}}
                <button type="submit">Kirim Pengajuan</button>

                <a href="{{ route('mahasiswa.pengajuan-bimbingan.index') }}">
                    Batal
                </a>

            </form>

        </div>

    </main>

    @include('Partials.Mahasiswa.Footer')

</body>
</html>