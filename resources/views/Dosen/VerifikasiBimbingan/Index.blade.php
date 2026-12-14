
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Bimbingan | SIBIM</title>

    @vite([
        'resources/css/Dosen.css',
        'resources/css/Dosen/VerifikasiBimbingan.css'
    ])
</head>

<body>

    @include('Partials.Dosen.Navbar')
    @include('Partials.Dosen.Sidebar')

    <main class="verifikasi-dosen-main">

        <!-- HEADER UNGU -->
        <section class="verifikasi-dosen-header">

            <div class="verifikasi-dosen-heading">

                <span class="verifikasi-dosen-label">
                    ACADEMIC COMPANION
                </span>

                <h1>Verifikasi Bimbingan</h1>

                <p>
                    Periksa dan berikan keputusan terhadap pengajuan bimbingan mahasiswa.
                </p>

            </div>

            <!-- TOTAL PENGAJUAN MENUNGGU -->
            <div class="verifikasi-dosen-summary">

                <div class="summary-icon">📋</div>

                <div>
                    <span>Pengajuan Menunggu</span>
                    <h2>
                        {{ $pengajuan->where('status_pengajuan', 'Menunggu')->count() }}
                    </h2>
                </div>

            </div>

        </section>

        <!-- NOTIFIKASI -->
        @if(session('success'))
            <div class="verifikasi-dosen-alert">
                <span>✓</span>
                {{ session('success') }}
            </div>
        @endif

        <!-- DAFTAR PENGAJUAN -->
        <div class="verifikasi-dosen-content">

            <div class="verifikasi-dosen-content-header">

                <div>
                    <h2>Daftar Pengajuan Mahasiswa</h2>
                    <p>
                        Periksa pengajuan dan tentukan keputusan bimbingan.
                    </p>
                </div>

            </div>

            <div class="verifikasi-dosen-list">

                @forelse($pengajuan as $item)

                    <div class="verifikasi-dosen-card">

                        <!-- BAGIAN ATAS CARD -->
                        <div class="verifikasi-dosen-card-top">

                            <div class="verifikasi-dosen-icon">📚</div>

                            <span class="verifikasi-dosen-status
                                @if($item->status_pengajuan == 'Menunggu') status-menunggu
                                @elseif($item->status_pengajuan == 'Disetujui') status-disetujui
                                @elseif($item->status_pengajuan == 'Ditolak') status-ditolak
                                @else status-selesai
                                @endif">

                                {{ $item->status_pengajuan }}

                            </span>

                        </div>

                        <!-- TOPIK BIMBINGAN -->
                        <h3>{{ $item->topik_bimbingan }}</h3>

                        <!-- DETAIL MAHASISWA -->
                        <div class="verifikasi-dosen-detail">

                            <div>
                                <span>👨‍🎓</span>

                                <div>
                                    <small>Nama Mahasiswa</small>
                                    <p>{{ $item->nama_mahasiswa }}</p>
                                </div>
                            </div>

                            <div>
                                <span>🪪</span>

                                <div>
                                    <small>NIM</small>
                                    <p>{{ $item->nim }}</p>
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

                        <!-- CATATAN MAHASISWA -->
                        @if($item->catatan_mahasiswa)

                            <div class="verifikasi-dosen-catatan">
                                <small>Catatan Mahasiswa</small>
                                <p>{{ $item->catatan_mahasiswa }}</p>
                            </div>

                        @endif

                        <!-- AKSI PENGAJUAN -->
                        @if($item->status_pengajuan == 'Menunggu')

                            <div class="verifikasi-dosen-actions">

                                <!-- TOLAK -->
                                <form
                                    action="{{ route('dosen.verifikasi-bimbingan.update', $item->id_pengajuan) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menolak pengajuan ini?')">

                                    @csrf
                                    @method('PATCH')

                                    <input
                                        type="hidden"
                                        name="status_pengajuan"
                                        value="Ditolak">

                                    <button type="submit" class="btn-tolak">
                                        Tolak
                                    </button>

                                </form>

                                <!-- SETUJUI -->
                                <form
                                    action="{{ route('dosen.verifikasi-bimbingan.update', $item->id_pengajuan) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menyetujui pengajuan ini?')">

                                    @csrf
                                    @method('PATCH')

                                    <input
                                        type="hidden"
                                        name="status_pengajuan"
                                        value="Disetujui">

                                    <button type="submit" class="btn-setujui">
                                        Setujui
                                    </button>

                                </form>

                            </div>

                        @elseif(in_array($item->status_pengajuan, ['Disetujui', 'Ditolak']))

                            <!-- BATALKAN KEPUTUSAN -->
                            <div class="verifikasi-dosen-actions">

                                <form
                                    action="{{ route('dosen.verifikasi-bimbingan.batalkan', $item->id_pengajuan) }}"
                                    method="POST"
                                    onsubmit="return confirm('Batalkan keputusan ini dan kembalikan pengajuan ke status Menunggu?')">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn-batalkan">
                                        Batalkan Keputusan
                                    </button>

                                </form>

                            </div>

                        @endif

                    </div>

                @empty

                    <!-- EMPTY STATE -->
                    <div class="verifikasi-dosen-empty">

                        <div>📭</div>

                        <h3>Belum Ada Pengajuan</h3>

                        <p>
                            Belum ada pengajuan bimbingan yang perlu diverifikasi.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </main>

    @include('Partials.Dosen.Footer')

</body>
</html>
