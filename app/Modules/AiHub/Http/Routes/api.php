<?php

use App\Modules\AiHub\Http\Controllers\AssistantController;
use Illuminate\Support\Facades\Route;

Route::post('/ai/chat', [AssistantController::class, 'chat'])->name('api.ai.chat');
