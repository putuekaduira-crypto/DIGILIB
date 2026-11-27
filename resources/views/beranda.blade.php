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
