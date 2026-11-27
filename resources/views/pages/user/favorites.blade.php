@extends('layouts.user')
@section('title', 'Buku Favorit - DIGILIB')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <h2 style="font-size: 24px; font-weight: 800; color: #0e1d4a;">Buku Favorit Saya</h2>
    <a href="/books" style="color: #1d4ed8; font-weight: 600; text-decoration: none;">Cari Buku Lain <i class="bi bi-arrow-right"></i></a>
</div>

@if($favorites->count() > 0)
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
        @foreach($favorites as $fav)
            <div style="background: #fff; border-radius: 16px; padding: 20px; display: flex; gap: 15px; border: 1px solid #e2e8f0; align-items: center;">
                @if($fav->book->cover_image)
                    <img src="{{ asset('storage/' . $fav->book->cover_image) }}" style="width: 60px; height: 85px; object-fit: cover; border-radius: 8px;">
                @else
                    <div style="width: 60px; height: 85px; background: #e2e8f0; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #94a3b8;"><i class="bi bi-book"></i></div>
                @endif
                <div>
                    <h3 style="font-size: 16px; font-weight: 700; color: #0e1d4a; margin-bottom: 4px; line-height: 1.3;">{{ $fav->book->title }}</h3>
                    <p style="font-size: 13px; color: #64748b; margin-bottom: 10px;">{{ $fav->book->author }}</p>
                    <a href="{{ route('books.show', $fav->book->id) }}" style="font-size: 13px; font-weight: 600; color: #1d4ed8; text-decoration: none;">Lihat Detail &rarr;</a>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div style="background: #fff; border-radius: 20px; padding: 60px; text-align: center; border: 1px dashed #cbd5e1;">
        <i class="bi bi-heartbreak" style="font-size: 50px; color: #cbd5e1; display: block; margin-bottom: 15px;"></i>
        <h3 style="font-size: 20px; font-weight: 700; color: #0e1d4a; margin-bottom: 8px;">Belum ada buku favorit</h3>
        <p style="color: #64748b;">Anda belum menambahkan buku apapun ke daftar favorit.</p>
    </div>
@endif
@endsection
