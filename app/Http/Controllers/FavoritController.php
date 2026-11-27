<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class FavoritController extends Controller
{
    public function index(Request $request)
    {
        $buku = $request->user()->favoriteBooks()->with('category')->latest('favorites.created_at')->paginate(12);

        // Pakai view katalog milikmu, atau buat resources/views/favorit.blade.php
        return view('favorit', compact('buku'));
    }

    public function toggle(Request $request, Book $book)
    {
        // Tambah jika belum ada, hapus jika sudah ada
        $request->user()->favoriteBooks()->toggle($book->id);

        return back();
    }
}

/* =====================================================================
   TAMBAHKAN di HomeController@index (beranda) — sisanya tetap punyamu:

   use App\Models\Book;

   $bukuPopuler = Book::with('category')
       ->withCount('loans')            // sesuaikan nama relasi peminjamanmu
       ->orderByDesc('loans_count')
       ->take(8)->get();

   $bukuTerbaru = Book::latest()->take(3)->get();

   $favoritIds = auth()->check()
       ? auth()->user()->favoriteBooks()->pluck('books.id')->all()
       : [];

   return view('beranda', compact(
       'semuaKategori', 'topikPopuler', 'totalBuku', 'totalAnggota',
       'kategoriPopuler', 'bukuPopuler', 'bukuTerbaru', 'favoritIds'
   ));
   ===================================================================== */

/* =====================================================================
   app/Models/User.php — tambahkan relasi:

   public function favoriteBooks()
   {
       return $this->belongsToMany(\App\Models\Book::class, 'favorites')
                   ->withTimestamps();
   }

   app/Models/Book.php — tambahkan accessor cover:

   public function getCoverUrlAttribute(): string
   {
       return $this->cover
           ? asset('storage/' . $this->cover)
           : asset('images/cover-default.png');
   }

   Kolom yang dipakai di tampilan buku: title, author, cover, category_id,
   rating, rating_count, is_ebook (boolean), format, pages.
   ===================================================================== */

/* =====================================================================
   Migration tabel pivot favorit:

   Schema::create('favorites', function (Blueprint $table) {
       $table->id();
       $table->foreignId('user_id')->constrained()->cascadeOnDelete();
       $table->foreignId('book_id')->constrained()->cascadeOnDelete();
       $table->timestamps();
       $table->unique(['user_id', 'book_id']);
   });
   ===================================================================== */
