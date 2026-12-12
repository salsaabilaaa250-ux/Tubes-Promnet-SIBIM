<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Saya | SIBIM</title>

    
@vite([
    'resources/css/mahasiswa.css',
    'resources/css/ProfilMahasiswa.css',
    'resources/js/Mahasiswa.js'
])

</head>
    <body style="background: linear-gradient(rgba(245, 240, 255, 0.45), rgba(245, 240, 255, 0.45)), url('{{ asset('Images/dashboardMahasiswa.jpg') }}') center / cover fixed no-repeat;">
<body>

    {{-- SIDEBAR --}}
    @include('Partials.Mahasiswa.Sidebar')

    {{-- KONTEN PROFIL --}}
    <main class="profil-main">

        <div class="profil-heading">
            <span>AKUN MAHASISWA</span>
            <h1>IDENTITAS MAHASISWA</h1>
            <p>Perbarui informasi kontak dan detail profil akademikmu di sini.</p>
        </div>

        {{-- PESAN BERHASIL --}}
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- PESAN VALIDASI --}}
        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if ($mahasiswa)

            {{-- IDENTITAS MAHASISWA --}}
            <section class="profil-card profil-identity">

                <div class="profil-avatar">
                    {{ strtoupper(substr($mahasiswa->name, 0, 1)) }}
                </div>

                <div>
                    <h2>{{ $mahasiswa->name }}</h2>
                    <p>{{ $mahasiswa->email }}</p>

                    <span class="status-badge">
                        {{ $mahasiswa->status_mahasiswa }}
                    </span>
                </div>

            </section>

            {{-- FORM PROFIL --}}
            <form id="form-profil"
                  action="{{ route('mahasiswa.profil.update') }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- INFORMASI AKADEMIK --}}
                <section class="profil-card">

                    <h3>Informasi Akademik</h3>

                    <p class="section-description">
                        Informasi identitas akademik mahasiswa.
                    </p>

                    <div class="profil-grid">

                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text"
                                   value="{{ $mahasiswa->name }}"
                                   disabled>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email"
                                   value="{{ $mahasiswa->email }}"
                                   disabled>
                        </div>

                        <div class="form-group">
                            <label>NIM</label>
                            <input type="text"
                                   value="{{ $mahasiswa->nim }}"
                                   disabled>
                        </div>

                        <div class="form-group">
                            <label>Program Studi</label>
                            <input type="text"
                                   value="{{ $mahasiswa->program_studi }}"
                                   disabled>
                        </div>

                        <div class="form-group">
                            <label>Angkatan</label>
                            <input type="text"
                                   value="{{ $mahasiswa->angkatan }}"
                                   disabled>
                        </div>

                        <div class="form-group">
                            <label>Status Mahasiswa</label>
                            <input type="text"
                                   value="{{ $mahasiswa->status_mahasiswa }}"
                                   disabled>
                        </div>

                    </div>

                </section>

                {{-- INFORMASI PRIBADI --}}
                <section class="profil-card">

                    <h3>Informasi Pribadi</h3>

                    <p class="section-description">
                        Perbarui nomor HP dan alamat kamu.
                    </p>

                    <div class="profil-grid">

                        <div class="form-group">
                            <label for="no_hp">Nomor HP</label>

                            <input type="text"
                                   id="no_hp"
                                   name="no_hp"
                                   value="{{ old('no_hp', $mahasiswa->no_hp) }}"
                                   placeholder="Masukkan nomor HP">
                        </div>

                        <div class="form-group full-width">
                            <label for="alamat">Alamat</label>

                            <textarea id="alamat"
                                      name="alamat"
                                      rows="4"
                                      placeholder="Masukkan alamat">{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                        </div>

                    </div>

                    {{-- TOMBOL AKSI --}}
                    <div class="profil-actions">

                        <button type="reset" class="btn-reset">
                            Reset
                        </button>

                        <button type="submit" class="btn-save">
                            Simpan Perubahan
                        </button>

                    </div>

                </section>

            </form>

        @else

            {{-- JIKA DATA BELUM TERSEDIA --}}
            <section class="profil-card">

                <h3>Profil Belum Tersedia</h3>

                <p>
                    Silakan hubungi admin untuk melengkapi data mahasiswa.
                </p>

            </section>

        @endif

    </main>

    {{-- FOOTER --}}
    @include('Partials.Mahasiswa.Footer')

</body>
</html>
