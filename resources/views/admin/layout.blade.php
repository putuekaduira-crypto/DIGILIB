<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DIGILIB Admin')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body">
<div class="admin-shell">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <a href="{{ url('/admin') }}" class="sb-brand">
            <span class="sb-logo"><i class="bi bi-journal-bookmark-fill"></i></span>
            <span>
                <strong>DIGILIB</strong>
                <small>PERPUSTAKAAN DIGITAL</small>
            </span>
        </a>

        <nav class="sb-nav">
            <div class="sb-group">KATALOG &amp; KOLEKSI</div>
            <a href="{{ route('admin.dashboard') }}" class="sb-link {{ request()->is('admin') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
            <a href="{{ route('admin.books.index') }}" class="sb-link {{ request()->is('admin/books*') ? 'active' : '' }}"><i class="bi bi-book"></i> Katalog Buku</a>
            <a href="{{ route('admin.categories.index') }}" class="sb-link {{ request()->is('admin/categories*') ? 'active' : '' }}"><i class="bi bi-boxes"></i> Manajemen Kategori <span class="sb-badge">{{ \App\Models\Category::count() }}</span></a>
            <a href="{{ route('admin.racks.index') }}" class="sb-link {{ request()->is('admin/racks*') ? 'active' : '' }}"><i class="bi bi-layout-sidebar-inset"></i> Rak &amp; Tata Letak</a>

            <div class="sb-group">SIRKULASI &amp; PEMINJAMAN</div>
            <a href="{{ route('admin.loans.active') }}" class="sb-link {{ request()->is('admin/loans/active*') ? 'active' : '' }}"><i class="bi bi-arrow-left-right"></i> Peminjaman Aktif</a>
            <a href="{{ route('admin.loans.returned') }}" class="sb-link {{ request()->is('admin/loans/returned*') ? 'active' : '' }}"><i class="bi bi-box-arrow-in-down"></i> Pengembalian Buku</a>
            <a href="{{ route('admin.users.index') }}" class="sb-link {{ request()->is('admin/users*') ? 'active' : '' }}"><i class="bi bi-people"></i> Data Anggota</a>
            
            @if(auth()->check() && auth()->user()->role === 'super_admin')
                <div class="sb-group">SUPER ADMIN</div>
                <a href="{{ route('admin.profile') }}" class="sb-link {{ request()->is('admin/profile') ? 'active' : '' }}"><i class="bi bi-person-badge"></i> Profil Saya</a>
            @endif
        </nav>
    </aside>

    <!-- KONTEN -->
    <div class="admin-main">
        <header class="topbar">
            <form action="#" method="GET" class="tb-search">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Cari data kategori, rak, atau DDC...">
            </form>
            
            <div style="display: flex; align-items: center; gap: 15px; margin-left: auto;">
                <a href="/" target="_blank" style="font-size: 13px; font-weight: 600; color: #64748b; text-decoration: none;"><i class="bi bi-box-arrow-up-right"></i> Lihat Web</a>
                <i class="bi bi-bell" style="font-size: 20px; color: #64748b;"></i>
                
                <!-- PROFIL ADMIN (Bisa Diklik) -->
                <a href="{{ route('admin.profile') }}" style="display: flex; align-items: center; gap: 10px; border-left: 1px solid #e2e8f0; padding-left: 15px; text-decoration: none;">
                    <div style="width: 38px; height: 38px; background: #1d4ed8; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; overflow: hidden; font-size: 15px;">
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <div style="font-size: 14px; font-weight: 700; color: #0f172a;">{{ auth()->user()->name ?? 'Administrator' }}</div>
                        <div style="font-size: 11px; color: #64748b;">Admin DIGILIB</div>
                    </div>
                </a>
            </div>
        </header>

        <main class="admin-content">
            @if (session('success'))
                <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
