<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DIGILIB - Perpustakaan Digital')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tambahan.css') }}">
    @stack('styles')
</head>
<body>

<!-- ============ NAVBAR ============ -->
<header class="navbar">
    <div class="nav-inner">
        <a href="/" class="nav-brand">
            <span class="nav-logo"><i class="bi bi-journal-bookmark-fill"></i></span>
            <span class="nav-title">
                <strong>DIGILIB</strong>
                <small>DIGITAL</small>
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

            @guest
                <a href="{{ route('login') }}" class="nav-login">Masuk</a>
                <a href="{{ route('register') }}" class="btn-primary">Daftar Sekarang</a>
            @endguest

            @auth
                @php
                    $user       = auth()->user();
                    $namaDepan  = \Illuminate\Support\Str::of($user->name)->explode(' ')->first();
                    $inisial    = strtoupper(mb_substr($user->name, 0, 1));
                    $jumlahFav  = $user->favoriteBooks()->count();
                    $favNav     = $user->favoriteBooks()->latest('favorites.created_at')->take(3)->get();
                @endphp

                <div class="nav-user" id="navUser">
                    <button type="button" class="nav-user-btn" id="navUserBtn" aria-haspopup="true" aria-expanded="false">
                        <span class="avatar">{{ $inisial }}</span>
                        <span class="nav-user-text">
                            <small>Selamat datang,</small>
                            <strong>{{ $namaDepan }}</strong>
                        </span>
                        <i class="bi bi-chevron-down chev"></i>
                    </button>

                    <div class="user-menu" id="userMenu" role="menu">
                        <div class="um-head">
                            <span class="avatar avatar-lg">{{ $inisial }}</span>
                            <div>
                                <strong>{{ $user->name }}</strong>
                                <small>{{ $user->email }}</small>
                            </div>
                        </div>

                        <div class="um-stats">
                            <div><b>{{ $jumlahFav }}</b><span>Buku Favorit</span></div>
                            <div><b>{{ $user->created_at->translatedFormat('M Y') }}</b><span>Bergabung</span></div>
                        </div>

                        <div class="um-section">
                            <div class="um-title">
                                <span><i class="bi bi-heart-fill"></i> Buku favoritmu</span>
                                @if ($jumlahFav > 3)
                                    <a href="{{ route('favorit.index') }}">Lihat semua</a>
                                @endif
                            </div>

                            @forelse ($favNav as $fav)
                                <a href="/books/{{ $fav->id }}" class="um-book">
                                    <img src="{{ $fav->cover_url }}" alt="">
                                    <span>
                                        <strong>{{ $fav->title }}</strong>
                                        <small>{{ $fav->author }}</small>
                                    </span>
                                </a>
                            @empty
                                <p class="um-empty">
                                    Belum ada buku favorit. Tekan ikon <i class="bi bi-bookmark"></i> pada buku untuk menyimpannya di sini.
                                </p>
                            @endforelse
                        </div>

                        <nav class="um-links">
                            <a href="{{ route('favorit.index') }}"><i class="bi bi-bookmark-heart"></i> Daftar Favorit</a>
                            <a href="/riwayat"><i class="bi bi-clock-history"></i> Riwayat Pinjam &amp; Baca</a>
                            <a href="/profil"><i class="bi bi-person-gear"></i> Pengaturan Akun</a>
                        </nav>

                        <form action="{{ route('logout') }}" method="POST" class="um-logout">
                            @csrf
                            <button type="submit"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</header>

@yield('content')

<script>
    // Dropdown akun
    (function () {
        var wrap = document.getElementById('navUser');
        if (!wrap) return;
        var btn = document.getElementById('navUserBtn');
        function toggle(open) {
            wrap.classList.toggle('open', open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            toggle(!wrap.classList.contains('open'));
        });
        document.addEventListener('click', function (e) {
            if (!wrap.contains(e.target)) toggle(false);
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') toggle(false);
        });
    })();

    // Slider buku populer
    (function () {
        var track = document.getElementById('popTrack');
        if (!track) return;
        function step() { return track.clientWidth * 0.8; }
        document.getElementById('popPrev').addEventListener('click', function () {
            track.scrollBy({ left: -step(), behavior: 'smooth' });
        });
        document.getElementById('popNext').addEventListener('click', function () {
            track.scrollBy({ left: step(), behavior: 'smooth' });
        });
    })();
</script>
@stack('scripts')
</body>
</html>
