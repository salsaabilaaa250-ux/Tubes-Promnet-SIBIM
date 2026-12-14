
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Mahasiswa | SIBIM</title>

    @vite([
        'resources/css/Admin.css',
        'resources/css/Admin/Mahasiswa.css'
    ])
</head>

<body>

    <div class="app-container">

        {{-- SIDEBAR --}}
        @include('Partials.Admin.Sidebar')

        {{-- KONTEN UTAMA --}}
        <div class="main">

            {{-- NAVBAR --}}
            @include('Partials.Admin.Navbar')

            <main class="admin-main">

                {{-- HEADER UNGU DATA MAHASISWA --}}
                <div class="mahasiswa-heading-card">

                    <div class="mahasiswa-heading-content">
                        <span class="mahasiswa-heading-label">
                            MANAJEMEN DATA
                        </span>

                        <h1>Data Mahasiswa</h1>

                        <p>
                            Kelola seluruh data mahasiswa yang terdaftar di SIBIM.
                        </p>
                    </div>

                    <a href="{{ route('admin.mahasiswa.create') }}"
                       class="mahasiswa-add-button">
                        <span>+</span> Tambah Mahasiswa
                    </a>

                </div>

                {{-- NOTIFIKASI --}}
                @if(session('success'))
                    <div class="alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert-error">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                {{-- TABEL MAHASISWA --}}
                <div class="content-card">

                    <div class="table-heading">
                        <div>
                            <h2>Daftar Mahasiswa</h2>
                            <p>Total {{ $mahasiswa->count() }} mahasiswa terdaftar</p>
                        </div>
                    </div>

                    <div class="table-responsive">

                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>NIM</th>
                                    <th>Program Studi</th>
                                    <th>Angkatan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($mahasiswa as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            <strong>{{ $item->name }}</strong>
                                            <small>{{ $item->email }}</small>
                                        </td>

                                        <td>{{ $item->nim }}</td>
                                        <td>{{ $item->program_studi }}</td>
                                        <td>{{ $item->angkatan }}</td>

                                        <td>
                                            <span class="status status-{{ strtolower($item->status_mahasiswa) }}">
                                                {{ $item->status_mahasiswa }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="action-group">

                                                <a href="{{ route('admin.mahasiswa.show', $item->id_mahasiswa) }}"
                                                   class="btn-detail">
                                                    Detail
                                                </a>

                                                <a href="{{ route('admin.mahasiswa.edit', $item->id_mahasiswa) }}"
                                                   class="btn-edit">
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.mahasiswa.destroy', $item->id_mahasiswa) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus mahasiswa ini? Data terkait juga dapat terhapus.')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn-delete">
                                                        Hapus
                                                    </button>

                                                </form>

                                            </div>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="7" class="empty-data">
                                            Belum ada data mahasiswa.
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
