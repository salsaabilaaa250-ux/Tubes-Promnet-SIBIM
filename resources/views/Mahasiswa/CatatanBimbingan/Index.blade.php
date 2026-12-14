
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Bimbingan | SIBIM</title>

    @vite([
        'resources/css/mahasiswa.css',
        'resources/css/CatatanBimbingan.css',
        'resources/js/Mahasiswa.js'
    ])
</head>

<body style="background: linear-gradient(rgba(245, 240, 255, 0.45), rgba(245, 240, 255, 0.45)), url('{{ asset('Images/dashboardMahasiswa.jpg') }}') center / cover fixed no-repeat;">

    @include('Partials.Mahasiswa.Sidebar')

    <main class="skripsi-main">

        <div class="catatan-header">
            <div>
                <span class="catatan-label">ACADEMIC COMPANION</span>
                <h1>Catatan Bimbingan</h1>
                <p>Baca arahan dosen dan laporkan perkembangan revisi skripsimu.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="catatan-alert success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="catatan-alert error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="catatan-alert error">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="catatan-info">
            <div>
                <span class="catatan-info-icon">📖</span>
                <div>
                    <h3>Riwayat Konsultasi</h3>
                    <p>Hasil konsultasi dan arahan revisi dari dosen pembimbingmu.</p>
                </div>
            </div>

            <span class="catatan-total">
                {{ $catatan->count() }} Catatan
            </span>
        </div>

        <div class="catatan-list">

            @forelse($catatan as $item)

                <div class="catatan-card">

                    <div class="catatan-card-top">
                        <span class="catatan-icon">📝</span>

                        <span class="tindak-lanjut
                            @if($item->status_tindak_lanjut == 'Belum Dikerjakan') status-belum
                            @elseif($item->status_tindak_lanjut == 'Sedang Dikerjakan') status-proses
                            @else status-selesai
                            @endif">
                            {{ $item->status_tindak_lanjut }}
                        </span>
                    </div>

                    <h3>{{ $item->bab_dibahas ?? 'Pembahasan Umum' }}</h3>

                    <div class="catatan-tanggal">
                        📅
                        {{ \Carbon\Carbon::parse($item->tanggal_bimbingan)->format('d F Y') }}
                    </div>

                    {{-- HASIL KONSULTASI --}}
                    <div class="catatan-section">
                        <small>📘 Hasil Konsultasi dari Dosen</small>
                        <p>{{ $item->hasil_bimbingan ?: 'Belum ada hasil konsultasi.' }}</p>
                    </div>

                    {{-- ARAHAN REVISI --}}
                    <div class="catatan-section revisi-box">
                        <small>📌 Arahan Revisi dari Dosen</small>
                        <p>{{ $item->revisi ?: 'Belum ada arahan revisi dari dosen.' }}</p>
                    </div>

                    {{-- HASIL REVISI MAHASISWA --}}
                    <div class="catatan-section">
                        <small>✍️ Hasil Perbaikan Mahasiswa</small>
                        <p>{{ $item->hasil_revisi ?: 'Kamu belum mengirimkan hasil perbaikan.' }}</p>
                    </div>

                    {{-- STATUS PEMERIKSAAN REVISI --}}
                    <div class="catatan-section revisi-box">
                        <small>📋 Status Pemeriksaan Revisi</small>

                        <p>
                            <span class="tindak-lanjut
                                @if($item->status_revisi == 'Disetujui') status-selesai
                                @elseif($item->status_revisi == 'Perlu Perbaikan') status-proses
                                @else status-belum
                                @endif">
                                {{ $item->status_revisi ?? 'Menunggu Pemeriksaan' }}
                            </span>
                        </p>
                    </div>

                    {{-- TANGGAPAN DOSEN --}}
                    <div class="catatan-section">
                        <small>💬 Tanggapan Dosen</small>
                        <p>{{ $item->tanggapan_revisi ?: 'Dosen belum memberikan tanggapan terhadap hasil revisimu.' }}</p>
                    </div>

                    {{-- TOMBOL AKSI --}}
                    <div class="catatan-card-footer">

                        @if($item->status_revisi != 'Disetujui')

                            <a href="{{ route('mahasiswa.catatan-bimbingan.edit', $item->id_catatan) }}"
                               class="btn-edit-catatan">
                                ✏️ {{ $item->hasil_revisi ? 'Perbarui Hasil Revisi' : 'Kirim Hasil Revisi' }}
                            </a>

                        @else

                            <span class="tindak-lanjut status-selesai">
                                ✓ Revisi Telah Disetujui
                            </span>

                        @endif

                    </div>

                </div>

            @empty

                <div class="catatan-empty">
                    <div>📚</div>
                    <h3>Belum Ada Catatan Bimbingan</h3>
                    <p>Catatan konsultasi akan muncul setelah dosen pembimbing mengisinya.</p>
                </div>

            @endforelse

        </div>

    </main>

    @include('Partials.Mahasiswa.Footer')

</body>
</html>
