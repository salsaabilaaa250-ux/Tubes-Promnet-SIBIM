<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SIBIM</title>

    @vite('resources/css/Auth.css')
</head>
<body>

    <div class="login-container">

        <div class="login-left">
            <div class="brand">
                <div class="brand-icon">S</div>
                <h2>SIBIM</h2>
            </div>

            <div class="welcome-text">
                <span class="subtitle">SISTEM INFORMASI BIMBINGAN SKRIPSI</span>

                <h1>Wujudkan Perjalanan Akademikmu dengan Lebih Mudah.</h1>

                <p>
                    Kelola proses bimbingan skripsi, pantau perkembangan,
                    dan dapatkan informasi persetujuan sidang dalam satu sistem.
                </p>
            </div>

            <div class="left-footer">
                © 2026 SIBIM. Sistem Informasi Bimbingan.
            </div>
        </div>

        <div class="login-right">
            <div class="login-box">

                <div class="login-heading">
                    <h2>Selamat Datang!</h2>
                    <p>Silakan masuk ke akun SIBIM Anda.</p>
                </div>

                <form action="{{ route('login.process') }}" method="POST">

                    @csrf

                    <div class="form-group">
                        <label for="email">Email</label>

                        <input
                            type="text"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                        >
                    </div>

                    @if ($errors->any())
                        <div class="error-message">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="form-options">
                        <label class="remember">
                            <input type="checkbox" name="remember">
                            Ingat saya
                        </label>

                        <a href="#">Lupa password?</a>
                    </div>

                    <button type="submit" class="login-button">
                        Login
                    </button>

                </form>

                <div class="login-note">
                    <p>Belum memiliki akun?</p>
                    <span>Silakan hubungi administrator program studi.</span>
                </div>

            </div>
        </div>

    </div>

</body>
</html>
