<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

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
        if ($user->is_default_password) {
            return redirect('/reset-password');
        }
        if (!$user->is_paid) {
            return redirect('/payment');
        }

        $eventsCount = $user->events->count();
        $is_eligible = $eventsCount >= 5;
        $availableEvents = \App\Models\Event::all();

        return Inertia::render('Dashboard/Index', [
            'user' => $user,
            'is_eligible' => $is_eligible,
            'eventsCount' => $eventsCount,
            'availableEvents' => $availableEvents,
        ]);
    }

    public function eventPayment(\App\Models\Event $event)
    {
        $user = Auth::user();
        if (!$user->is_paid) {
            return redirect('/payment');
        }

        // Jika sudah daftar, kembali ke dashboard
        if ($user->events->contains($event->id)) {
            return redirect()->route('dashboard')->with('success', 'Anda sudah terdaftar di event ini.');
        }

        return Inertia::render('Payment/EventPayment', [
            'event' => $event,
        ]);
    }

    public function verifyEventPayment(Request $request, \App\Models\Event $event)
    {
        $user = Auth::user();
        
        if (!$user->events->contains($event->id)) {
            $user->events()->attach($event->id, [
                'status' => 'registered',
                'participated_at' => now(),
            ]);
        }
        
        // Return to dashboard and we can pass flash message 'success' which front-end handles naturally
        // Or if we want to ensure tab is achievements, we just add it to url
        return redirect()->to('/dashboard?tab=achievements')->with('success', 'Pendaftaran '. $event->title .' berhasil diverifikasi!');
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
