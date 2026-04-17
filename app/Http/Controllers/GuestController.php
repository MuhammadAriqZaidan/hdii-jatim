<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class GuestController extends Controller
{
    /**
     * Display the Guest Dashboard (Profile info).
     */
    public function index()
    {
        return Inertia::render('Guest/Dashboard');
    }

    /**
     * Display the Guest Participation History.
     */
    public function achievements()
    {
        $user = Auth::user()->load('events');
        return Inertia::render('Guest/Achievements', [
            'user' => $user
        ]);
    }

    /**
     * Display the list of available events for Guests.
     */
    public function events()
    {
        $user = Auth::user()->load('events');
        
        return Inertia::render('Guest/Events', [
            'events' => Event::orderBy('date', 'desc')->get(),
            'userEvents' => $user->events->pluck('id'),
        ]);
    }

    /**
     * (Optional) Display event detail if still needed.
     */
    /**
     * Render the payment/confirmation page for a specific event.
     */
    public function eventPayment(Event $event)
    {
        $user = Auth::user();
        
        // Use relationship check for better performance
        if ($user->events()->where('event_id', $event->id)->exists()) {
            return redirect()->route('guest.dashboard')->with('success', 'Anda sudah terdaftar di event ini.');
        }

        return Inertia::render('Payment/EventPayment', [
            'event' => $event,
        ]);
    }

    /**
     * Handle the event registration submission.
     */
    public function verifyEventPayment(Request $request, Event $event)
    {
        $user = Auth::user();

        // Check if already registered
        if ($user->events()->where('event_id', $event->id)->exists()) {
             return redirect()->route('guest.events')->with('success', 'Anda sudah terdaftar di event ini.');
        }

        // Check Global Event Quota
        if ($event->max_participants && $event->users()->count() >= $event->max_participants) {
            return redirect()->back()->with('error', 'Maaf, kuota pendaftaran untuk event ' . $event->title . ' sudah penuh.');
        }

        // Use syncWithoutDetaching to prevent duplicate entries and keep logic clean
        $user->events()->syncWithoutDetaching([
            $event->id => [
                'status' => 'registered',
                'participated_at' => now(),
            ]
        ]);

        return redirect()->route('guest.events')->with('success', 'Pendaftaran ' . $event->title . ' berhasil!');
    }
}
