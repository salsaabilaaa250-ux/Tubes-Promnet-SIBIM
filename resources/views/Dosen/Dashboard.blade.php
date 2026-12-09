@extends('layouts.dosen')

@section('title', 'Dashboard Dosen')

@section('content')

    <!-- JUDUL HALAMAN -->
    <section class="page-heading">
        <div>
            <h1>Dashboard Dosen</h1>
            <p>Selamat datang! Berikut informasi bimbingan mahasiswa Anda.</p>
        </div>
    </section>

    <!-- PENGAJUAN BIMBINGAN -->
    <section class="content-card submissions-card">

        <div class="section-heading">
            <div>
                <h2>Pengajuan Bimbingan</h2>
                <p>Daftar pengajuan bimbingan terbaru dari mahasiswa.</p>
            </div>

            <a href="#" class="view-all">
                Lihat Semua →
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>MAHASISWA</th>
                        <th>TOPIK BIMBINGAN</th>
                        <th>TANGGAL</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>
                            <div class="student-cell">
                                <div class="student-avatar avatar-purple">
                                    A
                                </div>
                                <div>
                                    <strong>Mahasiswa A</strong>
                                    <span>2210001</span>
                                </div>
                            </div>
                        </td>

                        <td>Revisi Bab I</td>
                        <td>02 Des 2026</td>

                        <td>
                            <span class="status pending">
                                ● Menunggu
                            </span>
                        </td>

                        <td>
                            <a href="#" class="action-button">
                                Periksa →
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <div class="student-cell">
                                <div class="student-avatar avatar-orange">
                                    B
                                </div>
                                <div>
                                    <strong>Mahasiswa B</strong>
                                    <span>2210002</span>
                                </div>
                            </div>
                        </td>

                        <td>Konsultasi Bab II</td>
                        <td>04 Des 2026</td>

                        <td>
                            <span class="status approved">
                                ● Disetujui
                            </span>
                        </td>

                        <td>
                            <a href="#" class="action-button">
                                Detail →
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <div class="student-cell">
                                <div class="student-avatar avatar-blue">
                                    C
                                </div>
                                <div>
                                    <strong>Mahasiswa C</strong>
                                    <span>2210003</span>
                                </div>
                            </div>
                        </td>

                        <td>Revisi Metodologi</td>
                        <td>05 Des 2026</td>

                        <td>
                            <span class="status pending">
                                ● Menunggu
                            </span>
                        </td>

                        <td>
                            <a href="#" class="action-button">
                                Periksa →
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </section>

    <!-- INFORMASI -->
    <section class="content-card">
        <div class="section-heading">
            <div>
                <h2>Informasi</h2>
                <p>
                    Silakan periksa pengajuan bimbingan mahasiswa
                    secara berkala agar proses bimbingan berjalan lancar.
                </p>
            </div>
        </div>
    </section>

@endsection
