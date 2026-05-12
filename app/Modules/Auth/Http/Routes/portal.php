<?php

use App\Modules\Auth\Http\Controllers\MagicLinkController;
use Illuminate\Support\Facades\Route;

Route::prefix('portal/auth')->group(function (): void {
    Route::post('/magic-link', [MagicLinkController::class, 'issue'])->name('portal.auth.magic-link.issue');
});
