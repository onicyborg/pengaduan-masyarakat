<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class MasyarakatController extends Controller
{
    public function index()
    {
        $masyarakats = User::whereHas('role', function ($query) {
            $query->where('name', 'user');
        })->latest()->get();

        return view('admin.masyarakat.index', compact('masyarakats'));
    }

    public function update(Request $request, User $masyarakat)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $masyarakat->id,
        ]);

        $masyarakat->update($request->only('name', 'email'));

        return back()->with('success', 'Data masyarakat berhasil diperbarui.');
    }
}
