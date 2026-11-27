@extends('admin.layout')

@section('title', 'DIGILIB - Katalog Buku')

@section('content')
<div class="page-head">
    <div class="page-head-text">
        <div class="crumbs">Katalog Master <i class="bi bi-chevron-right"></i> <span>Koleksi Buku</span></div>
        <h1>Manajemen Koleksi Buku</h1>
        <p>Kelola seluruh inventaris katalog e-book, jurnal, dan modul akademik berlisensi.</p>
    </div>
    <div class="page-head-actions">
        <!-- TOMBOL INI SEKARANG MENGARAH KE HALAMAN BARU -->
        <a href="{{ route('admin.books.create') }}" class="btn-blue" style="text-decoration: none;">
            <i class="bi bi-plus-circle"></i> Tambah Buku Baru
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
@endif

<div class="table-card">
    <table class="a-table">
        <thead>
            <tr>
                <th>COVER &amp; JUDUL BUKU</th>
                <th>PENULIS &amp; TAHUN</th>
                <th>KATEGORI</th>
                <th class="th-act" style="text-align: right;">AKSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $b)
                <tr>
                    <td>
                        <div class="name-cell">
                            @if($b->cover_image)
                                <img src="{{ asset('storage/' . $b->cover_image) }}" style="width: 42px; height: 42px; border-radius: 10px; object-fit: cover;">
                            @else
                                <span class="n-icon ic-blue"><i class="bi bi-book"></i></span>
                            @endif
                            <div>
                                <div class="n-title">{{ $b->title }}</div>
                                <div class="n-slug">ISBN: {{ $b->isbn ?? '-' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-weight: 600;">{{ $b->author }}</div>
                        <div class="n-slug">{{ $b->year ?? '-' }}</div>
                    </td>
                    <td>
                        <span class="ddc-chip">{{ $b->category->name ?? 'Umum' }}</span>
                    </td>
                    <td class="act-cell" style="text-align: right;">
                        <div style="display: flex; gap: 8px; justify-content: flex-end;">
                            <!-- Tombol Edit (Belum dibuat halamannya, sementara arahkan ke index dulu) -->
                            <a href="#" class="icon-btn" title="Edit"><i class="bi bi-pencil"></i></a>
                            
                            <form action="{{ route('admin.books.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Hapus buku ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-btn danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty-row">
                        <i class="bi bi-inbox"></i>
                        <div>Belum ada buku yang ditambahkan.</div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
