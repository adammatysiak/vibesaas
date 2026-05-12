<?php

use App\Modules\Search\Http\Controllers\SearchDocumentController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('api/search')->group(function (): void {
    Route::get('/documents', [SearchDocumentController::class, 'index'])->name('api.search.documents.index');
    Route::post('/documents/index', [SearchDocumentController::class, 'store'])->name('api.search.documents.store');
});
