<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');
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
        return Inertia::render('Membership/Directory');
    })->name('directory');
});

Route::prefix('events')->name('events.')->group(function () {
    Route::get('/activities', function () {
        $activities = \App\Models\Event::where('type', 'activity')->get();
        return Inertia::render('Events/Activities', ['activities' => $activities]);
    })->name('activities');

    Route::get('/activities/{slug}', function ($slug) {
        $event = \App\Models\Event::where('type', 'activity')->where('slug', $slug)->firstOrFail();
        return Inertia::render('Events/ActivityDetail', ['event' => $event]);
    })->name('activities.detail');

    Route::get('/competitions', function () {
        $competitions = \App\Models\Event::where('type', 'competition')->get();
        return Inertia::render('Events/Competitions', ['competitions' => $competitions]);
    })->name('competitions');

    Route::get('/competitions/{slug}', function ($slug) {
        $event = \App\Models\Event::where('type', 'competition')->where('slug', $slug)->firstOrFail();
        return Inertia::render('Events/CompetitionDetail', ['event' => $event]);
    })->name('competitions.detail');
});

Route::get('/login', [\App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register'])->name('register.submit');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

    Route::get('/reset-password', [\App\Http\Controllers\ResetPasswordController::class, 'show'])->name('password.reset');
    Route::post('/reset-password', [\App\Http\Controllers\ResetPasswordController::class, 'update']);

    Route::get('/payment', [\App\Http\Controllers\PaymentController::class, 'index'])->name('payment');
    Route::post('/payment/verify', [\App\Http\Controllers\PaymentController::class, 'verify'])->name('payment.verify');
    Route::get('/payment/verified', [\App\Http\Controllers\PaymentController::class, 'verified'])->name('payment.verified');

    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/profile', [\App\Http\Controllers\DashboardController::class, 'updateProfile'])->name('dashboard.profile.update');
    Route::get('/dashboard/events/{event}/payment', [\App\Http\Controllers\DashboardController::class, 'eventPayment'])->name('dashboard.events.payment');
    Route::post('/dashboard/events/{event}/payment/verify', [\App\Http\Controllers\DashboardController::class, 'verifyEventPayment'])->name('dashboard.events.payment.verify');
    Route::post('/dashboard/ska/apply', [\App\Http\Controllers\DashboardController::class, 'applySka'])->name('dashboard.ska.apply');
});

Route::middleware(['auth', \App\Http\Middleware\CheckSponsor::class])->prefix('sponsor')->name('sponsor.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\SponsorController::class, 'dashboard'])->name('dashboard');
    Route::post('/dashboard/profile', [\App\Http\Controllers\SponsorController::class, 'updateProfile'])->name('profile.update');
    Route::get('/packages', [\App\Http\Controllers\SponsorController::class, 'packages'])->name('packages');
    Route::get('/events', [\App\Http\Controllers\SponsorController::class, 'events'])->name('events');
    Route::get('/events/{event}/payment', [\App\Http\Controllers\SponsorController::class, 'eventPayment'])->name('events.payment');
    Route::post('/events/{event}/payment/verify', [\App\Http\Controllers\SponsorController::class, 'verifyEventPayment'])->name('events.payment.verify');
});

Route::middleware(['auth', \App\Http\Middleware\CheckAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/dashboard/profile', [\App\Http\Controllers\AdminController::class, 'updateProfile'])->name('profile.update');
    Route::get('/registrants', [\App\Http\Controllers\AdminController::class, 'registrants'])->name('registrants');
    Route::get('/registrants/{user}', [\App\Http\Controllers\AdminController::class, 'registrantDetail'])->name('registrants.detail');
    Route::post('/registrants/{user}/verify', [\App\Http\Controllers\AdminController::class, 'verifyMember'])->name('registrants.verify');
    Route::get('/members', [\App\Http\Controllers\AdminController::class, 'members'])->name('members');
    Route::get('/users', [\App\Http\Controllers\AdminController::class, 'users'])->name('users');
    Route::get('/users/create', [\App\Http\Controllers\AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [\App\Http\Controllers\AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}', [\App\Http\Controllers\AdminController::class, 'showUser'])->name('users.show');
    Route::post('/users/{user}/reset-password', [\App\Http\Controllers\AdminController::class, 'resetUserPassword'])->name('users.reset-password');
    Route::post('/users/{user}/promote', [\App\Http\Controllers\AdminController::class, 'promoteToAdmin'])->name('users.promote');
    Route::post('/users/{user}/revoke', [\App\Http\Controllers\AdminController::class, 'revokeAdmin'])->name('users.revoke');
});
