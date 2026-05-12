<?php

use App\Modules\Directory\Http\Controllers\TenantController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('portal/directory')->group(function (): void {
    Route::get('/tenants', [TenantController::class, 'index'])->name('portal.directory.tenants.index');
});
