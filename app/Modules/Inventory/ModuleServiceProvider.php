<?php

namespace App\Modules\Inventory;

use App\Core\Modularity\BaseModuleServiceProvider;
use App\Modules\Inventory\Models\Stock;
use App\Modules\Inventory\Models\StockMovement;
use App\Modules\Inventory\Models\Warehouse;
use App\Modules\Inventory\Policies\InventoryModelPolicy;
use Illuminate\Support\Facades\Gate;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'inventory';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(Warehouse::class, InventoryModelPolicy::class);
        Gate::policy(StockMovement::class, InventoryModelPolicy::class);
        Gate::policy(Stock::class, InventoryModelPolicy::class);
    }
}
