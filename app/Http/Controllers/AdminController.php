<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function dashboard()
    {
        return Inertia::render('Admin/Dashboard', [
            'user' => auth()->user()
        ]);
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
}
