<?php

use App\Modules\Billing\Http\Controllers\BillingPortalController;
use App\Modules\Billing\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('billing')->group(function (): void {
    Route::post('/portal', BillingPortalController::class)->name('billing.portal');
    Route::post('/subscribe', [SubscriptionController::class, 'subscribe'])->name('billing.subscribe');
    Route::post('/cancel', [SubscriptionController::class, 'cancel'])->name('billing.cancel');
    Route::post('/resume', [SubscriptionController::class, 'resume'])->name('billing.resume');
});
