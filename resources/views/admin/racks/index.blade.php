@extends('admin.layout')

@section('title', 'DIGILIB - Rak & Tata Letak')

@section('content')
<div class="page-head">
    <div class="page-head-text">
        <div class="crumbs">Katalog Master <i class="bi bi-chevron-right"></i> <span>Rak & Tata Letak</span></div>
        <h1>Manajemen Rak Fisik</h1>
        <p>Kelola lokasi penyimpanan buku fisik, kapasitas rak, dan tata letak ruangan perpustakaan.</p>
    </div>
    <div class="page-head-actions">
        <button type="button" class="btn-blue" onclick="document.getElementById('addModal').classList.add('open')">
            <i class="bi bi-plus-circle"></i> Tambah Rak Baru
        </button>
    </div>
</div>

@if(session('success'))
    <div style="background: #dcfce7; color: #166534; padding: 16px; border-radius: 12px; margin-bottom: 24px; font-weight: 600;">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
    </div>
@endif

<div class="table-card">
    <table class="a-table">
        <thead>
            <tr>
                <th>NAMA RAK</th>
                <th>LOKASI / RUANGAN</th>
                <th>KAPASITAS</th>
                <th class="th-act" style="text-align: right;">AKSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse($racks as $rack)
                <tr>
                    <td>
                        <div class="name-cell">
                            <span class="n-icon ic-blue"><i class="bi bi-bookshelf"></i></span>
                            <div>
                                <div class="n-title">{{ $rack->name }}</div>
                                <div class="n-slug">ID: #{{ $rack->id }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="color: #64748b; font-weight: 500;">{{ $rack->location ?? '-' }}</td>
                    <td><span class="ddc-chip">{{ $rack->capacity }} Buku</span></td>
                    <td class="act-cell" style="text-align: right;">
                        <form action="{{ route('admin.racks.destroy', $rack->id) }}" method="POST" onsubmit="return confirm('Hapus rak ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="icon-btn danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty-row">
                        <i class="bi bi-inbox"></i>
                        <div>Belum ada rak yang terdaftar.</div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Tambah Rak -->
<div class="modal-back" id="addModal">
    <div class="modal-box" style="max-width: 500px;">
        <div class="modal-head">
            <h2>Tambah Rak Baru</h2>
            <button type="button" class="icon-btn" onclick="document.getElementById('addModal').classList.remove('open')"><i class="bi bi-x-lg"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.racks.store') }}">
            @csrf
            <div class="modal-body" style="grid-template-columns: 1fr;">
                <div class="fg">
                    <label>Nama / Kode Rak <em>*</em></label>
                    <input type="text" name="name" required placeholder="Contoh: Rak A-01">
                </div>
                <div class="fg">
                    <label>Lokasi / Ruangan</label>
                    <input type="text" name="location" placeholder="Contoh: Lantai 1, Sayap Kanan">
                </div>
                <div class="fg">
                    <label>Kapasitas Buku <em>*</em></label>
                    <input type="number" name="capacity" required value="100" min="1">
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn-ghost" onclick="document.getElementById('addModal').classList.remove('open')">Batal</button>
                <button type="submit" class="btn-blue">Simpan Rak</button>
            </div>
        </form>
    </div>
</div>
@endsection
