<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Models\User;
use App\Models\Event;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('events');

        if (!$user) {
            return redirect('/login');
        }
        if ($user->is_admin) {
            return redirect('/admin/dashboard');
        }
        if ($user->is_sponsor) {
            return redirect('/sponsor/dashboard');
        }
        if ($user->is_guest) {
            return redirect()->route('guest.dashboard');
        }
        if ($user->is_default_password) {
            return redirect('/reset-password');
        }
        if (!$user->is_paid) {
            return redirect('/payment');
        }

        $eventsCount = $user->events->count();
        $is_eligible = $eventsCount >= 5;

        return Inertia::render('Member/Dashboard', [
            'user' => $user,
            'is_eligible' => $is_eligible,
            'eventsCount' => $eventsCount,
        ]);
    }

    public function achievements()
    {
        $user = Auth::user()->load('events');
        return Inertia::render('Member/Achievements', [
            'user' => $user,
        ]);
    }

    public function committeeAchievements()
    {
        $user = Auth::user();
        if (!$user->is_pengurus) {
            return redirect()->route('member.dashboard');
        }

        $user->load(['events' => function ($query) {
            $query->where('event_user.points_earned', '>=', 5)
                  ->orderBy('event_user.participated_at', 'desc');
        }]);

        $totalPoints = $user->events->sum('pivot.points_earned');

        return Inertia::render('Member/CommitteeAchievements', [
            'user' => $user,
            'totalPoints' => (int) $totalPoints,
            'history' => $user->events->map(function ($event) {
                return [
                    'id' => $event->id,
                    'title' => $event->title,
                    'role' => $event->pivot->committee_role,
                    'points' => $event->pivot->points_earned,
                    'date' => $event->date,
                ];
            }),
        ]);
    }

    public function events()
    {
        $user = Auth::user()->load('events');
        $availableEvents = Event::all();

        return Inertia::render('Member/Events', [
            'user' => $user,
            'availableEvents' => $availableEvents,
        ]);
    }

    public function ska()
    {
        $user = Auth::user()->load('events');
        $eventsCount = $user->events->count();
        $is_eligible = $eventsCount >= 5;

        return Inertia::render('Member/SKA', [
            'user' => $user,
            'is_eligible' => $is_eligible,
            'eventsCount' => $eventsCount,
        ]);
    }

    public function eventPayment(Event $event)
    {
        $user = Auth::user();
        if (!$user->is_paid) {
            return redirect('/payment');
        }

        // Jika sudah daftar, kembali ke dashboard
        if ($user->events->contains($event->id)) {
            return redirect()->route('member.dashboard')->with('success', 'Anda sudah terdaftar di event ini.');
        }

        $roleQuotas = [
            'Ketua' => $event->users()->wherePivot('committee_role', 'Ketua Panitia')->count(),
            'Inti' => $event->users()->wherePivot('committee_role', 'Panitia Inti')->count(),
        ];

        return Inertia::render('Payment/EventPayment', [
            'event' => $event,
            'roleQuotas' => $roleQuotas,
        ]);
    }

    public function verifyEventPayment(Request $request, Event $event)
    {
        $user = Auth::user();

        if (!$user->events->contains($event->id)) {
            $committee_role = User::ROLE_PESERTA;
            $points_earned = 0;

            if ($user->is_pengurus) {
                $request->validate([
                    'committee_role' => 'required|string',
                ]);
                $committee_role = $request->committee_role;

                return \Illuminate\Support\Facades\DB::transaction(function () use ($user, $event, $committee_role) {
                    // Check Global Event Quota
                    if ($event->max_participants && $event->users()->count() >= $event->max_participants) {
                        return redirect()->back()->with('error', 'Maaf, kuota pendaftaran untuk event ' . $event->title . ' sudah penuh.');
                    }

                    // Quota validation with lock or precise check
                    if ($committee_role === User::ROLE_KETUA) {
                        if ($event->users()->wherePivot('committee_role', User::ROLE_KETUA)->count() >= 1) {
                            return redirect()->back()->with('error', 'Kuota Ketua Panitia sudah penuh.');
                        }
                    } elseif ($committee_role === User::ROLE_INTI) {
                        if ($event->users()->wherePivot('committee_role', User::ROLE_INTI)->count() >= 5) {
                            return redirect()->back()->with('error', 'Kuota Panitia Inti sudah penuh.');
                        }
                    }

                    $points_earned = User::getPointsForRole($committee_role);

                    $user->events()->attach($event->id, [
                        'status' => 'registered',
                        'participated_at' => now(),
                        'committee_role' => $committee_role,
                        'points_earned' => $points_earned,
                    ]);

                    return redirect()->route('member.achievements')->with('success', 'Pendaftaran ' . $event->title . ' berhasil diverifikasi!');
                });
            }

            // Regular member registration
            if ($event->max_participants && $event->users()->count() >= $event->max_participants) {
                return redirect()->back()->with('error', 'Maaf, kuota pendaftaran untuk event ' . $event->title . ' sudah penuh.');
            }

            $user->events()->attach($event->id, [
                'status' => 'registered',
                'participated_at' => now(),
                'committee_role' => $committee_role,
                'points_earned' => 0,
            ]);
        }

        return redirect()->route('member.achievements')->with('success', 'Pendaftaran ' . $event->title . ' berhasil diverifikasi!');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:255',
            'education' => 'nullable|string|max:255',
            'experience' => 'nullable|string',
            'portfolio_link' => 'nullable|url|max:255',
        ]);

        $user->update($validated);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function applySka(Request $request)
    {
        $user = Auth::user();
        $eventsCount = $user->events()->count();

        if ($eventsCount < 5) {
            return redirect()->back()->with('error', 'Belum memenuhi syarat minimal 5 partisipasi event.');
        }

        $request->validate([
            'ska_document' => 'required|file|mimes:pdf|max:2048',
        ]);

        $path = $request->file('ska_document')->store('ska_documents', 'public');

        $user->forceFill([
            'ska_status' => 'applied',
            'ska_application_date' => now(),
            'ska_document' => $path,
        ])->save();

        return redirect()->back()->with('success', 'Pendaftaran SKA berhasil dikirim dan sedang diproses!');
    }
}
