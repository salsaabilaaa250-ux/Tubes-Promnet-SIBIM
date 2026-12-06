<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | SIBIM</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="logo">SI<span>BIM</span></div>

        <p>Menu Utama</p>
        <a href="/admin/dashboard" class="active">Dashboard</a>
        <a href="#">Data Mahasiswa</a>
        <a href="#">Data Dosen</a>
        <a href="#">Data Skripsi</a>
        <a href="#">Penugasan Pembimbing</a>

        <p>Monitoring</p>
        <a href="#">Monitoring Bimbingan</a>
        <a href="#">Rekapitulasi</a>

        <p>Lainnya</p>
        <a href="#">Informasi</a>
        <a href="/login">Logout</a>

    </div>

    <!-- MAIN CONTENT -->
    <div class="main">

        <div class="header">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Selamat datang di halaman pengelolaan SIBIM.</p>
            </div>

            <div class="profile">
                Administrator
            </div>
        </div>

        <!-- STATISTIK -->
        <div class="cards">

            <div class="card">
                <p>Total Mahasiswa</p>
                <h2>120</h2>
            </div>

            <div class="card">
                <p>Total Dosen</p>
                <h2>15</h2>
            </div>

            <div class="card">
                <p>Total Skripsi</p>
                <h2>100</h2>
            </div>

            <div class="card">
                <p>Total Bimbingan</p>
                <h2>250</h2>
            </div>

        </div>

        <!-- MONITORING -->
        <div class="content">

            <h3>Monitoring Bimbingan Terbaru</h3>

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
                    <tr>
                        <td>1</td>
                        <td>Mahasiswa A</td>
                        <td>Revisi Bab I</td>
                        <td>Dosen A</td>
                        <td>02 Desember 2026</td>
                        <td>Menunggu</td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Mahasiswa B</td>
                        <td>Konsultasi Bab II</td>
                        <td>Dosen B</td>
                        <td>04 Desember 2026</td>
                        <td>Disetujui</td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>Mahasiswa C</td>
                        <td>Revisi Bab III</td>
                        <td>Dosen A</td>
                        <td>05 Desember 2026</td>
                        <td>Menunggu</td>
                    </tr>
                </tbody>
            </table>

        </div>

        <!-- INFORMASI -->
        <div class="content">

            <h3>Informasi Sistem</h3>

            <p>
                Admin dapat mengelola data mahasiswa, dosen,
                skripsi, penugasan pembimbing, serta memantau
                seluruh aktivitas bimbingan skripsi.
            </p>

        </div>

    </div>

</body>
</html>
