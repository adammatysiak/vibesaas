<?php

use App\Modules\CustomFields\Http\Controllers\CustomFieldDefinitionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('api/custom-fields')->group(function (): void {
    Route::get('/definitions', [CustomFieldDefinitionController::class, 'index'])->name('api.custom-fields.definitions.index');
    Route::post('/definitions', [CustomFieldDefinitionController::class, 'store'])->name('api.custom-fields.definitions.store');
    Route::post('/validate', [CustomFieldDefinitionController::class, 'validatePayload'])->name('api.custom-fields.validate');
});
