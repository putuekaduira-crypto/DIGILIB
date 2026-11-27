<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;

class PageController extends Controller
{
    public function about()
    {
        $totalBuku     = Book::count();
        $totalKategori = Category::aktif()->count();
        $totalAnggota  = User::count();

        return view('pages.about', compact('totalBuku', 'totalKategori', 'totalAnggota'));
    }
}
