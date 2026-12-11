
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

        <div class="catatan-dosen-header">
            <div>
                <span class="catatan-dosen-label">ACADEMIC COMPANION</span>
                <h1>Catatan Bimbingan</h1>
                <p>Pantau hasil konsultasi dan berikan arahan revisi kepada mahasiswa.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="catatan-dosen-alert">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="catatan-dosen-alert error">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="catatan-dosen-summary">
            <div class="summary-icon">📝</div>
            <div>
                <span>Total Catatan Bimbingan</span>
                <h2>{{ $catatan->count() }}</h2>
            </div>
        </div>

        <div class="catatan-dosen-content">

            <div class="catatan-dosen-content-header">
                <div>
                    <h2>Riwayat Konsultasi Mahasiswa</h2>
                    <p>Catatan hasil bimbingan dari mahasiswa yang kamu bimbing.</p>
                </div>
            </div>

            <div class="catatan-dosen-list">

                @forelse($catatan as $item)

                    <div class="catatan-dosen-card">

                        <div class="catatan-dosen-card-top">
                            <span class="catatan-dosen-icon">📚</span>

                            <span class="catatan-dosen-status
                                @if($item->status_tindak_lanjut == 'Belum Dikerjakan') status-belum
                                @elseif($item->status_tindak_lanjut == 'Sedang Dikerjakan') status-proses
                                @else status-selesai
                                @endif">
                                {{ $item->status_tindak_lanjut }}
                            </span>
                        </div>

                        <h3>{{ $item->bab_dibahas ?? 'Pembahasan Umum' }}</h3>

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

                        <div class="catatan-dosen-section">
                            <small>Hasil Bimbingan Mahasiswa</small>
                            <p>{{ $item->hasil_bimbingan }}</p>
                        </div>

                        <div class="catatan-dosen-section revisi">
                            <small>Catatan Revisi / Arahan Dosen</small>
                            <p>{{ $item->revisi ?: 'Belum ada catatan revisi.' }}</p>
                        </div>

                        <form
                            action="{{ route('dosen.catatan-bimbingan.update', $item->id_catatan) }}"
                            method="POST"
                            class="catatan-dosen-form">

                            @csrf
                            @method('PATCH')

                            <label>Berikan Catatan Revisi</label>

                            <textarea
                                name="revisi"
                                rows="4"
                                placeholder="Tuliskan arahan atau revisi untuk mahasiswa...">{{ $item->revisi }}</textarea>

                            <label>Status Tindak Lanjut</label>

                            <select name="status_tindak_lanjut" required>
                                <option value="Belum Dikerjakan"
                                    {{ $item->status_tindak_lanjut == 'Belum Dikerjakan' ? 'selected' : '' }}>
                                    Belum Dikerjakan
                                </option>

                                <option value="Sedang Dikerjakan"
                                    {{ $item->status_tindak_lanjut == 'Sedang Dikerjakan' ? 'selected' : '' }}>
                                    Sedang Dikerjakan
                                </option>

                                <option value="Selesai"
                                    {{ $item->status_tindak_lanjut == 'Selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>
                            </select>

                            <button type="submit" class="btn-simpan-revisi">
                                Simpan Catatan
                            </button>

                        </form>

                    </div>

                @empty

                    <div class="catatan-dosen-empty">
                        <div>📭</div>
                        <h3>Belum Ada Catatan Bimbingan</h3>
                        <p>Catatan mahasiswa bimbingan akan muncul di halaman ini.</p>
                    </div>

                @endforelse

            </div>
        </div>

    </main>

    @include('Partials.Dosen.Footer')

</body>
</html>
