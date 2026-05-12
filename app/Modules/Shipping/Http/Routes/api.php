<?php

use App\Modules\Shipping\Services\CarrierGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('api/shipping')->group(function (): void {
    Route::post('/quotes', function (Request $request, CarrierGateway $carriers) {
        $payload = $request->validate([
            'carrier' => ['nullable', 'string', 'max:60'],
            'service' => ['nullable', 'string', 'max:120'],
            'declared_value' => ['nullable', 'numeric', 'gte:0'],
            'weight_kg' => ['nullable', 'numeric', 'gte:0'],
            'currency' => ['nullable', 'string', 'size:3'],
        ]);

        return response()->json(['data' => $carriers->quote($payload)]);
    })->name('api.shipping.quotes');

    Route::post('/labels', function (Request $request, CarrierGateway $carriers) {
        $payload = $request->validate([
            'carrier' => ['nullable', 'string', 'max:60'],
            'service' => ['nullable', 'string', 'max:120'],
            'currency' => ['nullable', 'string', 'size:3'],
        ]);

        return response()->json(['data' => $carriers->label($payload)]);
    })->name('api.shipping.labels');
});
