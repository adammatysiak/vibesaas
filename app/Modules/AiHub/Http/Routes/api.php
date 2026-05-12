<?php

use App\Modules\AiHub\Http\Controllers\AgentRegistryController;
use App\Modules\AiHub\Http\Controllers\AssistantController;
use App\Modules\AiHub\Http\Controllers\ConversationController;
use App\Modules\AiHub\Http\Controllers\CredentialController;
use App\Modules\AiHub\Http\Controllers\MutationApprovalController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('api/ai')->group(function (): void {
    Route::get('/registry', AgentRegistryController::class)->name('api.ai.registry');

    Route::get('/credentials', [CredentialController::class, 'index'])->name('api.ai.credentials.index');
    Route::post('/credentials', [CredentialController::class, 'store'])->name('api.ai.credentials.store');
    Route::patch('/credentials/{credential}', [CredentialController::class, 'update'])->name('api.ai.credentials.update');
    Route::delete('/credentials/{credential}', [CredentialController::class, 'destroy'])->name('api.ai.credentials.destroy');

    Route::get('/mutation-approvals', [MutationApprovalController::class, 'index'])->name('api.ai.approvals.index');
    Route::patch('/mutation-approvals/{approval}/approve', [MutationApprovalController::class, 'approve'])->name('api.ai.approvals.approve');
    Route::patch('/mutation-approvals/{approval}/reject', [MutationApprovalController::class, 'reject'])->name('api.ai.approvals.reject');

    Route::get('/conversations', [ConversationController::class, 'index'])->name('api.ai.conversations.index');
    Route::get('/conversations/{conversation}', [ConversationController::class, 'show'])->name('api.ai.conversations.show');

    Route::post('/chat', [AssistantController::class, 'chat'])->name('api.ai.chat');
});
