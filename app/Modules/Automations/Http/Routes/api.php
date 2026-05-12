<?php

use App\Modules\Automations\Http\Controllers\AutomationController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('api/automations')->group(function (): void {
    Route::get('/dashboard', [AutomationController::class, 'dashboard'])->name('api.automations.dashboard');
    Route::get('/workflows', [AutomationController::class, 'apiIndex'])->name('api.automations.workflows.index');
    Route::post('/workflows', [AutomationController::class, 'store'])->name('api.automations.workflows.store');
    Route::patch('/workflows/{workflow}', [AutomationController::class, 'update'])->name('api.automations.workflows.update');
    Route::post('/workflows/{workflow}/run', [AutomationController::class, 'run'])->name('api.automations.workflows.run');
    Route::get('/runs', [AutomationController::class, 'runs'])->name('api.automations.runs.index');
});
