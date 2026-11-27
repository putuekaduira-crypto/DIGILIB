<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AdminProfileController extends Controller
{
    public function index()
    {
        // Pastikan hanya Super Admin yang bisa masuk
        if (Auth::user()->role !== 'super_admin') {
            return redirect('/admin')->with('error', 'Halaman ini khusus Super Admin.');
        }

        return view('admin.profile');
    }
}
