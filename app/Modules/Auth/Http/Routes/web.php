<?php

use App\Modules\Auth\Http\Controllers\MagicLinkController;
use App\Modules\Auth\Http\Controllers\SamlMetadataController;
use App\Modules\Auth\Http\Controllers\SocialiteAuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::post('/magic-link', [MagicLinkController::class, 'issue'])->name('auth.magic-link.issue');
    Route::get('/magic-link/{token}', [MagicLinkController::class, 'consume'])->name('auth.magic-link.consume');

    Route::get('/social/{provider}/redirect', [SocialiteAuthController::class, 'redirect'])->name('auth.socialite.redirect');
    Route::get('/social/{provider}/callback', [SocialiteAuthController::class, 'callback'])->name('auth.socialite.callback');

    Route::get('/saml/metadata', SamlMetadataController::class)->name('auth.saml.metadata');
});
