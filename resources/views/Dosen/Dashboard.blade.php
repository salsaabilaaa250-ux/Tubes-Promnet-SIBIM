<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dosen | SIBIM</title>
</head>
<body>

    <h1>Dashboard Dosen</h1>
    <p>Selamat datang di Sistem Informasi Bimbingan Skripsi.</p>

    <h2>Ringkasan Bimbingan</h2>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Total Mahasiswa Bimbingan</th>
                <th>Menunggu Verifikasi</th>
                <th>Bimbingan Disetujui</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>10</td>
                <td>3</td>
                <td>15</td>
            </tr>
        </tbody>
    </table>

    <h2>Pengajuan Bimbingan Terbaru</h2>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Mahasiswa</th>
                <th>Topik Bimbingan</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Mahasiswa A</td>
                <td>Revisi Bab I</td>
                <td>05 Desember 2026</td>
                <td>Menunggu</td>
                <td>
                    <button>Periksa</button>
                </td>
            </tr>

            <tr>
                <td>2</td>
                <td>Mahasiswa B</td>
                <td>Konsultasi Bab II</td>
                <td>06 Desember 2026</td>
                <td>Disetujui</td>
                <td>
                    <button>Detail</button>
                </td>
            </tr>
        </tbody>
    </table>

    <h2>Menu Dosen</h2>

    <ul>
        <li><a href="#">Dashboard</a></li>
        <li><a href="#">Mahasiswa Bimbingan</a></li>
        <li><a href="#">Pengajuan Bimbingan</a></li>
        <li><a href="#">Verifikasi Bimbingan</a></li>
        <li><a href="#">Riwayat Bimbingan</a></li>
        <li><a href="#">Rekapitulasi</a></li>
        <li><a href="#">Logout</a></li>
    </ul>

</body>
</html>
