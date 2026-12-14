
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penugasan Pembimbing | SIBIM</title>

    @vite([
        'resources/css/Admin.css',
        'resources/css/Admin/PenugasanPembimbing.css'
    ])
</head>
<body>

<div class="app-container">

    {{-- SIDEBAR ADMIN --}}
    @include('Partials.Admin.Sidebar')

    <div class="main-content">

        <main class="admin-main">

            {{-- HEADER HALAMAN --}}
            <div class="page-heading">
                <div>
                    <h1>Penugasan Pembimbing</h1>
                    <p>Kelola penugasan dosen pembimbing skripsi mahasiswa.</p>
                </div>

                <a href="{{ route('admin.penugasan-pembimbing.create') }}" class="btn-primary">
                    + Tambah Penugasan
                </a>
            </div>

            {{-- NOTIFIKASI BERHASIL --}}
            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- DAFTAR PENUGASAN --}}
            <div class="table-card">

                <div class="table-header">
                    <h3>Daftar Penugasan</h3>
                    <span>{{ $penugasan->count() }} data</span>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Mahasiswa</th>
                                <th>Dosen Pembimbing</th>
                                <th>Jenis Pembimbing</th>
                                <th>Tanggal Penugasan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($penugasan as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <strong>{{ $item->nama_mahasiswa }}</strong>
                                        <small>{{ $item->nim }}</small>
                                    </td>

                                    <td>{{ $item->nama_dosen }}</td>

                                    <td>{{ $item->jenis_pembimbing }}</td>

                                    <td>{{ $item->tanggal_penugasan }}</td>

                                    <td>
                                        <span class="status-label">
                                            {{ $item->status_penugasan }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="action-group">

                                            <a href="{{ route('admin.penugasan-pembimbing.show', $item->id_penugasan) }}"
                                                class="btn-detail">
                                                Detail
                                            </a>

                                            <a href="{{ route('admin.penugasan-pembimbing.edit', $item->id_penugasan) }}"
                                                class="btn-edit">
                                                Edit
                                            </a>

                                            <form
                                                action="{{ route('admin.penugasan-pembimbing.destroy', $item->id_penugasan) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus penugasan ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button class="btn-delete" type="submit">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="7" class="empty-data">
                                        Belum ada penugasan pembimbing.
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
