<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - DIGILIB</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <style>
        .book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 24px; margin-top: 30px; }
        .book-card { background: #fff; border: 1px solid #e5e8f0; border-radius: 16px; padding: 20px; transition: 0.3s; display: flex; flex-direction: column; }
        .book-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(14, 29, 74, 0.1); }
        
        .book-cover { height: 260px; border-radius: 10px; margin-bottom: 15px; position: relative; overflow: hidden; background: #1e293b; box-shadow: inset 0 0 20px rgba(0,0,0,0.5); }
        .book-cover img { width: 100%; height: 100%; object-fit: cover; opacity: 0.8; }
        .cover-overlay { position: absolute; inset: 0; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 20px; text-align: center; background: linear-gradient(to top, rgba(14,29,74,0.9), rgba(14,29,74,0.2)); }
        .cover-title { font-size: 15px; font-weight: 800; color: #fff; line-height: 1.3; margin-bottom: 6px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        .cover-author { font-size: 12px; color: #cbd5e1; font-weight: 500; }
        
        .book-cat { font-size: 12px; font-weight: 600; color: #64748b; margin-bottom: 8px; }
        .book-title { font-size: 16px; font-weight: 800; color: #0e1d4a; line-height: 1.4; margin-bottom: 8px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .book-actions { display: flex; gap: 10px; margin-top: auto; }
        .btn-detail { flex: 1; text-align: center; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 600; color: #0e1d4a; text-decoration: none; }
        .btn-read { flex: 1; text-align: center; padding: 10px; background: #0e1d4a; border-radius: 8px; font-size: 13px; font-weight: 600; color: #fff; text-decoration: none; }

        /* CSS Khusus Navigasi Halaman */
        .custom-pagination { display: flex; justify-content: center; align-items: center; gap: 8px; margin-top: 40px; padding-bottom: 40px; }
        .custom-pagination a, .custom-pagination span {
            display: inline-flex; align-items: center; justify-content: center;
            width: 40px; height: 40px; border-radius: 8px; font-size: 14px; font-weight: 600;
            text-decoration: none; border: 1px solid #e2e8f0; background: #fff; color: #0e1d4a; transition: 0.2s;
        }
        .custom-pagination a:hover { background: #f8fafc; border-color: #1d4ed8; }
        .custom-pagination .active { background: #1d4ed8; border-color: #1d4ed8; color: #fff; }
        .custom-pagination .disabled { color: #cbd5e1; background: #f8fafc; cursor: not-allowed; }
    </style>
</head>
<body>

    @include('pages.partials.navbar')

    <div class="container" style="padding: 40px 32px;">
        <div class="page-top">
            <span class="eyebrow">Katalog Perpustakaan</span>
            <h1>Jelajahi Semua Koleksi Buku</h1>
            <p>Temukan ribuan buku, jurnal, dan referensi ilmiah dari berbagai bidang studi.</p>
        </div>

        <form action="/books" method="GET" class="catalog-filter">
            <label class="search-select">
                <i class="bi bi-boxes"></i>
                <select name="category">
                    <option value="">Semua Kategori</option>
                    @foreach($semuaKategori as $kat)
                        <option value="{{ $kat->id }}" {{ request('category') == $kat->id ? 'selected' : '' }}>
                            {{ $kat->name }}
                        </option>
                    @endforeach
                </select>
                <i class="bi bi-chevron-down chev"></i>
            </label>
            <span class="search-sep"></span>
            <div class="search-input">
                <i class="bi bi-search"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul buku atau penulis...">
            </div>
            <button type="submit" class="btn-search">Cari Buku <i class="bi bi-arrow-right"></i></button>
        </form>

        @if($books->count() > 0)
            <div class="book-grid">
                @foreach($books as $book)
                    <article class="book-card">
                        <div class="book-cover">
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}">
                            @endif
                            <div class="cover-overlay">
                                <div class="cover-title">{{ $book->title }}</div>
                                <div class="cover-author">{{ $book->author }}</div>
                            </div>
                        </div>
                        <div class="book-cat">{{ $book->category->name ?? 'Umum' }}</div>
                        <h3 class="book-title">{{ $book->title }}</h3>
                        <div class="book-actions">
                            <a href="{{ route('books.show', $book->id) }}" class="btn-detail">Detail</a>
                            <a href="{{ route('books.read', $book->id) }}" class="btn-read">Baca</a>
                        </div>
                    </article>
                @endforeach
            </div>
            
            <!-- Navigasi Halaman (Custom, Tanpa Panah Raksasa) -->
            <div class="custom-pagination">
                {{-- Tombol Sebelumnya --}}
                @if ($books->onFirstPage())
                    <span class="disabled"><i class="bi bi-chevron-left"></i></span>
                @else
                    <a href="{{ $books->previousPageUrl() }}"><i class="bi bi-chevron-left"></i></a>
                @endif

                {{-- Angka Halaman --}}
                @foreach ($books->getUrlRange(1, $books->lastPage()) as $page => $url)
                    @if ($page == $books->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Tombol Selanjutnya --}}
                @if ($books->hasMorePages())
                    <a href="{{ $books->nextPageUrl() }}"><i class="bi bi-chevron-right"></i></a>
                @else
                    <span class="disabled"><i class="bi bi-chevron-right"></i></span>
                @endif
            </div>
        @else
            <div class="empty-state" style="margin-top: 30px;">
                <i class="bi bi-journal-x"></i>
                <h3>Buku Tidak Ditemukan</h3>
                <p>Maaf, belum ada buku yang tersedia di katalog untuk saat ini.</p>
            </div>
        @endif
    </div>
</body>
</html>
