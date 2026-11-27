#!/usr/bin/env bash
# DIGILIB installer - jalankan dari ROOT project Laravel:  bash install.sh
set -e

if [ ! -f artisan ]; then
  echo "Jalankan script ini dari folder root project Laravel (yang ada file 'artisan')."; exit 1
fi

# Backup beranda lama jika ada
for f in resources/views/beranda.blade.php resources/views/layouts/app.blade.php; do
  [ -f "$f" ] && cp "$f" "$f.bak" && echo "Backup: $f.bak"
done

mkdir -p resources/views/layouts resources/views/auth public/css app/Http/Controllers routes database/migrations

echo 'Menulis resources/views/layouts/app.blade.php'
cat > resources/views/layouts/app.blade.php <<'DIGILIB_EOF'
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
DIGILIB_EOF

echo 'Menulis resources/views/beranda.blade.php'
cat > resources/views/beranda.blade.php <<'DIGILIB_EOF'
@extends('layouts.app')

@section('content')

@php $favoritIds = $favoritIds ?? []; @endphp

<!-- ============ HERO ============ -->
<section class="hero">
    <div class="container hero-grid">

        <!-- Kiri -->
        <div class="hero-left">
            <span class="hero-badge">
                <i class="bi bi-patch-check-fill"></i>
                Sistem Perpustakaan Digital
            </span>

            <h1 class="hero-title">
                Akses Ribuan Koleksi Buku &amp;<br>
                Jurnal Ilmiah <span>Tanpa Batas</span>
            </h1>

            <p class="hero-desc">
                DIGILIB adalah platform perpustakaan digital berbasis website yang
                menyediakan berbagai koleksi buku dan jurnal ilmiah. Pengguna dapat
                mencari, membaca, dan mengakses sumber pengetahuan dengan mudah dan
                praktis.
            </p>

            <form action="/books" method="GET" class="search-box">
                <label class="search-select">
                    <i class="bi bi-boxes"></i>
                    <select name="category">
                        <option value="">Semua Kategori</option>
                        @foreach ($semuaKategori as $kat)
                            <option value="{{ $kat->id }}">{{ $kat->name }}</option>
                        @endforeach
                    </select>
                    <i class="bi bi-chevron-down chev"></i>
                </label>

                <span class="search-sep"></span>

                <div class="search-input">
                    <i class="bi bi-search"></i>
                    <input type="text" name="q" placeholder="Ketik judul buku, nama penulis, ISBN, atau topik...">
                </div>

                <button type="submit" class="btn-search">
                    Cari Buku <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <div class="topics">
                <span class="topics-label">Topik Populer:</span>
                @foreach ($topikPopuler as $topik)
                    <a href="/books?q={{ urlencode($topik) }}">{{ $topik }}</a>
                @endforeach
            </div>
        </div>

        <!-- Kanan -->
        <aside class="hero-right">
            <div class="stat-card">
                <span class="stat-icon"><i class="bi bi-book-half"></i></span>
                <div>
                    <div class="stat-num">{{ number_format($totalBuku, 0, ',', '.') }}</div>
                    <div class="stat-label">Koleksi Books</div>
                </div>
            </div>

            <div class="stat-card">
                <span class="stat-icon"><i class="bi bi-people-fill"></i></span>
                <div>
                    <div class="stat-num">{{ number_format($totalAnggota, 0, ',', '.') }}</div>
                    <div class="stat-label">Anggota Aktif</div>
                </div>
            </div>

            <div class="stat-card">
                <span class="stat-icon"><i class="bi bi-cloud-arrow-down-fill"></i></span>
                <div>
                    <div class="stat-num">24/7</div>
                    <div class="stat-label">Akses Repositori Digital Penuh</div>
                </div>
            </div>
        </aside>

    </div>
</section>

<!-- ============ KATEGORI ============ -->
<section class="categories">
    <div class="container">
        <div class="cat-head">
            <div>
                <span class="eyebrow">Eksplorasi Bidang Ilmu</span>
                <h2>Kategori Pustaka Populer</h2>
            </div>
            <a href="/categories" class="link-all">Lihat Semua Kategori <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="cat-grid">
            @forelse ($kategoriPopuler as $kat)
                <article class="cat-card">
                    <span class="cat-icon"><i class="bi {{ $kat->icon ?? 'bi-journal-text' }}"></i></span>
                    <h3>{{ $kat->name }}</h3>
                    <p>{{ $kat->description ?? 'Jelajahi koleksi buku dan jurnal pada kategori ini.' }}</p>
                    <div class="cat-foot">
                        <span>{{ number_format($kat->books_count, 0, ',', '.') }} Koleksi</span>
                        @if ($kat->books_count > 0)
                            <a href="/books?category={{ $kat->id }}">Jelajahi <i class="bi bi-chevron-right"></i></a>
                        @else
                            <span class="cat-empty">Segera hadir</span>
                        @endif
                    </div>
                </article>
            @empty
                <p style="grid-column: 1 / -1; color: var(--text-muted);">Belum ada kategori. Tambahkan kategori di database.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- ============ BUKU POPULER ============ -->
