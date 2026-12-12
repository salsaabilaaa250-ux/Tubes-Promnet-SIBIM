<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi | SIBIM</title>
    @vite(['resources/css/Admin.css', 'resources/css/Admin/Rekapitulasi.css'])
</head>
<body>

<div class="app-container">
    @include('Partials.Admin.Sidebar')

    <div class="main-content">
        @include('Partials.Admin.Navbar')

        <main class="admin-main">

            <div class="page-heading">
                <div>
                    <h1>Rekapitulasi Data</h1>
                    <p>Ringkasan keseluruhan aktivitas akademik bimbingan skripsi.</p>
                </div>
            </div>

            <div class="rekap-grid">

                <div class="rekap-card">
                    <div class="rekap-icon">🎓</div>
                    <div>
                        <span>Total Mahasiswa</span>
                        <h2>{{ $totalMahasiswa }}</h2>
                    </div>
                </div>

                <div class="rekap-card">
                    <div class="rekap-icon">👨‍🏫</div>
                    <div>
                        <span>Total Dosen</span>
                        <h2>{{ $totalDosen }}</h2>
                    </div>
                </div>

                <div class="rekap-card">
                    <div class="rekap-icon">📚</div>
                    <div>
                        <span>Total Skripsi</span>
                        <h2>{{ $totalSkripsi }}</h2>
                    </div>
                </div>

                <div class="rekap-card">
                    <div class="rekap-icon">📝</div>
                    <div>
                        <span>Total Pengajuan</span>
                        <h2>{{ $totalPengajuan }}</h2>
                    </div>
                </div>

                <div class="rekap-card">
                    <div class="rekap-icon">📋</div>
                    <div>
                        <span>Total Catatan Bimbingan</span>
                        <h2>{{ $totalCatatan }}</h2>
                    </div>
                </div>

            </div>

            <div class="rekap-section-grid">

                <section class="rekap-panel">
                    <h2>Rekap Status Skripsi</h2>
                    <p>Jumlah skripsi berdasarkan status verifikasi.</p>

                    @forelse ($rekapSkripsi as $item)
                        <div class="rekap-row">
                            <span>{{ $item->status_verifikasi ?: 'Belum ada status' }}</span>
                            <strong>{{ $item->jumlah }}</strong>
                        </div>
                    @empty
                        <div class="rekap-empty">Belum ada data skripsi.</div>
                    @endforelse
                </section>

                <section class="rekap-panel">
                    <h2>Rekap Status Bimbingan</h2>
                    <p>Jumlah pengajuan berdasarkan status.</p>

                    @forelse ($rekapBimbingan as $item)
                        <div class="rekap-row">
                            <span>{{ $item->status_pengajuan ?: 'Belum ada status' }}</span>
                            <strong>{{ $item->jumlah }}</strong>
                        </div>
                    @empty
                        <div class="rekap-empty">Belum ada data pengajuan bimbingan.</div>
                    @endforelse
                </section>

            </div>

            <div class="rekap-note">
                <strong>Informasi</strong>
                <p>
                    Data rekapitulasi ditampilkan berdasarkan data yang tersimpan
                    di dalam sistem SIBIM dan akan diperbarui secara otomatis
                    ketika terdapat perubahan data.
                </p>
            </div>

        </main>
    </div>
</div>

</body>
</html>
