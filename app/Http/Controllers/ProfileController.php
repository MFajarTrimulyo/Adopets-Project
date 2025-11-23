<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('user_page.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'        => 'required|string|max:255',
            'username'    => 'required|string|max:255|unique:users,username,' . $user->id_user . ',id_user',
            'email'       => 'required|email|max:255|unique:users,email,' . $user->id_user . ',id_user',
            'telp_number' => 'nullable|string|max:50',
            'address'     => 'nullable|string|max:255',
            'photo_profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password'    => 'nullable|min:6|confirmed',
        ]);

        // update basic field
        $user->name        = $request->name;
        $user->username    = $request->username;
        $user->email       = $request->email;
        $user->telp_number = $request->telp_number;
        $user->address     = $request->address;

        // update foto profil
        if ($request->hasFile('photo_profile')) {
            // Hapus foto lama (opsional)
            if ($user->photo_profile && Storage::disk('public')->exists('profile/'.$user->photo_profile)) {
                Storage::disk('public')->delete('profile/'.$user->photo_profile);
            }

            $filename = time().'_'.$request->file('photo_profile')->getClientOriginalName();
            $request->file('photo_profile')->storeAs('profile', $filename, 'public');
            $user->photo_profile = $filename;
        }

        // update password jika diisi
        if ($request->filled('password')) {
            $user->password = $request->password; // otomatis hashed dari model
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
