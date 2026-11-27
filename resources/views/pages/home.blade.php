<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DIGILIB - Perpustakaan Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <style>
        /* CSS Tambahan untuk Card Buku */
        .book-section { padding: 60px 0; border-top: 1px solid #e5e8f0; }
        .section-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px; }
        .section-header h2 { font-size: 28px; font-weight: 800; color: #0e1d4a; margin-top: 8px; }
        
        .book-grid-home { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; }
        .book-card-home { background: #fff; border: 1px solid #e5e8f0; border-radius: 16px; padding: 20px; transition: 0.3s; display: flex; flex-direction: column; }
        .book-card-home:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(14, 29, 74, 0.1); }
        .book-cover-home { height: 220px; background: #f8f9fc; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-bottom: 15px; position: relative; overflow: hidden; }
        .book-cover-home img { width: 100%; height: 100%; object-fit: contain; }
        .badge-tersedia { position: absolute; top: 10px; left: 10px; background: #dcfce7; color: #16a34a; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 99px; }
        
        .book-cat-home { font-size: 12px; font-weight: 600; color: #64748b; display: flex; justify-content: space-between; margin-bottom: 8px; }
        .book-cat-home span:last-child { color: #f59e0b; font-weight: 700; }
        .book-title-home { font-size: 16px; font-weight: 800; color: #0e1d4a; line-height: 1.4; margin-bottom: 8px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .book-author-home { font-size: 13px; color: #64748b; margin-bottom: 20px; }
        .book-actions-home { display: flex; gap: 10px; margin-top: auto; }
        .btn-detail-home { flex: 1; text-align: center; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 600; color: #0e1d4a; text-decoration: none; }
        .btn-detail-home:hover { background: #f8fafc; }
        .btn-read-home { flex: 1; text-align: center; padding: 10px; background: #0e1d4a; border-radius: 8px; font-size: 13px; font-weight: 600; color: #fff; text-decoration: none; }
        .btn-read-home:hover { background: #1d4ed8; }

        /* CSS untuk Daftar Terbaru (List View) */
        .list-grid-home { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .list-card-home { background: #fff; border: 1px solid #e5e8f0; border-radius: 12px; padding: 15px; display: flex; gap: 15px; align-items: center; }
        .list-cover-home { width: 70px; height: 100px; border-radius: 8px; background: #f8f9fc; flex-shrink: 0; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .list-cover-home img { width: 100%; height: 100%; object-fit: cover; }
        .list-info-home { flex: 1; }
        .list-badge-home { background: #eff6ff; color: #1d4ed8; font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 4px; display: inline-block; margin-bottom: 6px; }
        .list-title-home { font-size: 14px; font-weight: 700; color: #0e1d4a; margin-bottom: 4px; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .list-author-home { font-size: 12px; color: #64748b; }
        .list-download-home { font-size: 12px; font-weight: 600; color: #1d4ed8; text-decoration: none; display: flex; align-items: center; gap: 5px; margin-top: 8px; }

        /* CSS untuk Banner CTA */
        .cta-banner { background: linear-gradient(135deg, #0e1d4a, #1d4ed8); border-radius: 24px; padding: 50px; display: flex; justify-content: space-between; align-items: center; margin: 60px 0; color: #fff; }
        .cta-text h2 { font-size: 32px; font-weight: 800; margin-bottom: 12px; }
        .cta-text p { font-size: 15px; color: #cbd5e1; margin-bottom: 20px; max-width: 500px; line-height: 1.6; }
        .cta-features { display: flex; gap: 20px; font-size: 13px; font-weight: 500; }
        .cta-features i { color: #4ade80; margin-right: 5px; }
        .cta-actions { display: flex; flex-direction: column; gap: 12px; }
        .btn-cta-white { background: #fff; color: #0e1d4a; padding: 14px 28px; border-radius: 10px; font-weight: 700; text-decoration: none; text-align: center; }
        .btn-cta-outline { background: transparent; border: 1px solid #64748b; color: #fff; padding: 14px 28px; border-radius: 10px; font-weight: 600; text-decoration: none; text-align: center; }
        
        @media (max-width: 1024px) {
            .book-grid-home { grid-template-columns: repeat(2, 1fr); }
            .list-grid-home { grid-template-columns: 1fr; }
            .cta-banner { flex-direction: column; text-align: center; gap: 30px; }
            .cta-features { justify-content: center; flex-wrap: wrap; }
        }
    </style>
</head>
<body>

    @include('pages.partials.navbar')

    <!-- HERO SECTION (Tetap) -->
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-left">
                <span class="hero-badge"><i class="bi bi-patch-check-fill"></i> Sistem Perpustakaan Digital</span>
                <h1 class="hero-title">Akses Ribuan Koleksi Buku &amp;<br>Jurnal Ilmiah <span>Tanpa Batas</span></h1>
                <p class="hero-desc">Digilib adalah pusat literasi dan refrensi digital modern untuk siswa dan mahasiswa. Jelajahi edisi cetak digital naskah riset dan pustaka multimediaecara terpandu</p>
                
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
                        <input type="text" name="q" placeholder="Ketik judul buku, nama penulis...">
                    </div>
                    <button type="submit" class="btn-search">Cari Buku <i class="bi bi-arrow-right"></i></button>
                </form>
                
                <div class="topics">
                    <span class="topics-label">Topik Populer:</span>
                    @foreach ($topikPopuler as $topik)
                        <a href="/books?q={{ urlencode($topik) }}">{{ $topik }}</a>
                    @endforeach
                </div>
            </div>
            
            <aside class="hero-right">
                <div class="stat-card">
                    <span class="stat-icon"><i class="bi bi-book-half"></i></span>
                    <div><div class="stat-num">{{ number_format($totalBuku, 0, ',', '.') }}</div><div class="stat-label">Total Koleksi Books</div></div>
                </div>
                <div class="stat-card">
                    <span class="stat-icon"><i class="bi bi-people-fill"></i></span>
                    <div><div class="stat-num">{{ number_format($totalAnggota, 0, ',', '.') }}</div><div class="stat-label">Anggota Aktif Digilib</div></div>
                </div>
                <div class="stat-card">
                    <span class="stat-icon"><i class="bi bi-cloud-arrow-down-fill"></i></span>
                    <div><div class="stat-num">24/7</div><div class="stat-label">Akses Repositori Digital Penuh</div></div>
                </div>
            </aside>
        </div>
    </section>

    <!-- KATEGORI (Tetap) -->
    <section class="categories" style="border-top: 1px solid #e5e8f0; padding: 60px 0;">
        <div class="container">
            <div class="section-header">
                <div>
                    <span class="eyebrow" style="color: #1d4ed8; font-weight: 700; font-size: 13px;">EKSPLORASI BIDANG ILMU</span>
                    <h2 style="font-size: 32px; font-weight: 800; color: #0e1d4a; margin-top: 5px;">Kategori Pustaka Populer</h2>
                </div>
                <a href="/categories" style="font-weight: 600; color: #1d4ed8; text-decoration: none;">Lihat Semua Kategori <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="cat-grid" style="margin-top: 20px;">
                @forelse ($kategoriPopuler->take(6) as $kat)
                    <article class="cat-card">
                        <span class="cat-icon"><i class="bi {{ $kat->icon ?? 'bi-journal-text' }}"></i></span>
                        <h3>{{ $kat->name }}</h3>
                        <p>{{ Str::limit($kat->description ?? 'Jelajahi koleksi buku dan jurnal pada kategori ini.', 60) }}</p>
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
                    <p style="grid-column: 1 / -1; color: var(--text-muted);">Belum ada kategori.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- SECTION BARU 1: KOLEKSI BUKU POPULER -->
    <section class="book-section">
        <div class="container">
            <div class="section-header">
                <div>
                    <span class="eyebrow" style="color: #1d4ed8; font-weight: 700; font-size: 13px;"><i class="bi bi-star-fill"></i> PALING SERING DIPINJAM</span>
                    <h2>Koleksi Buku Populer</h2>
                </div>
                <a href="/books" style="font-weight: 600; color: #64748b; text-decoration: none;">Disortir berdasarkan peminjaman terbanyak</a>
            </div>

            <div class="book-grid-home">
                @foreach($bukuPopuler as $b)
                <div class="book-card-home">
                    <div class="book-cover-home">
                        <span class="badge-tersedia">Tersedia</span>
                        @if($b->cover_image)
                            <img src="{{ asset('storage/' . $b->cover_image) }}" alt="{{ $b->title }}">
                        @else
                            <i class="bi bi-book" style="font-size: 40px; color: #cbd5e1;"></i>
                        @endif
                    </div>
                    <div class="book-cat-home">
                        <span>{{ $b->category->name ?? 'Umum' }}</span>
                        <span><i class="bi bi-star-fill"></i> 5.0 (99+)</span>
                    </div>
                    <div class="book-title-home">{{ $b->title }}</div>
                    <div class="book-author-home">{{ $b->author }}</div>
                    <div class="book-actions-home">
                        <a href="{{ route('books.show', $b->id) }}" class="btn-detail-home">Detail</a>
                        <a href="{{ route('books.read', $b->id) }}" class="btn-read-home">Pinjam/Baca</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION BARU 2: BUKU TERBARU -->
    <section class="book-section" style="background: #fff;">
        <div class="container">
            <div class="section-header">
                <div>
                    <span class="badge-tersedia" style="position: static; display: inline-block; margin-bottom: 10px;"><i class="bi bi-check-circle-fill"></i> Rilisan 2024 - 2025</span>
                    <h2>Koleksi Buku & Jurnal Terbaru</h2>
                </div>
                <p style="font-size: 13px; color: #64748b; text-align: right; max-width: 300px;">Pembaruan kurasi literatur digital berkala untuk mendukung riset mutakhir dan persiapan skripsi/tesis akademik.</p>
            </div>

            <div class="list-grid-home">
                @foreach($bukuTerbaru as $b)
                <div class="list-card-home">
                    <div class="list-cover-home">
                        @if($b->cover_image)
                            <img src="{{ asset('storage/' . $b->cover_image) }}" alt="{{ $b->title }}">
                        @else
                            <i class="bi bi-file-earmark-text" style="font-size: 24px; color: #cbd5e1;"></i>
                        @endif
                    </div>
                    <div class="list-info-home">
                        <span class="list-badge-home">BARU</span>
                        <div class="list-title-home">{{ $b->title }}</div>
                        <div class="list-author-home">{{ $b->author }}</div>
                        <a href="{{ route('books.read', $b->id) }}" class="list-download-home"><i class="bi bi-cloud-arrow-down-fill"></i> Bebas Unduh</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION BARU 3: BANNER CTA -->
    <section class="container">
        <div class="cta-banner">
            <div class="cta-text">
                <div style="font-size: 12px; font-weight: 600; margin-bottom: 10px; color: #93c5fd;"><i class="bi bi-shield-check"></i> Keanggotaan Pustaka Digital Bebas Biaya</div>
                <h2>Mulai Jelajahi Dunia Pengetahuan Hari Ini</h2>
                <p>Daftarkan akun perpustakaan digital Anda sekarang untuk menikmati fasilitas e-reader interaktif, pinjaman berkalal tanpa denda harian, dan unduhan dokumen riset resmi.</p>
                <div class="cta-features">
                    <div><i class="bi bi-check-circle-fill"></i> Akses PDF Gratis & Legal</div>
                    <div><i class="bi bi-check-circle-fill"></i> Bookmark & Riwayat Baca</div>
                    <div><i class="bi bi-check-circle-fill"></i> Mode Baca Offline di Web</div>
                </div>
            </div>
            <div class="cta-actions">
                <a href="/register" class="btn-cta-white">Buat Akun Anggota Gratis</a>
                <a href="/guide" class="btn-cta-outline">Panduan Peminjaman Mandiri</a>
            </div>
        </div>
    </section>

</body>
</html>
