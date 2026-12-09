@extends('layouts.mahasiswa')

@section('title', 'Dashboard Mahasiswa')

@section('content')

    <!-- STATISTIK -->
    <div class="cards">

        <div class="card">
            <p>Total Bimbingan</p>
            <h2>12</h2>
        </div>

        <div class="card">
            <p>Bimbingan Disetujui</p>
            <h2>8</h2>
        </div>

        <div class="card">
            <p>Menunggu Verifikasi</p>
            <h2>4</h2>
        </div>

    </div>

    <!-- PROGRESS -->
    <div class="content">

        <h3>Progres Bimbingan Skripsi</h3>

        <div class="progress-info">
            <span>8 dari 12 bimbingan disetujui</span>
            <strong>66,67%</strong>
        </div>

        <div class="progress">
            <div class="progress-bar"></div>
        </div>

    </div>

    <!-- RIWAYAT -->
    <div class="content">

        <h3>Riwayat Bimbingan Terbaru</h3>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Topik Bimbingan</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>1</td>
                    <td>02 Desember 2026</td>
                    <td>Revisi Bab I</td>
                    <td>
                        <span class="status approved">Disetujui</span>
                    </td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>04 Desember 2026</td>
                    <td>Konsultasi Bab II</td>
                    <td>
                        <span class="status pending">Menunggu</span>
                    </td>
                </tr>
            </tbody>
        </table>

    </div>

@endsection