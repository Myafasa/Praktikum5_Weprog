<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MiniAnimeList')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Bebas+Neue&display=swap" rel="stylesheet">
</head>
<body>

    <header class="navbar">
        <div class="navbar-inner">
            <div class="navbar-brand">
                <span class="brand-icon">▶</span>
                <span class="brand-text">Mini<strong>AnimeList</strong></span>
            </div>
            <nav class="navbar-links">
                <a href="{{ route('anime.index') }}" class="nav-link {{ request()->routeIs('anime.index') ? 'active' : '' }}">Home</a>
                <a href="{{ route('anime.create') }}" class="btn-add-nav">+ Add Anime</a>
            </nav>
        </div>
    </header>

    @yield('content')

    <footer class="site-footer">
        <p>MiniAnimeList &copy; {{ date('Y') }} — Inspired by <a href="https://myanimelist.net" target="_blank">MyAnimeList</a></p>
    </footer>

    @yield('scripts')

</body>
</html>