<?php

use App\Modules\Billing\Http\Controllers\BillingPlanController;
use App\Modules\Billing\Http\Controllers\BillingPortalController;
use App\Modules\Billing\Http\Controllers\SubscriptionController;
use App\Modules\Billing\Http\Controllers\UsageEventController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('api/billing')->group(function (): void {
    Route::get('/plans', [BillingPlanController::class, 'index'])->name('api.billing.plans.index');
    Route::post('/usage-events', [UsageEventController::class, 'store'])->name('api.billing.usage-events.store');
    Route::post('/portal', BillingPortalController::class)->name('api.billing.portal');
    Route::post('/subscriptions', [SubscriptionController::class, 'subscribe'])->name('api.billing.subscriptions.subscribe');
    Route::post('/subscriptions/cancel', [SubscriptionController::class, 'cancel'])->name('api.billing.subscriptions.cancel');
    Route::post('/subscriptions/resume', [SubscriptionController::class, 'resume'])->name('api.billing.subscriptions.resume');
});
