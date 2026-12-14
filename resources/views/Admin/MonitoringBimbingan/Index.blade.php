
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Bimbingan | SIBIM</title>
    @vite(['resources/css/Admin.css', 'resources/css/Admin/MonitoringBimbingan.css'])
</head>
<body>

<div class="app-container">
    @include('Partials.Admin.Sidebar')

    <div class="main-content">
        @include('Partials.Admin.Navbar')

        <main class="admin-main">

            {{-- HEADER HALAMAN --}}
            <div class="page-heading">
                <div>
                    <h1>Monitoring Bimbingan</h1>
                    <p>Pantau pengajuan dan aktivitas bimbingan skripsi mahasiswa.</p>
                </div>
            </div>

            {{-- STATISTIK MONITORING --}}
            <div class="monitoring-stats">

                <div class="monitoring-stat">
                    <div class="monitoring-stat-icon icon-total">📋</div>
                    <div class="monitoring-stat-info">
                        <span>Total Pengajuan</span>
                        <h2>{{ $monitoring->count() }}</h2>
                        <small>Seluruh pengajuan bimbingan</small>
                    </div>
                </div>

                <div class="monitoring-stat">
                    <div class="monitoring-stat-icon icon-waiting">⏳</div>
                    <div class="monitoring-stat-info">
                        <span>Menunggu</span>
                        <h2>{{ $monitoring->where('status_pengajuan', 'Menunggu')->count() }}</h2>
                        <small>Menunggu proses persetujuan</small>
                    </div>
                </div>

                <div class="monitoring-stat">
                    <div class="monitoring-stat-icon icon-approved">✅</div>
                    <div class="monitoring-stat-info">
                        <span>Disetujui</span>
                        <h2>{{ $monitoring->where('status_pengajuan', 'Disetujui')->count() }}</h2>
                        <small>Pengajuan telah disetujui</small>
                    </div>
                </div>

                <div class="monitoring-stat">
                    <div class="monitoring-stat-icon icon-completed">🎓</div>
                    <div class="monitoring-stat-info">
                        <span>Selesai</span>
                        <h2>{{ $monitoring->where('status_pengajuan', 'Selesai')->count() }}</h2>
                        <small>Bimbingan telah diselesaikan</small>
                    </div>
                </div>

            </div>

            {{-- DAFTAR MONITORING --}}
            <div class="monitoring-card">
                <div class="monitoring-card-heading">
                    <div>
                        <h2>Daftar Monitoring</h2>
                        <p>Seluruh data pengajuan bimbingan mahasiswa.</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="monitoring-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Mahasiswa</th>
                                <th>Dosen Pembimbing</th>
                                <th>Topik Bimbingan</th>
                                <th>Aktivitas</th>
                                <th>Status</th>
                                <th>Tanggal Pengajuan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($monitoring as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <strong>{{ $item->nama_mahasiswa }}</strong>
                                        <small>{{ $item->nim }}</small>
                                    </td>

                                    <td>{{ $item->nama_dosen ?? 'Belum ditentukan' }}</td>

                                    <td>{{ $item->topik_bimbingan }}</td>

                                    <td>{{ $item->jumlah_bimbingan }} kali</td>

                                    <td>
                                        <span class="monitoring-status">
                                            {{ $item->status_pengajuan }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty-data">
                                        Belum ada data pengajuan bimbingan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
</div>

</body>
</html>
