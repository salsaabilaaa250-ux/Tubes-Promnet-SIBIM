
@extends('layouts.dosen')

@section('title', 'Verifikasi Judul Skripsi')

@push('styles')
    @vite('resources/css/Dosen/VerifikasiSkripsi.css')
@endpush

@section('content')

<div class="verifikasi-skripsi-main">

    <!-- HEADER UNGU -->
    <section class="verifikasi-skripsi-header">

        <div class="verifikasi-skripsi-heading">
            <span class="verifikasi-skripsi-label">ACADEMIC COMPANION</span>

            <h1>Verifikasi Judul Skripsi</h1>

            <p>
                Periksa dan verifikasi pengajuan judul skripsi mahasiswa bimbingan.
            </p>
        </div>

        <!-- TOTAL PENGAJUAN -->
        <div class="verifikasi-skripsi-summary">

            <div class="verifikasi-summary-icon">📑</div>

            <div>
                <span>Total Pengajuan Skripsi</span>
                <h2>{{ $skripsi->count() }}</h2>
            </div>

        </div>

    </section>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="verifikasi-skripsi-alert">
            ✓ {{ session('success') }}
        </div>
    @endif

    <!-- DAFTAR PENGAJUAN -->
    <div class="verifikasi-skripsi-card">

        <div class="verifikasi-skripsi-card-header">
            <div>
                <h2>Daftar Pengajuan Skripsi</h2>
                <p>Kelola dan periksa judul skripsi mahasiswa.</p>
            </div>

            <span>{{ $skripsi->count() }} Data</span>
        </div>

        <div class="verifikasi-skripsi-table-wrapper">

            <table class="verifikasi-skripsi-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mahasiswa</th>
                        <th>Judul Skripsi</th>
                        <th>Bidang</th>
                        <th>Deskripsi</th>
                        <th>Proposal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($skripsi as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $item->nama_mahasiswa }}</strong>
                            <small>{{ $item->nim }}</small>
                        </td>

                        <td>
                            <strong>{{ $item->judul_skripsi }}</strong>
                        </td>

                        <td>{{ $item->bidang_penelitian }}</td>

                        <td>{{ $item->deskripsi }}</td>

                        <td>
                            @if($item->file_proposal)

                                <a class="btn-proposal"
                                   href="{{ asset('storage/'.$item->file_proposal) }}"
                                   target="_blank">
                                    Lihat Proposal
                                </a>

                            @else
                                -
                            @endif
                        </td>

                        <td>

                            @if($item->status_verifikasi == 'Menunggu Verifikasi')

                                <span class="skripsi-status skripsi-menunggu">
                                    Menunggu
                                </span>

                            @elseif($item->status_verifikasi == 'Disetujui')

                                <span class="skripsi-status skripsi-disetujui">
                                    Disetujui
                                </span>

                            @else

                                <span class="skripsi-status skripsi-ditolak">
                                    Ditolak
                                </span>

                            @endif

                        </td>

                        <td>

                            @if($item->status_verifikasi == 'Menunggu Verifikasi')

                                <div class="verifikasi-skripsi-actions">

                                    <form action="{{ route('dosen.verifikasi-skripsi.update', $item->id_skripsi) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="status_verifikasi" value="Disetujui">

                                        <button type="submit" class="btn-skripsi-setujui">
                                            Setujui
                                        </button>
                                    </form>

                                    <form action="{{ route('dosen.verifikasi-skripsi.update', $item->id_skripsi) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="status_verifikasi" value="Ditolak">

                                        <button type="submit" class="btn-skripsi-tolak">
                                            Tolak
                                        </button>
                                    </form>

                                </div>

                            @else

                                <small>Sudah diverifikasi</small>

                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="8" class="verifikasi-skripsi-empty">
                            Belum ada pengajuan skripsi.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