<section class="popular">
    <div class="container">
        <div class="sec-head">
            <div>
                <span class="eyebrow">Paling Sering Dipinjam</span>
                <h2>Koleksi Buku Populer</h2>
            </div>
            <div class="sec-tools">
                <span>Disortir berdasarkan peminjaman terbanyak</span>
                <button type="button" class="sq-btn" id="popPrev" aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
                <button type="button" class="sq-btn" id="popNext" aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></button>
            </div>
        </div>

        <div class="pop-track" id="popTrack">
            @forelse ($bukuPopuler as $b)
                <article class="book-card">
                    <div class="book-cover">
                        <img src="{{ $b->cover_url }}" alt="Sampul {{ $b->title }}" loading="lazy">
                        @if ($b->is_ebook)
                            <span class="pill pill-ebook"><i class="bi bi-circle-fill"></i> E-Book</span>
                        @else
                            <span class="pill pill-ok"><i class="bi bi-circle-fill"></i> Tersedia</span>
                        @endif
                    </div>

                    <div class="book-meta">
                        <span class="tag">{{ $b->category->name ?? 'Umum' }}</span>
                        <span class="rate"><i class="bi bi-star-fill"></i> {{ number_format($b->rating ?? 0, 1) }} <em>({{ $b->rating_count ?? 0 }})</em></span>
                    </div>
                    <h3 class="book-title">{{ $b->title }}</h3>
                    <p class="book-author">{{ $b->author }}</p>

                    <div class="book-actions">
                        <a href="/books/{{ $b->id }}" class="btn-ghost">Detail</a>
                        @auth
                            <a href="/books/{{ $b->id }}/baca" class="btn-dark">Pinjam/Baca</a>
                        @else
                            <a href="{{ route('login') }}" class="btn-dark">Pinjam/Baca</a>
                        @endauth
                    </div>
                </article>
            @empty
                <p class="empty-note">Belum ada buku populer.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- ============ BUKU & JURNAL TERBARU ============ -->
<section class="latest">
    <div class="container">
        <div class="sec-head sec-head-top">
            <div>
                <span class="chip-badge"><i class="bi bi-patch-check-fill"></i> Rilisan 2024 - 2025</span>
                <h2>Koleksi Buku &amp; Jurnal Terbaru</h2>
            </div>
            <p class="sec-note">Pemutakhiran kurasi literatur digital berkala untuk mendukung riset mutakhir dan persiapan skripsi/tesis akademik.</p>
        </div>

        <div class="latest-grid">
            @forelse ($bukuTerbaru as $b)
                <article class="latest-card">
                    <img src="{{ $b->cover_url }}" alt="Sampul {{ $b->title }}" loading="lazy">
                    <div class="latest-body">
                        <div class="latest-tags">
                            <span class="tag-new">BARU</span>
                            <span class="tag-file">{{ strtoupper($b->format ?? 'PDF') }} &bull; {{ $b->pages ?? '-' }} Hal</span>
                        </div>
                        <h3>{{ $b->title }}</h3>
                        <p>{{ $b->author }}</p>
                        <a href="/books/{{ $b->id }}/unduh" class="dl"><i class="bi bi-download"></i> Bebas Unduh</a>
                    </div>

                    @auth
                        <form action="{{ route('favorit.toggle', $b->id) }}" method="POST" class="fav-form">
                            @csrf
                            <button type="submit" class="fav-btn {{ in_array($b->id, $favoritIds) ? 'on' : '' }}"
                                    aria-label="Simpan ke favorit" title="Simpan ke favorit">
                                <i class="bi {{ in_array($b->id, $favoritIds) ? 'bi-bookmark-heart-fill' : 'bi-bookmark' }}"></i>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="fav-btn" aria-label="Masuk untuk menyimpan" title="Masuk untuk menyimpan">
                            <i class="bi bi-bookmark"></i>
                        </a>
                    @endauth
                </article>
            @empty
                <p class="empty-note">Belum ada rilisan terbaru.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- ============ CTA (hanya untuk tamu) ============ -->
