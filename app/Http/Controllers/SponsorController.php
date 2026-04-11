<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class SponsorController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        return Inertia::render('Sponsor/Dashboard', [
            'user' => $user,
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:255',
        ]);

        $user->update($validated);

        return redirect()->back()->with('success', 'Profil Perusahaan berhasil diperbarui!');
    }

    public function packages()
    {
        return Inertia::render('Sponsor/Packages');
    }

    public function events()
    {
        $events = \App\Models\Event::all()->map(function ($event) {
            // Apply sponsor pricing logic (10x of normal price)
            $event->sponsor_price = $event->price * 10;
            return $event;
        });

        // Load sponsored events to know which ones are already registered
        $user = Auth::user()->load('sponsoredEvents');

        return Inertia::render('Sponsor/Events', [
            'events' => $events,
            'sponsoredEvents' => $user->sponsoredEvents,
        ]);
    }

    public function eventPayment(\App\Models\Event $event)
    {
        $user = Auth::user();

        // Check if already registered
        if ($user->sponsoredEvents->contains($event->id)) {
            return redirect()->route('sponsor.dashboard')->with('success', 'Anda sudah mendaftar sebagai sponsor di event ini.');
        }

        // Apply sponsor pricing logic (10x of normal price)
        $event->sponsor_price = $event->price * 10;

        return Inertia::render('Sponsor/Payment/EventPayment', [
            'event' => $event,
        ]);
    }

    public function verifyEventPayment(Request $request, \App\Models\Event $event)
    {
        $user = Auth::user();

        if (!$user->sponsoredEvents->contains($event->id)) {
            $user->sponsoredEvents()->attach($event->id, [
                'status' => 'registered',
                'registered_at' => now(),
            ]);
        }

        return redirect()->route('sponsor.events')->with('success', 'Pendaftaran sponsor untuk '. $event->title .' berhasil diverifikasi!');
    }
}
