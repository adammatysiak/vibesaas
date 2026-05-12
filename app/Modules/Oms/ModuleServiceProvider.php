<?php

namespace App\Modules\Oms;

use App\Core\Modularity\BaseModuleServiceProvider;
use App\Modules\Oms\Models\Order;
use App\Modules\Oms\Models\OrderPayment;
use App\Modules\Oms\Models\OrderRefund;
use App\Modules\Oms\Policies\OmsModelPolicy;
use Illuminate\Support\Facades\Gate;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'oms';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(Order::class, OmsModelPolicy::class);
        Gate::policy(OrderPayment::class, OmsModelPolicy::class);
        Gate::policy(OrderRefund::class, OmsModelPolicy::class);
    }
}
