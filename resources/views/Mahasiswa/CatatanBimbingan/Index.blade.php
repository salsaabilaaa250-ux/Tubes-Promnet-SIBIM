<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Bimbingan | SIBIM</title>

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
                <h1>Catatan Bimbingan</h1>
                <p>Dokumentasikan hasil konsultasi dan pantau perkembangan skripsimu.</p>
            </div>

            <a href="{{ route('mahasiswa.catatan-bimbingan.create') }}"
               class="btn-tambah-catatan">
                ＋ Tambah Catatan
            </a>
        </div>

        @if(session('success'))
            <div class="catatan-alert success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="catatan-alert error">
                {{ session('error') }}
            </div>
        @endif

        <div class="catatan-info">
            <div>
                <span class="catatan-info-icon">📖</span>
                <div>
                    <h3>Riwayat Konsultasi</h3>
                    <p>Semua hasil bimbingan skripsimu tersimpan di sini.</p>
                </div>
            </div>

            <span class="catatan-total">
                {{ $catatan->count() }} Catatan
            </span>
        </div>

        <div class="catatan-list">

            @forelse($catatan as $item)

                <div class="catatan-card">

                    <div class="catatan-card-top">
                        <span class="catatan-icon">📝</span>

                        <span class="tindak-lanjut
                            @if($item->status_tindak_lanjut == 'Belum Dikerjakan') status-belum
                            @elseif($item->status_tindak_lanjut == 'Sedang Dikerjakan') status-proses
                            @else status-selesai
                            @endif">
                            {{ $item->status_tindak_lanjut }}
                        </span>
                    </div>

                    <h3>{{ $item->bab_dibahas ?? 'Pembahasan Umum' }}</h3>

                    <div class="catatan-tanggal">
                        📅
                        {{ \Carbon\Carbon::parse($item->tanggal_bimbingan)->format('d F Y') }}
                    </div>

                    <div class="catatan-section">
                        <small>Hasil Bimbingan</small>
                        <p>{{ $item->hasil_bimbingan }}</p>
                    </div>

                    @if($item->revisi)
                        <div class="catatan-section revisi-box">
                            <small>Catatan Revisi</small>
                            <p>{{ $item->revisi }}</p>
                        </div>
                    @endif

                    <div class="catatan-card-footer">

                        <a href="{{ route('mahasiswa.catatan-bimbingan.edit', $item->id_catatan) }}"
                           class="btn-edit-catatan">
                            ✏️ Edit
                        </a>

                        <form action="{{ route('mahasiswa.catatan-bimbingan.destroy', $item->id_catatan) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus catatan ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-hapus-catatan">
                                🗑 Hapus
                            </button>
                        </form>

                    </div>

                </div>

            @empty

                <div class="catatan-empty">
                    <div>📚</div>
                    <h3>Belum Ada Catatan Bimbingan</h3>
                    <p>Catatan hasil konsultasi skripsimu akan muncul di halaman ini.</p>
                </div>

            @endforelse

        </div>

    </main>

    @include('Partials.Mahasiswa.Footer')

</body>
</html>
