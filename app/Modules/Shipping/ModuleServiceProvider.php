<?php

namespace App\Modules\Shipping;

use App\Core\Modularity\BaseModuleServiceProvider;
use App\Modules\Shipping\Models\Shipment;
use App\Modules\Shipping\Policies\ShippingModelPolicy;
use Illuminate\Support\Facades\Gate;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'shipping';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(Shipment::class, ShippingModelPolicy::class);
    }
}
