<?php

use App\Modules\AiHub\Http\Controllers\AssistantController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('portal/ai')->group(function (): void {
    Route::get('/assistant', [AssistantController::class, 'index'])->name('portal.ai.assistant');
});
