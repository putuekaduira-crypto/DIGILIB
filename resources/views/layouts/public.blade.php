<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DIGILIB - Perpustakaan Digital')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<header class="navbar">
    <div class="nav-inner">
        <a href="/" class="nav-brand">
            <span class="nav-logo"><i class="bi bi-journal-bookmark-fill"></i></span>
            <span class="nav-title">
                <strong>DIGILIB</strong>
                <small>AKREDITASI A</small>
            </span>
        </a>

        <nav class="nav-menu">
            <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a>
            <a href="/books" class="{{ request()->is('books*') ? 'active' : '' }}">Katalog Buku</a>
            <a href="/categories" class="{{ request()->is('categories*') ? 'active' : '' }}">Kategori</a>
            <a href="/about" class="{{ request()->is('about') ? 'active' : '' }}">Tentang Kami</a>
        </nav>

        <div class="nav-actions">
            <a href="#" class="nav-bell" aria-label="Notifikasi">
                <i class="bi bi-bell"></i><span class="dot"></span>
            </a>
            <span class="nav-sep"></span>
            <a href="/login" class="nav-login">Masuk</a>
            <a href="/register" class="btn-primary">Daftar Sekarang</a>
        </div>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">
        <span>&copy; {{ date('Y') }} DIGILIB - Perpustakaan Digital. Terakreditasi A.</span>
    </div>
</footer>

</body>
</html>
