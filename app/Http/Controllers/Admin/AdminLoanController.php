<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminLoanController extends Controller
{
    // Menampilkan buku yang sedang dipinjam
    public function active()
    {
        $loans = Loan::with(['user', 'book'])
            ->where('status', 'active')
            ->orderBy('due_at', 'asc')
            ->get();
            
        return view('admin.loans.active', compact('loans'));
    }

    // Menampilkan riwayat buku yang sudah dikembalikan
    public function returned()
    {
        $loans = Loan::with(['user', 'book'])
            ->where('status', 'returned')
            ->orderBy('updated_at', 'desc')
            ->get();
            
        return view('admin.loans.returned', compact('loans'));
    }

    // Memproses pengembalian buku
    public function returnBook(Loan $loan)
    {
        $loan->update([
            'status' => 'returned',
            'returned_at' => Carbon::now()
        ]);

        return back()->with('success', 'Buku berhasil dikembalikan!');
    }
}
