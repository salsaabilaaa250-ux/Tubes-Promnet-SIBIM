<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | SIBIM</title>

    @vite([
    'resources/css/Mahasiswa.css',
    'resources/js/Mahasiswa.js'
])
</head>
    <body style="background: linear-gradient(rgba(245, 240, 255, 0.45), rgba(245, 240, 255, 0.45)), url('{{ asset('Images/dashboardMahasiswa.jpg') }}') center / cover fixed no-repeat;">
    <div class="app-container">

        @include('partials.mahasiswa.sidebar')

        <main class="main-content">

            @include('partials.mahasiswa.navbar')

            @yield('content')

            @include('partials.mahasiswa.footer')

        </main>

    </div>

</body>
</html>
