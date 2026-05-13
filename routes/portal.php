<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware('auth')->group(function (): void {
    Route::get('/portal', fn () => Inertia::render('Portal/Dashboard'))->name('portal.dashboard');
    Route::get('/billing', fn () => Inertia::render('Portal/Billing'))->name('portal.billing');
    Route::get('/helpdesk', fn () => Inertia::render('Portal/Helpdesk'))->name('portal.helpdesk');
    Route::get('/onboarding', fn () => Inertia::render('Portal/Onboarding'))->name('portal.onboarding');
    Route::get('/profile', fn () => Inertia::render('Portal/Profile'))->name('portal.profile');
    Route::get('/security/2fa', fn () => Inertia::render('Portal/TwoFactor'))->name('portal.2fa');
});
