<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    $activeSponsors = \App\Models\User::where('is_sponsor', true)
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
})->name('home');

Route::prefix('tentang')->name('about.')->group(function () {
    Route::get('/sejarah', function () {
        return Inertia::render('About/History');
    })->name('history');

    Route::get('/struktur', function () {
        return Inertia::render('About/Structure');
    })->name('structure');
});

Route::prefix('membership')->name('membership.')->group(function () {
    Route::get('/types', function () {
        return Inertia::render('Membership/Types');
    })->name('types');

    Route::get('/register', function () {
        return Inertia::render('Membership/Register');
    })->name('register');

    Route::get('/directory', function () {
        $members = \App\Models\User::whereNotNull('member_number')
            ->where('is_sponsor', false)
            ->where('is_guest', false)
            ->where('is_active', true)
            ->orderBy('name', 'asc')
            ->get(['name', 'membership_type as type', 'company_name as company']);

        return Inertia::render('Membership/Directory', [
            'members' => $members
        ]);
    })->name('directory');
});

Route::prefix('events')->name('events.')->group(function () {
    Route::get('/activities', function () {
        $activities = \App\Models\Event::where('type', 'kegiatan')->get();
        return Inertia::render('Events/Activities', ['activities' => $activities]);
    })->name('activities');

    Route::get('/activities/{slug}', function ($slug) {
        $event = \App\Models\Event::where('type', 'kegiatan')->where('slug', $slug)->firstOrFail();
        return Inertia::render('Events/ActivityDetail', ['event' => $event]);
    })->name('activities.detail');

    Route::get('/competitions', function () {
        $competitions = \App\Models\Event::where('type', 'kompetisi')->get();
        return Inertia::render('Events/Competitions', ['competitions' => $competitions]);
    })->name('competitions');

    Route::get('/competitions/{slug}', function ($slug) {
        $event = \App\Models\Event::where('type', 'kompetisi')->where('slug', $slug)->firstOrFail();
        return Inertia::render('Events/CompetitionDetail', ['event' => $event]);
    })->name('competitions.detail');
});

Route::get('/login', [\App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
Route::get('/register/guest', [\App\Http\Controllers\AuthController::class, 'showRegisterGuest'])->name('register.guest');
Route::post('/register/guest', [\App\Http\Controllers\AuthController::class, 'registerGuest'])->name('register.guest.submit');
Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register'])->name('register.submit');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

    Route::get('/reset-password', [\App\Http\Controllers\ResetPasswordController::class, 'show'])->name('password.reset');
    Route::post('/reset-password', [\App\Http\Controllers\ResetPasswordController::class, 'update']);

    Route::get('/payment', [\App\Http\Controllers\PaymentController::class, 'index'])->name('payment');
    Route::post('/payment/verify', [\App\Http\Controllers\PaymentController::class, 'verify'])->name('payment.verify');
    Route::get('/payment/verified', [\App\Http\Controllers\PaymentController::class, 'verified'])->name('payment.verified');

    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->is_admin)
            return redirect()->route('admin.dashboard');
        if ($user->is_sponsor)
            return redirect()->route('sponsor.dashboard');
        if ($user->is_guest)
            return redirect()->route('guest.dashboard');
        return redirect()->route('member.dashboard');
    })->name('dashboard');

    Route::prefix('member')->name('member.')->middleware('member')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/achievements', [\App\Http\Controllers\DashboardController::class, 'achievements'])->name('achievements');
        Route::get('/committee-achievements', [\App\Http\Controllers\DashboardController::class, 'committeeAchievements'])->name('committee-achievements');
        Route::get('/events', [\App\Http\Controllers\DashboardController::class, 'events'])->name('events');
        Route::get('/ska', [\App\Http\Controllers\DashboardController::class, 'ska'])->name('ska');

        Route::post('/profile', [\App\Http\Controllers\DashboardController::class, 'updateProfile'])->name('profile.update');
        Route::get('/events/{event}/payment', [\App\Http\Controllers\DashboardController::class, 'eventPayment'])->name('events.payment');
        Route::post('/events/{event}/payment/verify', [\App\Http\Controllers\DashboardController::class, 'verifyEventPayment'])->name('events.payment.verify');
        Route::post('/ska/apply', [\App\Http\Controllers\DashboardController::class, 'applySka'])->name('ska.apply');
    });

    Route::prefix('guest')->name('guest.')->middleware('guest')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\GuestController::class, 'index'])->name('dashboard');
        Route::get('/achievements', [\App\Http\Controllers\GuestController::class, 'achievements'])->name('achievements');
        Route::get('/events', [\App\Http\Controllers\GuestController::class, 'events'])->name('events');
        Route::get('/events/{event}/payment', [\App\Http\Controllers\GuestController::class, 'eventPayment'])->name('events.payment');
        Route::post('/events/{event}/payment/verify', [\App\Http\Controllers\GuestController::class, 'verifyEventPayment'])->name('events.payment.verify');
    });
});

