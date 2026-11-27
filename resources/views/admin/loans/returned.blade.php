@extends('admin.layout')

@section('title', 'DIGILIB - Pengembalian Buku')

@section('content')
<div class="page-head">
    <div class="page-head-text">
        <div class="crumbs">Sirkulasi <i class="bi bi-chevron-right"></i> <span>Pengembalian Buku</span></div>
        <h1>Riwayat Pengembalian Buku</h1>
        <p>Daftar buku yang telah selesai dipinjam dan dikembalikan oleh anggota.</p>
    </div>
</div>

<div class="table-card">
    <table class="a-table">
        <thead>
            <tr>
                <th>PEMINJAM</th>
                <th>JUDUL BUKU</th>
                <th>TANGGAL DIKEMBALIKAN</th>
                <th>STATUS</th>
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
                        {{ \Carbon\Carbon::parse($loan->returned_at)->format('d M Y') }}
                    </td>
                    <td>
                        <span style="background: #dcfce7; color: #16a34a; padding: 6px 12px; border-radius: 99px; font-size: 12px; font-weight: 700;">
                            <i class="bi bi-check-circle-fill"></i> Selesai
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty-row">
                        <i class="bi bi-inbox"></i>
                        <div>Belum ada buku yang dikembalikan.</div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
