<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Sistem Alat Medis</title>

    <!-- MAZER CSS -->
    <link rel="stylesheet" href="/mazer/assets/compiled/css/app.css">
    <link rel="stylesheet" href="/mazer/assets/compiled/css/app-dark.css">
    <link rel="stylesheet" href="/mazer/assets/extensions/@fortawesome/fontawesome-free/css/all.min.css">

    @stack('styles')
</head>

<body>

    <!-- SIDEBAR -->
    @include('partials.sidebar')

    <!-- MAIN CONTENT -->
    <div id="main" class="layout-navbar">
        <header>
            @include('partials.header')
        </header>

        <div id="main-content">
            @yield('content')

            <footer>
                @include('partials.footer')
            </footer>
        </div>
    </div>

    <!-- MAZER JS -->
    <script src="/mazer/assets/static/js/initTheme.js"></script>
    <script src="/mazer/assets/compiled/js/app.js"></script>
    <script src="/mazer/assets/extensions/jquery/jquery.min.js"></script>

    @stack('scripts')

</body>
</html>
