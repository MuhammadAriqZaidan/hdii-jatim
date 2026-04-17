<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class AuthController extends Controller
{
    public function showLogin()
    {
        return Inertia::render('Auth/Login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->is_default_password) {
                return redirect()->intended('/reset-password');
            }

            if ($user->is_admin) {
                return redirect()->intended('/admin/dashboard');
            }

            if ($user->is_sponsor) {
                return redirect()->intended('/sponsor/dashboard');
            }

            if ($user->is_guest) {
                if (!$user->is_active) {
                    Auth::logout();
                    return back()->withErrors([
                        'email' => 'Akun tamu Anda sudah tidak aktif (melebihi 50 hari). Silakan daftar kembali.',
                    ]);
                }
                return redirect()->intended('/guest/dashboard');
            }

            if (!$user->is_paid) {
                return redirect()->intended('/payment');
            }

            return redirect()->intended('/member/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau Password salah.',
        ])->onlyInput('email');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->where(fn($query) => $query->where('is_active', true))
            ],
            'institution' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:255',
            'membership_type' => 'required|string|max:255',
            'education' => 'nullable|string|max:255',
            'experience' => 'nullable|string',
            'doc_link' => 'nullable|url|max:255',
            'portfolio_link' => 'nullable|url|max:255',
            'extra_message' => 'nullable|string',
        ]);

        // Default password required by user
        $defaultPassword = 'HDII98765432PW';

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($defaultPassword),
            'is_default_password' => true,
            'is_paid' => false,
            'registration_step' => 'template',
            'institution' => $validated['institution'],
            'phone' => $validated['phone'],
            'city' => $validated['city'],
            'membership_type' => $validated['membership_type'],
            'education' => $validated['education'],
            'experience' => $validated['experience'],
            'doc_link' => $validated['doc_link'],
            'portfolio_link' => $validated['portfolio_link'],
            'extra_message' => $validated['extra_message'],
        ]);

        return redirect('/login')->with('success', 'Akun template telah dibuat. Silakan login dengan password default: ' . $defaultPassword);
    }

    public function showRegisterGuest()
    {
        return Inertia::render('Auth/RegisterGuest');
    }

    public function registerGuest(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->where(fn($query) => $query->where('is_active', true))
            ],
            'phone' => 'required|string|max:20',
            'institution' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'institution' => $validated['institution'],
            'password' => Hash::make($validated['password']),
            'is_guest' => true,
            'is_active' => true,
            'is_default_password' => false,
            'is_paid' => true, // Guests don't need payment verification
        ]);

        return redirect('/login')->with('success', 'Pendaftaran berhasil! Silakan login dengan akun Anda.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
