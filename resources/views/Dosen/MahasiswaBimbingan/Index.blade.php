
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mahasiswa Bimbingan | SIBIM</title>

    @vite([
    'resources/css/Dosen.css',
    'resources/css/Dosen/MahasiswaBimbingan.css'
    ])
</head>

<body>

    @include('Partials.Dosen.Navbar')
    @include('Partials.Dosen.Sidebar')

    <main class="main-content bimbingan-main">

        <section class="bimbingan-heading">
            <div>
                <span class="bimbingan-label">STUDENT MANAGEMENT</span>
                <h1>Mahasiswa Bimbingan 👩‍🎓</h1>
                <p>Kenali dan pantau mahasiswa yang berada dalam bimbingan Anda.</p>
            </div>

            <div class="bimbingan-total">
                <span>👥</span>
                <div>
                    <p>Total Mahasiswa</p>
                    <h2>{{ $mahasiswa->count() }}</h2>
                </div>
            </div>
        </section>

        <section class="bimbingan-content">

            <div class="bimbingan-content-heading">
                <div>
                    <h2>Daftar Mahasiswa</h2>
                    <p>Daftar mahasiswa yang mengajukan bimbingan kepada Anda.</p>
                </div>
            </div>

            @if ($mahasiswa->isEmpty())

                <div class="bimbingan-empty">
                    <div class="empty-icon">📭</div>
                    <h3>Belum Ada Mahasiswa Bimbingan</h3>
                    <p>Mahasiswa yang mengajukan bimbingan akan muncul di sini.</p>
                </div>

            @else

                <div class="bimbingan-table-wrapper">
                    <table class="bimbingan-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Mahasiswa</th>
                                <th>NIM</th>
                                <th>Program Studi</th>
                                <th>Angkatan</th>
                                <th>Status</th>
                                <th>Email</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($mahasiswa as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        <div class="bimbingan-name">
                                            <div class="bimbingan-avatar">
                                                {{ strtoupper(substr($item->name, 0, 1)) }}
                                            </div>
                                            <strong>{{ $item->name }}</strong>
                                        </div>
                                    </td>

                                    <td>{{ $item->nim }}</td>
                                    <td>{{ $item->program_studi }}</td>
                                    <td>{{ $item->angkatan }}</td>

                                    <td>
                                        <span class="status-mahasiswa status-{{ strtolower($item->status_mahasiswa) }}">
                                            {{ $item->status_mahasiswa }}
                                        </span>
                                    </td>

                                    <td>{{ $item->email }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @endif

        </section>

    </main>

    @include('Partials.Dosen.Footer')

</body>
</html>
