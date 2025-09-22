<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    public function index()
    {
        $petugas = User::whereHas('role', function ($query) {
            $query->where('name', 'admin');
        })->latest()->get();

        return view('admin.petugas.index', compact('petugas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $petugasRole = Role::where('name', 'admin')->firstOrFail();

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $petugasRole->id,
        ]);

        return back()->with('success', 'Petugas baru berhasil ditambahkan.');
    }

    public function update(Request $request, User $petugas)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $petugas->id,
        ]);

        $petugas->update($request->only('name', 'email'));

        return back()->with('success', 'Data petugas berhasil diperbarui.');
    }

    public function destroy(User $petugas)
    {
        if ($petugas->id === 1) {
            return back()->with('error', 'Kepala admin tidak dapat dihapus.');
        }
        $petugas->delete();
        return back()->with('success', 'Petugas berhasil dihapus.');
    }
}
