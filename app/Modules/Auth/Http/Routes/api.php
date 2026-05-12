<?php

use App\Modules\Auth\Http\Controllers\MagicLinkController;
use App\Modules\Auth\Http\Controllers\SamlMetadataController;
use Illuminate\Support\Facades\Route;

Route::prefix('api/auth')->group(function (): void {
    Route::post('/magic-link', [MagicLinkController::class, 'issue'])->name('api.auth.magic-link.issue');
    Route::get('/saml/metadata', SamlMetadataController::class)->name('api.auth.saml.metadata');
});
