<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | SIBIM</title>

    <script src="https://unpkg.com/lucide@latest"></script>

    @vite([
        'resources/css/Dosen.css',
        'resources/js/Dosen.js'
    ])

    @stack('styles')
</head>
<body>

    <div class="app-container">

        @include('partials.dosen.sidebar')

        <main class="main-content">

            @include('partials.dosen.navbar')

            @yield('content')

            @include('partials.dosen.footer')

        </main>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) lucide.createIcons();
        });
    </script>
</body>
</html>