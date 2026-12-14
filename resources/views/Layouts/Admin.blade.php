<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin') | SIBIM</title>

    @vite(['resources/css/Admin.css', 'resources/js/app.js'])

    @stack('styles')

    <style>
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            opacity: 0.22;
            pointer-events: none;
            z-index: -1;
        }

        body,
        .app-container,
        .main-content,
        .admin-main,
        .verifikasi-skripsi-main,
        .pengajuan-dosen-main {
            background: transparent !important;
        }
    </style>
</head>

<body>

    @include('Partials.Admin.Sidebar')

    <main class="main-content">
        @yield('content')
    </main>

    @stack('scripts')

</body>
</html>