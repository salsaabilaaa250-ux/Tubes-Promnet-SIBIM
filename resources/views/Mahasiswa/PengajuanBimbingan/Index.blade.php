```blade
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Bimbingan | SIBIM</title>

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

        <div class="pengajuan-header">
            <div>
                <span class="pengajuan-label">ACADEMIC COMPANION</span>
                <h1>Pengajuan Bimbingan</h1>
                <p>Atur jadwal konsultasi dan pantau proses bimbingan skripsimu.</p>
            </div>

            <a href="{{ route('mahasiswa.pengajuan-bimbingan.create') }}"
               class="btn-tambah-pengajuan">
                <span>＋</span> Ajukan Bimbingan
            </a>
        </div>

        @if(session('success'))
            <div class="pengajuan-alert success">
                <span>✓</span>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="pengajuan-alert error">
                <span>!</span>
                {{ session('error') }}
            </div>
        @endif

        <div class="pengajuan-info">
            <div>
                <span class="info-icon">📝</span>
                <div>
                    <h3>Riwayat Pengajuan</h3>
                    <p>Daftar jadwal konsultasi yang sudah kamu ajukan.</p>
                </div>
            </div>

            <span class="jumlah-pengajuan">
                {{ $pengajuan->count() }} Pengajuan
            </span>
        </div>

        <div class="pengajuan-list">

            @forelse($pengajuan as $item)

                <div class="pengajuan-card">

                    <div class="pengajuan-card-top">
                        <div class="pengajuan-card-icon">📚</div>

                        <span class="status-badge
                            @if($item->status_pengajuan == 'Menunggu') status-menunggu
                            @elseif($item->status_pengajuan == 'Disetujui') status-disetujui
                            @elseif($item->status_pengajuan == 'Ditolak') status-ditolak
                            @else status-selesai
                            @endif">
                            {{ $item->status_pengajuan }}
                        </span>
                    </div>

                    <h3>{{ $item->topik_bimbingan }}</h3>

                    <div class="pengajuan-detail">
                        <div>
                            <span>📅</span>
                            <div>
                                <small>Tanggal Bimbingan</small>
                                <p>{{ \Carbon\Carbon::parse($item->tanggal_bimbingan)->format('d-m-Y') }}</p>
                            </div>
                        </div>

                        <div>
                            <span>👨‍🏫</span>
                            <div>
                                <small>Dosen Pembimbing</small>
                                <p>{{ $dosens[$item->id_dosen] ?? 'Dosen tidak ditemukan' }}</p>
                            </div>
                        </div>
                    </div>

                    @if($item->catatan_mahasiswa)
                        <div class="catatan-pengajuan">
                            <small>Catatan Mahasiswa</small>
                            <p>{{ $item->catatan_mahasiswa }}</p>
                        </div>
                    @endif

                    <div class="pengajuan-card-footer">

                        @if($item->status_pengajuan == 'Menunggu')
                            <a href="{{ route('mahasiswa.pengajuan-bimbingan.edit', $item->id_pengajuan) }}"
                               class="btn-edit-pengajuan">
                                ✏️ Edit Pengajuan
                            </a>

                            <form action="{{ route('mahasiswa.pengajuan-bimbingan.destroy', $item->id_pengajuan) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-hapus-pengajuan">
                                    🗑 Hapus
                                </button>
                            </form>
                        @else
                            <p class="pengajuan-locked">
                                🔒 Pengajuan sudah diproses
                            </p>
                        @endif

                    </div>

                </div>

            @empty

                <div class="pengajuan-empty">
                    <div>📭</div>
                    <h3>Belum Ada Pengajuan</h3>
                    <p>Kamu belum mengajukan jadwal bimbingan skripsi.</p>

                    <a href="{{ route('mahasiswa.pengajuan-bimbingan.create') }}"
                       class="btn-tambah-pengajuan">
                        ＋ Buat Pengajuan Pertama
                    </a>
                </div>

            @endforelse

        </div>

    </main>

    @include('Partials.Mahasiswa.Footer')

</body>
</html>
```