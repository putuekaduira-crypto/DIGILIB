<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil data statistik
        $totalBuku = Book::count();
        $totalKategori = Category::count();
        $totalAnggota = User::where('role', 'member')->count(); // Atau User::count() jika tidak ada role
        
        // Mengambil 5 buku terbaru untuk ditampilkan di tabel
        $bukuTerbaru = Book::with('category')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBuku', 
            'totalKategori', 
            'totalAnggota', 
            'bukuTerbaru'
        ));
    }
}
