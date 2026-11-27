<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membaca: {{ $book->title }} - DIGILIB</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Lora:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f4f6fb; color: #1e293b; height: 100vh; display: flex; overflow: hidden; font-family: 'Inter', sans-serif; }
        
        .reader-sidebar { width: 300px; background: #fff; border-right: 1px solid #e2e8f0; display: flex; flex-direction: column; height: 100vh; flex-shrink: 0; }
        .sidebar-header { padding: 24px; border-bottom: 1px solid #e2e8f0; }
        .btn-back { display: inline-flex; align-items: center; gap: 8px; color: #64748b; text-decoration: none; font-size: 14px; font-weight: 600; margin-bottom: 24px; transition: 0.2s; }
        .btn-back:hover { color: #1d4ed8; }
        .book-info { display: flex; gap: 16px; align-items: center; }
        .book-cover { width: 60px; height: 85px; object-fit: cover; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .book-meta h2 { font-size: 16px; font-weight: 800; line-height: 1.3; margin-bottom: 4px; color: #0f172a; }
        .book-meta p { font-size: 13px; color: #64748b; }

        .reader-main { flex: 1; display: flex; flex-direction: column; background: #f4f6fb; position: relative; overflow-y: auto; }
        
        .text-content { max-width: 800px; margin: 40px auto; background: #fff; padding: 60px 80px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; min-height: 90vh; }
        .text-content h1 { font-family: 'Inter', sans-serif; font-size: 36px; font-weight: 800; color: #0f172a; margin-bottom: 30px; text-align: center; }
        .text-content .author { text-align: center; color: #64748b; font-size: 16px; margin-bottom: 40px; }
        
        .story-body { font-family: 'Lora', serif; font-size: 18px; line-height: 1.9; color: #334155; white-space: pre-wrap; text-align: justify; }
    </style>
</head>
<body>

    <aside class="reader-sidebar">
        <div class="sidebar-header">
            <a href="{{ route('books.show', $book->id) }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <div class="book-info">
                @if($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="Cover" class="book-cover">
                @else
                    <div class="book-cover" style="background: #e2e8f0; display: flex; align-items: center; justify-content: center; color: #94a3b8;"><i class="bi bi-book"></i></div>
                @endif
                <div class="book-meta">
                    <h2>{{ $book->title }}</h2>
                    <p>{{ $book->author }}</p>
                </div>
            </div>
        </div>
    </aside>

    <main class="reader-main">
        <div class="text-content">
            <h1>{{ $book->title }}</h1>
            <div class="author">Karya: {{ $book->author }}</div>
            
            <div class="story-body">
                @if($book->content)
                    {!! nl2br(e($book->content)) !!}
                @else
                    <p><em>Belum ada isi cerita. Silakan tambahkan melalui halaman Admin.</em></p>
                @endif
            </div>
        </div>
    </main>

</body>
</html>
