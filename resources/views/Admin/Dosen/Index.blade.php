
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dosen | SIBIM</title>

    @vite(['resources/css/Admin.css', 'resources/css/Admin/Dosen.css'])
</head>
<body>

<div class="app-container">

    {{-- SIDEBAR --}}
    @include('Partials.Admin.Sidebar')

    <div class="main-content">

        <main class="admin-main">

            {{-- HEADER DATA DOSEN --}}
            <div class="dosen-heading-card">

                <div class="dosen-heading-content">
                    <span class="dosen-heading-label">MANAJEMEN DATA</span>

                    <h1>Data Dosen</h1>

                    <p>
                        Kelola data dosen yang terdaftar dalam sistem SIBIM.
                    </p>
                </div>

                <a href="{{ route('admin.dosen.create') }}" class="dosen-add-button">
                    <span>+</span> Tambah Dosen
                </a>

            </div>

            {{-- NOTIFIKASI --}}
            @if(session('success'))
                <div class="alert success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert error">
                    {{ session('error') }}
                </div>
            @endif

            {{-- TABEL DATA DOSEN --}}
            <div class="table-card">

                <div class="table-header">
                    <h3>Daftar Dosen</h3>
                    <span>{{ $dosen->count() }} Dosen</span>
                </div>

                <div class="table-responsive">

                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Dosen</th>
                                <th>NIP / Identitas</th>
                                <th>Program Studi</th>
                                <th>Email</th>
                                <th>No. HP</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse($dosen as $item)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>
                                        {{ trim(($item->gelar_depan ?? '') . ' ' . $item->name . ' ' . ($item->gelar_belakang ?? '')) }}
                                    </strong>
                                </td>

                                <td>{{ $item->nip }}</td>

                                <td>{{ $item->program_studi }}</td>

                                <td>{{ $item->email }}</td>

                                <td>{{ $item->no_hp ?? '-' }}</td>

                                <td>
                                    <div class="action-group">

                                        <a href="{{ route('admin.dosen.show', $item->id_dosen) }}"
                                           class="btn-detail">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.dosen.edit', $item->id_dosen) }}"
                                           class="btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.dosen.destroy', $item->id_dosen) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data dosen ini?')">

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
                                <td colspan="7" class="empty-state">
                                    Belum ada data dosen.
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
