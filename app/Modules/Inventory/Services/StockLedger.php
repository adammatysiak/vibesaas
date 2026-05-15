<?php

namespace App\Modules\Inventory\Services;

use App\Modules\Inventory\Models\Stock;
use App\Modules\Inventory\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class StockLedger
{
    /**
     * @param  array<string,mixed>  $data
     */
    public function record(string $sku, int $quantity, string $reason, array $data = []): StockMovement
    {
        return DB::transaction(function () use ($sku, $quantity, $reason, $data): StockMovement {
            $warehouseId = data_get($data, 'warehouse_id');

            $movement = StockMovement::query()->create([
                'warehouse_id' => $warehouseId,
                'name' => $sku,
                'status' => $reason,
                'data' => array_merge($data, ['quantity' => $quantity]),
            ]);

            if ($warehouseId !== null) {
                $stock = Stock::query()->firstOrNew([
                    'warehouse_id' => $warehouseId,
                    'sku' => $sku,
                ]);

                $stock->quantity = (int) ($stock->quantity ?? 0) + $quantity;
                $stock->reserved_quantity = (int) ($stock->reserved_quantity ?? 0);
                $stock->setAttribute('data', array_merge(
                    (array) $stock->getAttribute('data'),
                    (array) data_get($data, 'stock_data', [])
                ));
                $stock->save();
            }

            return $movement;
        });
    }
}
