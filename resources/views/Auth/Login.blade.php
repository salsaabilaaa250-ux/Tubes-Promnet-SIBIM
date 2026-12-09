<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SIBIM</title>

    @vite('resources/css/Auth.css')
</head>
<body>

    <div class="login-container" style="background: linear-gradient(rgba(20, 15, 65, 0.35), rgba(20, 15, 65, 0.45)), url('{{ asset('Images/BGLogin.jpg') }}') center / cover no-repeat;">

        <!-- LOGO -->
        <div class="brand">
            <div class="brand-icon">S</div>
            <h2>SIBIM</h2>
        </div>

        <!-- DEKORASI -->
        <div class="decoration decoration-one"></div>
        <div class="decoration decoration-two"></div>

        <!-- KARTU LOGIN -->
        <div class="login-box">

            <div class="login-heading">
                <div class="login-icon">✦</div>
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
                        placeholder="Masukkan email Anda"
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
                    Login <span>→</span>
                </button>

            </form>

            <div class="login-note">
                <p>Sistem Informasi Bimbingan Skripsi</p>
            </div>

        </div>

        <div class="page-footer">
            © 2026 SIBIM. All rights reserved.
        </div>

    </div>

</body>
</html>
