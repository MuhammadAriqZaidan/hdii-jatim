<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;

class ResetPasswordController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        if (!$user || !$user->is_default_password) {
            return redirect('/');
        }

        return Inertia::render('Auth/ResetPassword');
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->is_default_password) {
            return redirect('/');
        }

        $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user->forceFill([
            'password' => Hash::make($request->password),
            'is_default_password' => false,
        ])->save();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Password berhasil diubah. Silakan login dengan password baru Anda.');
    }
}