@guest
<section class="cta-wrap">
    <div class="container">
        <div class="cta">
            <div class="cta-left">
                <span class="cta-pill"><i class="bi bi-shield-check"></i> Keanggotaan Pustaka Digital Bebas Biaya</span>
                <h2>Mulai Jelajahi Dunia Pengetahuan Hari Ini</h2>
                <p>Daftarkan akun perpustakaan digital Anda sekarang untuk menikmati fasilitas e-reader interaktif, pinjaman berkala tanpa denda harian, dan unduhan dokumen riset resmi.</p>
                <ul class="cta-checks">
                    <li><i class="bi bi-check-circle-fill"></i> Akses PDF Gratis &amp; Legal</li>
                    <li><i class="bi bi-check-circle-fill"></i> Bookmark &amp; Riwayat Baca</li>
                    <li><i class="bi bi-check-circle-fill"></i> Mode Baca Offline di Web</li>
                </ul>
            </div>
            <div class="cta-right">
                <a href="{{ route('register') }}" class="cta-btn-white">Buat Akun Anggota Gratis</a>
                <a href="/panduan" class="cta-btn-line">Panduan Peminjaman Mandiri</a>
            </div>
        </div>
    </div>
</section>
@endguest

@endsection
DIGILIB_EOF

echo 'Menulis resources/views/layouts/auth.blade.php'
cat > resources/views/layouts/auth.blade.php <<'DIGILIB_EOF'
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - DIGILIB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tambahan.css') }}">
</head>
<body class="auth-body">

<main class="auth">
    <!-- Panel kiri -->
    <aside class="auth-side">
        <a href="/" class="nav-brand auth-brand">
            <span class="nav-logo"><i class="bi bi-journal-bookmark-fill"></i></span>
            <span class="nav-title"><strong>DIGILIB</strong><small>DIGITAL</small></span>
        </a>

        <div class="auth-side-body">
            <h2>@yield('side_title')</h2>
            <p>@yield('side_desc')</p>

            <ul class="auth-points">
                <li><i class="bi bi-book-half"></i> Ribuan buku &amp; jurnal ilmiah dalam satu tempat</li>
                <li><i class="bi bi-bookmark-heart"></i> Simpan buku favorit dan lanjutkan bacaanmu</li>
                <li><i class="bi bi-cloud-arrow-down"></i> Unduh dokumen riset kapan saja, 24/7</li>
            </ul>
        </div>

        <small class="auth-copy">&copy; {{ date('Y') }} DIGILIB. Perpustakaan Digital.</small>
    </aside>

    <!-- Panel kanan -->
    <section class="auth-main">
        <div class="auth-card">
            <a href="/" class="auth-back"><i class="bi bi-arrow-left"></i> Kembali ke beranda</a>
            @yield('form')
        </div>
    </section>
</main>

<script>
    document.querySelectorAll('[data-toggle-pass]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.togglePass);
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });
</script>
</body>
</html>
DIGILIB_EOF

echo 'Menulis resources/views/auth/login.blade.php'
cat > resources/views/auth/login.blade.php <<'DIGILIB_EOF'
@extends('layouts.auth')

@section('title', 'Masuk')
@section('side_title', 'Selamat datang kembali')
@section('side_desc', 'Masuk untuk melanjutkan bacaanmu, membuka buku favorit, dan melihat riwayat peminjaman.')

