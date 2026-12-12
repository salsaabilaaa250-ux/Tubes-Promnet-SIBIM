
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Skripsi | SIBIM</title>

    @vite([
        'resources/css/mahasiswa.css',
        'resources/css/SkripsiMahasiswa.css',
        'resources/js/Mahasiswa.js'
    ])

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
</head>
    <body style="background: linear-gradient(rgba(245, 240, 255, 0.45), rgba(245, 240, 255, 0.45)), url('{{ asset('Images/dashboardMahasiswa.jpg') }}') center / cover fixed no-repeat;">
<body>

    @include('Partials.Mahasiswa.Sidebar')

    <main class="skripsi-main">

        <div class="skripsi-heading">
            <div>
                <span class="skripsi-label">ACADEMIC COMPANION</span>
                <h1>Edit Data Skripsi ✏️</h1>
                <p>Perbarui informasi pengajuan skripsimu.</p>
            </div>

            <a href="{{ route('mahasiswa.skripsi.index') }}" class="btn-edit">
                ← Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="alert-success" style="background:#ffe8e8; color:#d34b4b;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="skripsi-card">

            <form action="{{ route('mahasiswa.skripsi.update', $skripsi->id_skripsi) }}"
                method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="judul_skripsi">Judul Skripsi</label>
                    <input type="text" id="judul_skripsi" name="judul_skripsi"
                        value="{{ old('judul_skripsi', $skripsi->judul_skripsi) }}" required>
                </div>

                <div class="form-group">
                    <label for="bidang_penelitian">Bidang Penelitian</label>
                    <input type="text" id="bidang_penelitian" name="bidang_penelitian"
                        value="{{ old('bidang_penelitian', $skripsi->bidang_penelitian) }}"
                        placeholder="Contoh: Pendidikan, Teknologi, Sistem Informasi">
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi Penelitian</label>
                    <textarea id="deskripsi" name="deskripsi" rows="5"
                        placeholder="Jelaskan gambaran singkat penelitian kamu...">{{ old('deskripsi', $skripsi->deskripsi) }}</textarea>
                </div>

                <div class="form-group">
                    <label>File Proposal Saat Ini</label>

                    @if ($skripsi->file_proposal)
                        <a href="{{ asset('storage/' . $skripsi->file_proposal) }}" target="_blank">
                            Lihat File Proposal
                        </a>
                    @else
                        <span>Belum ada file proposal.</span>
                    @endif
                </div>

                <div class="form-group">
                    <label for="file_proposal">Ganti File Proposal (Opsional)</label>
                    <input type="file" id="file_proposal" name="file_proposal"
                        accept=".pdf,.doc,.docx">
                    <small>Format PDF, DOC, atau DOCX. Maksimal 5 MB.</small>
                </div>

                <div class="form-buttons">
                    <a href="{{ route('mahasiswa.skripsi.index') }}" class="btn-edit">
                        Batal
                    </a>

                    <button type="submit" class="btn-tambah">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </section>

    </main>

    @include('Partials.Mahasiswa.Footer')

</body>
</html>
