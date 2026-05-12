<?php

use App\Modules\AiHub\Http\Controllers\AssistantController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    Route::get('/ai/assistant', [AssistantController::class, 'index'])->name('ai.assistant');
});
