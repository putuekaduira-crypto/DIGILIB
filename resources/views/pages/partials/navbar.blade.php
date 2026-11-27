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
            <a href="/about" class="{{ request()->is('about*') ? 'active' : '' }}">Tentang Kami</a>
        </nav>

        <div class="nav-actions">
            @auth
                <div class="nav-dropdown">
                    <button class="nav-bell" aria-label="Notifikasi" data-dropdown-toggle="notifMenu">
                        <i class="bi bi-bell"></i>
                    </button>
                </div>

                <span class="nav-sep"></span>

                <div class="nav-dropdown user-dropdown">
                    <button class="user-trigger" data-dropdown-toggle="userMenu">
                        <span class="user-avatar">
                            @if(auth()->user()->avatar)
                                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}">
                            @else
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            @endif
                        </span>
                        <span class="user-meta">
                            <span class="user-hi">Halo,</span>
                            <span class="user-name">{{ Str::limit(auth()->user()->name, 16) }}</span>
                        </span>
                        <i class="bi bi-chevron-down chev"></i>
                    </button>

                    <div class="dropdown-panel user-panel" id="userMenu">
                        <div class="user-panel-head">
                            <span class="user-avatar lg">
                                @if(auth()->user()->avatar)
                                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}">
                                @else
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                @endif
                            </span>
                            <div>
                                <div class="user-panel-name">{{ auth()->user()->name }}</div>
                                <div class="user-panel-email">{{ auth()->user()->email }}</div>
                            </div>
                        </div>

                        <div class="user-stats">
                            <div class="user-stat">
                                <span class="user-stat-num">{{ auth()->user()->favorites->count() ?? 0 }}</span>
                                <span class="user-stat-label">Favorit</span>
                            </div>
                            <div class="user-stat">
                                <span class="user-stat-num">0</span>
                                <span class="user-stat-label">Dipinjam</span>
                            </div>
                            <div class="user-stat">
                                <span class="user-stat-num">0</span>
                                <span class="user-stat-label">Riwayat</span>
                            </div>
                        </div>

                        <div class="dropdown-divider"></div>

                        <a href="/profile" class="dropdown-item"><i class="bi bi-person"></i> Profil Saya</a>
                        <a href="/favorites" class="dropdown-item"><i class="bi bi-heart"></i> Buku Favorit</a>
                        <a href="/loans" class="dropdown-item"><i class="bi bi-book"></i> Pinjaman Saya</a>
                        <a href="/settings" class="dropdown-item"><i class="bi bi-gear"></i> Pengaturan</a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="/logout">
                            @csrf
                            <button type="submit" class="dropdown-item danger">
                                <i class="bi bi-box-arrow-right"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="/login" class="nav-login">Masuk</a>
                <a href="/register" class="btn-primary">Daftar Sekarang</a>
            @endauth
        </div>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-dropdown-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const id = btn.getAttribute('data-dropdown-toggle');
            const panel = document.getElementById(id);
            const isOpen = panel.classList.contains('open');

            document.querySelectorAll('.dropdown-panel').forEach(p => p.classList.remove('open'));
            if (!isOpen) panel.classList.add('open');
        });
    });

    document.addEventListener('click', function () {
        document.querySelectorAll('.dropdown-panel').forEach(p => p.classList.remove('open'));
    });

    document.querySelectorAll('.dropdown-panel').forEach(function (panel) {
        panel.addEventListener('click', function (e) { e.stopPropagation(); });
    });
});
</script>