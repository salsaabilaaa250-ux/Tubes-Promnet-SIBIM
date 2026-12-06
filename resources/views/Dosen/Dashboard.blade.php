<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosen | SIBIM</title>

    @vite(['resources/css/Dosen.css'])
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <h2>SIBIM</h2>
            <p>Sistem Informasi Bimbingan Skripsi</p>
        </div>

        <ul class="sidebar-menu">
            <li><a href="/dosen/dashboard" class="active">Dashboard</a></li>
            <li><a href="#">Mahasiswa Bimbingan</a></li>
            <li><a href="#">Pengajuan Bimbingan</a></li>
            <li><a href="#">Verifikasi Bimbingan</a></li>
            <li><a href="#">Riwayat Bimbingan</a></li>
            <li><a href="#">Rekapitulasi</a></li>
            <li><a href="#">Informasi</a></li>
            <li><a href="/login">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">

        <div class="topbar">
            <div>
                <h1>Dashboard Dosen</h1>
                <p>Selamat datang di halaman dosen SIBIM.</p>
            </div>

            <div class="profile">
                <div class="profile-icon">D</div>
                <div>
                    <h4>Dosen</h4>
                    <span>Pengguna Dosen</span>
                </div>
            </div>
        </div>

        <div class="welcome-card">
            <h2>Selamat Datang, Dosen!</h2>
            <p>
                Pantau mahasiswa bimbingan, periksa pengajuan konsultasi,
                dan lakukan verifikasi bimbingan skripsi melalui sistem SIBIM.
            </p>
        </div>

        <div class="stat-container">

            <div class="stat-card">
                <div class="stat-icon blue">M</div>
                <div>
                    <p>Total Mahasiswa Bimbingan</p>
                    <h2>12</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">!</div>
                <div>
                    <p>Menunggu Verifikasi</p>
                    <h2>4</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">✓</div>
                <div>
                    <p>Bimbingan Disetujui</p>
                    <h2>8</h2>
                </div>
            </div>

        </div>

        <div class="content-card">
            <div class="section-heading">
                <div>
                    <h2>Pengajuan Bimbingan Terbaru</h2>
                    <p>Daftar pengajuan bimbingan dari mahasiswa.</p>
                </div>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Mahasiswa</th>
                            <th>Topik Bimbingan</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Mahasiswa A</td>
                            <td>Revisi Bab I</td>
                            <td>02 Desember 2026</td>
                            <td><span class="status pending">Menunggu</span></td>
                            <td><a href="#" class="detail-btn">Periksa</a></td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Mahasiswa B</td>
                            <td>Konsultasi Bab II</td>
                            <td>04 Desember 2026</td>
                            <td><span class="status approved">Disetujui</span></td>
                            <td><a href="#" class="detail-btn">Detail</a></td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>Mahasiswa C</td>
                            <td>Revisi Metodologi</td>
                            <td>05 Desember 2026</td>
                            <td><span class="status pending">Menunggu</span></td>
                            <td><a href="#" class="detail-btn">Periksa</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="content-card information-card">
            <h2>Informasi Dosen</h2>
            <p>
                Melalui SIBIM, dosen dapat melihat daftar mahasiswa yang
                dibimbing, memeriksa pengajuan bimbingan, memberikan catatan
                konsultasi, dan melakukan verifikasi hasil bimbingan.
            </p>
        </div>

    </div>

</body>
</html>
