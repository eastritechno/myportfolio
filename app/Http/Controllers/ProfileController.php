<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        // arahkan ke file yang kamu tentukan
        return view('pages.auth.profile');
    }

    public function update(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $user = Auth::user();
        $user->name = $request->name;
        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePhoto(Request $request)
    {
        $request->validate(['photo' => 'image|max:2048']);
        $user = Auth::user();

        if ($user->profile_photo_path) {
            Storage::delete('public/' . $user->profile_photo_path);
        }

        $path = $request->file('photo')->store('profile-photos', 'public');
        $user->profile_photo_path = $path;
        $user->save();

        return back()->with('success', 'Foto profil berhasil diperbarui!');
    }
}
