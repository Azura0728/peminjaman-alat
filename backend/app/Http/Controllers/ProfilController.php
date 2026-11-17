<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profil.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'no_hp'    => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6|confirmed',
            'foto'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['name', 'email', 'no_hp']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('foto')) {
            if ($user->foto && file_exists(public_path($user->foto))) {
                unlink(public_path($user->foto));
            }
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/profil'), $filename);
            $data['foto'] = 'storage/profil/' . $filename;
        }

        $user->update($data);

        return redirect()->route('profil.edit')->with('success', 'Profil berhasil diperbarui.');
    }

    public function resetFoto()
    {
        $user = Auth::user();

        if ($user->foto && str_starts_with($user->foto, 'storage/profil/')) {
            $fotoPath = public_path('storage/profil/' . basename($user->foto));

            if (is_file($fotoPath) && !unlink($fotoPath)) {
                return redirect()->route('profil.edit')->with('error', 'Foto profil gagal dihapus.');
            }
        }

        $user->update(['foto' => null]);

        return redirect()->route('profil.edit')->with('success', 'Foto profil berhasil direset.');
    }
}