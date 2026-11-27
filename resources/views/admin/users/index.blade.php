@extends('admin.layout')

@section('title', 'DIGILIB - Data Anggota')

@section('content')
<div class="page-head">
    <div class="page-head-text">
        <div class="crumbs">Manajemen Pengguna <i class="bi bi-chevron-right"></i> <span>Data Anggota</span></div>
        <h1>Daftar Anggota Perpustakaan</h1>
        <p>Kelola informasi seluruh pengguna, ubah hak akses, atau hapus akun dari platform DIGILIB.</p>
    </div>
    <div class="page-head-actions">
        <button type="button" class="btn-blue" onclick="document.getElementById('addModal').classList.add('open')">
            <i class="bi bi-plus-circle"></i> Tambah Anggota
        </button>
    </div>
</div>

@if(session('success'))
    <div style="background: #dcfce7; color: #166534; padding: 16px; border-radius: 12px; margin-bottom: 24px; font-weight: 600;">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div style="background: #fee2e2; color: #991b1b; padding: 16px; border-radius: 12px; margin-bottom: 24px; font-weight: 600;">
        <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
    </div>
@endif

<div class="table-card">
    <table class="a-table">
        <thead>
            <tr>
                <th>PROFIL ANGGOTA</th>
                <th>EMAIL</th>
                <th>ROLE AKSES</th>
                <th>TANGGAL GABUNG</th>
                <th class="th-act" style="text-align: right;">AKSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>
                        <div class="name-cell">
                            <div style="width: 40px; height: 40px; border-radius: 50%; background: #e3e9fd; display: flex; align-items: center; justify-content: center; overflow: hidden; color: #1d4ed8; font-weight: 800; font-size: 16px;">
                                @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                @endif
                            </div>
                            <div>
                                <div class="n-title" style="display: flex; align-items: center; gap: 6px;">
                                    {{ $user->name }}
                                    @if($user->role === 'super_admin')
                                        <span title="Super Admin" style="color: #f59e0b; font-size: 18px;">👑</span>
                                    @endif
                                </div>
                                <div class="n-slug">ID: #{{ $user->id }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="color: #0e1d4a; font-weight: 500;">{{ $user->email }}</td>
                    <td>
                        @if($user->role === 'super_admin')
                            <span style="background: #fef3c7; color: #b45309; padding: 6px 12px; border-radius: 99px; font-size: 12px; font-weight: 700; display: inline-block;">Super Admin</span>
                        @elseif($user->role === 'admin')
                            <span style="background: #e3e9fd; color: #1d4ed8; padding: 6px 12px; border-radius: 99px; font-size: 12px; font-weight: 700; display: inline-block;">Admin</span>
                        @else
                            <span style="background: #f1f5f9; color: #475569; padding: 6px 12px; border-radius: 99px; font-size: 12px; font-weight: 700; display: inline-block;">User</span>
                        @endif
                    </td>
                    <td style="color: #64748b; font-size: 14px;">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                    <td class="act-cell" style="text-align: right;">
                        <div style="display: flex; gap: 8px; justify-content: flex-end;">
                            <button type="button" class="icon-btn btn-edit" title="Ubah Role" onclick="openEditModal({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ $user->role }}')">
                                <i class="bi bi-pencil"></i>
                            </button>
                            
                            @if(Auth::id() !== $user->id)
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus akun {{ addslashes($user->name) }} secara permanen?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-btn danger" title="Hapus Akun"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-row">
                        <i class="bi bi-people"></i>
                        <div>Belum ada anggota yang terdaftar.</div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- NAVIGASI HALAMAN SEDERHANA (TANPA IKON RAKSASA) -->
<div style="display: flex; justify-content: center; align-items: center; gap: 15px; margin-top: 30px; padding-bottom: 20px;">
    @if ($users->onFirstPage())
        <span style="color: #94a3b8; font-weight: 600; font-size: 14px;">&laquo; Sebelumnya</span>
    @else
        <a href="{{ $users->previousPageUrl() }}" style="color: #1d4ed8; font-weight: 600; font-size: 14px; text-decoration: none;">&laquo; Sebelumnya</a>
    @endif

    <span style="font-size: 14px; color: #64748b; font-weight: 600; background: #f1f5f9; padding: 8px 16px; border-radius: 8px;">
        Halaman {{ $users->currentPage() }} dari {{ $users->lastPage() }}
    </span>

    @if ($users->hasMorePages())
        <a href="{{ $users->nextPageUrl() }}" style="color: #1d4ed8; font-weight: 600; font-size: 14px; text-decoration: none;">Selanjutnya &raquo;</a>
    @else
        <span style="color: #94a3b8; font-weight: 600; font-size: 14px;">Selanjutnya &raquo;</span>
    @endif
</div>

<!-- Modal Tambah Anggota -->
<div class="modal-back" id="addModal">
    <div class="modal-box">
        <div class="modal-head">
            <h2>Tambah Anggota Baru</h2>
            <button type="button" class="icon-btn" onclick="document.getElementById('addModal').classList.remove('open')"><i class="bi bi-x-lg"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="modal-body">
                <div class="fg full">
                    <label>Nama Lengkap <em>*</em></label>
                    <input type="text" name="name" required>
                </div>
                <div class="fg full">
                    <label>Email <em>*</em></label>
                    <input type="email" name="email" required>
                </div>
                <div class="fg full">
                    <label>Password <em>*</em></label>
                    <input type="password" name="password" required minlength="6">
                </div>
                <div class="fg full">
                    <label>Role Akses <em>*</em></label>
                    <select name="role" required>
                        <option value="user">User (Anggota Biasa)</option>
                        <option value="admin">Admin Biasa</option>
                        <option value="super_admin">👑 Super Admin</option>
                    </select>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn-ghost" onclick="document.getElementById('addModal').classList.remove('open')">Batal</button>
                <button type="submit" class="btn-blue">Simpan Anggota</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Role -->
<div class="modal-back" id="editModal">
    <div class="modal-box" style="max-width: 400px;">
        <div class="modal-head">
            <h2>Ubah Role Pengguna</h2>
            <button type="button" class="icon-btn" onclick="document.getElementById('editModal').classList.remove('open')"><i class="bi bi-x-lg"></i></button>
        </div>
        <form id="editForm" method="POST" action="">
            @csrf @method('PUT')
            <div class="modal-body" style="grid-template-columns: 1fr;">
                <div class="fg">
                    <label>Nama Pengguna</label>
                    <input type="text" id="editName" disabled style="background: #f1f5f9; color: #64748b;">
                </div>
                <div class="fg">
                    <label>Pilih Role Akses <em>*</em></label>
                    <select name="role" id="editRole" required>
                        <option value="super_admin">👑 Super Admin</option>
                        <option value="admin">Admin Biasa</option>
                        <option value="user">User (Anggota)</option>
                    </select>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn-ghost" onclick="document.getElementById('editModal').classList.remove('open')">Batal</button>
                <button type="submit" class="btn-blue">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(id, name, role) {
        const form = document.getElementById('editForm');
        form.action = "/admin/users/" + id;
        document.getElementById('editName').value = name;
        document.getElementById('editRole').value = role;
        document.getElementById('editModal').classList.add('open');
    }
</script>
@endsection
