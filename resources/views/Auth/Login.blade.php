<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SIBIM</title>
    <link rel="stylesheet" href="{{ asset('css/Auth.css') }}">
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
                <span class="subtitle">SISTEM INFORMASI BIMBINGAN</span>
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

                <form onsubmit="return false;">

                    <div class="form-group">
                        <label for="identity">Email / NIM / NIP</label>
                        <input
                            type="text"
                            id="identity"
                            placeholder="Masukkan email, NIM, atau NIP"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            placeholder="Masukkan password"
                            required
                        >
                    </div>

                    <div class="form-options">
                        <label class="remember">
                            <input type="checkbox">
                            Ingat saya
                        </label>

                        <a href="#">Lupa password?</a>
                    </div>

                    <button type="button" class="login-button">
                        Masuk ke Akun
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
