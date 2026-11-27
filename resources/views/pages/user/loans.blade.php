@extends('layouts.user')
@section('title', 'Pinjaman Saya - DIGILIB')

@section('content')
<h2 style="font-size: 24px; font-weight: 800; color: #0e1d4a; margin-bottom: 24px;">Pinjaman Saya</h2>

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

<div style="display: flex; flex-direction: column; gap: 16px;">
    @forelse($loans as $loan)
        <div style="background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; display: flex; gap: 20px; align-items: center; flex-wrap: wrap;">
            
            <!-- Cover -->
            <div style="width: 60px; height: 85px; background: #f1f5f9; border-radius: 6px; overflow: hidden; flex-shrink: 0;">
                @if($loan->book && $loan->book->cover_image)
                    <img src="{{ asset('storage/' . $loan->book->cover_image) }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #94a3b8;"><i class="bi bi-book"></i></div>
                @endif
            </div>

            <!-- Info -->
            <div style="flex: 1; min-width: 200px;">
                <h3 style="font-size: 16px; font-weight: 800; color: #0e1d4a; margin-bottom: 4px;">
                    {{ $loan->book->title ?? 'Buku telah dihapus' }}
                </h3>
                <p style="font-size: 13px; color: #64748b; margin-bottom: 8px;">{{ $loan->book->author ?? '-' }}</p>
                
                <div style="display: flex; gap: 15px; font-size: 12px; color: #64748b;">
                    <span><i class="bi bi-calendar-check"></i> Pinjam: {{ \Carbon\Carbon::parse($loan->borrowed_at)->format('d M Y') }}</span>
                    <span><i class="bi bi-calendar-x"></i> Tenggat: {{ \Carbon\Carbon::parse($loan->due_at)->format('d M Y') }}</span>
                </div>
            </div>

            <!-- Status & Aksi -->
            <div style="text-align: right; min-width: 150px;">
                @if($loan->status === 'active')
                    @if(\Carbon\Carbon::parse($loan->due_at)->isPast())
                        <span style="display: inline-block; background: #fee2e2; color: #dc2626; padding: 6px 12px; border-radius: 99px; font-size: 12px; font-weight: 700; margin-bottom: 10px;">
                            Terlambat
                        </span>
                    @else
                        <span style="display: inline-block; background: #dcfce7; color: #16a34a; padding: 6px 12px; border-radius: 99px; font-size: 12px; font-weight: 700; margin-bottom: 10px;">
                            Sedang Dipinjam
                        </span>
                    @endif
                    
                    <form action="{{ route('user.loans.return', $loan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin mengembalikan buku ini?');">
                        @csrf
                        <button type="submit" class="btn-primary" style="padding: 8px 16px; font-size: 12px; width: 100%;">
                            <i class="bi bi-box-arrow-in-down"></i> Kembalikan Buku
                        </button>
                    </form>
                @else
                    <span style="display: inline-block; background: #f1f5f9; color: #475569; padding: 6px 12px; border-radius: 99px; font-size: 12px; font-weight: 700;">
                        <i class="bi bi-check-circle-fill"></i> Selesai
                    </span>
                    <div style="font-size: 11px; color: #64748b; margin-top: 6px;">Dikembalikan: {{ \Carbon\Carbon::parse($loan->returned_at)->format('d M Y') }}</div>
                @endif
            </div>
        </div>
    @empty
        <div style="background: #fff; border-radius: 20px; padding: 60px; text-align: center; border: 1px dashed #cbd5e1;">
            <i class="bi bi-journal-x" style="font-size: 50px; color: #cbd5e1; display: block; margin-bottom: 15px;"></i>
            <h3 style="font-size: 20px; font-weight: 700; color: #0e1d4a; margin-bottom: 8px;">Belum ada pinjaman</h3>
            <p style="color: #64748b; margin-bottom: 20px;">Anda belum meminjam buku apapun dari perpustakaan.</p>
            <a href="/books" class="btn-primary" style="display: inline-block; padding: 12px 24px;">Jelajahi Katalog Buku</a>
        </div>
    @endforelse
</div>
@endsection
