@extends('admin.layout')

@section('title', 'DIGILIB - Peminjaman Aktif')

@section('content')
<div class="page-head">
    <div class="page-head-text">
        <div class="crumbs">Sirkulasi <i class="bi bi-chevron-right"></i> <span>Peminjaman Aktif</span></div>
        <h1>Peminjaman Aktif</h1>
        <p>Daftar buku yang sedang dipinjam oleh anggota perpustakaan.</p>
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
                <th>PEMINJAM</th>
                <th>JUDUL BUKU</th>
                <th>TANGGAL PINJAM</th>
                <th>TENGGAT</th>
                <th class="th-act" style="text-align: right;">AKSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse($loans as $loan)
                <tr>
                    <td>
                        <div style="font-weight: 700; color: #0e1d4a;">{{ $loan->user->name ?? 'User Dihapus' }}</div>
                        <div style="font-size: 12px; color: #64748b;">{{ $loan->user->email ?? '-' }}</div>
                    </td>
                    <td>
                        <div style="font-weight: 600; color: #0e1d4a;">{{ $loan->book->title ?? 'Buku Dihapus' }}</div>
                    </td>
                    <td style="color: #64748b; font-size: 14px;">
                        {{ \Carbon\Carbon::parse($loan->borrowed_at)->format('d M Y') }}
                    </td>
                    <td>
                        @if(\Carbon\Carbon::parse($loan->due_at)->isPast())
                            <span style="background: #fee2e2; color: #dc2626; padding: 6px 12px; border-radius: 99px; font-size: 12px; font-weight: 700;">
                                Terlambat ({{ \Carbon\Carbon::parse($loan->due_at)->format('d M Y') }})
                            </span>
                        @else
                            <span style="background: #fef3c7; color: #d97706; padding: 6px 12px; border-radius: 99px; font-size: 12px; font-weight: 700;">
                                {{ \Carbon\Carbon::parse($loan->due_at)->format('d M Y') }}
                            </span>
                        @endif
                    </td>
                    <td class="act-cell" style="text-align: right;">
                        <form action="{{ route('admin.loans.return', $loan->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-blue" style="padding: 8px 16px; font-size: 12px;" onclick="return confirm('Proses pengembalian buku ini?');">
                                <i class="bi bi-box-arrow-in-down"></i> Kembalikan
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-row">
                        <i class="bi bi-inbox"></i>
                        <div>Tidak ada peminjaman aktif saat ini.</div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
