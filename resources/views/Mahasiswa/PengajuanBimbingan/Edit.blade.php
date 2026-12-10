<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengajuan | SIBIM</title>

    @vite([
        'resources/css/mahasiswa.css',
        'resources/css/PengajuanBimbingan.css',
        'resources/js/Mahasiswa.js'
    ])
</head>
<body>

@include('Partials.Mahasiswa.Navbar')
@include('Partials.Mahasiswa.Sidebar')

<main class="skripsi-main">
    <h1>Edit Pengajuan Bimbingan</h1>

    <div class="skripsi-card">
        <form action="{{ route('mahasiswa.pengajuan-bimbingan.update', $pengajuan->id_pengajuan) }}"
              method="POST">
            @csrf
            @method('PUT')

            <label>Dosen Pembimbing</label>

            <select name="id_dosen" required>
                @foreach($dosens as $dosen)
                <option value="{{ $dosen->id }}"
                {{ $pengajuan->id_dosen == $dosen->id ? 'selected' : '' }}>
                {{ $dosen->name }}
                </option>
                @endforeach
            </select>

            <label>Tanggal Bimbingan</label>
            <input type="date" name="tanggal_bimbingan"
                   value="{{ $pengajuan->tanggal_bimbingan }}" required>

            <label>Topik Bimbingan</label>
            <textarea name="topik_bimbingan" required>{{ $pengajuan->topik_bimbingan }}</textarea>

            <label>Catatan Mahasiswa</label>
            <textarea name="catatan_mahasiswa">{{ $pengajuan->catatan_mahasiswa }}</textarea>

            <button type="submit">Simpan Perubahan</button>
            <a href="{{ route('mahasiswa.pengajuan-bimbingan.index') }}">Batal</a>
        </form>
    </div>
</main>

@include('Partials.Mahasiswa.Footer')

</body>
</html>