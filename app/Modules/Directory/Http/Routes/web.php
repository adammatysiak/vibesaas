<?php

use App\Modules\Directory\Http\Controllers\TenantController;
use App\Modules\Directory\Http\Controllers\TenantInvitationController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('directory')->group(function (): void {
    Route::post('/tenants/{tenant}/switch', [TenantController::class, 'switch'])->name('directory.tenants.switch');
    Route::post('/invitations/{token}/accept', [TenantInvitationController::class, 'accept'])->name('directory.invitations.accept');
});
