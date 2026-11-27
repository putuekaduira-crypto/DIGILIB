<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rack;
use Illuminate\Http\Request;

class AdminRackController extends Controller
{
    public function index()
    {
        $racks = Rack::latest()->get();
        return view('admin.racks.index', compact('racks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'location' => 'nullable|string|max:100',
            'capacity' => 'required|integer|min:1',
        ]);

        Rack::create($request->all());
        return back()->with('success', 'Rak berhasil ditambahkan!');
    }

    public function destroy(Rack $rack)
    {
        $rack->delete();
        return back()->with('success', 'Rak berhasil dihapus!');
    }
}
