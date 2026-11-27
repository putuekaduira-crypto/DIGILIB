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
