
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Bimbingan | SIBIM</title>

    @vite([
        'resources/css/Dosen.css',
        'resources/css/Dosen/RiwayatBimbingan.css'
    ])
</head>

<body>

    <div class="app-container">

        @include('Partials.Dosen.Sidebar')

        <div class="main-content">

            @include('Partials.Dosen.Navbar')

            <main class="riwayat-dosen-main">

                <div class="riwayat-header">
                    <div>
                        <span class="riwayat-label">ACADEMIC COMPANION</span>
                        <h1>Riwayat Bimbingan</h1>
                        <p>Lihat seluruh dokumentasi bimbingan mahasiswa yang kamu bimbing.</p>
                    </div>
                </div>

                <div class="riwayat-summary">
                    <div class="riwayat-summary-icon">
                        <i data-lucide="history"></i>
                    </div>
                    <div>
                        <span>Total Riwayat Bimbingan</span>
                        <h2>{{ $riwayat->count() }}</h2>
                    </div>
                </div>

                <section class="riwayat-content">

                    <div class="riwayat-content-header">
                        <div>
                            <h2>Dokumentasi Bimbingan</h2>
                            <p>Daftar konsultasi dan perkembangan mahasiswa.</p>
                        </div>
                    </div>

                    <div class="riwayat-list">

                        @forelse($riwayat as $item)

                            <article class="riwayat-card">

                                <div class="riwayat-card-header">
                                    <div class="riwayat-card-icon">
                                        <i data-lucide="book-open"></i>
                                    </div>

                                    <span class="riwayat-status
                                        @if($item->status_tindak_lanjut == 'Selesai') status-selesai
                                        @elseif($item->status_tindak_lanjut == 'Sedang Dikerjakan') status-proses
                                        @else status-belum
                                        @endif">
                                        {{ $item->status_tindak_lanjut }}
                                    </span>
                                </div>

                                <h3>{{ $item->bab_dibahas ?? 'Pembahasan Umum' }}</h3>

                                <div class="riwayat-info">
                                    <div>
                                        <small>Nama Mahasiswa</small>
                                        <p>{{ $item->nama_mahasiswa }}</p>
                                    </div>

                                    <div>
                                        <small>NIM</small>
                                        <p>{{ $item->nim }}</p>
                                    </div>

                                    <div>
                                        <small>Program Studi</small>
                                        <p>{{ $item->program_studi }}</p>
                                    </div>

                                    <div>
                                        <small>Tanggal Bimbingan</small>
                                        <p>
                                            {{ \Carbon\Carbon::parse($item->tanggal_bimbingan)->format('d F Y') }}
                                        </p>
                                    </div>
                                </div>

                                <div class="riwayat-detail">
                                    <small>Hasil Bimbingan</small>
                                    <p>{{ $item->hasil_bimbingan }}</p>
                                </div>

                                <div class="riwayat-detail revisi-detail">
                                    <small>Catatan Revisi Dosen</small>
                                    <p>{{ $item->revisi ?: 'Belum ada catatan revisi.' }}</p>
                                </div>

                            </article>

                        @empty

                            <div class="riwayat-empty">
                                <i data-lucide="folder-open"></i>
                                <h3>Belum Ada Riwayat Bimbingan</h3>
                                <p>Dokumentasi bimbingan mahasiswa akan muncul di halaman ini.</p>
                            </div>

                        @endforelse

                    </div>

                </section>

            </main>

            @include('Partials.Dosen.Footer')

        </div>

    </div>

</body>
</html>
