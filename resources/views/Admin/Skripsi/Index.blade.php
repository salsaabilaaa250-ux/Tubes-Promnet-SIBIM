
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Skripsi | SIBIM</title>
    @vite(['resources/css/Admin.css', 'resources/css/Admin/Skripsi.css'])
</head>
<body>
<div class="app-container">
    @include('Partials.Admin.Sidebar')

    <div class="main-content">
        @include('Partials.Admin.Navbar')

        <main class="admin-main">
            <div class="page-heading">
                <div>
                    <h1>Data Skripsi</h1>
                    <p>Kelola data pengajuan skripsi mahasiswa.</p>
                </div>
                <a href="{{ route('admin.skripsi.create') }}" class="btn-primary">+ Tambah Skripsi</a>
            </div>

            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-card">
                <div class="table-header">
                    <h3>Daftar Skripsi</h3>
                    <span>{{ $skripsi->count() }} data</span>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Mahasiswa</th>
                                <th>Judul Skripsi</th>
                                <th>Bidang Penelitian</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($skripsi as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $item->name }}</strong>
                                    <small>{{ $item->nim }}</small>
                                </td>
                                <td>{{ $item->judul_skripsi }}</td>
                                <td>{{ $item->bidang_penelitian }}</td>
                                <td>{{ $item->tanggal_pengajuan }}</td>
                                <td>
                                    <span class="status-label">{{ $item->status_verifikasi }}</span>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a href="{{ route('admin.skripsi.show', $item->id_skripsi) }}" class="btn-detail">Detail</a>
                                        <a href="{{ route('admin.skripsi.edit', $item->id_skripsi) }}" class="btn-edit">Edit</a>

                                        <form action="{{ route('admin.skripsi.destroy', $item->id_skripsi) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data skripsi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty-data">Belum ada data skripsi.</td>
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
