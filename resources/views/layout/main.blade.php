<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portofolio Luthfi Muhammad Mardiana')</title>
    <link rel="stylesheet" href="{{ asset('demo.css') }}">
    <link rel="stylesheet" href="{{ asset('info.css') }}">
</head>
<body>
    <div class="container">
        <header>
            <h1>Portofolio</h1>
            <nav>
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">Tentang Saya</a>
                <a href="{{ route('hobi') }}">Hobi</a>
                <a href="{{ route('contact') }}">Kontak</a>
                <a href="{{ route('biodata_function') }}">Biodata</a>
            </nav>
        </header>
        <hr>
        <main>
            @yield('content')
        </main>
        <hr style="margin-top: 25px;">
        <footer>
            <p>&copy; Luthfi Muhammad Mardiana</p>
        </footer>
    </div>
</body>
</html>
