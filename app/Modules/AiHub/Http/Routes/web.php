<?php

use App\Modules\AiHub\Http\Controllers\AssistantController;
use Illuminate\Support\Facades\Route;

Route::get('/ai/assistant', [AssistantController::class, 'index'])->name('ai.assistant');
