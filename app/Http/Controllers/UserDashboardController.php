<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserDashboardController extends Controller
{
    public function profile()
    {
        $user = Auth::user();
        return view('pages.user.profile', compact('user'));
    }

    public function favorites()
    {
        $favorites = Auth::user()->favorites()->with('book.category')->latest()->paginate(8);
        return view('pages.user.favorites', compact('favorites'));
    }

    public function loans()
    {
        $loans = Auth::user()->loans()->with('book')->latest()->paginate(8);
        return view('pages.user.loans', compact('loans'));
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
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Pengaturan berhasil diperbarui!');
    }
}
