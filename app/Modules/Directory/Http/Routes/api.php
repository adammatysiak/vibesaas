<?php

use App\Modules\Directory\Http\Controllers\TenantController;
use App\Modules\Directory\Http\Controllers\TenantInvitationController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('api/directory')->group(function (): void {
    Route::get('/tenants', [TenantController::class, 'index'])->name('api.directory.tenants.index');
    Route::post('/tenants/{tenant}/switch', [TenantController::class, 'switch'])->name('api.directory.tenants.switch');

    Route::post('/invitations', [TenantInvitationController::class, 'store'])->name('api.directory.invitations.store');
    Route::post('/invitations/{token}/accept', [TenantInvitationController::class, 'accept'])->name('api.directory.invitations.accept');
});
