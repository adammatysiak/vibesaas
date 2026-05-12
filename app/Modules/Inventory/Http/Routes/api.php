<?php

use App\Modules\Inventory\Models\Stock;
use App\Modules\Inventory\Models\Warehouse;
use App\Modules\Inventory\Services\StockLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('api/inventory')->group(function (): void {
    Route::get('/warehouses', fn () => Warehouse::query()->latest('id')->paginate(25))->name('api.inventory.warehouses.index');
    Route::get('/stocks', fn () => Stock::query()->latest('id')->paginate(25))->name('api.inventory.stocks.index');

    Route::post('/movements', function (Request $request, StockLedger $ledger) {
        $payload = $request->validate([
            'sku' => ['required', 'string', 'max:120'],
            'quantity' => ['required', 'integer'],
            'reason' => ['required', 'string', 'max:120'],
            'warehouse_id' => ['nullable', 'integer'],
            'stock_data' => ['nullable', 'array'],
        ]);

        $movement = $ledger->record(
            $payload['sku'],
            (int) $payload['quantity'],
            $payload['reason'],
            [
                'warehouse_id' => $payload['warehouse_id'] ?? null,
                'stock_data' => $payload['stock_data'] ?? [],
            ],
        );

        return response()->json(['data' => $movement], 201);
    })->name('api.inventory.movements.store');
});
