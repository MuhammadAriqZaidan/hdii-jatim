<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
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
        // Ambil seluruh user pendaftar & anggota (Bukan Admin, Bukan Sponsor)
        $registrants = User::where('is_admin', false)
            ->where('is_sponsor', false)
            ->orderByRaw('member_number IS NULL DESC') // Tampilkan yang belum punya nomor (unverified) di atas
            ->orderBy('created_at', 'desc')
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

    public function events()
    {
        $events = Event::withCount('users')->orderBy('date', 'desc')->get();

        return Inertia::render('Admin/Events', [
            'events' => $events
        ]);
    }

    public function createEvent()
    {
        return Inertia::render('Admin/Events/Create');
    }

    public function storeEvent(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:kegiatan,kompetisi',
            'date' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|integer|min:0',
            'max_participants' => 'nullable|integer|min:1',
            'image' => 'nullable|image|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . rand(1000, 9999);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        Event::create($validated);

        return redirect()->route('admin.events')->with('success', 'Event berhasil ditambahkan!');
    }

    public function editEvent(Event $event)
    {
        return Inertia::render('Admin/Events/Edit', [
            'event' => $event
        ]);
    }

    public function updateEvent(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:kegiatan,kompetisi',
            'date' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|integer|min:0',
            'max_participants' => 'nullable|integer|min:1',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->title !== $event->title) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . rand(1000, 9999);
        }

        if ($request->hasFile('image')) {
            // Delete old image
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $validated['image'] = $request->file('image')->store('events', 'public');
        } else {
            // Remove image from validated data if no new file is uploaded
            // to prevent overwriting existing image path with null
            unset($validated['image']);
        }

        $event->update($validated);

        return redirect()->route('admin.events')->with('success', 'Event berhasil diperbarui!');
    }

    public function destroyEvent(Event $event)
    {
        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return redirect()->route('admin.events')->with('success', 'Event berhasil dihapus!');
    }

    public function sponsors()
    {
        $sponsors = User::where('is_sponsor', true)
            ->with([
                'sponsoredEvents' => function ($query) {
                    // Not ordering by anything specific, just fetching
                    // Or we can order by pivot registered_at
                    $query->orderBy('event_sponsor.registered_at', 'desc');
                }
            ])
            ->get();

        return Inertia::render('Admin/Sponsors', [
            'sponsors' => $sponsors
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

        return redirect()->route('admin.registrants')->with('success', 'Anggota berhasil diverifikasi dengan nomor: ' . $user->member_number);
    }

    public function users()
    {
        $users = User::all();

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
        ]);

        $defaultPassword = 'HDII98765432PW';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($defaultPassword),
            'is_admin' => false,
            'is_sponsor' => true,
            'is_default_password' => true,
            'is_paid' => true,
            'registration_step' => 'template',
        ]);

        return redirect()->route('admin.users')->with('success', 'User ' . $user->name . ' berhasil ditambahkan sebagai Sponsor. Password default adalah HDII98765432PW.');
    }

    public function showUser(User $user)
    {
        return Inertia::render('Admin/UserDetail', [
            'detailUser' => $user->load('events')
        ]);
    }

    public function resetUserPassword(Request $request, User $user)
    {
        $defaultPassword = 'HDII98765432PW';

        $user->forceFill([
            'password' => Hash::make($defaultPassword),
            'is_default_password' => true,
        ])->save();

        return redirect()->back()->with('success', "Password untuk {$user->name} berhasil direset ke password default: {$defaultPassword}");
    }

    public function promoteToAdmin(Request $request, User $user)
    {
        if (!$user->member_number) {
            return redirect()->back()->with('error', 'Akun member harus diverifikasi (memiliki Nomor Anggota) terlebih dahulu sebelum dapat dipromosikan menjadi Admin.');
        }

        $user->forceFill([
            'is_admin' => true,
            'is_paid' => true,
        ])->save();

        return redirect()->back()->with('success', "Akun {$user->name} berhasil dipromosikan menjadi Admin.");
    }

    public function revokeAdmin(Request $request, User $user)
    {
        $user->forceFill([
            'is_admin' => false,
        ])->save();

        return redirect()->back()->with('success', "Status Admin pada akun {$user->name} berhasil dicabut.");
    }

    public function promoteToPengurus(Request $request, User $user)
    {
        if (!$user->member_number) {
            return redirect()->back()->with('error', 'Akun member harus diverifikasi (memiliki Nomor Anggota) terlebih dahulu sebelum dapat dipromosikan menjadi Pengurus.');
        }

        $user->forceFill([
            'is_pengurus' => true,
        ])->save();

        return redirect()->back()->with('success', "Akun {$user->name} berhasil diangkat menjadi Pengurus.");
    }

    public function revokePengurus(Request $request, User $user)
    {
        $user->forceFill([
            'is_pengurus' => false,
        ])->save();

        return redirect()->back()->with('success', "Status Pengurus pada akun {$user->name} berhasil dicabut.");
    }

    public function updateEventParticipation(Request $request, User $user, Event $event)
    {
        $request->validate([
            'committee_role' => 'nullable|string',
            'points_earned' => 'nullable|integer',
        ]);

        $user->events()->updateExistingPivot($event->id, [
            'committee_role' => $request->committee_role,
            'points_earned' => $request->points_earned,
        ]);

        return redirect()->back()->with('success', "Data kepanitiaan berhasil diperbarui.");
    }
}
