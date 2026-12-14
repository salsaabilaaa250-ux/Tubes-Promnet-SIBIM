<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Bimbingan | SIBIM</title>

    @vite([
        'resources/css/Dosen.css',
        'resources/css/Dosen/CatatanBimbingan.css'
    ])
</head>

<body>

    @include('Partials.Dosen.Navbar')
    @include('Partials.Dosen.Sidebar')

    <main class="catatan-dosen-main">

        <!-- HEADER -->
        <section class="catatan-dosen-header">

            <div class="catatan-dosen-heading">
                <span class="catatan-dosen-label">ACADEMIC COMPANION</span>

                <h1>Catatan Bimbingan</h1>

                <p>
                    Dokumentasikan konsultasi dan periksa perkembangan revisi mahasiswa.
                </p>
            </div>

            <!-- SUMMARY -->
            <div class="catatan-dosen-summary">

                <div class="summary-icon">📝</div>

                <div>
                    <span>Total Catatan Bimbingan</span>
                    <h2>{{ $catatan->count() }}</h2>
                </div>

            </div>

        </section>

        <!-- ALERT SUCCESS -->
        @if(session('success'))
            <div class="catatan-dosen-alert">
                ✓ {{ session('success') }}
            </div>
        @endif

        <!-- ALERT ERROR -->
        @if($errors->any())
            <div class="catatan-dosen-alert error">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- CONTENT -->
        <section class="catatan-dosen-content">

            <div class="catatan-dosen-content-header">
                <div>
                    <h2>Riwayat Konsultasi Mahasiswa</h2>
                    <p>
                        Kelola hasil konsultasi, arahan revisi, dan pemeriksaan hasil perbaikan mahasiswa.
                    </p>
                </div>
            </div>

            <div class="catatan-dosen-list">

                @forelse($catatan as $item)

                    <div class="catatan-dosen-card">

                        <!-- CARD HEADER -->
                        <div class="catatan-dosen-card-top">

                            <span class="catatan-dosen-icon">📚</span>

                            <span class="catatan-dosen-status
                                @if($item->status_tindak_lanjut == 'Belum Dikerjakan')
                                    status-belum
                                @elseif($item->status_tindak_lanjut == 'Sedang Dikerjakan')
                                    status-proses
                                @else
                                    status-selesai
                                @endif">

                                {{ $item->status_tindak_lanjut }}

                            </span>

                        </div>

                        <!-- TOPIK -->
                        <h3>{{ $item->bab_dibahas ?? 'Pembahasan Umum' }}</h3>

                        <!-- DATA MAHASISWA -->
                        <div class="catatan-dosen-mahasiswa">

                            <div>
                                <small>Nama Mahasiswa</small>
                                <p>{{ $item->nama_mahasiswa }}</p>
                            </div>

                            <div>
                                <small>NIM</small>
                                <p>{{ $item->nim }}</p>
                            </div>

                            <div>
                                <small>Tanggal Bimbingan</small>
                                <p>
                                    {{ \Carbon\Carbon::parse($item->tanggal_bimbingan)->format('d F Y') }}
                                </p>
                            </div>

                        </div>

                        <!-- HASIL KONSULTASI -->
                        <div class="catatan-dosen-section">
                            <small>📘 Hasil Konsultasi</small>
                            <p>
                                {{ $item->hasil_bimbingan ?: 'Belum ada hasil konsultasi.' }}
                            </p>
                        </div>

                        <!-- ARAHAN REVISI -->
                        <div class="catatan-dosen-section revisi">
                            <small>📌 Arahan Revisi Dosen</small>
                            <p>
                                {{ $item->revisi ?: 'Belum ada arahan revisi.' }}
                            </p>
                        </div>

                        <!-- HASIL PERBAIKAN -->
                        <div class="catatan-dosen-section hasil-revisi">
                            <small>📝 Hasil Perbaikan Mahasiswa</small>
                            <p>
                                {{ $item->hasil_revisi ?: 'Mahasiswa belum mengirimkan hasil perbaikan.' }}
                            </p>
                        </div>

                        <!-- STATUS PEMERIKSAAN -->
                        <div class="catatan-dosen-section">
                            <small>🔎 Status Pemeriksaan</small>

                            @if($item->status_verifikasi == 'Disetujui')
                                <p>✅ Disetujui</p>
                            @elseif($item->status_verifikasi == 'Perlu Revisi')
                                <p>⚠️ Perlu Revisi</p>
                            @else
                                <p>⏳ Menunggu</p>
                            @endif
                        </div>

                        <!-- TANGGAPAN DOSEN -->
                        <div class="catatan-dosen-section revisi">
                            <small>💬 Tanggapan Dosen</small>
                            <p>
                                {{ $item->hasil_verifikasi ?? 'Belum ada tanggapan dari dosen.' }}
                            </p>
                        </div>

                        <!-- FORM UPDATE -->
                        <form
                            action="{{ route('dosen.catatan-bimbingan.update', $item->id_catatan) }}"
                            method="POST"
                            class="catatan-dosen-form">

                            @csrf
                            @method('PATCH')

                            <h3>Perbarui Catatan Bimbingan</h3>

                            <label>Hasil Konsultasi</label>
                            <textarea name="hasil_bimbingan" rows="4" required>{{ old('hasil_bimbingan', $item->hasil_bimbingan) }}</textarea>

                            <label>Catatan Revisi / Arahan Dosen</label>
                            <textarea name="revisi" rows="4">{{ old('revisi', $item->revisi) }}</textarea>

                            <label>Status Tindak Lanjut</label>
                            <select name="status_tindak_lanjut" required>

                                <option value="Belum Dikerjakan" {{ $item->status_tindak_lanjut == 'Belum Dikerjakan' ? 'selected' : '' }}>
                                    Belum Dikerjakan
                                </option>

                                <option value="Sedang Dikerjakan" {{ $item->status_tindak_lanjut == 'Sedang Dikerjakan' ? 'selected' : '' }}>
                                    Sedang Dikerjakan
                                </option>

                                <option value="Selesai" {{ $item->status_tindak_lanjut == 'Selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>

                            </select>

                            <div class="form-divider"></div>

                            <h3>Pemeriksaan Hasil Revisi Mahasiswa</h3>

                            <label>Tanggapan Dosen</label>
                            <textarea
                                name="tanggapan_revisi"
                                rows="4"
                                placeholder="Tuliskan tanggapan atau arahan perbaikan lanjutan...">{{ old('tanggapan_revisi', $item->hasil_verifikasi) }}</textarea>

                            <label>Status Pemeriksaan Revisi</label>
                            <select name="status_verifikasi" required>

                                <option value="Menunggu" {{ $item->status_verifikasi == 'Menunggu' ? 'selected' : '' }}>
                                    Menunggu
                                </option>

                                <option value="Perlu Revisi" {{ $item->status_verifikasi == 'Perlu Revisi' ? 'selected' : '' }}>
                                    Perlu Revisi
                                </option>

                                <option value="Disetujui" {{ $item->status_verifikasi == 'Disetujui' ? 'selected' : '' }}>
                                    Disetujui
                                </option>

                            </select>

                            <button type="submit" class="btn-simpan-revisi">
                                Simpan Catatan dan Hasil Pemeriksaan
                            </button>

                        </form>

                    </div>

                @empty

                    <!-- EMPTY STATE -->
                    <div class="catatan-dosen-empty">
                        <div>📭</div>
                        <h3>Belum Ada Catatan Bimbingan</h3>
                        <p>
                            Hasil konsultasi akan muncul setelah terdapat data bimbingan mahasiswa.
                        </p>
                    </div>

                @endforelse

            </div>

        </section>

    </main>

    @include('Partials.Dosen.Footer')

</body>
</html>
