<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $book->title }} - DIGILIB</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body style="background-color: #f4f6fb;">

    @include('pages.partials.navbar')

    <div class="container" style="padding: 40px 32px; max-width: 1000px;">
        
        <a href="/books" style="display: inline-flex; align-items: center; gap: 8px; color: #64748b; font-weight: 600; margin-bottom: 30px; text-decoration: none;">
            <i class="bi bi-arrow-left"></i> Kembali ke Katalog
        </a>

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

        <div style="background: #ffffff; border-radius: 24px; padding: 40px; box-shadow: 0 10px 30px rgba(14, 29, 74, 0.05); border: 1px solid #e2e8f0; display: flex; gap: 40px; flex-wrap: wrap;">
            
            <div style="width: 300px; flex-shrink: 0;">
                @if($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" style="width: 100%; border-radius: 12px; box-shadow: 0 15px 25px rgba(0,0,0,0.15);">
                @else
                    <div style="width: 100%; aspect-ratio: 2/3; background: linear-gradient(135deg, #e3e9fd, #c4d1f8); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 80px; color: #1d4ed8;">
                        <i class="bi bi-book"></i>
                    </div>
                @endif
                
                <div style="margin-top: 25px; display: flex; flex-direction: column; gap: 12px;">
                    <div style="display: flex; gap: 10px;">
                        @if($book->content || $book->file_path)
                            <a href="{{ route('books.read', $book->id) }}" class="btn-primary" style="flex: 1; display: flex; justify-content: center; align-items: center; gap: 8px; padding: 14px; font-size: 15px; border-radius: 10px;">
                                <i class="bi bi-book"></i> Baca
                            </a>
                        @endif
                        
                        @auth
                            <form action="{{ route('loans.store', $book->id) }}" method="POST" style="flex: 1;">
                                @csrf
                                <button type="submit" style="width: 100%; padding: 14px; background: #0e1d4a; border: none; border-radius: 10px; font-weight: 600; font-size: 15px; color: #fff; cursor: pointer; display: flex; justify-content: center; align-items: center; gap: 8px;">
                                    <i class="bi bi-bookmark-plus"></i> Pinjam
                                </button>
                            </form>
                        @endauth
                    </div>
                    
                    @auth
                        <form action="{{ route('favorites.toggle', $book->id) }}" method="POST">
                            @csrf
                            <button type="submit" style="width: 100%; padding: 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; font-weight: 600; font-size: 15px; color: #0e1d4a; cursor: pointer; display: flex; justify-content: center; align-items: center; gap: 8px;">
                                <i class="bi bi-heart"></i> Tambah ke Favorit
                            </button>
                        </form>
                    @endauth
                </div>
            </div>

            <div style="flex: 1; min-width: 300px;">
                <span style="background: #e3e9fd; color: #1d4ed8; padding: 6px 14px; border-radius: 99px; font-size: 13px; font-weight: 700; display: inline-block; margin-bottom: 20px;">
                    {{ $book->category->name ?? 'Umum' }}
                </span>
                
                <h1 style="font-size: 38px; font-weight: 800; color: #0e1d4a; margin-bottom: 10px; line-height: 1.2;">{{ $book->title }}</h1>
                <p style="font-size: 18px; color: #566079; margin-bottom: 30px;">Oleh: <strong style="color: #0e1d4a;">{{ $book->author }}</strong></p>

                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px;">
                    <div style="background: #f8f9fc; padding: 16px; border-radius: 12px; border: 1px solid #e5e8f0;">
                        <div style="font-size: 11px; font-weight: 700; color: #64748b; margin-bottom: 4px; text-transform: uppercase;">Penerbit</div>
                        <div style="font-weight: 600; color: #0e1d4a;">{{ $book->publisher ?? '-' }}</div>
                    </div>
                    <div style="background: #f8f9fc; padding: 16px; border-radius: 12px; border: 1px solid #e5e8f0;">
                        <div style="font-size: 11px; font-weight: 700; color: #64748b; margin-bottom: 4px; text-transform: uppercase;">Tahun Terbit</div>
                        <div style="font-weight: 600; color: #0e1d4a;">{{ $book->year ?? '-' }}</div>
                    </div>
                    <div style="background: #f8f9fc; padding: 16px; border-radius: 12px; border: 1px solid #e5e8f0;">
                        <div style="font-size: 11px; font-weight: 700; color: #64748b; margin-bottom: 4px; text-transform: uppercase;">ISBN</div>
                        <div style="font-weight: 600; color: #0e1d4a;">{{ $book->isbn ?? '-' }}</div>
                    </div>
                    <div style="background: #f8f9fc; padding: 16px; border-radius: 12px; border: 1px solid #e5e8f0;">
                        <div style="font-size: 11px; font-weight: 700; color: #64748b; margin-bottom: 4px; text-transform: uppercase;">Format</div>
                        <div style="font-weight: 600; color: #0e1d4a;">{{ $book->format ?? 'Teks Digital' }}</div>
                    </div>
                </div>

                <h3 style="font-size: 20px; font-weight: 700; color: #0e1d4a; margin-bottom: 12px;">Sinopsis</h3>
                <p style="font-size: 15.5px; line-height: 1.8; color: #566079; text-align: justify;">
                    {{ $book->description ?? 'Belum ada sinopsis untuk buku ini.' }}
                </p>
            </div>
        </div>
    </div>

</body>
</html>
