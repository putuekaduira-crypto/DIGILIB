<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $semuaKategori = Category::orderBy('name')->get();
        $kategoriPopuler = Category::withCount('books')->orderByDesc('books_count')->take(6)->get();
        $topikPopuler = Category::withCount('books')->orderByDesc('books_count')->take(5)->pluck('name');
        $totalBuku    = Book::count();
        $totalAnggota = User::where('role', 'user')->count();

        // AMBIL DATA BUKU UNTUK BERANDA (Baru)
        $bukuPopuler = Book::with('category')->inRandomOrder()->take(4)->get();
        $bukuTerbaru = Book::with('category')->latest()->take(3)->get();

        $favoritCount  = 0;
        $pinjamanAktif = 0;
        $riwayatCount  = 0;
        $bukuFavorit   = collect();
        $notifications = collect();
        $notifCount    = 0;

        if (Auth::check()) {
            $user = Auth::user();
            if (method_exists($user, 'favorites')) {
                $favoritCount = $user->favorites()->count();
                $bukuFavorit  = $user->favorites()->with('book')->latest()->take(2)->get()->pluck('book')->filter();
            }
        }

        return view('pages.home', compact(
            'semuaKategori', 'kategoriPopuler', 'topikPopuler',
            'totalBuku', 'totalAnggota', 'bukuPopuler', 'bukuTerbaru',
            'favoritCount', 'pinjamanAktif', 'riwayatCount',
            'bukuFavorit', 'notifications', 'notifCount'
        ));
    }
}
