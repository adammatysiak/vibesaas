<?php

use App\Modules\Billing\Http\Controllers\BillingPlanController;
use App\Modules\Billing\Http\Controllers\BillingPortalController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('portal/billing')->group(function (): void {
    Route::get('/plans', [BillingPlanController::class, 'index'])->name('portal.billing.plans.index');
    Route::post('/portal', BillingPortalController::class)->name('portal.billing.portal');
});
