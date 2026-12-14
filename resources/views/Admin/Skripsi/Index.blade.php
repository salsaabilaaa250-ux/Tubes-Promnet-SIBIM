@extends('layouts.admin')

@section('title', 'Data Skripsi')

@section('content')

<style>
    .skripsi-admin-page {
        width: 100%;
        max-width: 1500px;
        margin: 0 auto;
    }

    .skripsi-hero-banner {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 24px;
        padding: 28px 32px;
        border-radius: 22px;
        background: linear-gradient(108deg, #2d2361 0%, #5b3ec0 55%, #825eea 100%);
        box-shadow: 0 12px 28px rgba(63, 41, 138, 0.16);
    }

    .skripsi-hero-banner::before,
    .skripsi-hero-banner::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.07);
        pointer-events: none;
    }

    .skripsi-hero-banner::before {
        width: 220px;
        height: 220px;
        top: -110px;
        right: 170px;
    }

    .skripsi-hero-banner::after {
        width: 150px;
        height: 150px;
        bottom: -85px;
        right: 40px;
    }

    .skripsi-hero-banner > div:first-child {
        position: relative;
        z-index: 2;
    }

    .skripsi-hero-eyebrow {
        display: inline-block;
        padding: 5px 12px;
        margin-bottom: 10px;
        border-radius: 50px;
        background: rgba(255, 255, 255, 0.16);
        color: #e6dcff;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .skripsi-hero-banner h1 {
        color: #ffffff !important;
        font-size: 28px;
        font-weight: 800;
        line-height: 1.25;
        margin-bottom: 6px;
    }

    .skripsi-hero-banner p {
        color: rgba(255, 255, 255, 0.88) !important;
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
    }

    .skripsi-hero-badge {
        position: relative;
        z-index: 2;
        background: #ffffff;
        color: #5b3ec0;
        padding: 12px 20px;
        border-radius: 14px;
        font-size: 13px;
        font-weight: 800;
        white-space: nowrap;
        box-shadow: 0 6px 18px rgba(30, 15, 60, 0.14);
        flex-shrink: 0;
    }

    .skripsi-alert {
        margin-bottom: 20px;
        padding: 14px 18px;
        border-radius: 14px;
        background: #dff5e8;
        color: #25834e;
        font-size: 13px;
        font-weight: 700;
    }

    .skripsi-panel-card {
        width: 100%;
        background: #ffffff;
        border: 1px solid #eee9f5;
        border-radius: 20px;
        padding: 26px;
        box-shadow: 0 5px 20px rgba(55, 35, 85, 0.04);
        box-sizing: border-box;
    }

    .skripsi-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
    }

    .skripsi-panel-head h3 {
        color: #292052;
        font-size: 18px;
        font-weight: 800;
        margin: 0 0 4px 0;
    }

    .skripsi-panel-head p {
        color: #91889e;
        font-size: 12px;
        margin: 0;
    }

    .skripsi-count-pill {
        background: #f0eaff;
        color: #6841b5;
        padding: 7px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .skripsi-table-scroll {
        width: 100%;
        overflow-x: auto;
    }

    .skripsi-data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .skripsi-data-table thead {
        background: #f8f5fc;
    }

    .skripsi-data-table th {
        color: #725c91;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        padding: 14px 16px;
        border-bottom: 1px solid #f0ebf7;
        white-space: nowrap;
    }

    .skripsi-data-table td {
        color: #55546b;
        font-size: 13px;
        padding: 16px;
        border-bottom: 1px solid #f0ebf7;
        vertical-align: top;
    }

    .skripsi-data-table tbody tr:hover {
        background: #faf8ff;
    }

    .skripsi-data-table tbody tr:last-child td {
        border-bottom: none;
    }

    .skripsi-data-table .col-no,
    .skripsi-data-table .col-mahasiswa,
    .skripsi-data-table .col-bidang,
    .skripsi-data-table .col-proposal,
    .skripsi-data-table .col-status {
        white-space: nowrap;
    }

    .skripsi-data-table .col-mahasiswa strong {
        display: block;
        color: #29284e;
        font-weight: 700;
        margin-bottom: 3px;
    }

    .skripsi-data-table .col-mahasiswa small {
        display: block;
        color: #91889e;
        font-size: 11px;
    }

    .skripsi-data-table .col-judul {
        min-width: 220px;
        max-width: 280px;
        color: #29284e;
        font-weight: 600;
        line-height: 1.55;
    }

    .skripsi-data-table .col-bidang {
        max-width: 170px;
        line-height: 1.5;
    }

    .skripsi-data-table .col-deskripsi {
        min-width: 300px;
        max-width: 460px;
        line-height: 1.65;
        white-space: normal;
    }

    .skripsi-link-proposal {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 10px;
        background: #f0eaff;
        color: #6841b5;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.2s ease;
    }

    .skripsi-link-proposal:hover {
        background: #6841b5;
        color: #ffffff;
    }

    .skripsi-no-file {
        color: #91889e;
        font-size: 12px;
    }

    .skripsi-status-pill {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .skripsi-status-pill.is-approved {
        background: #dff5e8;
        color: #25834e;
    }

    .skripsi-status-pill.is-waiting {
        background: #fff1d6;
        color: #a66c13;
    }

    .skripsi-status-pill.is-rejected {
        background: #ffe8ec;
        color: #d14c4c;
    }

    .skripsi-empty-cell {
        text-align: center !important;
        padding: 40px 16px !important;
        color: #91889e !important;
        font-size: 13px !important;
    }

    @media (max-width: 900px) {
        .skripsi-hero-banner {
            flex-direction: column;
            align-items: flex-start;
            padding: 22px;
        }

        .skripsi-hero-badge {
            width: 100%;
            text-align: center;
        }

        .skripsi-panel-head {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    @media (max-width: 600px) {
        .skripsi-hero-banner h1 {
            font-size: 22px;
        }

        .skripsi-panel-card {
            padding: 18px;
        }
    }
</style>

<main class="admin-main skripsi-admin-page">

    <div class="skripsi-hero-banner">
        <div>
            <span class="skripsi-hero-eyebrow">MANAJEMEN DATA</span>
            <h1>Data Skripsi</h1>
            <p>Kelola dan pantau data pengajuan judul skripsi mahasiswa.</p>
        </div>

        <div class="skripsi-hero-badge">
            {{ $skripsi->count() }} Data
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success skripsi-alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="skripsi-panel-card">

        <div class="skripsi-panel-head">
            <div>
                <h3>Daftar Data Skripsi Mahasiswa</h3>
                <p>Data pengajuan judul skripsi beserta detail bidang, proposal, dan status verifikasi.</p>
            </div>
            <span class="skripsi-count-pill">{{ $skripsi->count() }} data</span>
        </div>

        <div class="skripsi-table-scroll">
            <table class="skripsi-data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mahasiswa</th>
                        <th>Judul Skripsi</th>
                        <th>Bidang Penelitian</th>
                        <th>Deskripsi</th>
                        <th>Proposal</th>
                        <th>Status Verifikasi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($skripsi as $item)
                        <tr>
                            <td class="col-no">{{ $loop->iteration }}</td>

                            <td class="col-mahasiswa">
                                <strong>{{ $item->nama_mahasiswa }}</strong>
                                <small>{{ $item->nim }}</small>
                            </td>

                            <td class="col-judul">{{ $item->judul_skripsi }}</td>

                            <td class="col-bidang">{{ $item->bidang_penelitian }}</td>

                            <td class="col-deskripsi">{{ $item->deskripsi }}</td>

                            <td class="col-proposal">
                                @if($item->file_proposal)
                                    <a href="{{ asset('storage/' . $item->file_proposal) }}"
                                       target="_blank"
                                       class="skripsi-link-proposal">
                                        Lihat Proposal
                                    </a>
                                @else
                                    <span class="skripsi-no-file">Tidak ada file</span>
                                @endif
                            </td>

                            <td class="col-status">
                                @php
                                    $statusText = strtolower(trim($item->status_verifikasi ?? ''));
                                    $statusClass = str_contains($statusText, 'setuju') || str_contains($statusText, 'terima') || str_contains($statusText, 'acc')
                                        ? 'is-approved'
                                        : (str_contains($statusText, 'tolak') || str_contains($statusText, 'revisi') ? 'is-rejected' : 'is-waiting');
                                @endphp
                                <span class="skripsi-status-pill {{ $statusClass }}">
                                    {{ $item->status_verifikasi }}
                                </span>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="skripsi-empty-cell">
                                Belum ada data skripsi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</main>

@endsection