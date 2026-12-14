
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Bimbingan | SIBIM</title>

    @vite([
        'resources/css/Dosen.css',
        'resources/css/Dosen/PengajuanBimbingan.css'
    ])
</head>

<body>

    @include('Partials.Dosen.Navbar')
    @include('Partials.Dosen.Sidebar')

    <main class="pengajuan-dosen-main">

        <!-- HEADER UNGU -->
        <section class="pengajuan-dosen-header">

            <div class="pengajuan-dosen-heading">
                <span class="pengajuan-dosen-label">ACADEMIC COMPANION</span>

                <h1>Pengajuan Bimbingan</h1>

                <p>
                    Lihat daftar pengajuan bimbingan dari mahasiswa yang kamu bimbing.
                </p>
            </div>

            <!-- TOTAL PENGAJUAN -->
            <div class="pengajuan-dosen-summary">

                <div class="summary-icon">📝</div>

                <div>
                    <span>Total Pengajuan Masuk</span>
                    <h2>{{ $pengajuan->count() }}</h2>
                </div>

            </div>

        </section>

        <!-- DAFTAR PENGAJUAN -->
        <div class="pengajuan-dosen-content">

            <div class="pengajuan-dosen-content-header">
                <div>
                    <h2>Daftar Pengajuan Mahasiswa</h2>
                    <p>Pengajuan bimbingan yang masuk ke akun dosen.</p>
                </div>
            </div>

            <div class="pengajuan-dosen-list">

                @forelse($pengajuan as $item)

                    <div class="pengajuan-dosen-card">

                        <div class="pengajuan-dosen-card-top">

                            <div class="pengajuan-dosen-icon">📚</div>

                            <span class="pengajuan-dosen-status
                                @if($item->status_pengajuan == 'Menunggu') status-menunggu
                                @elseif($item->status_pengajuan == 'Disetujui') status-disetujui
                                @elseif($item->status_pengajuan == 'Ditolak') status-ditolak
                                @else status-selesai
                                @endif">
                                {{ $item->status_pengajuan }}
                            </span>

                        </div>

                        <h3>{{ $item->topik_bimbingan }}</h3>

                        <div class="pengajuan-dosen-detail">

                            <div>
                                <span>👨‍🎓</span>
                                <div>
                                    <small>Nama Mahasiswa</small>
                                    <p>{{ $item->mahasiswa->nama ?? 'Nama tidak tersedia' }}</p>
                                </div>
                            </div>

                            <div>
                                <span>📅</span>
                                <div>
                                    <small>Tanggal Bimbingan</small>
                                    <p>
                                        {{ \Carbon\Carbon::parse($item->tanggal_bimbingan)->format('d-m-Y') }}
                                    </p>
                                </div>
                            </div>

                        </div>

                        @if($item->catatan_mahasiswa)
                            <div class="pengajuan-dosen-catatan">
                                <small>Catatan Mahasiswa</small>
                                <p>{{ $item->catatan_mahasiswa }}</p>
                            </div>
                        @endif

                        <div class="pengajuan-dosen-footer">
                            <span>Pengajuan dari mahasiswa</span>
                            <span>📖 Detail pengajuan</span>
                        </div>

                    </div>

                @empty

                    <div class="pengajuan-dosen-empty">
                        <div>📭</div>
                        <h3>Belum Ada Pengajuan</h3>
                        <p>
                            Belum ada mahasiswa yang mengajukan bimbingan kepada kamu.
                        </p>
                    </div>

                @endforelse

            </div>
        </div>

    </main>

    @include('Partials.Dosen.Footer')

</body>
</html>
