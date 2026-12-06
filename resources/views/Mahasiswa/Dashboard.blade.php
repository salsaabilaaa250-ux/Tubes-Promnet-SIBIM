
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa | SIBIM</title>

    <link rel="stylesheet" href="{{ asset('css/mahasiswa.css') }}">
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="logo">SI<span>BIM</span></div>

        <p>Menu Utama</p>
        <a href="/mahasiswa/dashboard" class="active">Dashboard</a>
        <a href="#">Data Skripsi</a>
        <a href="#">Pengajuan Bimbingan</a>
        <a href="#">Catatan Bimbingan</a>
        <a href="#">Riwayat Bimbingan</a>
        <a href="#">Rekapitulasi</a>

        <p>Lainnya</p>
        <a href="#">Informasi</a>
        <a href="/login">Logout</a>

    </div>

    <!-- MAIN CONTENT -->
    <div class="main">

        <div class="header">
            <div>
                <h1>Dashboard Mahasiswa</h1>
                <p>Selamat datang! Pantau perkembangan bimbingan skripsimu.</p>
            </div>

            <div class="profile">
                Mahasiswa
            </div>
        </div>

        <!-- STATISTIK -->
        <div class="cards">

            <div class="card">
                <p>Total Bimbingan</p>
                <h2>12</h2>
            </div>

            <div class="card">
                <p>Bimbingan Disetujui</p>
                <h2>8</h2>
            </div>

            <div class="card">
                <p>Menunggu Verifikasi</p>
                <h2>4</h2>
            </div>

        </div>

        <!-- PROGRESS -->
        <div class="content">

            <h3>Progres Bimbingan Skripsi</h3>

            <div class="progress-info">
                <span>8 dari 12 bimbingan disetujui</span>
                <strong>66,67%</strong>
            </div>

            <div class="progress">
                <div class="progress-bar"></div>
            </div>

        </div>

        <!-- RIWAYAT -->
        <div class="content">

            <h3>Riwayat Bimbingan Terbaru</h3>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Topik Bimbingan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>02 Desember 2026</td>
                        <td>Revisi Bab I</td>
                        <td>
                            <span class="status approved">Disetujui</span>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>04 Desember 2026</td>
                        <td>Konsultasi Bab II</td>
                        <td>
                            <span class="status pending">Menunggu</span>
                        </td>
                    </tr>
                </tbody>
            </table>

        </div>

    </div>

</body>
</html>
