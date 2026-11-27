<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category');

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%$q%")
                    ->orWhere('author', 'like', "%$q%");
            });
        }

        $books = $query->latest()->paginate(12)->withQueryString();
        $semuaKategori = Category::orderBy('name')->get();

        return view('pages.books', compact('books', 'semuaKategori'));
    }

    public function show(Book $book)
    {
        return view('pages.book-detail', compact('book'));
    }

    public function read(Book $book)
    {
        return view('pages.book-reader', compact('book'));
    }
}
