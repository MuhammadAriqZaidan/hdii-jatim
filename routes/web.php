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
        return Inertia::render('Events/Activities');
    })->name('activities');

    Route::get('/activities/{slug}', function ($slug) {
        return Inertia::render('Events/ActivityDetail', ['slug' => $slug]);
    })->name('activities.detail');

    Route::get('/competitions', function () {
        return Inertia::render('Events/Competitions');
    })->name('competitions');

    Route::get('/competitions/{slug}', function ($slug) {
        return Inertia::render('Events/CompetitionDetail', ['slug' => $slug]);
    })->name('competitions.detail');
});

Route::get('/login', function () {
    return Inertia::render('Auth/DummyLogin');
})->name('login');
