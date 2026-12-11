
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Bimbingan | SIBIM</title>

    @vite([
        'resources/css/Dosen.css',
        'resources/css/Dosen/Rekapitulasi.css'
    ])
</head>

<body>

    <div class="app-container">

        @include('Partials.Dosen.Sidebar')

        <div class="main-content">

            @include('Partials.Dosen.Navbar')

            <main class="rekap-main">

                <!-- HEADING -->
                <section class="rekap-heading">
                    <div>
                        <span class="rekap-label">SUPERVISION REPORT</span>
                        <h1>Rekapitulasi Bimbingan 📊</h1>
                        <p>Pantau perkembangan dan tindak lanjut bimbingan mahasiswa Anda.</p>
                    </div>

                    <div class="rekap-date">
                        <span>📅</span>
                        {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                    </div>
                </section>

                <!-- STATISTIK UTAMA -->
                <section class="rekap-statistik">

                    <div class="rekap-card card-mahasiswa">
                        <div class="rekap-card-icon">👩‍🎓</div>
                        <div>
                            <p>Total Mahasiswa</p>
                            <h2>{{ $totalMahasiswa }}</h2>
                            <span>Mahasiswa bimbingan</span>
                        </div>
                    </div>

                    <div class="rekap-card card-bimbingan">
                        <div class="rekap-card-icon">📝</div>
                        <div>
                            <p>Total Bimbingan</p>
                            <h2>{{ $totalBimbingan }}</h2>
                            <span>Catatan bimbingan tercatat</span>
                        </div>
                    </div>

                    <div class="rekap-card card-belum">
                        <div class="rekap-card-icon">⏳</div>
                        <div>
                            <p>Belum Dikerjakan</p>
                            <h2>{{ $belumDikerjakan }}</h2>
                            <span>Menunggu tindak lanjut</span>
                        </div>
                    </div>

                    <div class="rekap-card card-proses">
                        <div class="rekap-card-icon">🔄</div>
                        <div>
                            <p>Sedang Dikerjakan</p>
                            <h2>{{ $sedangDikerjakan }}</h2>
                            <span>Dalam proses revisi</span>
                        </div>
                    </div>

                    <div class="rekap-card card-selesai">
                        <div class="rekap-card-icon">✅</div>
                        <div>
                            <p>Selesai</p>
                            <h2>{{ $selesai }}</h2>
                            <span>Tindak lanjut selesai</span>
                        </div>
                    </div>

                </section>

                <!-- TABEL REKAPITULASI -->
                <section class="rekap-content">

                    <div class="rekap-content-heading">
                        <div>
                            <h2>Perkembangan Mahasiswa</h2>
                            <p>Ringkasan aktivitas bimbingan setiap mahasiswa.</p>
                        </div>

                        <div class="rekap-total-badge">
                            {{ $rekapitulasi->count() }} Mahasiswa
                        </div>
                    </div>

                    @if ($rekapitulasi->isEmpty())

                        <div class="rekap-empty">
                            <div>📭</div>
                            <h3>Belum Ada Data Rekapitulasi</h3>
                            <p>Data perkembangan mahasiswa akan muncul setelah terdapat pengajuan bimbingan.</p>
                        </div>

                    @else

                        <div class="rekap-table-wrapper">
                            <table class="rekap-table">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Mahasiswa</th>
                                        <th>NIM</th>
                                        <th>Program Studi</th>
                                        <th>Angkatan</th>
                                        <th>Total Bimbingan</th>
                                        <th>Belum</th>
                                        <th>Proses</th>
                                        <th>Selesai</th>
                                        <th>Bimbingan Terakhir</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($rekapitulasi as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>

                                            <td>
                                                <div class="rekap-name">
                                                    <div class="rekap-avatar">
                                                        {{ strtoupper(substr($item->name, 0, 1)) }}
                                                    </div>
                                                    <strong>{{ $item->name }}</strong>
                                                </div>
                                            </td>

                                            <td>{{ $item->nim }}</td>
                                            <td>{{ $item->program_studi }}</td>
                                            <td>{{ $item->angkatan }}</td>

                                            <td>
                                                <span class="rekap-count">
                                                    {{ $item->total_bimbingan }}
                                                </span>
                                            </td>

                                            <td>
                                                <span class="rekap-status status-belum">
                                                    {{ $item->belum_dikerjakan }}
                                                </span>
                                            </td>

                                            <td>
                                                <span class="rekap-status status-proses">
                                                    {{ $item->sedang_dikerjakan }}
                                                </span>
                                            </td>

                                            <td>
                                                <span class="rekap-status status-selesai">
                                                    {{ $item->selesai }}
                                                </span>
                                            </td>

                                            <td>
                                                @if ($item->bimbingan_terakhir)
                                                    {{ \Carbon\Carbon::parse($item->bimbingan_terakhir)->translatedFormat('d M Y') }}
                                                @else
                                                    <span class="rekap-belum-ada">Belum ada</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    @endif

                </section>

            </main>

            @include('Partials.Dosen.Footer')

        </div>

    </div>

</body>
</html>
