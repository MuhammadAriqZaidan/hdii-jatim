<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function dashboard()
    {
        return Inertia::render('Admin/Dashboard', [
            'user' => auth()->user()
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'institution' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:255',
            'education' => 'nullable|string|max:255',
            'experience' => 'nullable|string',
        ]);

        $user->update($validated);

        return redirect()->back()->with('success', 'Profil Admin berhasil diperbarui!');
    }

    public function registrants()
    {
        // Ambil pendaftar baru (Belum punya Nomor Anggota)
        // Bukan Admin, Bukan Sponsor
        $registrants = User::where('is_admin', false)
            ->where('is_sponsor', false)
            ->whereNull('member_number')
            ->get();

        return Inertia::render('Admin/Registrants', [
            'registrants' => $registrants
        ]);
    }

    public function members()
    {
        // Ambil Anggota Resmi (Sudah punya Nomor Anggota)
        $members = User::whereNotNull('member_number')
            ->where('is_admin', false)
            ->where('is_sponsor', false)
            ->get();

        return Inertia::render('Admin/Members', [
            'members' => $members
        ]);
    }

    public function registrantDetail(User $user)
    {
        // Pastikan yang dilihat bukan admin atau sponsor
        if ($user->is_admin || $user->is_sponsor) {
            return redirect()->route('admin.registrants')->with('error', 'Hanya dapat melihat detail pendaftar biasa.');
        }

        return Inertia::render('Admin/RegistrantDetail', [
            'registrant' => $user
        ]);
    }

    public function verifyMember(Request $request, User $user)
    {
        $request->validate([
            'member_number' => 'required|string|unique:users,member_number',
        ]);

        $user->update([
            'member_number' => $request->member_number,
        ]);

        return redirect()->route('admin.members')->with('success', 'Anggota berhasil diverifikasi dengan nomor: ' . $user->member_number);
    }

    public function users()
    {
        $users = User::where('is_admin', true)
            ->orWhere('is_sponsor', true)
            ->get();

        return Inertia::render('Admin/Users', [
            'users' => $users
        ]);
    }

    public function createUser()
    {
        return Inertia::render('Admin/CreateUser');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:Admin,Sponsor',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => $request->role === 'Admin',
            'is_sponsor' => $request->role === 'Sponsor',
            'is_default_password' => false,
            'is_paid' => true,
        ]);

        return redirect()->route('admin.users')->with('success', 'User ' . $user->name . ' berhasil ditambahkan sebagai ' . $request->role . '.');
    }
}
