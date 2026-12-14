
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | SIBIM</title>

    @vite(['resources/css/Admin.css'])
</head>

<body>

    <div class="app-container">

        {{-- SIDEBAR ADMIN --}}
        @include('Partials.Admin.Sidebar')

        {{-- KONTEN UTAMA --}}
        <div class="main">

            {{-- NAVBAR ADMIN --}}
            @include('Partials.Admin.Navbar')

            <main class="admin-main">

                {{-- HEADER DASHBOARD --}}
                <div class="header">

                    <div class="welcome-text">
                        <span class="welcome-label">PANEL ADMINISTRATOR</span>

                        <h1>Selamat datang, Admin! </h1>

                        <p>
                            Kelola data dan pantau seluruh aktivitas
                            bimbingan skripsi melalui SIBIM.
                        </p>
                    </div>

                </div>

                {{-- STATISTIK --}}
                <div class="cards">

                    <div class="card">
                        <div class="card-icon">🎓</div>
                        <p>Total Mahasiswa</p>
                        <h2>{{ $totalMahasiswa }}</h2>
                        <small>Mahasiswa terdaftar</small>
                    </div>

                    <div class="card">
                        <div class="card-icon">👩‍🏫</div>
                        <p>Total Dosen</p>
                        <h2>{{ $totalDosen }}</h2>
                        <small>Dosen pembimbing</small>
                    </div>

                    <div class="card">
                        <div class="card-icon">📚</div>
                        <p>Total Skripsi</p>
                        <h2>{{ $totalSkripsi }}</h2>
                        <small>Data skripsi</small>
                    </div>

                    <div class="card">
                        <div class="card-icon">📝</div>
                        <p>Total Bimbingan</p>
                        <h2>{{ $totalBimbingan }}</h2>
                        <small>Aktivitas bimbingan</small>
                    </div>

                </div>

                {{-- RINGKASAN BIMBINGAN --}}
                <div class="content">

                    <h3>Ringkasan Aktivitas Bimbingan</h3>

                    <p class="content-desc">
                        Gambaran status pengajuan bimbingan mahasiswa.
                    </p>

                    <div class="summary-list">

                        <div class="summary-item">
                            <div>
                                <span class="summary-dot approved"></span>
                                Disetujui
                            </div>
                            <strong>{{ $totalDisetujui }}</strong>
                        </div>

                        <div class="summary-item">
                            <div>
                                <span class="summary-dot waiting"></span>
                                Menunggu Verifikasi
                            </div>
                            <strong>{{ $totalMenunggu }}</strong>
                        </div>

                        <div class="summary-item">
                            <div>
                                <span class="summary-dot rejected"></span>
                                Ditolak
                            </div>
                            <strong>{{ $totalDitolak }}</strong>
                        </div>

                    </div>

                </div>

                {{-- MONITORING BIMBINGAN --}}
                <div class="content">

                    <h3>Monitoring Bimbingan Terbaru</h3>

                    <p class="content-desc">
                        Aktivitas bimbingan mahasiswa yang baru tercatat.
                    </p>

                    <div class="table-responsive">

                        <table>

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Mahasiswa</th>
                                    <th>Topik Bimbingan</th>
                                    <th>Dosen Pembimbing</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($bimbinganTerbaru as $bimbingan)

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            {{ $bimbingan->nama_mahasiswa }}
                                        </td>

                                        <td>
                                            {{ $bimbingan->bab_dibahas }}
                                        </td>

                                        <td>
                                            {{ $bimbingan->nama_dosen }}
                                        </td>

                                        <td>
                                            {{ date('d-m-Y', strtotime($bimbingan->tanggal_bimbingan)) }}
                                        </td>

                                        <td>
                                            @if ($bimbingan->status_tindak_lanjut == 'Selesai')
                                                <span class="status approved">Selesai</span>
                                            @elseif ($bimbingan->status_tindak_lanjut == 'Sedang Dikerjakan')
                                                <span class="status waiting">Sedang Dikerjakan</span>
                                            @else
                                                <span class="status rejected">Belum Dikerjakan</span>
                                            @endif
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6" style="text-align: center;">
                                            Belum ada aktivitas bimbingan.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

                {{-- INFORMASI SISTEM --}}
                <div class="content information-card">

                    <div class="information-icon">💡</div>

                    <div>
                        <h3>Informasi Sistem</h3>

                        <p>
                            Admin dapat mengelola data mahasiswa, dosen,
                            skripsi, penugasan pembimbing, serta memantau
                            seluruh aktivitas bimbingan skripsi.
                        </p>
                    </div>

                </div>

            </main>

        </div>

    </div>

</body>

</html>
