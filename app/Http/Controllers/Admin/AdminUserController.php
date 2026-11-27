<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::orderByRaw("FIELD(role, 'super_admin', 'admin', 'user')")->orderBy('name')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    // FITUR TAMBAH USER BARU
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|in:super_admin,admin,user',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return back()->with('success', 'Anggota baru berhasil ditambahkan!');
    }

    public function update(Request $request, User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->with('error', 'Anda tidak bisa mengubah role Anda sendiri.');
        }

        $request->validate([
            'role' => 'required|in:super_admin,admin,user'
        ]);

        $user->update(['role' => $request->role]);
        return back()->with('success', 'Role pengguna berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        $user->delete();
        return back()->with('success', 'Akun anggota berhasil dihapus.');
    }
}
