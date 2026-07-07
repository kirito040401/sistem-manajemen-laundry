<?php

namespace App\Http\Controllers\authtication;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class profilecontroller extends Controller
{
    //
    public function showProfile()
    {
        return view('authtication.profile-user');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255|unique:pegawais,username,' . $user->id,
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:pegawais,email,' . $user->id,
            'photo'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password' => 'nullable|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user->username = $request->username;
        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        // FOTO (PAKAI photo_user)
        if ($request->hasFile('photo')) {

            if ($user->photo_user && Storage::disk('public')->exists('user/' . $user->photo_user)) {
                Storage::disk('public')->delete('user/' . $user->photo_user);
            }

            $filename = uniqid() . '.' . $request->photo->extension();
            $request->photo->storeAs('user', $filename, 'public');

            $user->photo_user = $filename;
        }

        $user->save();

        return response()->json([
            'message' => 'Profil berhasil diperbarui'
        ]);
    }
}
