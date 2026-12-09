<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | SIBIM</title>

    @vite('resources/css/Mahasiswa.css')
</head>
<body>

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
