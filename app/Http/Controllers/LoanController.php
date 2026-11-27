<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LoanController extends Controller
{
    // Fungsi untuk meminjam buku
    public function store(Book $book)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login untuk meminjam buku.');
        }

        $user = Auth::user();

        // Cek apakah buku sudah dipinjam oleh user ini dan belum dikembalikan
        $existing = Loan::where('user_id', $user->id)
                        ->where('book_id', $book->id)
                        ->where('status', 'active')
                        ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah meminjam buku ini.');
        }

        // Buat data pinjaman baru (durasi 7 hari)
        Loan::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrowed_at' => Carbon::now(),
            'due_at' => Carbon::now()->addDays(7),
            'status' => 'active'
        ]);

        return back()->with('success', 'Buku berhasil dipinjam! Silakan baca di menu Pinjaman Saya.');
    }

    // Fungsi untuk halaman panduan
    public function guide()
    {
        return view('pages.guide');
    }
}
