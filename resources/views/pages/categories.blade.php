<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Semua Kategori - DIGILIB</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    @include('pages.partials.navbar')

    <div class="container" style="padding: 40px 32px;">
        <div class="page-top">
            <span class="eyebrow">Eksplorasi Bidang Ilmu</span>
            <h1>Semua Kategori Pustaka</h1>
            <p>Jelajahi seluruh kategori buku dan jurnal ilmiah yang tersedia di perpustakaan digital kami.</p>
        </div>

        <div class="cat-grid" style="margin-top: 30px;">
            @forelse($categories as $kat)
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
                <p style="grid-column: 1 / -1; color: var(--text-muted); text-align: center; padding: 40px;">
                    Belum ada kategori yang ditambahkan oleh Admin.
                </p>
            @endforelse
        </div>
    </div>
</body>
</html>