@section('form')
    <h1>Masuk ke akun</h1>
    <p class="auth-sub">Belum punya akun? <a href="{{ route('register') }}">Daftar gratis</a></p>

    @if (session('status'))
        <div class="alert alert-ok"><i class="bi bi-check-circle-fill"></i> {{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-err"><i class="bi bi-exclamation-circle-fill"></i> {{ $errors->first() }}</div>
    @endif

    <form action="{{ route('login.proses') }}" method="POST" class="auth-form" novalidate>
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <div class="input-wrap">
                <i class="bi bi-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       placeholder="nama@email.com" autocomplete="email" required autofocus>
            </div>
        </div>

        <div class="field">
            <label for="password">Kata sandi</label>
            <div class="input-wrap">
                <i class="bi bi-lock"></i>
                <input type="password" id="password" name="password"
                       placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                <button type="button" class="eye" data-toggle-pass="password" aria-label="Tampilkan kata sandi">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <label class="check">
            <input type="checkbox" name="remember" value="1">
            <span>Ingat saya di perangkat ini</span>
        </label>

        <button type="submit" class="btn-auth">Masuk</button>
    </form>
@endsection
DIGILIB_EOF

echo 'Menulis resources/views/auth/register.blade.php'
cat > resources/views/auth/register.blade.php <<'DIGILIB_EOF'
@extends('layouts.auth')

@section('title', 'Daftar')
@section('side_title', 'Bergabung dengan DIGILIB')
@section('side_desc', 'Buat akun anggota gratis untuk mengakses e-reader, menyimpan favorit, dan mengunduh dokumen riset.')

@section('form')
    <h1>Buat akun anggota</h1>
    <p class="auth-sub">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>

    @if ($errors->any())
        <div class="alert alert-err">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form action="{{ route('register.proses') }}" method="POST" class="auth-form" novalidate>
        @csrf

        <div class="field">
            <label for="name">Nama lengkap</label>
            <div class="input-wrap">
                <i class="bi bi-person"></i>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       placeholder="Nama sesuai identitas" autocomplete="name" required autofocus>
            </div>
        </div>

        <div class="field">
            <label for="email">Email</label>
            <div class="input-wrap">
                <i class="bi bi-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       placeholder="nama@email.com" autocomplete="email" required>
            </div>
        </div>

        <div class="field-row">
            <div class="field">
                <label for="password">Kata sandi</label>
                <div class="input-wrap">
                    <i class="bi bi-lock"></i>
                    <input type="password" id="password" name="password"
                           placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                    <button type="button" class="eye" data-toggle-pass="password" aria-label="Tampilkan kata sandi">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="field">
                <label for="password_confirmation">Ulangi kata sandi</label>
                <div class="input-wrap">
                    <i class="bi bi-lock-fill"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           placeholder="Ketik ulang" autocomplete="new-password" required>
                    <button type="button" class="eye" data-toggle-pass="password_confirmation" aria-label="Tampilkan kata sandi">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
        </div>

        <label class="check">
            <input type="checkbox" name="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
            <span>Saya setuju dengan ketentuan penggunaan perpustakaan digital.</span>
        </label>

        <button type="submit" class="btn-auth">Buat Akun Gratis</button>
    </form>
@endsection
DIGILIB_EOF

echo 'Menulis public/css/tambahan.css'
cat > public/css/tambahan.css <<'DIGILIB_EOF'
/* =========================================================
   DIGILIB - CSS tambahan (muat SETELAH css/style.css)
   ========================================================= */
:root {
    --dl-navy: #12214a;
    --dl-blue: #2347c9;
    --dl-blue-soft: #e8edff;
    --dl-bg: #f7f9fc;
    --dl-border: #e6eaf2;
    --dl-muted: #64718a;
    --dl-text: #0f1b3d;
    --dl-green: #16a34a;
    --dl-red: #dc2626;
}

/* ---------- Pembungkus section ---------- */
.popular, .latest { padding: 56px 0 0; }
.latest { padding-bottom: 56px; border-top: 1px solid var(--dl-border); margin-top: 56px; }
.popular .container, .latest .container, .cta-wrap .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

.sec-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 24px; margin-bottom: 24px; }
.sec-head h2 { margin: 4px 0 0; font-size: 24px; font-weight: 800; color: var(--dl-text); }
.sec-head .eyebrow { font-size: 11px; font-weight: 600; letter-spacing: .04em; color: var(--dl-blue); text-transform: uppercase; }
.sec-tools { display: flex; align-items: center; gap: 8px; font-size: 12px; color: var(--dl-muted); }
.sec-tools span { margin-right: 8px; }
.sec-note { max-width: 420px; margin: 0; font-size: 12px; line-height: 1.6; color: var(--dl-muted); }
.sec-head-top { align-items: flex-start; }
.empty-note { color: var(--dl-muted); font-size: 14px; }

.sq-btn {
    width: 36px; height: 36px; border-radius: 8px; background: #fff;
    border: 1px solid var(--dl-border); color: var(--dl-text); cursor: pointer;
    display: inline-grid; place-items: center; transition: background .15s;
}
.sq-btn:hover { background: var(--dl-bg); }

.chip-badge {
    display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px;
    background: var(--dl-blue-soft); color: var(--dl-blue);
    border-radius: 6px; font-size: 11px; font-weight: 700; margin-bottom: 8px;
}

/* ---------- Buku populer ---------- */
.pop-track {
    display: grid; grid-auto-flow: column; grid-auto-columns: calc((100% - 60px) / 4);
    gap: 20px; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; padding: 2px;
}
.pop-track::-webkit-scrollbar { display: none; }

.book-card {
    scroll-snap-align: start; background: #fff; border: 1px solid var(--dl-border);
    border-radius: 14px; padding: 10px 10px 14px; box-shadow: 0 1px 3px rgba(15, 27, 61, .05);
}
.book-cover { position: relative; border-radius: 10px; overflow: hidden; background: #eef1f7; aspect-ratio: 4 / 4.8; }
.book-cover img { width: 100%; height: 100%; object-fit: cover; display: block; }

.pill {
    position: absolute; top: 8px; right: 8px; display: inline-flex; align-items: center; gap: 5px;
    padding: 3px 9px; font-size: 10px; font-weight: 600; border-radius: 999px; background: #fff;
}
.pill i { font-size: 5px; }
.pill-ok { color: var(--dl-green); background: #e8f8ee; }
.pill-ebook { color: var(--dl-blue); background: var(--dl-blue-soft); }

.book-meta { display: flex; align-items: center; gap: 8px; margin: 12px 4px 6px; }
.tag { padding: 2px 8px; background: var(--dl-blue-soft); color: var(--dl-blue); font-size: 10px; font-weight: 600; border-radius: 5px; }
.rate { font-size: 11px; font-weight: 700; color: var(--dl-text); }
.rate i { color: #f5a623; font-size: 10px; }
.rate em { font-style: normal; font-weight: 400; color: var(--dl-muted); }
.book-title { margin: 0 4px; font-size: 14px; font-weight: 700; line-height: 1.35; color: var(--dl-text); min-height: 38px; }
.book-author { margin: 4px 4px 12px; font-size: 11px; color: var(--dl-muted); }

.book-actions { display: grid; grid-template-columns: 1fr 1.25fr; gap: 8px; padding: 12px 4px 0; border-top: 1px solid var(--dl-border); }
.btn-ghost, .btn-dark {
    display: grid; place-items: center; height: 32px; border-radius: 7px; font-size: 11px;
    font-weight: 600; text-decoration: none; transition: filter .15s, background .15s;
}
.btn-ghost { border: 1px solid var(--dl-border); color: var(--dl-text); background: #fff; }
.btn-ghost:hover { background: var(--dl-bg); }
.btn-dark { background: var(--dl-navy); color: #fff; }
.btn-dark:hover { filter: brightness(1.15); }

/* ---------- Buku terbaru ---------- */
.latest-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
.latest-card {
    position: relative; display: flex; gap: 14px; align-items: center; padding: 12px 14px;
    background: #fff; border: 1px solid var(--dl-border); border-radius: 14px;
    box-shadow: 0 1px 3px rgba(15, 27, 61, .05);
}
.latest-card > img { width: 56px; height: 76px; object-fit: cover; border-radius: 4px; flex: none; background: #eef1f7; }
.latest-body { min-width: 0; flex: 1; }
.latest-tags { display: flex; gap: 6px; margin-bottom: 5px; }
.tag-new { padding: 1px 7px; font-size: 9px; font-weight: 700; color: var(--dl-red); background: #fde8e8; border-radius: 4px; }
.tag-file { padding: 1px 7px; font-size: 9px; font-weight: 600; color: var(--dl-muted); background: #eef1f7; border-radius: 4px; }
.latest-body h3 { margin: 0; font-size: 14px; font-weight: 700; color: var(--dl-text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.latest-body p { margin: 2px 0 8px; font-size: 11px; color: var(--dl-muted); }
.latest-body .dl { font-size: 10px; font-weight: 700; color: var(--dl-blue); text-decoration: none; display: inline-flex; gap: 5px; align-items: center; }

.fav-form { align-self: flex-end; margin: 0; }
.fav-btn {
    background: none; border: 0; cursor: pointer; color: var(--dl-muted); font-size: 14px;
    padding: 6px; border-radius: 6px; display: inline-grid; place-items: center; text-decoration: none;
}
.fav-btn:hover { background: var(--dl-bg); color: var(--dl-blue); }
.fav-btn.on { color: #e11d48; }

/* ---------- CTA ---------- */
.cta-wrap { padding: 0 0 64px; }
.cta {
    display: flex; align-items: center; justify-content: space-between; gap: 32px;
    padding: 48px 56px; border-radius: 28px; color: #fff;
    background: radial-gradient(circle at 55% 20%, rgba(255,255,255,.12), transparent 40%),
                linear-gradient(120deg, #172554 0%, #1e3a8a 55%, #2347c9 100%);
}
.cta-left { max-width: 620px; }
.cta-pill {
    display: inline-flex; align-items: center; gap: 7px; padding: 5px 12px; font-size: 10px; font-weight: 600;
    background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.2); border-radius: 999px; margin-bottom: 16px;
}
.cta h2 { margin: 0 0 12px; font-size: 30px; font-weight: 800; line-height: 1.2; }
.cta p { margin: 0 0 20px; font-size: 14px; line-height: 1.7; color: rgba(255,255,255,.8); }
.cta-checks { list-style: none; padding: 0; margin: 0; display: flex; flex-wrap: wrap; gap: 8px 22px; font-size: 11px; color: rgba(255,255,255,.85); }
.cta-checks i { margin-right: 6px; color: #fff; }
.cta-right { display: flex; flex-direction: column; gap: 12px; min-width: 240px; }
.cta-btn-white, .cta-btn-line {
    display: grid; place-items: center; height: 44px; padding: 0 22px; border-radius: 10px;
    font-size: 13px; font-weight: 700; text-decoration: none; transition: transform .15s;
}
.cta-btn-white { background: #fff; color: var(--dl-navy); }
.cta-btn-line { color: #fff; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.25); }
.cta-btn-white:hover, .cta-btn-line:hover { transform: translateY(-1px); }

/* ---------- Akun di navbar ---------- */
.nav-user { position: relative; }
.nav-user-btn {
    display: flex; align-items: center; gap: 10px; padding: 4px 10px 4px 4px;
    background: #fff; border: 1px solid var(--dl-border); border-radius: 999px; cursor: pointer; font-family: inherit;
}
.nav-user-btn:hover { background: var(--dl-bg); }
.nav-user-text { display: flex; flex-direction: column; text-align: left; line-height: 1.15; }
.nav-user-text small { font-size: 10px; color: var(--dl-muted); }
.nav-user-text strong { font-size: 12px; color: var(--dl-text); max-width: 110px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.nav-user-btn .chev { font-size: 10px; color: var(--dl-muted); transition: transform .2s; }
.nav-user.open .chev { transform: rotate(180deg); }

.avatar {
    width: 32px; height: 32px; border-radius: 50%; display: inline-grid; place-items: center; flex: none;
    background: linear-gradient(135deg, #2347c9, #12214a); color: #fff; font-weight: 700; font-size: 13px;
}
.avatar-lg { width: 44px; height: 44px; font-size: 17px; }

.user-menu {
    position: absolute; right: 0; top: calc(100% + 10px); width: 320px; background: #fff;
    border: 1px solid var(--dl-border); border-radius: 16px; box-shadow: 0 18px 40px rgba(15, 27, 61, .16);
    opacity: 0; visibility: hidden; transform: translateY(-6px); transition: .18s; z-index: 50; overflow: hidden;
}
.nav-user.open .user-menu { opacity: 1; visibility: visible; transform: none; }

.um-head { display: flex; gap: 12px; align-items: center; padding: 16px; background: var(--dl-bg); }
.um-head strong { display: block; font-size: 14px; color: var(--dl-text); }
.um-head small { font-size: 11px; color: var(--dl-muted); }
.um-stats { display: grid; grid-template-columns: 1fr 1fr; border-bottom: 1px solid var(--dl-border); }
.um-stats div { padding: 12px 16px; display: flex; flex-direction: column; }
.um-stats div + div { border-left: 1px solid var(--dl-border); }
.um-stats b { font-size: 15px; color: var(--dl-text); }
.um-stats span { font-size: 10px; color: var(--dl-muted); }

.um-section { padding: 14px 16px 6px; }
.um-title { display: flex; justify-content: space-between; font-size: 11px; font-weight: 700; color: var(--dl-text); margin-bottom: 8px; }
.um-title i { color: #e11d48; }
.um-title a { color: var(--dl-blue); font-weight: 600; text-decoration: none; }
.um-book { display: flex; gap: 10px; align-items: center; padding: 6px; border-radius: 8px; text-decoration: none; }
.um-book:hover { background: var(--dl-bg); }
.um-book img { width: 32px; height: 44px; object-fit: cover; border-radius: 3px; background: #eef1f7; }
.um-book strong { display: block; font-size: 12px; color: var(--dl-text); line-height: 1.3; }
.um-book small { font-size: 10px; color: var(--dl-muted); }
.um-empty { margin: 0 0 8px; padding: 10px; font-size: 11px; line-height: 1.5; color: var(--dl-muted); background: var(--dl-bg); border-radius: 8px; }

.um-links { padding: 6px 8px; border-top: 1px solid var(--dl-border); display: grid; }
.um-links a { display: flex; align-items: center; gap: 10px; padding: 9px 8px; font-size: 12px; color: var(--dl-text); text-decoration: none; border-radius: 8px; }
.um-links a:hover { background: var(--dl-bg); }
.um-links i { color: var(--dl-muted); }
.um-logout { margin: 0; padding: 8px; border-top: 1px solid var(--dl-border); }
.um-logout button {
    width: 100%; display: flex; align-items: center; gap: 10px; padding: 9px 8px; background: none; border: 0;
    font: 600 12px inherit; font-family: inherit; color: var(--dl-red); cursor: pointer; border-radius: 8px;
}
.um-logout button:hover { background: #fdeeee; }

/* ---------- Halaman Login / Daftar ---------- */
.auth-body { margin: 0; background: var(--dl-bg); font-family: 'Inter', sans-serif; }
.auth { display: grid; grid-template-columns: 5fr 6fr; min-height: 100vh; }

.auth-side {
    display: flex; flex-direction: column; justify-content: space-between; padding: 40px 48px; color: #fff;
    background: radial-gradient(circle at 80% 10%, rgba(255,255,255,.14), transparent 45%),
                linear-gradient(150deg, #12214a 0%, #1e3a8a 60%, #2347c9 100%);
}
.auth-brand, .auth-brand strong, .auth-brand small { color: #fff; }
.auth-side-body h2 { font-size: 32px; font-weight: 800; line-height: 1.2; margin: 0 0 12px; max-width: 420px; }
.auth-side-body > p { font-size: 14px; line-height: 1.7; color: rgba(255,255,255,.8); max-width: 400px; margin: 0 0 28px; }
.auth-points { list-style: none; padding: 0; margin: 0; display: grid; gap: 14px; font-size: 13px; }
.auth-points li { display: flex; gap: 12px; align-items: center; color: rgba(255,255,255,.92); }
.auth-points i { width: 34px; height: 34px; border-radius: 9px; display: grid; place-items: center; background: rgba(255,255,255,.12); }
.auth-copy { color: rgba(255,255,255,.6); font-size: 11px; }

.auth-main { display: grid; place-items: center; padding: 32px 24px; }
.auth-card { width: 100%; max-width: 440px; }
.auth-back { display: inline-flex; gap: 6px; align-items: center; font-size: 12px; color: var(--dl-muted); text-decoration: none; margin-bottom: 28px; }
.auth-back:hover { color: var(--dl-blue); }
.auth-card h1 { margin: 0 0 6px; font-size: 26px; font-weight: 800; color: var(--dl-text); }
.auth-sub { margin: 0 0 24px; font-size: 13px; color: var(--dl-muted); }
.auth-sub a { color: var(--dl-blue); font-weight: 600; text-decoration: none; }

.auth-form { display: grid; gap: 16px; }
.field label { display: block; margin-bottom: 6px; font-size: 12px; font-weight: 600; color: var(--dl-text); }
.field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.input-wrap { position: relative; }
.input-wrap > i:first-child { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--dl-muted); font-size: 15px; }
.input-wrap input {
    width: 100%; height: 46px; padding: 0 42px 0 40px; background: #fff; border: 1px solid var(--dl-border);
    border-radius: 10px; font: 400 14px 'Inter', sans-serif; color: var(--dl-text); box-sizing: border-box;
    transition: border-color .15s, box-shadow .15s;
}
.input-wrap input::placeholder { color: #a3aec3; }
.input-wrap input:focus { outline: none; border-color: var(--dl-blue); box-shadow: 0 0 0 3px rgba(35, 71, 201, .15); }
.eye { position: absolute; right: 6px; top: 50%; transform: translateY(-50%); background: none; border: 0; padding: 8px; color: var(--dl-muted); cursor: pointer; }
.check { display: flex; gap: 10px; align-items: flex-start; font-size: 12px; color: var(--dl-muted); line-height: 1.5; cursor: pointer; }
.check input { margin-top: 2px; accent-color: var(--dl-blue); }
.btn-auth {
    height: 48px; border: 0; border-radius: 10px; background: var(--dl-navy); color: #fff;
    font: 700 14px 'Inter', sans-serif; cursor: pointer; transition: filter .15s;
}
.btn-auth:hover { filter: brightness(1.18); }

.alert { display: flex; gap: 10px; align-items: flex-start; padding: 12px 14px; margin-bottom: 18px; border-radius: 10px; font-size: 12px; line-height: 1.5; }
.alert-err { background: #fdeeee; color: #9f1d1d; border: 1px solid #f7caca; }
.alert-ok { background: #e8f8ee; color: #136b34; border: 1px solid #bfe8cd; }

/* ---------- Responsif ---------- */
@media (max-width: 1024px) {
    .pop-track { grid-auto-columns: calc((100% - 20px) / 2); }
    .latest-grid { grid-template-columns: 1fr 1fr; }
    .cta { flex-direction: column; align-items: flex-start; padding: 36px 28px; }
    .cta-right { width: 100%; }
}
@media (max-width: 820px) {
    .auth { grid-template-columns: 1fr; }
    .auth-side { padding: 28px 24px; gap: 24px; }
    .auth-side-body h2 { font-size: 24px; }
    .auth-points, .auth-copy { display: none; }
}
@media (max-width: 640px) {
    .sec-head { flex-direction: column; align-items: flex-start; }
    .sec-tools span { display: none; }
    .pop-track { grid-auto-columns: 78%; }
    .latest-grid { grid-template-columns: 1fr; }
    .field-row { grid-template-columns: 1fr; }
    .nav-user-text, .nav-user-btn .chev { display: none; }
    .nav-user-btn { padding: 3px; }
    .user-menu { width: min(320px, calc(100vw - 32px)); }
    .cta h2 { font-size: 24px; }
}
@media (prefers-reduced-motion: reduce) {
    * { transition: none !important; scroll-behavior: auto !important; }
}
DIGILIB_EOF

echo 'Menulis app/Http/Controllers/AuthController.php'
cat > app/Http/Controllers/AuthController.php <<'DIGILIB_EOF'
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($data, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()
            ->withErrors(['email' => 'Email atau kata sandi salah. Periksa kembali lalu coba lagi.'])
            ->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms'    => ['accepted'],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email ini sudah terdaftar. Silakan masuk.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Ulangi kata sandi tidak sama.',
            'terms.accepted'     => 'Centang persetujuan ketentuan untuk melanjutkan.',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/')->with('status', 'Akun berhasil dibuat. Selamat datang di DIGILIB!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
DIGILIB_EOF

echo 'Menulis app/Http/Controllers/FavoritController.php'
cat > app/Http/Controllers/FavoritController.php <<'DIGILIB_EOF'
<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class FavoritController extends Controller
{
    public function index(Request $request)
    {
        $buku = $request->user()->favoriteBooks()->with('category')->latest('favorites.created_at')->paginate(12);

        // Pakai view katalog milikmu, atau buat resources/views/favorit.blade.php
        return view('favorit', compact('buku'));
    }

    public function toggle(Request $request, Book $book)
    {
        // Tambah jika belum ada, hapus jika sudah ada
        $request->user()->favoriteBooks()->toggle($book->id);

        return back();
    }
}

/* =====================================================================
   TAMBAHKAN di HomeController@index (beranda) — sisanya tetap punyamu:

   use App\Models\Book;

   $bukuPopuler = Book::with('category')
       ->withCount('loans')            // sesuaikan nama relasi peminjamanmu
       ->orderByDesc('loans_count')
       ->take(8)->get();

   $bukuTerbaru = Book::latest()->take(3)->get();

   $favoritIds = auth()->check()
       ? auth()->user()->favoriteBooks()->pluck('books.id')->all()
       : [];

   return view('beranda', compact(
       'semuaKategori', 'topikPopuler', 'totalBuku', 'totalAnggota',
       'kategoriPopuler', 'bukuPopuler', 'bukuTerbaru', 'favoritIds'
   ));
   ===================================================================== */

/* =====================================================================
   app/Models/User.php — tambahkan relasi:

   public function favoriteBooks()
   {
       return $this->belongsToMany(\App\Models\Book::class, 'favorites')
                   ->withTimestamps();
   }

   app/Models/Book.php — tambahkan accessor cover:

   public function getCoverUrlAttribute(): string
   {
       return $this->cover
           ? asset('storage/' . $this->cover)
           : asset('images/cover-default.png');
   }

   Kolom yang dipakai di tampilan buku: title, author, cover, category_id,
   rating, rating_count, is_ebook (boolean), format, pages.
   ===================================================================== */

/* =====================================================================
   Migration tabel pivot favorit:

   Schema::create('favorites', function (Blueprint $table) {
       $table->id();
       $table->foreignId('user_id')->constrained()->cascadeOnDelete();
       $table->foreignId('book_id')->constrained()->cascadeOnDelete();
       $table->timestamps();
       $table->unique(['user_id', 'book_id']);
   });
   ===================================================================== */
DIGILIB_EOF

echo 'Menulis routes/digilib.php'
cat > routes/digilib.php <<'DIGILIB_EOF'
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FavoritController;
use Illuminate\Support\Facades\Route;


// Tamu: login & daftar
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

// Anggota: logout & favorit
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/favorit', [FavoritController::class, 'index'])->name('favorit.index');
    Route::post('/favorit/{book}', [FavoritController::class, 'toggle'])->name('favorit.toggle');
});
DIGILIB_EOF

# Hubungkan routes/digilib.php ke web.php (sekali saja)
if ! grep -q "digilib.php" routes/web.php; then
  printf "\nrequire __DIR__.'/digilib.php';\n" >> routes/web.php
  echo "routes/web.php: ditambahkan require digilib.php"
fi

# Migration tabel favorites
if ! ls database/migrations/*create_favorites_table.php >/dev/null 2>&1; then
  M="database/migrations/$(date +%Y_%m_%d_%H%M%S)_create_favorites_table.php"
  cat > "$M" <<'DIGILIB_EOF'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'book_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};
DIGILIB_EOF
  echo "Migration dibuat: $M"
fi

php artisan optimize:clear >/dev/null 2>&1 || true

cat <<'MSG'

SELESAI. Langkah manual yang tersisa:
1. php artisan migrate
2. User.php  -> tambah relasi:
     public function favoriteBooks() { return $this->belongsToMany(\App\Models\Book::class, 'favorites')->withTimestamps(); }
3. Book.php  -> tambah accessor:
     public function getCoverUrlAttribute(): string { return $this->cover ? asset('storage/'.$this->cover) : asset('images/cover-default.png'); }
4. HomeController@index -> kirim juga: $bukuPopuler, $bukuTerbaru, $favoritIds (contoh ada di komentar FavoritController.php)
5. Pastikan route '/' memakai view 'beranda' dan css/style.css milikmu tetap ada.
MSG
