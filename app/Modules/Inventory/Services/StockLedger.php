<?php

namespace App\Modules\Inventory\Services;

use App\Modules\Inventory\Models\StockMovement;

class StockLedger
{
    public function record(string $sku, int $quantity, string $reason, array $data = []): StockMovement
    {
        return StockMovement::query()->create([
            'name' => $sku,
            'status' => $reason,
            'data' => array_merge($data, ['quantity' => $quantity]),
        ]);
    }
}
