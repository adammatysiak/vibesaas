<?php

use App\Modules\Automations\Http\Controllers\AutomationController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    Route::get('/automations', [AutomationController::class, 'index'])->name('automations.index');
});
