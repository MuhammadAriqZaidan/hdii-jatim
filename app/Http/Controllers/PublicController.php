<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Event;
use Inertia\Inertia;

class PublicController extends Controller
{
    public function home()
    {
        $activeSponsors = User::where('is_sponsor', true)
            ->whereNotNull('sponsor_package')
            ->where('sponsor_active_until', '>', now())
            ->get(['name', 'company_name', 'sponsor_package', 'sponsor_logo_path', 'sponsor_promo_link'])
            ->groupBy('sponsor_package');

        return Inertia::render('Home', [
            'sponsors' => [
                'platinum' => $activeSponsors->get('platinum', []),
                'gold' => $activeSponsors->get('gold', []),
                'silver' => $activeSponsors->get('silver', []),
            ]
        ]);
    }

    public function directory()
    {
        $members = User::whereNotNull('member_number')
            ->where('is_sponsor', false)
            ->where('is_guest', false)
            ->where('is_active', true)
            ->orderBy('name', 'asc')
            ->get(['name', 'membership_type as type', 'company_name as company']);

        return Inertia::render('Membership/Directory', [
            'members' => $members
        ]);
    }

    public function activities()
    {
        $activities = Event::where('type', 'kegiatan')->get();
        return Inertia::render('Events/Activities', ['activities' => $activities]);
    }

    public function activityDetail($slug)
    {
        $event = Event::where('type', 'kegiatan')->where('slug', $slug)->firstOrFail();
        return Inertia::render('Events/ActivityDetail', ['event' => $event]);
    }

    public function competitions()
    {
        $competitions = Event::where('type', 'kompetisi')->get();
        return Inertia::render('Events/Competitions', ['competitions' => $competitions]);
    }

    public function competitionDetail($slug)
    {
        $event = Event::where('type', 'kompetisi')->where('slug', $slug)->firstOrFail();
        return Inertia::render('Events/CompetitionDetail', ['event' => $event]);
    }
}
