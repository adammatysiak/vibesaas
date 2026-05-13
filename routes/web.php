<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Marketing/Home'))->name('home');
Route::redirect('/signup', '/register')->name('signup');
