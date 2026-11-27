<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminBookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category');
        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }
        $books = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();
        return view('admin.books.index', compact('books', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'author' => 'required|string|max:255',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'file_path' => 'nullable|mimes:pdf|max:10240',
        ]);

        $data = $request->except(['cover_image', 'file_path']);
        $data['slug'] = Str::slug($request->title);
        $data['format'] = 'PDF';
        
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        if ($request->hasFile('file_path')) {
            $file = $request->file('file_path');
            $data['file_path'] = $file->store('books', 'public');
            $data['file_size'] = round($file->getSize() / 1048576, 1) . ' MB';
        }

        Book::create($data);
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diterbitkan!');
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'author' => 'required|string|max:255',
        ]);

        $data = $request->except(['cover_image', 'file_path']);
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) Storage::disk('public')->delete($book->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        if ($request->hasFile('file_path')) {
            if ($book->file_path) Storage::disk('public')->delete($book->file_path);
            $file = $request->file('file_path');
            $data['file_path'] = $file->store('books', 'public');
            $data['file_size'] = round($file->getSize() / 1048576, 1) . ' MB';
        }

        $book->update($data);
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Book $book)
    {
        if ($book->cover_image) Storage::disk('public')->delete($book->cover_image);
        if ($book->file_path) Storage::disk('public')->delete($book->file_path);
        $book->delete();
        return back()->with('success', 'Buku berhasil dihapus!');
    }
}
