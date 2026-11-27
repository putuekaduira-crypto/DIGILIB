@extends('admin.layout')

@section('content')
<style>
    .page-header { margin-bottom: 30px; }
    .page-title { font-size: 28px; font-weight: 800; color: #0f172a; margin-bottom: 8px; }
    .page-desc { font-size: 14px; color: #64748b; }

    .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 30px; }
    .stat-card { background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; display: flex; align-items: center; justify-content: space-between; }
    .stat-info .title { font-size: 13px; font-weight: 600; color: #64748b; margin-bottom: 8px; }
    .stat-info .value { font-size: 28px; font-weight: 800; color: #0f172a; }
    .stat-icon { width: 56px; height: 56px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
    .icon-blue { background: #eff6ff; color: #2563eb; }
    .icon-green { background: #f0fdf4; color: #16a34a; }
    .icon-purple { background: #faf5ff; color: #9333ea; }

    .panel { background: white; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; }
    .panel-header { padding: 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
    .panel-title { font-size: 16px; font-weight: 700; color: #0f172a; }
    
    table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
    th { padding: 16px 20px; font-size: 12px; font-weight: 700; color: #64748b; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
    td { padding: 16px 20px; border-bottom: 1px solid #e2e8f0; vertical-align: middle; color: #0f172a; }
    
    .badge { background: #f1f5f9; color: #475569; padding: 4px 10px; border-radius: 99px; font-size: 11px; font-weight: 600; }
</style>

<div class="page-header">
    <h1 class="page-title">Dashboard Admin</h1>
    <p class="page-desc">Ringkasan aktivitas perpustakaan digital DIGILIB hari ini.</p>
</div>

<div class="stats-grid">
    <!-- Total Buku -->
    <div class="stat-card">
        <div class="stat-info">
            <div class="title">Total Koleksi Buku</div>
            <div class="value">{{ number_format($totalBuku) }}</div>
        </div>
        <div class="stat-icon icon-blue">
            <i class="bi bi-book"></i>
        </div>
    </div>

    <!-- Total Kategori -->
    <div class="stat-card">
        <div class="stat-info">
            <div class="title">Total Kategori</div>
            <div class="value">{{ number_format($totalKategori) }}</div>
        </div>
        <div class="stat-icon icon-purple">
            <i class="bi bi-folder2-open"></i>
        </div>
    </div>

    <!-- Total Anggota -->
    <div class="stat-card">
        <div class="stat-info">
            <div class="title">Anggota Terdaftar</div>
            <div class="value">{{ number_format($totalAnggota) }}</div>
        </div>
        <div class="stat-icon icon-green">
            <i class="bi bi-people"></i>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div class="panel-title">Buku Terbaru Ditambahkan</div>
        <a href="/admin/books" style="font-size: 13px; font-weight: 600; color: #2563eb; text-decoration: none;">Lihat Semua &rarr;</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Format</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bukuTerbaru as $book)
            <tr>
                <td style="font-weight: 600;">{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td><span class="badge">{{ $book->category->name ?? 'Umum' }}</span></td>
                <td><i class="bi bi-file-earmark-pdf" style="color: #dc2626; margin-right: 4px;"></i> PDF</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; color: #94a3b8; padding: 40px;">Belum ada buku yang diupload.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