Route::middleware(['auth', \App\Http\Middleware\CheckSponsor::class])->prefix('sponsor')->name('sponsor.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\SponsorController::class, 'dashboard'])->name('dashboard');
    Route::post('/dashboard/profile', [\App\Http\Controllers\SponsorController::class, 'updateProfile'])->name('profile.update');
    Route::get('/packages', [\App\Http\Controllers\SponsorController::class, 'packages'])->name('packages');
    Route::get('/packages/payment/{tier}', [\App\Http\Controllers\SponsorController::class, 'packagePayment'])->name('packages.payment');
    Route::post('/packages/payment/{tier}', [\App\Http\Controllers\SponsorController::class, 'processPackagePayment'])->name('packages.payment.process');
    Route::get('/events', [\App\Http\Controllers\SponsorController::class, 'events'])->name('events');
    Route::get('/events/{event}/payment', [\App\Http\Controllers\SponsorController::class, 'eventPayment'])->name('events.payment');
    Route::post('/events/{event}/payment/verify', [\App\Http\Controllers\SponsorController::class, 'verifyEventPayment'])->name('events.payment.verify');
    Route::post('/events/{event}/claim', [\App\Http\Controllers\SponsorController::class, 'claimEvent'])->name('events.claim');
});

Route::middleware(['auth', \App\Http\Middleware\CheckAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/dashboard/profile', [\App\Http\Controllers\AdminController::class, 'updateProfile'])->name('profile.update');
    Route::get('/registrants', [\App\Http\Controllers\AdminController::class, 'registrants'])->name('registrants');
    Route::get('/registrants/{user}', [\App\Http\Controllers\AdminController::class, 'registrantDetail'])->name('registrants.detail');
    Route::post('/registrants/{user}/verify', [\App\Http\Controllers\AdminController::class, 'verifyMember'])->name('registrants.verify');
    Route::get('/members', [\App\Http\Controllers\AdminController::class, 'members'])->name('members');

    // Event Management Routes
    Route::get('/events', [\App\Http\Controllers\AdminController::class, 'events'])->name('events');
    Route::get('/events/create', [\App\Http\Controllers\AdminController::class, 'createEvent'])->name('events.create');
    Route::post('/events', [\App\Http\Controllers\AdminController::class, 'storeEvent'])->name('events.store');
    Route::get('/events/{event}/edit', [\App\Http\Controllers\AdminController::class, 'editEvent'])->name('events.edit');
    Route::put('/events/{event}', [\App\Http\Controllers\AdminController::class, 'updateEvent'])->name('events.update');
    Route::delete('/events/{event}', [\App\Http\Controllers\AdminController::class, 'destroyEvent'])->name('events.destroy');
    Route::get('/sponsors', [\App\Http\Controllers\AdminController::class, 'sponsors'])->name('sponsors');
    Route::get('/users', [\App\Http\Controllers\AdminController::class, 'users'])->name('users');
    Route::get('/users/create', [\App\Http\Controllers\AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [\App\Http\Controllers\AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}', [\App\Http\Controllers\AdminController::class, 'showUser'])->name('users.show');
    Route::post('/users/{user}/reset-password', [\App\Http\Controllers\AdminController::class, 'resetUserPassword'])->name('users.reset-password');
    Route::post('/users/{user}/promote', [\App\Http\Controllers\AdminController::class, 'promoteToAdmin'])->name('users.promote');
    Route::post('/users/{user}/revoke', [\App\Http\Controllers\AdminController::class, 'revokeAdmin'])->name('users.revoke');
    Route::post('/users/{user}/promote-pengurus', [\App\Http\Controllers\AdminController::class, 'promoteToPengurus'])->name('users.promote-pengurus');
    Route::post('/users/{user}/revoke-pengurus', [\App\Http\Controllers\AdminController::class, 'revokePengurus'])->name('users.revoke-pengurus');
    Route::post('/users/{user}/events/{event}/update-participation', [\App\Http\Controllers\AdminController::class, 'updateEventParticipation'])->name('users.update-participation');

    // Admin Personal Dashboard
    Route::get('/my-achievements', [\App\Http\Controllers\AdminController::class, 'myAchievements'])->name('my-achievements');
    Route::get('/my-committee-achievements', [\App\Http\Controllers\AdminController::class, 'myCommitteeAchievements'])->name('my-committee-achievements');
    Route::get('/available-events', [\App\Http\Controllers\AdminController::class, 'availableEvents'])->name('available-events');
    Route::get('/available-events/{event}/payment', [\App\Http\Controllers\AdminController::class, 'eventPayment'])->name('available-events.payment');
    Route::post('/available-events/{event}/payment/verify', [\App\Http\Controllers\AdminController::class, 'verifyEventPayment'])->name('available-events.payment.verify');
    Route::get('/my-ska', [\App\Http\Controllers\AdminController::class, 'mySka'])->name('my-ska');
    Route::post('/my-ska/apply', [\App\Http\Controllers\AdminController::class, 'applySka'])->name('ska.apply');
});
