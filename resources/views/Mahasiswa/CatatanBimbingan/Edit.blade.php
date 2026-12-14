<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Revisi | SIBIM</title>

    @vite([
        'resources/css/mahasiswa.css',
        'resources/css/CatatanBimbingan.css',
        'resources/js/Mahasiswa.js'
    ])
</head>

<body style="background: linear-gradient(rgba(245, 240, 255, 0.45), rgba(245, 240, 255, 0.45)), url('{{ asset('Images/dashboardMahasiswa.jpg') }}') center / cover fixed no-repeat;">

    @include('Partials.Mahasiswa.Sidebar')

    <main class="skripsi-main">

        <div class="catatan-header">
            <div>
                <span class="catatan-label">ACADEMIC COMPANION</span>
                <h1>Hasil Perbaikan Revisi</h1>
                <p>Laporkan perkembangan perbaikan skripsimu kepada dosen pembimbing.</p>
            </div>
        </div>

        <div class="skripsi-card">

            <!-- HASIL KONSULTASI -->
            <div class="catatan-section">
                <small>📘 Hasil Konsultasi Dosen</small>
                <p>{{ $catatan->hasil_bimbingan }}</p>
            </div>

            <!-- ARAHAN REVISI -->
            <div class="catatan-section revisi-box">
                <small>📌 Arahan Revisi Dosen</small>
                <p>
                    {{ $catatan->revisi ?: 'Belum ada arahan revisi dari dosen.' }}
                </p>
            </div>

            <!-- STATUS VERIFIKASI -->
            <div class="catatan-section">
                <small>📊 Status Pemeriksaan</small>

                @if ($catatan->status_verifikasi == 'Disetujui')
                    <p>✅ Hasil revisi sudah disetujui dosen.</p>
                @elseif ($catatan->status_verifikasi == 'Perlu Revisi')
                    <p>⚠️ Hasil revisi perlu diperbaiki kembali.</p>
                @elseif ($catatan->hasil_revisi)
                    <p>⏳ Hasil revisi sedang menunggu pemeriksaan dosen.</p>
                @else
                    <p>📝 Kamu belum mengirim hasil revisi.</p>
                @endif
            </div>

            <form action="{{ route('mahasiswa.catatan-bimbingan.update', $catatan->id_catatan) }}" method="POST">
                @csrf
                @method('PUT')

                <label for="hasil_revisi">Hasil Perbaikan Saya</label>

                <textarea
                    id="hasil_revisi"
                    name="hasil_revisi"
                    rows="7"
                    placeholder="Tuliskan bagian yang sudah kamu perbaiki sesuai arahan dosen..."
                    required
                    {{ $catatan->status_verifikasi == 'Disetujui' ? 'disabled' : '' }}>{{ old('hasil_revisi', $catatan->hasil_revisi) }}</textarea>

                @error('hasil_revisi')
                    <p class="form-error">{{ $message }}</p>
                @enderror

                <div class="form-actions">

                    @if ($catatan->status_verifikasi != 'Disetujui')
                        <button type="submit">
                            Kirim Hasil Revisi
                        </button>
                    @else
                        <button type="button" disabled>
                            Revisi Telah Disetujui
                        </button>
                    @endif

                    <a href="{{ route('mahasiswa.catatan-bimbingan.index') }}">
                        Kembali
                    </a>

                </div>
            </form>

        </div>

    </main>

    @include('Partials.Mahasiswa.Footer')

</body>
</html>
