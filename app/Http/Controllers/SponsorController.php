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

    public function packagePayment($tier)
    {
        $user = Auth::user();
        
        $validTiers = ['silver', 'gold', 'platinum'];
        if (!in_array($tier, $validTiers)) {
            return redirect()->route('sponsor.packages')->with('error', 'Paket tidak valid.');
        }

        $currentTier = $user->sponsor_package;
        $hierarchy = ['silver' => 1, 'gold' => 2, 'platinum' => 3];
        
        if ($currentTier && $user->sponsor_active_until && $user->sponsor_active_until > now()) {
            if ($hierarchy[$tier] <= $hierarchy[$currentTier]) {
                if ($hierarchy[$tier] == $hierarchy[$currentTier]) {
                    return redirect()->route('sponsor.packages')->with('error', 'Anda masih memiliki masa aktif paket ini. Paket tidak dapat diperpanjang saat ini.');
                }
                return redirect()->route('sponsor.packages')->with('error', 'Anda tidak dapat melakukan downgrade paket.');
            }
        }
        
        return Inertia::render('Sponsor/Payment/PackagePayment', [
            'tier' => $tier,
            'price' => $tier == 'silver' ? '5.000.000' : ($tier == 'gold' ? '15.000.000' : '35.000.000'),
        ]);
    }

    public function processPackagePayment(Request $request, $tier)
    {
        $user = Auth::user();
        
        $validTiers = ['silver', 'gold', 'platinum'];
        if (!in_array($tier, $validTiers)) {
            return redirect()->route('sponsor.packages')->with('error', 'Paket tidak valid.');
        }

        $request->validate([
            'sponsor_name' => 'required|string|max:255',
            'sponsor_logo' => 'required|image|mimes:png|max:2048',
            'sponsor_link' => 'required|url|max:255',
        ]);

        $logoPath = null;
        if ($request->hasFile('sponsor_logo')) {
            $logoPath = $request->file('sponsor_logo')->store('sponsor_logos', 'public');
        }

        $user->update([
            'company_name' => $request->sponsor_name, // Update company name based on sponsor name
            'sponsor_package' => $tier,
            'sponsor_logo_path' => $logoPath,
            'sponsor_promo_link' => $request->sponsor_link,
            'sponsor_active_until' => now()->addYear(),
        ]);

        return redirect()->route('sponsor.dashboard')->with('success', 'Pembayaran sukses. Paket '.ucfirst($tier).' berhasil diaktifkan dengan masa aktif 1 tahun!');
    }

    public function claimEvent(Request $request, \App\Models\Event $event)
    {
        $user = Auth::user();

        if (!$user->sponsor_package || !$user->sponsor_active_until || $user->sponsor_active_until < now()) {
            return redirect()->route('sponsor.events')->with('error', 'Anda tidak memiliki paket sponsor aktif.');
        }

        if (!$user->sponsoredEvents->contains($event->id)) {
            $user->sponsoredEvents()->attach($event->id, [
                'status' => 'registered',
                'registered_at' => now(),
                'is_package_claim' => true, // Flag as package claim
            ]);
        }

        return redirect()->route('sponsor.events')->with('success', 'Klaim sponsor untuk event '. $event->title .' berhasil (Bypass Payment)!');
    }
}
