<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Loan;
use Carbon\Carbon;

class UserController extends Controller
{
    public function profile()
    {
        return view('pages.user.profile', ['user' => Auth::user()]);
    }

    public function favorites()
    {
        $favorites = Auth::user()->favorites()->with('book')->latest()->get();
        return view('pages.user.favorites', compact('favorites'));
    }

    public function loans()
    {
        // Ambil data pinjaman user yang sedang login
        $loans = Loan::with('book')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('pages.user.loans', compact('loans'));
    }

    // Fungsi untuk user mengembalikan buku sendiri
    public function returnBook(Loan $loan)
    {
        // Pastikan user hanya bisa mengembalikan bukunya sendiri
        if ($loan->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak berhak mengembalikan buku ini.');
        }

        $loan->update([
            'status' => 'returned',
            'returned_at' => Carbon::now()
        ]);

        return back()->with('success', 'Buku berhasil dikembalikan. Terima kasih!');
    }

    public function settings()
    {
        return view('pages.user.settings');
    }

    public function updateSettings(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Pengaturan berhasil diperbarui!');
    }
}
