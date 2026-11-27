<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tentang Kami - DIGILIB</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    @include('pages.partials.navbar')

    <div class="container" style="padding: 40px 32px;">
        <div class="page-top">
            <span class="eyebrow">Mengenal Kami</span>
            <h1>Tentang DIGILIB</h1>
            <p>Platform perpustakaan digital yang berdedikasi untuk mempermudah akses ilmu pengetahuan bagi seluruh pelajar dan akademisi di Indonesia.</p>
        </div>

        <div class="about-grid" style="margin-top: 30px;">
            <div class="about-card">
                <span class="cat-icon"><i class="bi bi-bullseye"></i></span>
                <h3>Misi Kami</h3>
                <p>Menyediakan akses tanpa batas terhadap buku, jurnal, dan sumber referensi ilmiah berkualitas untuk mendukung pendidikan seumur hidup.</p>
            </div>
            <div class="about-card">
                <span class="cat-icon"><i class="bi bi-eye"></i></span>
                <h3>Visi Kami</h3>
                <p>Menjadi perpustakaan digital terdepan yang menjadi rujukan utama literasi dan penelitian di Indonesia.</p>
            </div>
            <div class="about-card">
                <span class="cat-icon"><i class="bi bi-shield-check"></i></span>
                <h3>Nilai Kami</h3>
                <p>Integritas, inovasi, dan inklusivitas dalam setiap layanan dan koleksi yang kami sediakan untuk pengguna.</p>
            </div>
        </div>

        <div class="about-wide">
            <h2>Bergabung Bersama Ribuan Pembelajar Lainnya</h2>
            <p>Dapatkan akses ke koleksi buku eksklusif, jurnal ilmiah, dan fitur peminjaman digital yang memudahkan proses belajar Anda. Daftar sekarang secara gratis.</p>
            <a href="/register" class="btn-primary" style="display: inline-block; margin-top: 20px; background: #fff; color: #0e1d4a;">Daftar Sekarang</a>
        </div>
    </div>
</body>
</html>
