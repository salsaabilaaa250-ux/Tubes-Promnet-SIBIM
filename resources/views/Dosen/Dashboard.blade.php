
@extends('layouts.dosen')

@section('content')
    {{-- JUDUL HALAMAN --}}
    <div class="page-heading">
        <div>
            <div class="welcome-label">
                <span class="live-dot"></span> PORTAL DOSEN PEMBIMBING
            </div>

            <h1>
                Selamat Datang,
                <span>{{ Auth::user()->name ?? 'Bapak/Ibu Dosen' }}!</span>
            </h1>

        </div>

        <div class="heading-decoration">
            <div class="heading-orb"></div>
            <div class="heading-orb second-orb"></div>
        </div>
    </div>

    {{-- 4 KARTU STATISTIK --}}
    <div class="stats-grid">

        <div class="stat-card stat-purple">
            <div class="stat-top">
                <div class="stat-icon">👨‍🎓</div>
                <span class="stat-label">MAHASISWA AKTIF</span>
            </div>

            <h2>{{ $totalMahasiswa ?? 0 }}</h2>
            <p>Total Mahasiswa Bimbingan</p>

            <div class="stat-bottom">
                <span>Semester Ganjil 2026</span>
                <span>→</span>
            </div>
        </div>

        <div class="stat-card stat-orange">
            <div class="stat-top">
                <div class="stat-icon">⏳</div>
                <span class="stat-label">PERLU TINDAKAN</span>
            </div>

            <h2>{{ $totalMenunggu ?? 0 }}</h2>
            <p>Menunggu Verifikasi</p>

            <div class="stat-bottom">
                <span>Segera tinjau jadwal</span>
                <span>→</span>
            </div>
        </div>

        <div class="stat-card stat-green">
            <div class="stat-top">
                <div class="stat-icon">✅</div>
                <span class="stat-label">TERJADWAL</span>
            </div>

            <h2>{{ $totalDisetujui ?? 0 }}</h2>
            <p>Bimbingan Disetujui</p>

            <div class="stat-bottom">
                <span>Siap sesi konsultasi</span>
                <span>→</span>
            </div>
        </div>

        <div class="stat-card stat-blue">
            <div class="stat-top">
                <div class="stat-icon">📝</div>
                <span class="stat-label">EVALUASI</span>
            </div>

            <h2>{{ $totalCatatan ?? 0 }}</h2>
            <p>Catatan Bimbingan Dibuat</p>

            <div class="stat-bottom">
                <span>Rekam jejak tersimpan</span>
                <span>→</span>
            </div>
        </div>

    </div>

    {{-- PENGAJUAN BIMBINGAN --}}
    <div class="dashboard-grid">

        <div class="content-card">

            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">ANTREAN TERBARU</span>
                    <h2>Pengajuan Bimbingan</h2>
                    <p>
                        Daftar pengajuan bimbingan terbaru dari mahasiswa.
                    </p>
                </div>

                <a href="{{ url('/dosen/pengajuan') }}" class="view-all">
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
                        @forelse($pengajuanTerbaru ?? [] as $index => $item)

                            @php
                                $colors = ['avatar-purple', 'avatar-orange', 'avatar-blue'];
                                $avatarClass = $colors[$index % count($colors)];

                                $namaMhs = $item->mahasiswa->name ?? $item->user->name ?? 'Mahasiswa';
                                $nimMhs = $item->mahasiswa->nim ?? $item->user->nim ?? '-';
                                $status = strtolower($item->status ?? 'menunggu');
                            @endphp

                            <tr>
                                <td>
                                    <div class="student-cell">

                                        <div class="student-avatar {{ $avatarClass }}">
                                            {{ strtoupper(substr($namaMhs, 0, 1)) }}
                                        </div>

                                        <div>
                                            <strong>{{ $namaMhs }}</strong>
                                            <span>{{ $nimMhs }}</span>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    {{ $item->topik ?? $item->judul_bimbingan ?? '-' }}
                                </td>

                                <td>
                                    {{ isset($item->tanggal_bimbingan) ? \Carbon\Carbon::parse($item->tanggal_bimbingan)->translatedFormat('d M Y') : '-' }}
                                </td>

                                <td>
                                    @if($status === 'disetujui' || $status === 'selesai')
                                        <span class="status approved">
                                            ● {{ ucfirst($item->status) }}
                                        </span>
                                    @else
                                        <span class="status pending">
                                            ● {{ ucfirst($item->status ?? 'Menunggu') }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ url('/dosen/verifikasi') }}" class="action-button">
                                        {{ $status === 'menunggu' ? 'Periksa →' : 'Detail →' }}
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5"
                                    style="text-align: center; padding: 28px; color: #9292a9;">
                                    Belum ada pengajuan bimbingan terbaru.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>

    {{-- INFORMATION BANNER BAWAH --}}
    <div class="information-banner">

        <div class="information-symbol">📢</div>

        <div>
            <span>INFORMASI AKADEMIK</span>

            <h2>
                Silakan periksa pengajuan bimbingan mahasiswa secara berkala
            </h2>

            <p>
                Verifikasi jadwal tepat waktu membantu mahasiswa menjaga
                target penyelesaian skripsi semester ini.
            </p>
        </div>

        <div class="information-decoration">SIBIM</div>

    </div>
@endsection
