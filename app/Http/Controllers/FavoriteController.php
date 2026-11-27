<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggle(Book $book)
    {
        // Cek apakah user sudah login (pengaman ganda)
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();
        $favorite = Favorite::where('user_id', $user->id)->where('book_id', $book->id)->first();

        if ($favorite) {
            // Jika sudah ada, hapus dari favorit
            $favorite->delete();
            return back()->with('success', 'Buku dihapus dari favorit.');
        } else {
            // Jika belum ada, tambahkan ke favorit
            Favorite::create([
                'user_id' => $user->id,
                'book_id' => $book->id
            ]);
            return back()->with('success', 'Buku berhasil ditambahkan ke favorit!');
        }
    }
}
