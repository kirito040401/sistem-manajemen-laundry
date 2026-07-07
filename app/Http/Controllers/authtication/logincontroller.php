<?php

namespace App\Http\Controllers\authtication;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class logincontroller extends Controller
{
    //
    public function showLogin()
    {
        session(['captcha' => $this->generateCaptcha()]);
        return view('authtication.login');
    }

    public function authLogin(Request $request)
    {
        // ================= VALIDASI
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'captcha' => 'required|string'
        ]);

        // ================= CAPTCHA
        if ($request->captcha != session('captcha')) {

            return response()->json([
                'status' => 'error',
                'message' => 'Captcha tidak sesuai.'
            ], 422);
        }

        // ================= LOGIN
        if (!Auth::attempt([
            'username' => $request->username,
            'password' => $request->password
        ], $request->remember)) {

            return response()->json([
                'status' => 'error',
                'message' => 'Username atau Password salah.'
            ], 401);
        }

        // ================= REGENERATE SESSION
        $request->session()->regenerate();

        // ================= LOAD USER + ROLE + PERMISSION
        $user = Auth::user()->load('role.permissions');

        // ================= CEK ROLE
        if (!$user->role) {

            Auth::logout();

            return response()->json([
                'status' => 'error',
                'message' => 'User belum memiliki Role.'
            ], 403);
        }

        // ================= AMBIL SEMUA PERMISSION
        $permissions = $user->role
            ->permissions
            ->pluck('nama_permission')
            ->toArray();

        // ================= SIMPAN KE SESSION
        session([
            'role_id' => $user->role->id,
            'role_name' => $user->role->nama_role,
            'level' => $user->level,
            'permissions' => $permissions
        ]);

        // ================= CEK LEVEL
        switch ((int) $user->level) {

            case 0:
                $message = 'Selamat Datang Super Admin 👑';
                break;

            case 1:
                $message = 'Selamat Datang Pegawai 👨‍💼';
                break;

            case 2:
                $message = 'Selamat Datang Admin 🛠';
                break;

            default:

                Auth::logout();

                return response()->json([
                    'status' => 'error',
                    'message' => 'Level user tidak valid.'
                ], 403);
        }

        // ================= GENERATE CAPTCHA BARU
        session([
            'captcha' => $this->generateCaptcha()
        ]);

        // ================= RESPONSE
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'nama' => $user->name,
                'email' => $user->email,
                'level' => $user->level,
                'role' => $user->role->nama_role,
                'permissions' => $permissions
            ],
            'redirect' => route('dashboard')
        ]);
    }
    private function generateCaptcha($length = 6)
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';

        $captcha = '';

        for ($i = 0; $i < $length; $i++) {
            $captcha .= $chars[random_int(0, strlen($chars) - 1)];
        }

        return $captcha;
    }
    public function reloadCaptcha()
    {
        $captcha = $this->generateCaptcha();

        session([
            'captcha' => $captcha
        ]);

        return response()->json([
            'captcha' => $captcha
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
